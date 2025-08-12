<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel - BookStore')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    
    <style>
        :root {
            --primary-color: #3b82f6;
            --secondary-color: #1e40af;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --info-color: #06b6d4;
            --dark-color: #1f2937;
            --light-color: #f8fafc;
            --white-color: #ffffff;
            --border-color: #e5e7eb;
            --shadow-light: 0 2px 4px rgba(0,0,0,0.1);
            --shadow-medium: 0 4px 6px rgba(0,0,0,0.1);
            --shadow-heavy: 0 10px 15px rgba(0,0,0,0.1);
            --transition: all 0.3s ease;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--light-color);
            color: var(--dark-color);
            line-height: 1.6;
        }

        /* Modern Navbar */
        .admin-navbar {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            padding: 1rem 0;
            box-shadow: var(--shadow-medium);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .admin-navbar .navbar-brand {
            color: var(--white-color);
            font-weight: 700;
            font-size: 1.5rem;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .admin-navbar .nav-link {
            color: rgba(255, 255, 255, 0.9);
            font-weight: 500;
            padding: 0.75rem 1.25rem;
            border-radius: 12px;
            text-decoration: none;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .admin-navbar .nav-link:hover {
            color: var(--white-color);
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-1px);
        }

        /* Modern Sidebar */
        .admin-sidebar {
            background: var(--white-color);
            box-shadow: var(--shadow-medium);
            min-height: calc(100vh - 80px);
            padding: 1rem 0;
            border-radius: 0 20px 20px 0;
            position: sticky;
            top: 80px;
            max-height: calc(100vh - 80px);
            overflow-y: auto;
            overflow-x: hidden;
        }

        /* Custom scrollbar for sidebar */
        .admin-sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .admin-sidebar::-webkit-scrollbar-track {
            background: var(--light-color);
            border-radius: 10px;
        }

        .admin-sidebar::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 10px;
        }

        .admin-sidebar::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
        }

        /* Firefox scrollbar for sidebar */
        .admin-sidebar {
            scrollbar-width: thin;
            scrollbar-color: var(--primary-color) var(--light-color);
        }

        .admin-sidebar .nav-link {
            color: var(--dark-color);
            padding: 1rem 1.5rem;
            border-left: 4px solid transparent;
            text-decoration: none;
            transition: var(--transition);
            margin: 0.25rem 1rem;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 500;
        }

        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(30, 64, 175, 0.1));
            border-left-color: var(--primary-color);
            color: var(--primary-color);
            transform: translateX(5px);
        }

        .admin-sidebar .nav-link i {
            width: 20px;
            font-size: 1.1rem;
        }

        /* Main Content Area */
        .admin-main {
            padding: 1.5rem;
            background: var(--light-color);
            min-height: calc(100vh - 80px);
            max-height: calc(100vh - 80px);
            overflow-y: auto;
            overflow-x: hidden;
        }

        /* Custom scrollbar for main content */
        .admin-main::-webkit-scrollbar {
            width: 8px;
        }

        .admin-main::-webkit-scrollbar-track {
            background: var(--light-color);
            border-radius: 10px;
        }

        .admin-main::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
            border-radius: 10px;
        }

        .admin-main::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        }

        /* Firefox scrollbar for main content */
        .admin-main {
            scrollbar-width: thin;
            scrollbar-color: var(--secondary-color) var(--light-color);
        }

        /* Modern Cards */
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: var(--shadow-light);
            transition: var(--transition);
            overflow: hidden;
        }

        .card:hover {
            box-shadow: var(--shadow-medium);
            transform: translateY(-2px);
        }

        .card-header {
            background: var(--white-color);
            border-bottom: 1px solid var(--border-color);
            padding: 1.25rem 1.5rem;
            font-weight: 600;
            color: var(--dark-color);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .card-body {
            padding: 1.5rem;
        }

        /* Modern Alerts */
        .alert {
            border: none;
            border-radius: 16px;
            padding: 1.25rem 1.5rem;
            margin-bottom: 1.5rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .alert-success {
            background: linear-gradient(135deg, var(--success-color), #059669);
            color: var(--white-color);
        }

        .alert-danger {
            background: linear-gradient(135deg, var(--danger-color), #dc2626);
            color: var(--white-color);
        }

        .alert-warning {
            background: linear-gradient(135deg, var(--warning-color), #d97706);
            color: var(--white-color);
        }

        .alert-info {
            background: linear-gradient(135deg, var(--info-color), #0891b2);
            color: var(--white-color);
        }

        /* Modern Buttons */
        .btn {
            border-radius: 12px;
            font-weight: 500;
            padding: 0.75rem 1.5rem;
            transition: var(--transition);
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: var(--shadow-medium);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        }

        .btn-success {
            background: linear-gradient(135deg, var(--success-color), #059669);
        }

        .btn-warning {
            background: linear-gradient(135deg, var(--warning-color), #d97706);
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--danger-color), #dc2626);
        }

        /* Stats Cards */
        .stats-card {
            background: var(--white-color);
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: var(--shadow-light);
            transition: var(--transition);
            border-left: 4px solid var(--primary-color);
        }

        .stats-card:hover {
            box-shadow: var(--shadow-medium);
            transform: translateY(-3px);
        }

        .stats-card.success {
            border-left-color: var(--success-color);
        }

        .stats-card.warning {
            border-left-color: var(--warning-color);
        }

        .stats-card.info {
            border-left-color: var(--info-color);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .admin-sidebar {
                position: static;
                border-radius: 0;
                margin-bottom: 1rem;
            }
            
            .admin-main {
                padding: 1rem;
            }
            
            .card-header {
                padding: 1rem;
            }
            
            .card-body {
                padding: 1rem;
            }
        }

        /* Loading Animation */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <nav class="admin-navbar">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-book-open me-2"></i>
                     Sách Hay 24H Admin
                </a>
                <div class="d-flex align-items-center">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link">
                        <i class="fas fa-home me-1"></i>
                        Về trang chủ
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2">
                <div class="admin-sidebar">
                    <nav class="nav flex-column">
                        <a class="nav-link" href="{{ route('admin.dashboard') }}">
                            <i class="fas fa-tachometer-alt"></i>
                            Dashboard
                        </a>
                        <a class="nav-link" href="{{ route('admin.books.index') }}">
                            <i class="fas fa-books"></i>
                            Quản lý Sách
                        </a>
                        <a class="nav-link" href="{{ route('admin.team') }}">
                            <i class="fas fa-users"></i>
                            Quản lý Team
                        </a>
                        <a class="nav-link" href="{{ route('admin.categories.index') }}">
                            <i class="fas fa-tags"></i>
                            Quản lý Danh mục
                        </a>
                        <a class="nav-link" href="{{ route('admin.orders.index') }}">
                            <i class="fas fa-shopping-cart"></i>
                            Quản lý Đơn hàng
                        </a>
                        {{-- <a class="nav-link" href="{{ route('admin.orders.recent') }}">
                            <i class="fas fa-clock"></i>
                            Đơn hàng gần đây
                        </a> --}}

                        <a class="nav-link" href="{{ route('admin.analytics.charts') }}">
                            <i class="fas fa-chart-bar"></i>
                            Biểu đồ thống kê
                        </a>
                        <a class="nav-link" href="{{ route('admin.stock.index') }}">
                            <i class="fas fa-warehouse"></i>
                            Quản lý kho
                        </a>
                        <a class="nav-link" href="{{ route('admin.stock.invoices') }}">
                            <i class="fas fa-file-invoice"></i>
                            Phiếu nhập kho
                        </a>
                        <a class="nav-link" href="{{ route('admin.stock.movements') }}">
                            <i class="fas fa-exchange-alt"></i>
                            Lịch sử kho
                        </a>
                        <a class="nav-link" href="{{ route('admin.comments.index') }}">
                            <i class="fas fa-comments"></i>
                            Quản lý bình luận
                        </a>
                        {{-- <a class="nav-link" href="#">
                            <i class="fas fa-cog"></i>
                            Cài đặt
                        </a> --}}
                    </nav>
                </div>
            </div>

            <div class="col-md-10">
                <div class="admin-main">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    if (alert.parentNode) {
                        alert.remove();
                    }
                }, 5000);
            });
        });

        // Toastr configuration
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "3000"
        };
    </script>

    @yield('scripts')
</body>
</html>
