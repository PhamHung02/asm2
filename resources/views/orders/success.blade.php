@extends('layouts.app')

@section('title', 'Đặt hàng thành công - BookStore')

@section('content')
<div class="success-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Success Header -->
                <div class="success-header text-center mb-5">
                    <div class="success-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h1 class="success-title">Đặt hàng thành công!</h1>
                    <p class="success-subtitle">Cảm ơn bạn đã mua sắm tại BookStore</p>
                </div>

                <!-- Order Details Card -->
                <div class="card shadow-lg border-0 mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-receipt me-2"></i>
                            Thông tin đơn hàng
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="order-info">
                                    <h6 class="text-muted mb-3">Chi tiết đơn hàng</h6>
                                    <div class="info-item">
                                        <span class="label">Mã đơn hàng:</span>
                                        <span class="value fw-bold text-primary">{{ $order->order_number }}</span>
                                    </div>
                                    <div class="info-item">
                                        <span class="label">Ngày đặt:</span>
                                        <span class="value">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                                    </div>
                                    <div class="info-item">
                                        <span class="label">Trạng thái:</span>
                                        <span class="badge bg-warning">{{ $order->status_text }}</span>
                                    </div>
                                    <div class="info-item">
                                        <span class="label">Phương thức thanh toán:</span>
                                        <span class="value">{{ $order->payment_method_text }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="shipping-info">
                                    <h6 class="text-muted mb-3">Thông tin giao hàng</h6>
                                    <div class="info-item">
                                        <span class="label">Người nhận:</span>
                                        <span class="value">{{ $order->recipient_name }}</span>
                                    </div>
                                    <div class="info-item">
                                        <span class="label">Số điện thoại:</span>
                                        <span class="value">{{ $order->recipient_phone }}</span>
                                    </div>
                                    <div class="info-item">
                                        <span class="label">Địa chỉ:</span>
                                        <span class="value">{{ $order->shipping_address }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="card shadow-lg border-0 mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">
                            <i class="fas fa-shopping-bag me-2"></i>
                            Sản phẩm đã đặt
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Sản phẩm</th>
                                        <th class="text-center">Số lượng</th>
                                        <th class="text-end">Đơn giá</th>
                                        <th class="text-end">Thành tiền</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="{{ $item->book_image }}" alt="{{ $item->book_title }}" 
                                                     class="book-thumbnail me-3" style="width: 50px; height: 70px; object-fit: cover;">
                                                <div>
                                                    <h6 class="mb-1">{{ $item->book_title }}</h6>
                                                    <small class="text-muted">{{ $item->book_author }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">{{ $item->quantity }}</td>
                                        <td class="text-end">{{ number_format($item->price) }} ₫</td>
                                        <td class="text-end fw-bold">{{ number_format($item->total) }} ₫</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-light">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="order-summary">
                                    <div class="summary-item">
                                        <span>Tạm tính:</span>
                                        <span>{{ number_format($order->subtotal) }} ₫</span>
                                    </div>
                                    <div class="summary-item">
                                        <span>Phí vận chuyển:</span>
                                        <span>{{ $order->shipping_fee > 0 ? number_format($order->shipping_fee) . ' ₫' : 'Miễn phí' }}</span>
                                    </div>
                                    <div class="summary-item total">
                                        <span>Tổng cộng:</span>
                                        <span class="fw-bold text-primary">{{ number_format($order->total_amount) }} ₫</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Tracking -->
                <div class="card shadow-lg border-0 mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-truck me-2"></i>
                            Theo dõi đơn hàng
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="tracking-timeline">
                            <div class="timeline-item active">
                                <div class="timeline-icon">
                                    <i class="fas fa-check"></i>
                                </div>
                                <div class="timeline-content">
                                    <h6>Đơn hàng đã được đặt</h6>
                                    <p class="text-muted mb-0">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                                </div>
                            </div>
                            <div class="timeline-item {{ $order->status !== 'pending' ? 'active' : '' }}">
                                <div class="timeline-icon">
                                    <i class="fas fa-check"></i>
                                </div>
                                <div class="timeline-content">
                                    <h6>Đơn hàng đã được xác nhận</h6>
                                    <p class="text-muted mb-0">
                                        @if($order->confirmed_at)
                                            {{ $order->confirmed_at->format('d/m/Y H:i') }}
                                        @else
                                            Đang chờ xác nhận
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <div class="timeline-item {{ in_array($order->status, ['shipped', 'delivered', 'completed']) ? 'active' : '' }}">
                                <div class="timeline-icon">
                                    <i class="fas fa-shipping-fast"></i>
                                </div>
                                <div class="timeline-content">
                                    <h6>Đơn hàng đang được giao</h6>
                                    <p class="text-muted mb-0">
                                        @if($order->shipped_at)
                                            {{ $order->shipped_at->format('d/m/Y H:i') }}
                                        @else
                                            Chưa giao hàng
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <div class="timeline-item {{ in_array($order->status, ['delivered', 'completed']) ? 'active' : '' }}">
                                <div class="timeline-icon">
                                    <i class="fas fa-home"></i>
                                </div>
                                <div class="timeline-content">
                                    <h6>Đã giao hàng thành công</h6>
                                    <p class="text-muted mb-0">
                                        @if($order->delivered_at)
                                            {{ $order->delivered_at->format('d/m/Y H:i') }}
                                        @else
                                            Chưa giao hàng
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="text-center mb-5">
                    <a href="{{ route('orders.show', $order) }}" class="btn btn-primary btn-lg me-3">
                        <i class="fas fa-eye me-2"></i>
                        Xem chi tiết đơn hàng
                    </a>
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-primary btn-lg me-3">
                        <i class="fas fa-list me-2"></i>
                        Xem tất cả đơn hàng
                    </a>
                    <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-lg">
                        <i class="fas fa-home me-2"></i>
                        Về trang chủ
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.success-page {
    padding: 40px 0;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
}

.success-header {
    background: white;
    border-radius: 15px;
    padding: 40px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}

.success-icon {
    font-size: 80px;
    color: #28a745;
    margin-bottom: 20px;
}

.success-title {
    color: #28a745;
    font-weight: 700;
    margin-bottom: 10px;
}

.success-subtitle {
    color: #6c757d;
    font-size: 18px;
}

.info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 0;
    border-bottom: 1px solid #f8f9fa;
}

.info-item:last-child {
    border-bottom: none;
}

.info-item .label {
    font-weight: 600;
    color: #495057;
}

.info-item .value {
    color: #212529;
}

.order-summary {
    padding: 20px 0;
}

.summary-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 0;
}

.summary-item.total {
    border-top: 2px solid #dee2e6;
    padding-top: 15px;
    margin-top: 10px;
    font-size: 18px;
}

.tracking-timeline {
    position: relative;
    padding: 20px 0;
}

.timeline-item {
    display: flex;
    align-items: flex-start;
    margin-bottom: 30px;
    position: relative;
}

.timeline-item:not(:last-child)::after {
    content: '';
    position: absolute;
    left: 25px;
    top: 50px;
    width: 2px;
    height: 30px;
    background: #dee2e6;
}

.timeline-item.active:not(:last-child)::after {
    background: #28a745;
}

.timeline-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: #f8f9fa;
    border: 2px solid #dee2e6;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 20px;
    flex-shrink: 0;
}

.timeline-item.active .timeline-icon {
    background: #28a745;
    border-color: #28a745;
    color: white;
}

.timeline-content h6 {
    margin-bottom: 5px;
    font-weight: 600;
}

.book-thumbnail {
    border-radius: 5px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.card {
    border-radius: 15px;
    overflow: hidden;
}

.btn-lg {
    padding: 12px 30px;
    font-size: 16px;
    border-radius: 10px;
}

@media (max-width: 768px) {
    .success-header {
        padding: 30px 20px;
    }
    
    .success-icon {
        font-size: 60px;
    }
    
    .info-item {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .info-item .value {
        margin-top: 5px;
    }
}
</style>
@endsection 