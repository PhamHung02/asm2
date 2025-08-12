<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - BookStore')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
        }
        .admin-navbar {
            background: linear-gradient(135deg, #1e3a8a, #3730a3);
            padding: 1rem 0;
        }
        .admin-navbar .navbar-brand {
            color: white;
            font-weight: 700;
            font-size: 1.5rem;
            text-decoration: none;
        }
        .admin-navbar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            text-decoration: none;
        }
        .admin-navbar .nav-link:hover {
            color: white;
            background: rgba(255, 255, 255, 0.1);
        }
        .admin-sidebar {
            background: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            min-height: calc(100vh - 80px);
            padding: 2rem 0;
        }
        .admin-sidebar .nav-link {
            color: #2d3748;
            padding: 1rem 1.5rem;
            border-left: 3px solid transparent;
            text-decoration: none;
        }
        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            background: rgba(102, 126, 234, 0.1);
            border-left-color: #667eea;
            color: #667eea;
        }
        .admin-sidebar .nav-link i {
            width: 20px;
            margin-right: 0.75rem;
        }
        .admin-main {
            padding: 2rem;
            background: #f8fafc;
            min-height: calc(100vh - 80px);
        }
        .alert {
            border: none;
            border-radius: 15px;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
        }
        .alert-success {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }
        .alert-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
        }
    </style>
</head>
<body>
    <nav class="admin-navbar">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <a class="navbar-brand" href="{{ route('home') }}">
                    <i class="fas fa-book-open me-2"></i>
                    Sách Hay 24H Admin
                </a>
                <div class="d-flex align-items-center">
                    <a href="{{ route('home') }}" class="nav-link">
                        <i class="fas fa-home me-1"></i>
                        Về trang chủ
                    </a>
                    <a href="{{ route('books.index') }}" class="nav-link">
                        <i class="fas fa-books me-1"></i>
                        Xem sách
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3 col-lg-2">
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
                        <a class="nav-link" href="{{ route('admin.books.create') }}">
                            <i class="fas fa-plus"></i>
                            Thêm sách mới
                        </a>
                        <a class="nav-link" href="#">
                            <i class="fas fa-tags"></i>
                            Quản lý Danh mục
                        </a>
                        <a class="nav-link" href="#">
                            <i class="fas fa-chart-bar"></i>
                            Thống kê
                        </a>
                        <a class="nav-link" href="#">
                            <i class="fas fa-cog"></i>
                            Cài đặt
                        </a>
                    </nav>
                </div>
            </div>

            <div class="col-md-9 col-lg-10">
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
    </script>

    @yield('scripts')
</body>
</html>