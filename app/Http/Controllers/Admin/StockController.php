<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\StockInvoice;
use App\Models\StockInvoiceItem;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    /**
     * Display stock management dashboard
     */
    public function index()
    {
        $stats = [
            'total_books' => Book::count(),
            'out_of_stock' => Book::where('quantity', 0)->count(),
            'low_stock' => Book::where('quantity', '<=', 10)->where('quantity', '>', 0)->count(),
            'total_value' => Book::sum(DB::raw('quantity * price')),
        ];

        $lowStockBooks = Book::where('quantity', '<=', 10)
            ->orderBy('quantity', 'asc')
            ->limit(10)
            ->get();

        $recentMovements = StockMovement::with(['book', 'creator'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $recentInvoices = StockInvoice::with(['creator'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.stock.index', compact('stats', 'lowStockBooks', 'recentMovements', 'recentInvoices'));
    }

    /**
     * Display stock movements history
     */
    public function movements(Request $request)
    {
        $query = StockMovement::with(['book', 'creator']);

        // Filter by book
        if ($request->filled('book_id')) {
            $query->where('book_id', $request->book_id);
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $movements = $query->orderBy('created_at', 'desc')->paginate(20);
        $books = Book::orderBy('title')->get();

        return view('admin.stock.movements', compact('movements', 'books'));
    }

    /**
     * Display stock invoices list
     */
    public function invoices()
    {
        $invoices = StockInvoice::with(['creator', 'items.book'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.stock.invoices', compact('invoices'));
    }

    /**
     * Show create invoice form
     */
    public function createInvoice()
    {
        $books = Book::orderBy('title')->get();
        $invoiceNumber = StockInvoice::generateInvoiceNumber();

        return view('admin.stock.create-invoice', compact('books', 'invoiceNumber'));
    }

    /**
     * Store new stock invoice
     */
    public function storeInvoice(Request $request)
    {
        $request->validate([
            'invoice_date' => 'required|date',
            'supplier_name' => 'required|string|max:255',
            'supplier_phone' => 'nullable|string|max:20',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.book_id' => 'required|exists:books,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();

        try {
            // Calculate total amount
            $totalAmount = 0;
            foreach ($request->items as $item) {
                $totalAmount += $item['quantity'] * $item['unit_price'];
            }

            // Create invoice
            $invoice = StockInvoice::create([
                'invoice_number' => $request->invoice_number,
                'invoice_date' => $request->invoice_date,
                'supplier_name' => $request->supplier_name,
                'supplier_phone' => $request->supplier_phone,
                'notes' => $request->notes,
                'total_amount' => $totalAmount,
                'status' => 'completed',
                'created_by' => auth()->id(),
            ]);

            // Create invoice items and update stock
            foreach ($request->items as $item) {
                $book = Book::find($item['book_id']);
                
                // Create invoice item
                StockInvoiceItem::create([
                    'stock_invoice_id' => $invoice->id,
                    'book_id' => $item['book_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total_price' => $item['quantity'] * $item['unit_price'],
                ]);

                // Update book stock
                $book->increaseStock(
                    $item['quantity'],
                    'invoice',
                    $invoice->id,
                    'Nhập kho từ phiếu ' . $invoice->invoice_number
                );
            }

            DB::commit();

            return redirect()->route('admin.stock.invoices')
                ->with('success', 'Phiếu nhập kho đã được tạo thành công!');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    /**
     * Show invoice details
     */
    public function showInvoice(StockInvoice $invoice)
    {
        $invoice->load(['items.book', 'creator']);
        
        return view('admin.stock.show-invoice', compact('invoice'));
    }

    /**
     * Manual stock adjustment
     */
    public function adjustStock(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        $book = Book::find($request->book_id);

        if ($request->type === 'out' && $book->quantity < $request->quantity) {
            return back()->with('error', 'Số lượng trong kho không đủ!');
        }

        if ($request->type === 'in') {
            $book->increaseStock(
                $request->quantity,
                'manual',
                0,
                $request->notes
            );
        } else {
            $book->decreaseStock(
                $request->quantity,
                'manual',
                0,
                $request->notes
            );
        }

        return back()->with('success', 'Điều chỉnh kho thành công!');
    }
}
