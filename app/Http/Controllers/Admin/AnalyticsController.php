<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    public function charts()
    {
        // Thống kê tổng quan
        $stats = [
            'total_revenue' => Order::where('status', 'completed')->sum('total_amount'),
            'total_orders' => Order::count(),
            'total_customers' => User::where('role', 'user')->count(),
            'total_books' => Book::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'confirmed' => Order::where('status', 'confirmed')->count(),
            'shipped' => Order::where('status', 'shipped')->count(),
            'completed_orders' => Order::where('status', 'completed')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
            'low_stock_books' => Book::where('quantity', '<=', 10)->count(),
        ];

        // Tính tăng trưởng doanh thu
        $currentMonthRevenue = Order::where('status', 'completed')
            ->whereMonth('created_at', now()->month)
            ->sum('total_amount');
        
        $lastMonthRevenue = Order::where('status', 'completed')
            ->whereMonth('created_at', now()->subMonth()->month)
            ->sum('total_amount');
        
        $revenueGrowth = $lastMonthRevenue > 0 
            ? (($currentMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100 
            : 0;

        // Thống kê doanh thu theo tuần trong tháng
        $monthlyStats = [];
        $currentMonth = now()->startOfMonth();
        
        for ($i = 0; $i < 4; $i++) {
            $weekStart = $currentMonth->copy()->addWeeks($i)->startOfWeek();
            $weekEnd = $weekStart->copy()->endOfWeek();
            
            $revenue = Order::where('status', 'completed')
                ->whereBetween('created_at', [$weekStart, $weekEnd])
                ->sum('total_amount');
            
            $monthlyStats[] = [
                'month' => 'Tuần ' . ($i + 1),
                'revenue' => $revenue
            ];
        }

        // Sách bán chạy
        $bestSellingBooks = DB::table('order_items')
            ->select(
                'book_title',
                DB::raw('SUM(quantity) as total_sold'),
                DB::raw('SUM(total) as total_revenue')
            )
            ->groupBy('book_title')
            ->orderBy('total_sold', 'desc')
            ->limit(5)
            ->get();

        // Thống kê doanh thu theo danh mục
        $categoryStats = DB::table('order_items')
            ->join('books', 'order_items.book_id', '=', 'books.id')
            ->join('categories', 'books.category_id', '=', 'categories.id')
            ->select(
                'categories.name',
                DB::raw('SUM(order_items.total) as revenue')
            )
            ->groupBy('categories.id', 'categories.name')
            ->orderBy('revenue', 'desc')
            ->get()
            ->toArray();

        return view('admin.analytics.charts', compact(
            'stats', 
            'revenueGrowth', 
            'monthlyStats', 
            'bestSellingBooks',
            'categoryStats'
        ));
    }

    public function recentOrders()
    {
        $recentOrders = Order::with(['user', 'items'])
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        return view('admin.orders.recent', compact('recentOrders'));
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:confirmed,shipped,completed,cancelled'
        ]);

        $status = $request->status;

        switch ($status) {
            case 'confirmed':
                $order->update(['status' => 'confirmed']);
                break;
            case 'shipped':
                $order->update(['status' => 'shipped']);
                break;
            case 'completed':
                $order->update(['status' => 'completed']);
                break;
            case 'cancelled':
                $order->update(['status' => 'cancelled']);
                break;
        }

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật trạng thái thành công!',
            'status' => $order->status,
            'status_text' => $order->status_text
        ]);
    }
} 