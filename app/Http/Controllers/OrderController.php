<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;


class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user', 'items'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $stats = [
            'total' => Order::count(),
            'pending' => Order::pending()->count(),
            'confirmed' => Order::confirmed()->count(),
            'shipped' => Order::shipped()->count(),
            'delivered' => Order::delivered()->count(),
            'completed' => Order::completed()->count(),
            'cancelled' => Order::cancelled()->count(),
        ];

        return view('admin.orders.index', compact('orders', 'stats'));
    }

    public function checkout()
    {
        return view('checkout.index');
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.book']);
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Kiểm tra tồn kho trước khi đặt hàng
     */
    public function checkStock(Request $request)
    {
        $cart = $request->input('cart');
        
        // Nếu cart là string, decode nó
        if (is_string($cart)) {
            $cart = json_decode($cart, true);
        }
        
        if (empty($cart)) {
            return response()->json(['error' => 'Giỏ hàng trống'], 400);
        }

        $stockIssues = [];
        $availableItems = [];

        foreach ($cart as $item) {
            $book = Book::find($item['id']);
            if (!$book) {
                $stockIssues[] = "Sách không tồn tại";
                continue;
            }

            if ($book->quantity < $item['quantity']) {
                $stockIssues[] = "Sách '{$book->title}' chỉ còn {$book->quantity} cuốn trong kho (bạn đặt {$item['quantity']} cuốn)";
            } else {
                $availableItems[] = [
                    'id' => $book->id,
                    'title' => $book->title,
                    'quantity' => $item['quantity'],
                    'available' => $book->quantity,
                    'price' => $book->price
                ];
            }
        }

        if (!empty($stockIssues)) {
            return response()->json([
                'error' => 'Một số sách không đủ số lượng trong kho',
                'stock_issues' => $stockIssues,
                'available_items' => $availableItems
            ], 400);
        }

        return response()->json([
            'success' => true,
            'message' => 'Tất cả sách đều có đủ số lượng trong kho',
            'available_items' => $availableItems
        ]);
    }

    public function store(Request $request)
    {
        \Log::info('Order store request received', $request->all());
        
        // Kiểm tra user đã đăng nhập chưa
        if (!Auth::check()) {
            \Log::error('User not authenticated');
            return response()->json(['error' => 'Vui lòng đăng nhập để đặt hàng'], 401);
        }
        
        $request->validate([
            'recipient_name' => 'required|string|max:255',
            'recipient_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string',
            'payment_method' => 'required|in:bank_transfer,cod',
        ]);

        $cart = $request->input('cart');
        
        // Nếu cart là string, decode nó
        if (is_string($cart)) {
            $cart = json_decode($cart, true);
        }
        
        \Log::info('Cart data', ['cart' => $cart]);
        
        if (empty($cart)) {
            \Log::error('Cart is empty');
            return response()->json(['error' => 'Giỏ hàng trống'], 400);
        }

        // Kiểm tra tồn kho trước khi tạo đơn hàng
        $stockCheck = $this->checkStock($request);
        if ($stockCheck->getStatusCode() !== 200) {
            return $stockCheck;
        }

        try {
            DB::beginTransaction();
            
            \Log::info('Generating order number');
            $orderNumber = Order::generateOrderNumber();
            \Log::info('Order number generated', ['order_number' => $orderNumber]);

            // Tạo đơn hàng
            $order = Order::create([
                'order_number' => $orderNumber,
                'user_id' => Auth::id(),
                'recipient_name' => $request->recipient_name,
                'recipient_phone' => $request->recipient_phone,
                'shipping_address' => $request->shipping_address,
                'payment_method' => $request->payment_method,
                'payment_status' => $request->payment_method === 'cod' ? 'pending' : 'pending',
                'subtotal' => 0,
                'shipping_fee' => 0,
                'total_amount' => 0,
                'status' => 'pending'
            ]);
            
            \Log::info('Order created', ['order_id' => $order->id]);

            $subtotal = 0;

            // Tạo các items trong đơn hàng và giảm kho
            foreach ($cart as $item) {
                $book = Book::find($item['id']);
                if (!$book) {
                    \Log::warning('Book not found', ['book_id' => $item['id']]);
                    continue;
                }

                // Kiểm tra lại số lượng trong kho (để đảm bảo an toàn)
                if ($book->quantity < $item['quantity']) {
                    DB::rollback();
                    return response()->json([
                        'error' => "Sách '{$book->title}' chỉ còn {$book->quantity} cuốn trong kho. Vui lòng cập nhật giỏ hàng."
                    ], 400);
                }

                $itemTotal = $book->price * $item['quantity'];
                $subtotal += $itemTotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'book_id' => $book->id,
                    'book_title' => $book->title,
                    'book_author' => $book->author,
                    'book_image' => $book->image,
                    'price' => $book->price,
                    'quantity' => $item['quantity'],
                    'total' => $itemTotal
                ]);

                // Giảm số lượng trong kho
                $book->decreaseStock(
                    $item['quantity'],
                    'order',
                    $order->id,
                    'Xuất kho cho đơn hàng ' . $order->order_number
                );
                
                \Log::info('Order item created and stock decreased', [
                    'order_id' => $order->id,
                    'book_id' => $book->id,
                    'quantity' => $item['quantity'],
                    'total' => $itemTotal,
                    'remaining_stock' => $book->quantity
                ]);
            }

            // Cập nhật tổng tiền
            $order->update([
                'subtotal' => $subtotal,
                'total_amount' => $subtotal
            ]);
            
            \Log::info('Order updated with totals', [
                'order_id' => $order->id,
                'subtotal' => $subtotal,
                'total_amount' => $subtotal
            ]);

            DB::commit();
            
            \Log::info('Order completed successfully', ['order_id' => $order->id]);

            // Xóa giỏ hàng
            session()->forget('cart');

            return response()->json([
                'success' => true,
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'redirect_url' => route('orders.success', $order),
                'message' => 'Đặt hàng thành công!'
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Order creation failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => Auth::id(),
                'cart' => $cart
            ]);
            return response()->json(['error' => 'Có lỗi xảy ra khi đặt hàng: ' . $e->getMessage()], 500);
        }
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:confirmed,shipped,delivered,completed,cancelled'
        ]);

        $status = $request->status;
        $notes = $request->input('notes');

        switch ($status) {
            case 'confirmed':
                $order->confirm();
                break;
            case 'shipped':
                $order->ship();
                break;
            case 'delivered':
                $order->deliver();
                break;
            case 'completed':
                $order->complete();
                break;
            case 'cancelled':
                $order->cancel();
                break;
        }

        // Cập nhật ghi chú nếu có
        if ($notes !== null) {
            $order->update(['notes' => $notes]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật trạng thái thành công!',
            'status' => $order->status,
            'status_text' => $order->status_text
        ]);
    }

    public function userOrders()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with(['items'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Debug log
        \Illuminate\Support\Facades\Log::info("User orders loaded:", [
            'user_id' => Auth::id(),
            'orders_count' => $orders->count(),
            'orders' => $orders->map(function($order) {
                return [
                    'id' => $order->id,
                    'status' => $order->status,
                    'cancel_request_status' => $order->cancel_request_status,
                    'can_request_cancel' => $order->canRequestCancel()
                ];
            })
        ]);

        return view('orders.index', compact('orders'));
    }

    public function userOrderShow(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load(['items.book']);
        return view('orders.show', compact('order'));
    }

    public function success(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load(['items']);
        return view('orders.success', compact('order'));
    }


}
