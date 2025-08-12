@extends('layouts.admin')

@section('title', 'Quản lý đơn hàng - Admin')

@section('content')
<style>
    /* Custom scrollbar for orders table */
    .orders-table-container {
        max-height: 600px;
        overflow-y: auto;
        overflow-x: hidden;
        border-radius: 8px;
    }

    .orders-table-container::-webkit-scrollbar {
        width: 8px;
    }

    .orders-table-container::-webkit-scrollbar-track {
        background: #f8fafc;
        border-radius: 10px;
    }

    .orders-table-container::-webkit-scrollbar-thumb {
        background: linear-gradient(135deg, #10b981, #059669);
        border-radius: 10px;
    }

    .orders-table-container::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(135deg, #059669, #10b981);
    }

    /* Firefox scrollbar for orders table */
    .orders-table-container {
        scrollbar-width: thin;
        scrollbar-color: #10b981 #f8fafc;
    }

    /* Keep table header sticky */
    .orders-table-container .table thead th {
        position: sticky;
        top: 0;
        background: #f8fafc;
        z-index: 10;
        border-bottom: 2px solid #e2e8f0;
    }
</style>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-shopping-cart me-2"></i>
            Quản lý đơn hàng
        </h1>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Tổng đơn hàng
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Chờ xác nhận
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['pending'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Đã xác nhận
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['confirmed'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Đã gửi hàng
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['shipped'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shipping-fast fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Hoàn thành
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['completed'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-double fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Đã hủy
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['cancelled'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-times-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Danh sách đơn hàng</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive orders-table-container">
                <table class="table table-bordered" id="ordersTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Mã đơn hàng</th>
                            <th>Khách hàng</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                            <th>Thanh toán</th>
                            <th>Ngày đặt</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                        <tr>
                            <td>
                                <strong>{{ $order->order_number }}</strong>
                            </td>
                            <td>
                                <div>
                                    <strong>{{ $order->recipient_name }}</strong><br>
                                    <small class="text-muted">{{ $order->recipient_phone }}</small>
                                </div>
                            </td>
                            <td>
                                <strong class="text-success">{{ number_format($order->total_amount) }} VNĐ</strong>
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-sm dropdown-toggle {{ $order->status_badge_class }}" 
                                            type="button" 
                                            data-bs-toggle="dropdown" 
                                            aria-expanded="false">
                                        {{ $order->status_text }}
                                    </button>

                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item status-change" 
                                               href="#" 
                                               data-order-id="{{ $order->id }}" 
                                               data-status="pending">
                                            <span class="badge bg-warning text-dark me-2">Chờ xác nhận</span>
                                        </a></li>
                                        <li><a class="dropdown-item status-change" 
                                               href="#" 
                                               data-order-id="{{ $order->id }}" 
                                               data-status="confirmed">
                                            <span class="badge bg-info text-white me-2">Đã xác nhận</span>
                                        </a></li>
                                        <li><a class="dropdown-item status-change" 
                                               href="#" 
                                               data-order-id="{{ $order->id }}" 
                                               data-status="shipped">
                                            <span class="badge bg-primary text-white me-2">Đã gửi hàng</span>
                                        </a></li>
                                        <li><a class="dropdown-item status-change" 
                                               href="#" 
                                               data-order-id="{{ $order->id }}" 
                                               data-status="delivered">
                                            <span class="badge bg-success text-white me-2">Đã giao hàng</span>
                                        </a></li>
                                        <li><a class="dropdown-item status-change" 
                                               href="#" 
                                               data-order-id="{{ $order->id }}" 
                                               data-status="completed">
                                            <span class="badge bg-success text-white me-2">Hoàn thành</span>
                                        </a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item status-change text-danger" 
                                               href="#" 
                                               data-order-id="{{ $order->id }}" 
                                               data-status="cancelled">
                                            <span class="badge bg-danger text-white me-2">Đã hủy</span>
                                        </a></li>
                                    </ul>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <small class="text-muted">{{ $order->payment_method_text }}</small><br>
                                    <span class="badge {{ $order->payment_status === 'paid' ? 'bg-success text-white' : 'bg-warning text-dark' }}">
                                        {{ $order->payment_status_text }}
                                    </span>
                                </div>
                            </td>
                            <td>
                                {{ $order->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td>
                                <a href="{{ route('admin.orders.show', $order) }}" 
                                   class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> Xem
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-center">
                {{ $orders->links() }}
            </div>
        </div>
    </div>
</div>

<style>
.border-left-primary {
    border-left: 0.25rem solid #4e73df !important;
}
.border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
}
.border-left-info {
    border-left: 0.25rem solid #36b9cc !important;
}
.border-left-warning {
    border-left: 0.25rem solid #f6c23e !important;
}
.border-left-danger {
    border-left: 0.25rem solid #e74a3b !important;
}
.text-xs {
    font-size: 0.7rem;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Xử lý thay đổi trạng thái đơn hàng
    document.querySelectorAll('.status-change').forEach(function(element) {
        element.addEventListener('click', function(e) {
            e.preventDefault();
            
            const orderId = this.getAttribute('data-order-id');
            const newStatus = this.getAttribute('data-status');
            const statusText = this.textContent.trim();
            
            if (confirm('Bạn có chắc muốn thay đổi trạng thái đơn hàng thành: ' + statusText + '?')) {
                // Hiển thị loading
                const button = this.closest('.dropdown').querySelector('.dropdown-toggle');
                const originalText = button.textContent;
                button.textContent = 'Đang cập nhật...';
                button.disabled = true;
                
                // Gửi request cập nhật
                fetch(`/admin/orders/${orderId}/status`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        status: newStatus
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Cập nhật UI
                        button.textContent = data.status_text;
                        button.className = `btn btn-sm dropdown-toggle ${data.status_badge_class}`;
                        
                        // Hiển thị thông báo thành công
                        showAlert('Cập nhật trạng thái thành công!', 'success');
                        
                        // Reload trang sau 1 giây để cập nhật thống kê
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    } else {
                        showAlert('Có lỗi xảy ra: ' + data.error, 'danger');
                        button.textContent = originalText;
                        button.disabled = false;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('Có lỗi xảy ra khi cập nhật trạng thái!', 'danger');
                    button.textContent = originalText;
                    button.disabled = false;
                });
            }
        });
    });
    
    // Hàm hiển thị thông báo
    function showAlert(message, type) {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(alertDiv);
        
        // Tự động ẩn sau 3 giây
        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.remove();
            }
        }, 3000);
    }
});
</script>
@endsection 