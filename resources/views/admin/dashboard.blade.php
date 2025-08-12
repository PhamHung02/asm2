@extends('layouts.admin')

@section('title', 'Dashboard Quản Lý Bán Hàng')

@section('content')
<style>
    /* Custom scrollbar for dashboard content areas */
    .dashboard-scrollable {
        max-height: 300px;
        overflow-y: auto;
        overflow-x: hidden;
        padding-right: 5px;
    }

    .dashboard-scrollable::-webkit-scrollbar {
        width: 6px;
    }

    .dashboard-scrollable::-webkit-scrollbar-track {
        background: #f8fafc;
        border-radius: 10px;
    }

    .dashboard-scrollable::-webkit-scrollbar-thumb {
        background: linear-gradient(135deg, #3b82f6, #1e40af);
        border-radius: 10px;
    }

    .dashboard-scrollable::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(135deg, #1e40af, #3b82f6);
    }

    /* Firefox scrollbar for dashboard content */
    .dashboard-scrollable {
        scrollbar-width: thin;
        scrollbar-color: #3b82f6 #f8fafc;
    }

    /* Specific styling for different sections */
    .best-selling-section {
        max-height: 250px;
        overflow-y: auto;
        overflow-x: hidden;
    }

    .low-stock-section {
        max-height: 200px;
        overflow-y: auto;
        overflow-x: hidden;
    }

    .best-selling-section::-webkit-scrollbar,
    .low-stock-section::-webkit-scrollbar {
        width: 5px;
    }

    .best-selling-section::-webkit-scrollbar-track,
    .low-stock-section::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 8px;
    }

    .best-selling-section::-webkit-scrollbar-thumb,
    .low-stock-section::-webkit-scrollbar-thumb {
        background: linear-gradient(135deg, #10b981, #059669);
        border-radius: 8px;
    }

    .best-selling-section::-webkit-scrollbar-thumb:hover,
    .low-stock-section::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(135deg, #059669, #10b981);
    }

    .best-selling-section,
    .low-stock-section {
        scrollbar-width: thin;
        scrollbar-color: #10b981 #f1f5f9;
    }
</style>

<div class="mb-2">
    <div class="p-3 rounded-3" style="background: linear-gradient(90deg, #6366f1 0%, #60a5fa 100%); color: #fff;">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fw-bold mb-0"><i class="fas fa-chart-line me-2"></i>Dashboard Quản Lý Bán Hàng</h4>
                <div class="fs-6">Tổng quan hoạt động kinh doanh BookStore</div>
            </div>
            <div>
                <i class="fas fa-calendar-alt me-2"></i>
                {{ now()->format('d/m/Y - H:i') }}
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-3 col-md-6">
        <div class="stats-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="fs-4 fw-bold text-primary mb-1">{{ number_format($stats['total_revenue']) }}đ</div>
                    <div class="text-muted fw-semibold">Tổng Doanh Thu</div>
                    <div class="text-success small mt-2">
                        <i class="fas fa-arrow-up me-1"></i> 
                        {{ number_format($revenueGrowth, 1) }}% so với tháng trước
                    </div>
                </div>
                <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                    <i class="fas fa-dollar-sign fa-2x text-primary"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stats-card info">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="fs-4 fw-bold text-info mb-1">{{ $stats['total_books'] }}</div>
                    <div class="text-muted fw-semibold">Sách Trong Kho</div>
                    <div class="text-info small mt-2">
                        <i class="fas fa-book me-1"></i> 
                        {{ $stats['total_books'] > 0 ? '+8.2%' : '0%' }} tăng trưởng
                    </div>
                </div>
                <div class="bg-info bg-opacity-10 p-3 rounded-circle">
                    <i class="fas fa-books fa-2x text-info"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stats-card success">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="fs-4 fw-bold text-success mb-1">{{ $stats['total_customers'] }}</div>
                    <div class="text-muted fw-semibold">Khách Hàng</div>
                    <div class="text-success small mt-2">
                        <i class="fas fa-users me-1"></i> 
                        {{ $stats['total_customers'] > 0 ? '+15.3%' : '0%' }} tăng trưởng
                    </div>
                </div>
                <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                    <i class="fas fa-user-group fa-2x text-success"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stats-card warning">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="fs-4 fw-bold text-warning mb-1">{{ $stats['low_stock_books'] }}</div>
                    <div class="text-muted fw-semibold">Sách Sắp Hết</div>
                    <div class="text-warning small mt-2">
                        <i class="fas fa-exclamation-triangle me-1"></i> 
                        {{ $stats['low_stock_books'] > 0 ? 'Cần bổ sung' : 'Đủ hàng' }}
                    </div>
                </div>
                <div class="bg-warning bg-opacity-10 p-3 rounded-circle">
                    <i class="fas fa-exclamation-triangle fa-2x text-warning"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-2">
    <div class="col-md-6">
        <!-- System Overview -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold">
                <i class="fas fa-chart-pie me-2"></i>Tổng Quan Hệ Thống
            </div>
            <div class="card-body">
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <div class="text-center p-2 bg-primary bg-opacity-10 rounded-3">
                            <div class="fs-4 fw-bold text-primary">{{ $stats['total_orders'] ?? 0 }}</div>
                            <div class="small text-muted">Tổng đơn hàng</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center p-2 bg-success bg-opacity-10 rounded-3">
                            <div class="fs-4 fw-bold text-success">{{ $stats['completed_orders'] }}</div>
                            <div class="small text-muted">Đã hoàn thành</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center p-2 bg-warning bg-opacity-10 rounded-3">
                            <div class="fs-4 fw-bold text-warning">{{ $stats['pending_orders'] }}</div>
                            <div class="small text-muted">Chờ xử lý</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center p-2 bg-info bg-opacity-10 rounded-3">
                            <div class="fs-4 fw-bold text-info">{{ $stats['total_customers'] }}</div>
                            <div class="small text-muted">Khách hàng</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center p-2 bg-warning bg-opacity-10 rounded-3">
                            <div class="fs-4 fw-bold text-warning">{{ $stats['pending_comments'] ?? 0 }}</div>
                            <div class="small text-muted">Bình luận chờ duyệt</div>
                        </div>
                    </div>
                </div>
                
                <div>
                    <h6 class="fw-bold mb-2 text-dark">
                        <i class="fas fa-list-check me-2"></i>Trạng thái đơn hàng:
                    </h6>
                    <div class="d-flex justify-content-between align-items-center mb-2 p-2 bg-light rounded">
                        <span class="fw-semibold">Chờ xác nhận</span>
                        <span class="badge bg-warning">{{ $stats['pending_orders'] }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2 p-2 bg-light rounded">
                        <span class="fw-semibold">Đã xác nhận</span>
                        <span class="badge bg-info">{{ $stats['confirmed'] ?? 0 }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2 p-2 bg-light rounded">
                        <span class="fw-semibold">Đã gửi hàng</span>
                        <span class="badge bg-primary">{{ $stats['shipped'] ?? 0 }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2 p-2 bg-light rounded">
                        <span class="fw-semibold">Hoàn thành</span>
                        <span class="badge bg-success">{{ $stats['completed_orders'] }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center p-2 bg-light rounded">
                        <span class="fw-semibold">Đã hủy</span>
                        <span class="badge bg-danger">{{ $stats['cancelled'] ?? 0 }}</span>
                    </div>
                </div>
                
                <div class="mt-3">
                    <h6 class="fw-bold mb-2 text-dark">
                        <i class="fas fa-comments me-2"></i>Thống kê bình luận:
                    </h6>
                    <div class="d-flex justify-content-between align-items-center mb-2 p-2 bg-light rounded">
                        <span class="fw-semibold">Tổng bình luận</span>
                        <span class="badge bg-primary">{{ $stats['total_comments'] ?? 0 }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center p-2 bg-light rounded">
                        <span class="fw-semibold">Chờ duyệt</span>
                        <span class="badge bg-warning">{{ $stats['pending_comments'] ?? 0 }}</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Links -->
        <div class="card shadow-sm border-0 mt-2">
            <div class="card-header bg-white fw-bold">
                <i class="fas fa-rocket me-2"></i>Truy Cập Nhanh
            </div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-md-6">
                        <a href="{{ route('admin.orders.recent') }}" class="btn btn-primary w-100 h-100 d-flex flex-column align-items-center justify-content-center py-3">
                            <i class="fas fa-clock fa-2x mb-2"></i>
                            <span class="fw-semibold">Đơn hàng gần đây</span>
                            <small class="text-white-50">Quản lý đơn hàng mới nhất</small>
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="{{ route('admin.analytics.charts') }}" class="btn btn-success w-100 h-100 d-flex flex-column align-items-center justify-content-center py-3">
                            <i class="fas fa-chart-bar fa-2x mb-2"></i>
                            <span class="fw-semibold">Biểu đồ thống kê</span>
                            <small class="text-white-50">Phân tích dữ liệu kinh doanh</small>
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="{{ route('admin.books.index') }}" class="btn btn-info w-100 h-100 d-flex flex-column align-items-center justify-content-center py-3">
                            <i class="fas fa-books fa-2x mb-2"></i>
                            <span class="fw-semibold">Quản lý sách</span>
                            <small class="text-white-50">Thêm, sửa, xóa sách</small>
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-warning w-100 h-100 d-flex flex-column align-items-center justify-content-center py-3">
                            <i class="fas fa-shopping-cart fa-2x mb-2"></i>
                            <span class="fw-semibold">Tất cả đơn hàng</span>
                            <small class="text-white-50">Xem toàn bộ đơn hàng</small>
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="{{ route('admin.comments.index') }}" class="btn btn-info w-100 h-100 d-flex flex-column align-items-center justify-content-center py-3">
                            <i class="fas fa-comments fa-2x mb-2"></i>
                            <span class="fw-semibold">Quản lý bình luận</span>
                            <small class="text-white-50">Duyệt và quản lý bình luận</small>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <!-- Top Selling Books -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold">
                <i class="fas fa-fire me-2"></i>Sách Bán Chạy
            </div>
            <div class="card-body best-selling-section">
                @if($bestSellingBooks->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($bestSellingBooks as $book)
                        <div class="list-group-item border-0 px-0 mb-2 bg-light rounded-3">
                            <div class="d-flex align-items-center">
                                <img src="{{ $book->book_image }}" 
                                     alt="{{ $book->book_title }}" 
                                     class="me-2" 
                                     style="width: 40px; height: 55px; object-fit: cover; border-radius: 6px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);"
                                     onerror="this.src='https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&w=400&q=80'">
                                <div class="flex-grow-1">
                                    <h6 class="mb-0 text-truncate fw-semibold">{{ $book->book_title }}</h6>
                                    <small class="text-muted">{{ $book->book_author }}</small>
                                    <div class="mt-1 d-flex align-items-center gap-2">
                                        <span class="badge bg-primary">{{ $book->total_sold }} cuốn</span>
                                        <span class="text-success fw-bold">{{ number_format($book->total_revenue) }}đ</span>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <div class="text-warning">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center text-muted py-3">
                        <i class="fas fa-book fa-2x mb-2 text-muted"></i>
                        <h6 class="fw-semibold">Chưa có dữ liệu sách bán chạy</h6>
                        <p class="small">Dữ liệu sẽ xuất hiện khi có đơn hàng</p>
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Low Stock Alert -->
        <div class="card shadow-sm border-0 mt-2">
            <div class="card-header bg-white fw-bold">
                <i class="fas fa-exclamation-triangle me-2"></i>Cảnh Báo Tồn Kho
            </div>
            <div class="card-body low-stock-section">
                @if(isset($lowStockBooks) && $lowStockBooks->count() > 0)
                    @foreach($lowStockBooks as $book)
                    <div class="stock-item d-flex justify-content-between align-items-center py-2 px-3 bg-danger bg-opacity-10 rounded-3 mb-2">
                        <div class="stock-info">
                            <h6 class="mb-0 fw-semibold">{{ $book->title }}</h6>
                            <span class="stock-count text-danger fw-bold">
                                <i class="fas fa-exclamation-circle me-1"></i>
                                Còn {{ $book->quantity }} cuốn
                            </span>
                        </div>
                        <a href="{{ route('admin.books.edit', $book->id) }}" class="btn btn-sm btn-danger">
                            <i class="fas fa-edit me-1"></i>
                            Cập nhật
                        </a>
                    </div>
                    @endforeach
                @else
                    <div class="text-center text-muted py-3">
                        <i class="fas fa-check-circle fa-2x mb-2 text-success"></i>
                        <h6 class="fw-semibold text-success">Tất cả sách đều đủ tồn kho</h6>
                        <p class="small">Không có sách nào cần bổ sung</p>
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Pending Comments Alert -->
        @if(isset($stats['pending_comments']) && $stats['pending_comments'] > 0)
        <div class="card shadow-sm border-0 mt-2">
            <div class="card-header bg-white fw-bold">
                <i class="fas fa-comments me-2"></i>Cảnh Báo Bình Luận
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center py-2 px-3 bg-warning bg-opacity-10 rounded-3">
                    <div class="stock-info">
                        <h6 class="mb-0 fw-semibold">Bình luận chờ duyệt</h6>
                        <span class="stock-count text-warning fw-bold">
                            <i class="fas fa-exclamation-circle me-1"></i>
                            Có {{ $stats['pending_comments'] }} bình luận cần duyệt
                        </span>
                    </div>
                    <a href="{{ route('admin.comments.index') }}" class="btn btn-sm btn-warning">
                        <i class="fas fa-eye me-1"></i>
                        Xem ngay
                    </a>
                </div>
            </div>
        </div>
        @endif
        
        <!-- Quick Actions -->
        <div class="card shadow-sm border-0 mt-2">
            <div class="card-header bg-white fw-bold">
                <i class="fas fa-tasks me-2"></i>Thao Tác Nhanh
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.books.index') }}" class="btn btn-primary">
                        <i class="fas fa-books me-2"></i>Quản lý Sách
                    </a>

                    <a href="{{ route('admin.team') }}" class="btn btn-success">
                        <i class="fas fa-users me-2"></i>Quản lý Team
                    </a>

                    <a href="{{ route('admin.books.create') }}" class="btn btn-info">
                        <i class="fas fa-plus me-2"></i>Thêm sách mới
                    </a>

                    <a href="{{ route('books.index') }}" class="btn btn-warning">
                        <i class="fas fa-eye me-2"></i>Xem trang người dùng
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>




@endsection
