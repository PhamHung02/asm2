@extends('layouts.admin')

@section('title', 'Đơn Hàng Gần Đây')

@section('content')
<div class="mb-2">
    <div class="p-3 rounded-3" style="background: linear-gradient(90deg, #6366f1 0%, #60a5fa 100%); color: #fff;">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fw-bold mb-0"><i class="fas fa-shopping-bag me-2"></i>Đơn Hàng Gần Đây</h4>
                <div class="fs-6">Quản lý và theo dõi các đơn hàng mới nhất</div>
            </div>
            <div>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-left me-1"></i>Quay lại Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row g-2">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-list me-2"></i>Danh Sách Đơn Hàng Gần Đây
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-eye me-1"></i>Xem tất cả
                    </a>
                    <button class="btn btn-success btn-sm" onclick="refreshOrders()">
                        <i class="fas fa-sync-alt me-1"></i>Làm mới
                    </button>
                </div>
            </div>
            <div class="card-body">
                @php
                    $recentOrders = \App\Models\Order::with(['user', 'items'])
                        ->orderBy('created_at', 'desc')
                        ->limit(20)
                        ->get();
                @endphp
                
                @if($recentOrders->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Mã ĐH</th>
                                    <th>Khách hàng</th>
                                    <th>Sản phẩm</th>
                                    <th>Tổng tiền</th>
                                    <th>Trạng thái</th>
                                    <th>Ngày đặt</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentOrders as $order)
                                <tr>
                                    <td>
                                        <span class="order-id">#{{ $order->order_number }}</span>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ $order->recipient_name }}</strong>
                                            @if($order->user)
                                                <br><small class="text-muted">{{ $order->user->email }}</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @if($order->items->count() > 0)
                                            <div class="d-flex align-items-center">
                                                <img src="{{ $order->items->first()->book_image }}" 
                                                     alt="{{ $order->items->first()->book_title }}" 
                                                     class="me-2" 
                                                     style="width: 30px; height: 40px; object-fit: cover; border-radius: 4px;"
                                                     onerror="this.src='https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&w=400&q=80'">
                                                <div>
                                                    <div class="fw-semibold">{{ $order->items->first()->book_title }}</div>
                                                    @if($order->items->count() > 1)
                                                        <small class="text-muted">+{{ $order->items->count() - 1 }} sản phẩm khác</small>
                                                    @endif
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-muted">Không có sản phẩm</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="price fw-bold">{{ number_format($order->total_amount) }}đ</span>
                                    </td>
                                    <td>
                                        @php
                                            $statusColors = [
                                                'pending' => 'warning',
                                                'confirmed' => 'info',
                                                'shipped' => 'primary',
                                                'completed' => 'success',
                                                'cancelled' => 'danger'
                                            ];
                                            $statusColor = $statusColors[$order->status] ?? 'secondary';
                                        @endphp
                                        <span class="badge bg-{{ $statusColor }}">
                                            {{ $order->status_text }}
                                        </span>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="fw-semibold">{{ $order->created_at->format('d/m/Y') }}</div>
                                            <small class="text-muted">{{ $order->created_at->format('H:i') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.orders.show', $order->id) }}" 
                                               class="btn btn-outline-primary" 
                                               title="Xem chi tiết">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if($order->status === 'pending')
                                                <button class="btn btn-outline-success" 
                                                        onclick="updateOrderStatus({{ $order->id }}, 'confirmed')"
                                                        title="Xác nhận đơn hàng">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            @endif
                                            @if($order->status === 'confirmed')
                                                <button class="btn btn-outline-info" 
                                                        onclick="updateOrderStatus({{ $order->id }}, 'shipped')"
                                                        title="Đánh dấu đã gửi">
                                                    <i class="fas fa-shipping-fast"></i>
                                                </button>
                                            @endif
                                            @if($order->status === 'shipped')
                                                <button class="btn btn-outline-success" 
                                                        onclick="updateOrderStatus({{ $order->id }}, 'completed')"
                                                        title="Hoàn thành">
                                                    <i class="fas fa-flag-checkered"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Hiển thị {{ $recentOrders->count() }} đơn hàng gần nhất
                        </div>
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-primary">
                            <i class="fas fa-list me-1"></i>Xem tất cả đơn hàng
                        </a>
                    </div>
                @else
                    <div class="text-center text-muted py-5">
                        <i class="fas fa-shopping-bag fa-3x mb-3"></i>
                        <h5>Chưa có đơn hàng nào</h5>
                        <p>Khi có đơn hàng mới, chúng sẽ xuất hiện ở đây</p>
                        <a href="{{ route('books.index') }}" class="btn btn-primary">
                            <i class="fas fa-eye me-1"></i>Xem trang người dùng
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
.order-id {
    background: #e0e7ff;
    color: #3730a3;
    padding: 0.25rem 0.5rem;
    border-radius: 6px;
    font-weight: 600;
    font-size: 0.85rem;
}

.price {
    color: #059669;
}

.table th {
    font-weight: 600;
    color: #374151;
    border-bottom: 2px solid #e5e7eb;
}

.table td {
    vertical-align: middle;
}

.btn-group-sm .btn {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}

.card {
    border: none;
    border-radius: 0.5rem;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.card-header {
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
    padding: 0.75rem 1rem;
}

@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.875rem;
    }
    
    .btn-group-sm .btn {
        padding: 0.2rem 0.4rem;
        font-size: 0.8rem;
    }
    
    .order-id {
        font-size: 0.75rem;
        padding: 0.2rem 0.4rem;
    }
}
</style>

<script>
function refreshOrders() {
    location.reload();
}

function updateOrderStatus(orderId, status) {
    if (confirm('Bạn có chắc chắn muốn cập nhật trạng thái đơn hàng này?')) {
        fetch(`/admin/orders/${orderId}/status`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ status: status })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Có lỗi xảy ra khi cập nhật trạng thái');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Có lỗi xảy ra khi cập nhật trạng thái');
        });
    }
}
</script>
@endsection 