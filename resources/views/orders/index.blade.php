@extends('layouts.app')

@section('title', 'Đơn hàng của tôi - BookStore')

@section('content')
<section class="orders-section">
    <div class="container">
        <div class="orders-header">
            <h1 class="orders-title">
                <i class="fas fa-shopping-bag me-2"></i>
                Đơn hàng của tôi
            </h1>
            <p class="orders-subtitle">Theo dõi trạng thái và lịch sử đơn hàng</p>
        </div>

        @if($orders->count() > 0)
            <div class="orders-list">
                @foreach($orders as $order)
                <div class="order-card">
                    <div class="order-header">
                        <div class="order-info">
                            <h3 class="order-number">#{{ $order->order_number }}</h3>
                            <p class="order-date">
                                <i class="fas fa-calendar me-1"></i>
                                {{ $order->created_at->format('d/m/Y H:i') }}
                            </p>
                        </div>
                        <div class="order-status">
                            <span class="badge {{ $order->status_badge_class }}">
                                {{ $order->status_text }}
                            </span>
                        </div>
                    </div>

                    <div class="order-items">
                        @foreach($order->items->take(3) as $item)
                        <div class="order-item">
                            <img src="{{ $item->book_image }}" 
                                 alt="{{ $item->book_title }}" 
                                 class="order-item-image"
                                 onerror="this.src='https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&w=400&q=80'">
                            <div class="order-item-info">
                                <h4 class="order-item-title">{{ $item->book_title }}</h4>
                                <p class="order-item-author">{{ $item->book_author }}</p>
                                <p class="order-item-price">
                                    {{ number_format($item->price) }} VNĐ x {{ $item->quantity }}
                                </p>
                            </div>
                        </div>
                        @endforeach

                        @if($order->items->count() > 3)
                        <div class="order-more-items">
                            <p class="text-muted">
                                Và {{ $order->items->count() - 3 }} sản phẩm khác...
                            </p>
                        </div>
                        @endif
                    </div>

                    <div class="order-footer">
                        <div class="order-total">
                            <strong>Tổng cộng: {{ number_format($order->total_amount) }} VNĐ</strong>
                        </div>
                        <div class="order-actions">
                            <a href="{{ route('orders.show', $order) }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-eye me-1"></i>
                                Xem chi tiết
                            </a>

                        </div>
                    </div>

                    <!-- Order Timeline -->
                    <div class="order-timeline">
                        <div class="timeline-item {{ $order->status === 'pending' || $order->status === 'confirmed' || $order->status === 'shipped' || $order->status === 'delivered' || $order->status === 'completed' ? 'completed' : '' }}">
                            <div class="timeline-icon">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                            <div class="timeline-content">
                                <h6>Đặt hàng</h6>
                                <small>{{ $order->created_at->format('d/m/Y H:i') }}</small>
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
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>



            <div class="d-flex justify-content-center mt-4">
                {{ $orders->links() }}
            </div>
        @else
            <div class="empty-orders">
                <div class="empty-orders-icon">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <h3 class="empty-orders-title">Bạn chưa có đơn hàng nào</h3>
                <p class="empty-orders-text">Hãy khám phá và đặt những cuốn sách hay ngay bây giờ!</p>
                <a href="{{ route('books.index') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-book-reader me-2"></i>
                    Mua sắm ngay
                </a>
            </div>
        @endif
    </div>
</section>

<style>
.orders-section {
    padding: 2rem 0;
    min-height: 70vh;
}
.orders-header {
    text-align: center;
    margin-bottom: 3rem;
}
.orders-title {
    font-size: 2.5rem;
    font-weight: 700;
}
.orders-subtitle {
    color: var(--text-light);
    font-size: 1.1rem;
}
.order-card {
    background: var(--white);
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-light);
    padding: 2rem;
    margin-bottom: 2rem;
    border: 1px solid #e2e8f0;
}
.order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #e2e8f0;
}
.order-number {
    font-size: 1.3rem;
    font-weight: 700;
    margin: 0;
}
.order-date {
    color: var(--text-light);
    margin: 0.5rem 0 0 0;
}
.order-status .badge {
    font-size: 0.9rem;
    padding: 0.5rem 1rem;
}
.order-items {
    margin-bottom: 1.5rem;
}
.order-item {
    display: flex;
    align-items: center;
    padding: 1rem 0;
    border-bottom: 1px solid #f8f9fa;
}
.order-item:last-child {
    border-bottom: none;
}
.order-item-image {
    width: 60px;
    height: 80px;
    object-fit: cover;
    border-radius: 6px;
    margin-right: 1rem;
}
.order-item-info {
    flex: 1;
}
.order-item-title {
    font-size: 1rem;
    font-weight: 600;
    margin: 0 0 0.25rem 0;
}
.order-item-author {
    color: var(--text-light);
    font-size: 0.9rem;
    margin: 0 0 0.25rem 0;
}
.order-item-price {
    color: var(--primary-color);
    font-weight: 600;
    margin: 0;
}
.order-more-items {
    text-align: center;
    padding: 1rem 0;
    border-top: 1px solid #f8f9fa;
}
.order-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
    padding-top: 1rem;
    border-top: 1px solid #e2e8f0;
}
.order-total {
    font-size: 1.2rem;
}
.order-timeline {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 1.5rem;
    border-top: 1px solid #e2e8f0;
}
.timeline-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    flex: 1;
    position: relative;
}
.timeline-item:not(:last-child)::after {
    content: '';
    position: absolute;
    top: 20px;
    left: 50%;
    width: 100%;
    height: 2px;
    background: #e2e8f0;
    z-index: 1;
}
.timeline-item.completed:not(:last-child)::after {
    background: var(--primary-color);
}
.timeline-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #6c757d;
    margin-bottom: 0.5rem;
    position: relative;
    z-index: 2;
}
.timeline-item.completed .timeline-icon {
    background: var(--primary-color);
    color: white;
}
.timeline-content {
    text-align: center;
}
.timeline-content h6 {
    font-size: 0.8rem;
    font-weight: 600;
    margin: 0 0 0.25rem 0;
}
.timeline-content small {
    color: var(--text-light);
    font-size: 0.7rem;
}
.empty-orders {
    text-align: center;
    padding: 4rem 2rem;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: var(--text-light);
    border: 2px dashed #e2e8f0;
    border-radius: var(--border-radius);
    margin-top: 2rem;
}
.empty-orders-icon {
    font-size: 4rem;
    color: var(--primary-color);
    opacity: 0.5;
    margin-bottom: 1.5rem;
}
.empty-orders-title {
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 0.5rem;
}
.empty-orders-text {
    margin-bottom: 2rem;
    max-width: 400px;
}
</style>


@endsection 