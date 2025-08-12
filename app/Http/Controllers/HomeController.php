<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Category;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        // Lấy thống kê thực tế
        $stats = [
            'total_books' => Book::count(),
            'total_categories' => Category::count(),
            'total_users' => User::count(),
            'support_hours' => 24, // Hỗ trợ 24/7
        ];
        
        // Lấy sách nổi bật (theo lượt xem và mới nhất)
        $featuredBooks = Book::with('category')
            ->orderBy('view_count', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();
            
        // Lấy tất cả danh mục
        $categories = Category::withCount('books')->get();
        
        // Lấy sách theo danh mục (mỗi danh mục 4 sách, sắp xếp theo lượt xem)
        $booksByCategory = [];
        foreach ($categories as $category) {
            $booksByCategory[$category->id] = Book::where('category_id', $category->id)
                ->orderBy('view_count', 'desc')
                ->orderBy('created_at', 'desc')
                ->limit(4)
                ->get();
        }
        
        return view('home', compact('featuredBooks', 'categories', 'booksByCategory', 'stats'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function cart()
    {
        return view('cart.index');
    }

    public function adminDashboard()
    {
        // Import các model cần thiết
        $orderModel = \App\Models\Order::class;
        $bookModel = \App\Models\Book::class;
        $userModel = \App\Models\User::class;
        $commentModel = \App\Models\Comment::class;
        
        // Tính toán thống kê thực tế
        $stats = [
            'total_revenue' => $orderModel::where('status', '!=', 'cancelled')->sum('total_amount'),
            'total_books' => $bookModel::count(),
            'total_customers' => $userModel::where('role', '!=', 'admin')->count(),
            'low_stock_books' => $bookModel::where('quantity', '<=', 10)->count(),
            'total_orders' => $orderModel::count(),
            'pending_orders' => $orderModel::where('status', 'pending')->count(),
            'confirmed' => $orderModel::where('status', 'confirmed')->count(),
            'shipped' => $orderModel::where('status', 'shipped')->count(),
            'delivered' => $orderModel::where('status', 'delivered')->count(),
            'completed_orders' => $orderModel::where('status', 'completed')->count(),
            'cancelled' => $orderModel::where('status', 'cancelled')->count(),
            'pending_comments' => $commentModel::pending()->count(),
            'total_comments' => $commentModel::count(),
        ];

        // Tính phần trăm tăng trưởng (so với tháng trước)
        $currentMonth = now()->month;
        $lastMonth = now()->subMonth()->month;
        
        $currentMonthRevenue = $orderModel::whereMonth('created_at', $currentMonth)
            ->where('status', '!=', 'cancelled')
            ->sum('total_amount');
        $lastMonthRevenue = $orderModel::whereMonth('created_at', $lastMonth)
            ->where('status', '!=', 'cancelled')
            ->sum('total_amount');
        
        $revenueGrowth = $lastMonthRevenue > 0 ? (($currentMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100 : 0;
        
        // Thống kê theo tuần trong tháng (6 tuần gần nhất)
        $monthlyStats = [];
        for ($i = 5; $i >= 0; $i--) {
            $week = now()->subWeeks($i);
            $weekStart = $week->startOfWeek();
            $weekEnd = $week->copy()->endOfWeek();
            
            // Tính tuần trong tháng
            $weekOfMonth = ceil($week->day / 7);
            $monthName = $week->format('M'); // Tháng viết tắt
            
            $revenue = $orderModel::whereBetween('created_at', [$weekStart, $weekEnd])
                ->where('status', '!=', 'cancelled')
                ->sum('total_amount');
            
            $monthlyStats[] = [
                'month' => 'Tuần ' . $weekOfMonth . ' ' . $monthName . ' (' . $weekStart->format('d/m') . '-' . $weekEnd->format('d/m') . ')',
                'revenue' => $revenue,
                'orders' => $orderModel::whereBetween('created_at', [$weekStart, $weekEnd])
                    ->count(),
            ];
        }

        // Sách bán chạy (top 5)
        $bestSellingBooks = \App\Models\OrderItem::selectRaw('
                book_title, 
                book_author, 
                book_image,
                SUM(quantity) as total_sold,
                SUM(total) as total_revenue
            ')
            ->groupBy('book_title', 'book_author', 'book_image')
            ->orderBy('total_sold', 'desc')
            ->limit(5)
            ->get();

        // Sách sắp hết hàng
        $lowStockBooks = $bookModel::where('quantity', '<=', 10)
            ->select('id', 'title', 'quantity')
            ->orderBy('quantity', 'asc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'revenueGrowth', 'monthlyStats', 'bestSellingBooks', 'lowStockBooks'));
    }

    public function team()
    {
        return view('admin.team');
    }

    public function storeTeam(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $path = $file->store('uploads/team', 'public');
            $validated['image'] = 'storage/' . $path;
        }

        // For demo purposes, we'll just return success
        // In a real app, you'd save to database
        return redirect()->route('admin.team')->with('success', 'Team member đã được thêm thành công!');
    }
}