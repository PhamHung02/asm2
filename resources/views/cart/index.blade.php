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



                    <div class="summary-actions">
                        <button id="checkout-btn" class="btn btn-primary btn-lg w-100 mb-3" onclick="proceedToCheckout()">
                            <i class="fas fa-credit-card me-2"></i>
                            Tiến hành thanh toán
                        </button>
                        <button class="btn btn-outline-danger w-100 mb-2" onclick="clearCart()">
                            <i class="fas fa-trash me-2"></i>
                            Xóa giỏ hàng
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
    padding: 1.5rem;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    margin-bottom: 1rem;
    background: #fff;
    transition: all 0.3s ease;
}
.cart-item:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transform: translateY(-2px);
}
.cart-item-image {
    width: 80px;
    height: 120px;
    object-fit: cover;
    border-radius: 8px;
    margin-right: 1.5rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
.cart-item-info {
    flex: 1;
    margin-right: 1rem;
}
.cart-item-title {
    font-size: 1.2rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    color: var(--text-dark);
}
.cart-item-author {
    color: var(--text-light);
    font-size: 0.9rem;
    margin-bottom: 0.5rem;
}
.cart-item-price {
    font-size: 1.3rem;
    font-weight: 700;
    color: #e53e3e;
    margin-bottom: 0.5rem;
}
.cart-item-total {
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--primary-color);
}

.stock-status {
    font-size: 0.9rem;
    font-weight: 500;
    margin-top: 0.5rem;
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    display: inline-block;
}

.stock-available {
    color: #059669;
    background-color: #d1fae5;
}

.stock-low {
    color: #d97706;
    background-color: #fef3c7;
}

.stock-insufficient {
    color: #dc2626;
    background-color: #fee2e2;
}

.stock-out {
    color: #dc2626;
    background-color: #fee2e2;
    font-weight: 600;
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
    background: #f8f9fa;
    padding: 0.5rem;
    border-radius: 8px;
}
.quantity-btn {
    width: 32px;
    height: 32px;
    border: none;
    border-radius: 50%;
    background: var(--primary-color);
    color: white;
    cursor: pointer;
    transition: all 0.3s ease;
    font-weight: bold;
}
.quantity-btn:hover {
    background: #4a5568;
    transform: scale(1.1);
}
.quantity-input {
    width: 60px;
    text-align: center;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    padding: 0.5rem;
    font-weight: 600;
}
.remove-btn {
    background: #e53e3e;
    color: white;
    border: none;
    cursor: pointer;
    font-size: 0.9rem;
    padding: 0.5rem 1rem;
    border-radius: 6px;
    transition: all 0.3s ease;
}
.remove-btn:hover {
    background: #c53030;
    transform: scale(1.05);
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
    font-size: 1rem;
}
.summary-item.summary-total {
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--primary-color);
    border-top: 2px solid #e2e8f0;
    margin-top: 1rem;
    padding-top: 1rem;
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
    console.log('Cart page loaded');
    loadCartItems();
});

// Helper to format currency
function formatCurrency(number) {
    return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(number);
}

// Helper to get stock status
function getStockStatus(requestedQuantity, availableQuantity) {
    if (availableQuantity === 0) {
        return {
            class: 'stock-out',
            text: 'Hết hàng',
            icon: 'fa-times-circle'
        };
    } else if (requestedQuantity > availableQuantity) {
        return {
            class: 'stock-insufficient',
            text: `Chỉ còn ${availableQuantity} cuốn`,
            icon: 'fa-exclamation-triangle'
        };
    } else if (availableQuantity <= 10) {
        return {
            class: 'stock-low',
            text: `Còn ${availableQuantity} cuốn`,
            icon: 'fa-exclamation-circle'
        };
    } else {
        return {
            class: 'stock-available',
            text: `Còn ${availableQuantity} cuốn`,
            icon: 'fa-check-circle'
        };
    }
}

async function loadCartItems() {
    const cartItemsContainer = document.getElementById('cart-items');
    const emptyCartContainer = document.getElementById('empty-cart');
    const cartSummary = document.querySelector('.cart-summary');

    // Start with loading state
    cartItemsContainer.innerHTML = `
        <div class="text-center p-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2">Đang tải giỏ hàng...</p>
        </div>`;

    let cart = JSON.parse(localStorage.getItem('cart')) || [];

    if (cart.length === 0) {
        cartItemsContainer.style.display = 'none';
        emptyCartContainer.style.display = 'flex';
        cartSummary.style.display = 'none';
        return;
    }

    cartItemsContainer.style.display = 'block';
    emptyCartContainer.style.display = 'none';
    cartSummary.style.display = 'block';

    const bookIds = cart.map(item => item.id);

    try {
        const response = await fetch('{{ route("cart.bookDetails") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ ids: bookIds })
        });

        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const books = await response.json();
        
        // Map book details to cart items
        const cartWithDetails = cart.map(cartItem => {
            const bookDetail = books.find(book => book.id === cartItem.id);
            if (bookDetail) {
                return {
                    ...cartItem,
                    ...bookDetail,
                    quantity: Number(cartItem.quantity) || 1
                };
            } else {
                console.warn(`Book with ID ${cartItem.id} not found in database`);
                return null;
            }
        }).filter(item => item !== null);

        // Update cart in localStorage to remove non-existent books
        if (cartWithDetails.length !== cart.length) {
            localStorage.setItem('cart', JSON.stringify(cartWithDetails));
            cart = cartWithDetails;
        }

        if (cartWithDetails.length === 0) {
            cartItemsContainer.style.display = 'none';
            emptyCartContainer.style.display = 'flex';
            cartSummary.style.display = 'none';
            return;
        }

        renderCartItems(cartWithDetails);
        updateSummary(cartWithDetails);

    } catch (error) {
        console.error('Error loading cart items:', error);
        showEmptyCart();
    }
}

function renderCartItems(cartWithDetails) {
    const cartItemsContainer = document.getElementById('cart-items');
    const emptyCartContainer = document.getElementById('empty-cart');
    const cartSummary = document.querySelector('.cart-summary');
    
    if (cartWithDetails.length === 0) {
        cartItemsContainer.style.display = 'none';
        emptyCartContainer.style.display = 'flex';
        cartSummary.style.display = 'none';
        return;
    }
    
    cartItemsContainer.style.display = 'block';
    emptyCartContainer.style.display = 'none';
    cartSummary.style.display = 'block';
    
    cartItemsContainer.innerHTML = cartWithDetails.map(item => {
        // Kiểm tra tồn kho
        const stockStatus = getStockStatus(item.quantity, item.quantity || 0);
        const stockClass = stockStatus.class;
        const stockText = stockStatus.text;
        
        return `
        <div class="cart-item" data-id="${item.id}">
            <img src="${item.image}" alt="${item.title}" class="cart-item-image" onerror="this.src='https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&w=400&q=80'">
            <div class="cart-item-info">
                <h4 class="cart-item-title">${item.title}</h4>
                <p class="cart-item-author">Tác giả: ${item.author}</p>
                <div class="cart-item-price">${formatCurrency(item.price)}</div>
                <div class="cart-item-total">Tổng: ${formatCurrency(item.price * item.quantity)}</div>
                <div class="stock-status ${stockClass}">
                    <i class="fas ${stockStatus.icon} me-1"></i>
                    ${stockText}
                </div>
            </div>
            <div class="cart-item-actions">
                <div class="quantity-controls">
                    <button class="quantity-btn" onclick="updateQuantity(${item.id}, -1)" ${item.quantity <= 1 ? 'disabled' : ''}>-</button>
                    <input type="number" class="quantity-input" value="${item.quantity}" min="1" max="${item.quantity || 0}" onchange="updateQuantity(${item.id}, this.value, true)">
                    <button class="quantity-btn" onclick="updateQuantity(${item.id}, 1)" ${item.quantity >= (item.quantity || 0) ? 'disabled' : ''}>+</button>
                </div>
                <button class="remove-btn" onclick="removeFromCart(${item.id})">
                    <i class="fas fa-trash-alt me-1"></i> Xóa
                </button>
            </div>
        </div>
    `}).join('');
}

function updateSummary(cartWithDetails) {
    const subtotal = cartWithDetails.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    const total = subtotal; // Assuming free shipping

    document.getElementById('subtotal').textContent = formatCurrency(subtotal);
    document.getElementById('total-amount').textContent = formatCurrency(total);
}

function updateQuantity(bookId, change, isAbsolute = false) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    const itemIndex = cart.findIndex(item => item.id === bookId);

    if (itemIndex > -1) {
        if (isAbsolute) {
            cart[itemIndex].quantity = parseInt(change, 10);
        } else {
            cart[itemIndex].quantity += change;
        }

        if (cart[itemIndex].quantity < 1) {
            cart[itemIndex].quantity = 1;
        }
        
        localStorage.setItem('cart', JSON.stringify(cart));
        loadCartItems();
        updateCartBadge();
    }
}

function removeFromCart(bookId) {
    if (!confirm('Bạn có chắc muốn xóa sản phẩm này?')) return;
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    cart = cart.filter(item => item.id !== bookId);
    localStorage.setItem('cart', JSON.stringify(cart));
    loadCartItems();
    updateCartBadge();
    showNotification('Đã xóa sản phẩm khỏi giỏ hàng.', 'success');
}

function clearCart() {
    if (!confirm('Bạn có chắc muốn xóa toàn bộ giỏ hàng?')) return;
    localStorage.removeItem('cart');
    loadCartItems();
    updateCartBadge();
    showNotification('Đã xóa toàn bộ giỏ hàng.', 'success');
}

async function proceedToCheckout() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    
    if (cart.length === 0) {
        alert('Giỏ hàng trống!');
        return;
    }
    
    // Kiểm tra tồn kho trước khi chuyển đến trang thanh toán
    try {
        const response = await fetch('{{ route("orders.checkStock") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ cart: cart })
        });
        
        const data = await response.json();
        
        if (response.ok && data.success) {
            // Tất cả sách đều có đủ số lượng, chuyển đến trang thanh toán
            window.location.href = '{{ route("checkout") }}';
        } else {
            // Hiển thị thông báo lỗi chi tiết
            let errorMessage = 'Một số sách không đủ số lượng trong kho:\n\n';
            
            if (data.stock_issues) {
                data.stock_issues.forEach(issue => {
                    errorMessage += '• ' + issue + '\n';
                });
            }
            
            if (data.available_items && data.available_items.length > 0) {
                errorMessage += '\nCác sách có thể đặt hàng:\n';
                data.available_items.forEach(item => {
                    errorMessage += `• ${item.title} (còn ${item.available} cuốn)\n`;
                });
            }
            
            errorMessage += '\nVui lòng cập nhật giỏ hàng và thử lại!';
            
            alert(errorMessage);
        }
    } catch (error) {
        console.error('Error checking stock:', error);
        alert('Có lỗi xảy ra khi kiểm tra tồn kho!');
    }
}



function updateCartBadge() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const totalItems = cart.reduce((sum, item) => sum + (item.quantity || 1), 0);
    const cartBadge = document.getElementById('cart-badge');
    if (cartBadge) {
        cartBadge.textContent = totalItems;
        cartBadge.style.display = totalItems > 0 ? 'inline' : 'none';
    }
}

function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    notification.innerHTML = `${message}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>`;
    document.body.appendChild(notification);
    setTimeout(() => notification.remove(), 3000);
}

function showEmptyCart() {
    const cartItemsContainer = document.getElementById('cart-items');
    const emptyCartContainer = document.getElementById('empty-cart');
    const cartSummary = document.querySelector('.cart-summary');
    
    cartItemsContainer.style.display = 'none';
    emptyCartContainer.style.display = 'flex';
    cartSummary.style.display = 'none';
}
</script>
@endsection 