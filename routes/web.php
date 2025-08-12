<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\StockController;
use App\Http\Controllers\Admin\CommentController as AdminCommentController;

// Auth routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');



// Admin auth routes
Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.post');

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/cart', [HomeController::class, 'cart'])->name('cart')->middleware('auth');

// Order routes
Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout')->middleware('auth');
Route::post('/orders/check-stock', [OrderController::class, 'checkStock'])->name('orders.checkStock')->middleware('auth');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store')->middleware('auth');
Route::get('/orders', [OrderController::class, 'userOrders'])->name('orders.index')->middleware('auth');
Route::get('/orders/{order}', [OrderController::class, 'userOrderShow'])->name('orders.show')->middleware('auth');
Route::get('/orders/{order}/success', [OrderController::class, 'success'])->name('orders.success')->middleware('auth');

// Comment routes
Route::post('/comments', [CommentController::class, 'store'])->name('comments.store')->middleware('auth');
Route::get('/books/{book}/comments', [CommentController::class, 'getBookComments'])->name('comments.book');
Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy')->middleware('auth');



Route::get('/profile', [AuthController::class, 'profile'])->name('profile')->middleware('auth');
Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update')->middleware('auth');



// Admin routes (protected by middleware)
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/', [HomeController::class, 'adminDashboard'])->name('dashboard');
    Route::get('/books', [BookController::class, 'adminIndex'])->name('books.index');
    Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
    Route::post('/books', [BookController::class, 'store'])->name('books.store');
    Route::get('/books/{book}/edit', [BookController::class, 'edit'])->name('books.edit');
    Route::put('/books/{book}', [BookController::class, 'update'])->name('books.update');
    Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');
    Route::get('/team', [HomeController::class, 'team'])->name('team');
    Route::post('/team', [HomeController::class, 'storeTeam'])->name('team.store');
    Route::resource('categories', CategoryController::class);
    
    // Admin order management
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::put('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    

    
    // Analytics and recent orders
    Route::get('/analytics/charts', [AnalyticsController::class, 'charts'])->name('analytics.charts');
    Route::get('/orders/recent', [AnalyticsController::class, 'recentOrders'])->name('orders.recent');
    Route::patch('/orders/{order}/status', [AnalyticsController::class, 'updateOrderStatus'])->name('orders.updateStatusAjax');
    
    // Stock management
    Route::get('/stock', [StockController::class, 'index'])->name('stock.index');
    Route::get('/stock/movements', [StockController::class, 'movements'])->name('stock.movements');
    Route::get('/stock/invoices', [StockController::class, 'invoices'])->name('stock.invoices');
    Route::get('/stock/invoices/create', [StockController::class, 'createInvoice'])->name('stock.invoices.create');
    Route::post('/stock/invoices', [StockController::class, 'storeInvoice'])->name('stock.invoices.store');
    Route::get('/stock/invoices/{invoice}', [StockController::class, 'showInvoice'])->name('stock.invoices.show');
    Route::post('/stock/adjust', [StockController::class, 'adjustStock'])->name('stock.adjust');
    
    // Comment management
    Route::resource('comments', AdminCommentController::class)->except(['create', 'edit', 'store', 'update']);
    Route::patch('/comments/{comment}/approve', [AdminCommentController::class, 'approve'])->name('comments.approve');
    Route::patch('/comments/{comment}/reject', [AdminCommentController::class, 'reject'])->name('comments.reject');
    Route::get('/comments/stats', [AdminCommentController::class, 'stats'])->name('comments.stats');
});

Route::resource('books', BookController::class);

// API routes for JavaScript
Route::get('/api/books', [BookController::class, 'apiIndex'])->name('api.books');
Route::get('/api/books/{book}', [BookController::class, 'apiShow'])->name('api.books.show');
Route::get('/api/categories/{category}/books', [BookController::class, 'apiBooksByCategory'])->name('api.categories.books');
Route::get('/api/categories', [CategoryController::class, 'apiIndex'])->name('api.categories');

// Route for cart to fetch book details
Route::post('/cart/book-details', [BookController::class, 'getBookDetails'])->name('cart.bookDetails')->middleware('auth');


