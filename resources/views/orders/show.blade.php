@extends('layouts.app')

@section('title', 'Chi tiết đơn hàng - BookStore')

@section('content')
<section class="order-detail-section">
    <div class="container">
        <div class="order-detail-header">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="order-detail-title">
                    <i class="fas fa-shopping-bag me-2"></i>
                    Chi tiết đơn hàng
                </h1>
                <a href="{{ route('orders.index') }}" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left me-2"></i>
                    Quay lại
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <!-- Order Information -->
                <div class="card shadow mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-info-circle me-2"></i>
                            Thông tin đơn hàng #{{ $order->order_number }}
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="font-weight-bold">Thông tin giao hàng</h6>
                                <p><strong>Tên người nhận:</strong> {{ $order->recipient_name }}</p>
                                <p><strong>Số điện thoại:</strong> {{ $order->recipient_phone }}</p>
                                <p><strong>Địa chỉ:</strong> {{ $order->shipping_address }}</p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="font-weight-bold">Thông tin đơn hàng</h6>
                                <p><strong>Ngày đặt:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                                <p><strong>Trạng thái:</strong> 
                                    <span class="badge {{ $order->status_badge_class }}">
                                        {{ $order->status_text }}
                                    </span>
                                </p>
                                <p><strong>Phương thức thanh toán:</strong> 
                                    <span class="badge badge-info">{{ $order->payment_method_text }}</span>
                                </p>
                                <p><strong>Trạng thái thanh toán:</strong> 
                                    <span class="badge {{ $order->payment_status === 'paid' ? 'badge-success' : 'badge-warning' }}">
                                        {{ $order->payment_status_text }}
                                    </span>
                                </p>
                                <p><strong>Tổng tiền:</strong> 
                                    <span class="text-success font-weight-bold">
                                        {{ number_format($order->total_amount) }} VNĐ
                                    </span>
                                </p>
                            </div>
                        </div>

                        @if($order->notes)
                        <div class="mt-3">
                            <h6 class="font-weight-bold">Ghi chú</h6>
                            <p class="text-muted">{{ $order->notes }}</p>
                        </div>
                        @endif


                    </div>
                </div>

                <!-- Order Items -->
                <div class="card shadow mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-list me-2"></i>
                            Sản phẩm đã đặt
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Sản phẩm</th>
                                        <th>Giá</th>
                                        <th>Số lượng</th>
                                        <th>Tổng</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="{{ $item->book_image }}" 
                                                     alt="{{ $item->book_title }}" 
                                                     class="me-3" 
                                                     style="width: 50px; height: 70px; object-fit: cover;"
                                                     onerror="this.src='https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&w=400&q=80'">
                                                <div>
                                                    <strong>{{ $item->book_title }}</strong><br>
                                                    <small class="text-muted">{{ $item->book_author }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ number_format($item->price) }} VNĐ</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td class="text-success font-weight-bold">
                                            {{ number_format($item->total) }} VNĐ
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" class="text-end"><strong>Tạm tính:</strong></td>
                                        <td class="text-success font-weight-bold">
                                            {{ number_format($order->subtotal) }} VNĐ
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" class="text-end"><strong>Phí vận chuyển:</strong></td>
                                        <td class="text-success font-weight-bold">
                                            {{ number_format($order->shipping_fee) }} VNĐ
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" class="text-end"><strong>Tổng cộng:</strong></td>
                                        <td class="text-success font-weight-bold h5">
                                            {{ number_format($order->total_amount) }} VNĐ
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Order Status Timeline -->
                <div class="card shadow mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-clock me-2"></i>
                            Trạng thái đơn hàng
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="order-timeline">
                            <div class="timeline-item {{ $order->status === 'pending' || $order->status === 'confirmed' || $order->status === 'shipped' || $order->status === 'delivered' || $order->status === 'completed' ? 'completed' : '' }}">
                                <div class="timeline-icon">
                                    <i class="fas fa-shopping-cart"></i>
                                </div>
                                <div class="timeline-content">
                                    <h6>Đặt hàng</h6>
                                    <small>{{ $order->created_at->format('d/m/Y H:i') }}</small>
                                    <p class="text-muted">Đơn hàng đã được tạo</p>
                                </div>
                            </div>

                            <div class="timeline-item {{ $order->status === 'confirmed' || $order->status === 'shipped' || $order->status === 'delivered' || $order->status === 'completed' ? 'completed' : '' }}">
                                <div class="timeline-icon">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div class="timeline-content">
                                    <h6>Đã xác nhận</h6>
                                    @if($order->confirmed_at)
                                        <small>{{ $order->confirmed_at->format('d/m/Y H:i') }}</small>
                                        <p class="text-muted">Đơn hàng đã được xác nhận</p>
                                    @else
                                        <p class="text-muted">Đang chờ xác nhận</p>
                                    @endif
                                </div>
                            </div>

                            <div class="timeline-item {{ $order->status === 'shipped' || $order->status === 'delivered' || $order->status === 'completed' ? 'completed' : '' }}">
                                <div class="timeline-icon">
                                    <i class="fas fa-shipping-fast"></i>
                                </div>
                                <div class="timeline-content">
                                    <h6>Đã gửi hàng</h6>
                                    @if($order->shipped_at)
                                        <small>{{ $order->shipped_at->format('d/m/Y H:i') }}</small>
                                        <p class="text-muted">Đơn hàng đã được gửi</p>
                                    @else
                                        <p class="text-muted">Đang chuẩn bị gửi hàng</p>
                                    @endif
                                </div>
                            </div>

                            <div class="timeline-item {{ $order->status === 'delivered' || $order->status === 'completed' ? 'completed' : '' }}">
                                <div class="timeline-icon">
                                    <i class="fas fa-box"></i>
                                </div>
                                <div class="timeline-content">
                                    <h6>Đã giao hàng</h6>
                                    @if($order->delivered_at)
                                        <small>{{ $order->delivered_at->format('d/m/Y H:i') }}</small>
                                        <p class="text-muted">Đơn hàng đã được giao</p>
                                    @else
                                        <p class="text-muted">Đang vận chuyển</p>
                                    @endif
                                </div>
                            </div>

                            <div class="timeline-item {{ $order->status === 'completed' ? 'completed' : '' }}">
                                <div class="timeline-icon">
                                    <i class="fas fa-check-double"></i>
                                </div>
                                <div class="timeline-content">
                                    <h6>Hoàn thành</h6>
                                    @if($order->completed_at)
                                        <small>{{ $order->completed_at->format('d/m/Y H:i') }}</small>
                                        <p class="text-muted">Đơn hàng đã hoàn thành</p>
                                    @else
                                        <p class="text-muted">Đang chờ hoàn thành</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Support -->
                <div class="card shadow">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-headset me-2"></i>
                            Hỗ trợ
                        </h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">Có câu hỏi về đơn hàng này?</p>
                        <a href="{{ route('contact') }}" class="btn btn-outline-primary w-100">
                            <i class="fas fa-envelope me-2"></i>
                            Liên hệ hỗ trợ
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.order-detail-section {
    padding: 2rem 0;
    min-height: 70vh;
}
.order-detail-title {
    font-size: 2rem;
    font-weight: 700;
}
.order-timeline {
    position: relative;
    padding-left: 30px;
}
.order-timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e3e6f0;
}
.timeline-item {
    position: relative;
    margin-bottom: 30px;
}
.timeline-item:last-child {
    margin-bottom: 0;
}
.timeline-icon {
    position: absolute;
    left: -22px;
    top: 5px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 2px solid #fff;
    box-shadow: 0 0 0 2px #e3e6f0;
    background: #e3e6f0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #6c757d;
    font-size: 0.5rem;
}
.timeline-item.completed .timeline-icon {
    background: var(--primary-color);
    color: white;
    box-shadow: 0 0 0 2px var(--primary-color);
}
.timeline-content {
    padding-left: 10px;
}
.timeline-content h6 {
    font-weight: 600;
    margin: 0 0 0.25rem 0;
}
.timeline-content small {
    color: var(--primary-color);
    font-weight: 600;
}
.timeline-content p {
    margin: 0.25rem 0 0 0;
    font-size: 0.9rem;
}
</style>
@endsection 