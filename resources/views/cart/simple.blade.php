@extends('layouts.app')

@section('title', 'Giỏ hàng - BookStore')

@section('content')
<section class="cart-section">
    <div class="container">
        <div class="cart-header">
            <h1 class="cart-title">
                <i class="fas fa-shopping-cart me-2"></i>
                Giỏ hàng của bạn
            </h1>
            <p class="cart-subtitle">Quản lý và thanh toán các sản phẩm đã chọn</p>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="cart-items-container">
                    <div id="cart-items">
                        <!-- Cart items will be loaded here by JavaScript -->
                        <div class="text-center p-5">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2">Đang tải giỏ hàng...</p>
                        </div>
                    </div>
                    
                    <div id="empty-cart" class="empty-cart" style="display: none;">
                        <div class="empty-cart-icon">
                            <i class="fas fa-shopping-bag"></i>
                        </div>
                        <h3 class="empty-cart-title">Giỏ hàng của bạn đang trống</h3>
                        <p class="empty-cart-text">Hãy khám phá và thêm những cuốn sách hay vào giỏ hàng nhé!</p>
                        <a href="{{ route('books.index') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-book-reader me-2"></i>
                            Bắt đầu mua sắm
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="cart-summary">
                    <h3 class="summary-title">
                        <i class="fas fa-receipt me-2"></i>
                        Tóm tắt đơn hàng
                    </h3>
                    
                    <div class="summary-items">
                        <div class="summary-item">
                            <span>Tạm tính:</span>
                            <span id="subtotal">0 VNĐ</span>
                        </div>
                        <div class="summary-item">
                            <span>Phí vận chuyển:</span>
                            <span id="shipping-fee">Miễn phí</span>
                        </div>
                        <div class="summary-item summary-total">
                            <span>Tổng cộng:</span>
                            <span id="total-amount">0 VNĐ</span>
                        </div>
                    </div>

                    <!-- Thông tin giao hàng -->
                    <div class="shipping-info">
                        <h4 class="shipping-title">
                            <i class="fas fa-shipping-fast me-2"></i>
                            Thông tin giao hàng
                        </h4>
                        
                        <form id="checkout-form">
                            <div class="form-group mb-3">
                                <label for="recipient_name" class="form-label">
                                    <i class="fas fa-user me-1"></i>
                                    Tên người nhận
                                </label>
                                <input type="text" class="form-control" id="recipient_name" name="recipient_name" 
                                       value="{{ Auth::user()->name ?? '' }}" required>
                            </div>
                            
                            <div class="form-group mb-3">
                                <label for="recipient_phone" class="form-label">
                                    <i class="fas fa-phone me-1"></i>
                                    Số điện thoại
                                </label>
                                <input type="tel" class="form-control" id="recipient_phone" name="recipient_phone" 
                                       value="{{ Auth::user()->phone ?? '' }}" required>
                            </div>
                            
                            <div class="form-group mb-3">
                                <label for="shipping_address" class="form-label">
                                    <i class="fas fa-map-marker-alt me-1"></i>
                                    Địa chỉ giao hàng
                                </label>
                                <textarea class="form-control" id="shipping_address" name="shipping_address" 
                                          rows="3" required placeholder="Nhập địa chỉ chi tiết (số nhà, đường, phường/xã, quận/huyện, tỉnh/thành phố)">{{ Auth::user()->address ?? '' }}</textarea>
                            </div>
                        </form>
                    </div>

                    <div class="summary-actions">
                        <button class="btn btn-primary btn-lg w-100 mb-3" onclick="proceedToCheckout()">
                            <i class="fas fa-credit-card me-2"></i>
                            Tiến hành thanh toán
                        </button>
                        <button class="btn btn-outline-danger w-100 mb-2" onclick="clearCart()">
                            <i class="fas fa-trash me-2"></i>
                            Xóa giỏ hàng
                        </button>
                        <button class="btn btn-outline-info w-100 btn-sm" onclick="checkCart()">
                            <i class="fas fa-eye me-2"></i>
                            Xem Giỏ hàng
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.cart-section {
    padding: 2rem 0;
    min-height: 70vh;
}
.cart-header {
    text-align: center;
    margin-bottom: 3rem;
}
.cart-title {
    font-size: 2.5rem;
    font-weight: 700;
}
.cart-subtitle {
    color: var(--text-light);
    font-size: 1.1rem;
}
.cart-items-container {
    background: var(--white);
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-light);
    padding: 1rem;
    margin-bottom: 2rem;
}
.cart-item {
    display: flex;
    align-items: center;
    padding: 1.5rem 0;
    border-bottom: 1px solid #e2e8f0;
}
.cart-item:last-child {
    border-bottom: none;
}
.cart-item-image {
    width: 80px;
    height: 120px;
    object-fit: cover;
    border-radius: 8px;
    margin-right: 1.5rem;
}
.cart-item-info {
    flex: 1;
    margin-right: 1rem;
}
.cart-item-title {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}
.cart-item-author {
    color: var(--text-light);
    font-size: 0.9rem;
    margin-bottom: 0.5rem;
}
.cart-item-price {
    font-size: 1.1rem;
    font-weight: 700;
    color: #e53e3e;
}
.cart-item-actions {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 1rem;
}
.quantity-controls {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
.quantity-btn {
    width: 30px;
    height: 30px;
    border: none;
    border-radius: 50%;
    background: var(--bg-light);
    cursor: pointer;
    transition: var(--transition);
}
.quantity-btn:hover {
    background: var(--primary-color);
    color: var(--white);
}
.quantity-input {
    width: 50px;
    text-align: center;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 0.25rem;
}
.remove-btn {
    background: transparent;
    color: var(--text-light);
    border: none;
    cursor: pointer;
    font-size: 0.9rem;
}
.remove-btn:hover {
    color: #e53e3e;
}
.cart-summary {
    background: var(--white);
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-light);
    padding: 2rem;
    position: sticky;
    top: 2rem;
}
.summary-title {
    font-size: 1.3rem;
    font-weight: 600;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #e2e8f0;
}
.summary-items {
    margin-bottom: 2rem;
}
.summary-item {
    display: flex;
    justify-content: space-between;
    padding: 0.75rem 0;
}
.summary-item.summary-total {
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--primary-color);
    border-top: 1px solid #e2e8f0;
    margin-top: 1rem;
    padding-top: 1rem;
}
.shipping-info {
    margin: 2rem 0;
    padding-top: 1.5rem;
    border-top: 1px solid #e2e8f0;
}
.shipping-title {
    font-size: 1.2rem;
    font-weight: 600;
    margin-bottom: 1.5rem;
}
.empty-cart {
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
.empty-cart-icon {
    font-size: 4rem;
    color: var(--primary-color);
    opacity: 0.5;
    margin-bottom: 1.5rem;
}
.empty-cart-title {
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 0.5rem;
}
.empty-cart-text {
    margin-bottom: 2rem;
    max-width: 400px;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Page loaded');
    checkCart();
});

function checkCart() {
    console.log('Checking cart...');
    
    try {
        const cart = JSON.parse(localStorage.getItem('cart')) || [];
        console.log('Cart contents:', cart);
        console.log('Cart length:', cart.length);
        
        const cartItemsContainer = document.getElementById('cart-items');
        const emptyCartContainer = document.getElementById('empty-cart');
        
        if (cart.length === 0) {
            console.log('Cart is empty, showing empty message');
            cartItemsContainer.style.display = 'none';
            emptyCartContainer.style.display = 'flex';
        } else {
            console.log('Cart has items, showing cart items');
            cartItemsContainer.style.display = 'block';
            emptyCartContainer.style.display = 'none';
            
            // Show simple cart items
            cartItemsContainer.innerHTML = cart.map(item => `
                <div class="cart-item" style="border: 1px solid #ddd; padding: 1rem; margin: 1rem 0; border-radius: 8px;">
                    <h4>${item.title || 'Sách #' + item.id}</h4>
                    <p>Số lượng: ${item.quantity || 1}</p>
                    <button class="btn btn-sm btn-danger" onclick="removeItem(${item.id})">Xóa</button>
                </div>
            `).join('');
        }
        
        alert(`Giỏ hàng có ${cart.length} sản phẩm`);
        
    } catch (error) {
        console.error('Error checking cart:', error);
        alert('Lỗi khi kiểm tra giỏ hàng: ' + error.message);
    }
}

function removeItem(id) {
    try {
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        cart = cart.filter(item => item.id !== id);
        localStorage.setItem('cart', JSON.stringify(cart));
        checkCart();
        alert('Đã xóa sản phẩm');
    } catch (error) {
        console.error('Error removing item:', error);
        alert('Lỗi khi xóa sản phẩm: ' + error.message);
    }
}

function clearCart() {
    if (!confirm('Bạn có chắc muốn xóa toàn bộ giỏ hàng?')) return;
    try {
        localStorage.removeItem('cart');
        alert('Đã xóa toàn bộ giỏ hàng');
        window.location.reload();
    } catch (error) {
        console.error('Error clearing cart:', error);
        alert('Lỗi khi xóa giỏ hàng: ' + error.message);
    }
}

function proceedToCheckout() {
    alert('Chức năng thanh toán đang được phát triển!');
}
</script>
@endsection 