@extends('layouts.app')

@section('title', 'Thanh toán - BookStore')

@section('content')
<section class="checkout-section">
    <div class="container">
        <div class="checkout-header">
            <h1 class="checkout-title">
                <i class="fas fa-credit-card me-2"></i>
                Thanh toán đơn hàng
            </h1>
            <p class="checkout-subtitle">Hoàn tất thông tin để đặt hàng</p>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <!-- Checkout Steps -->
                <div class="checkout-steps">
                    <div class="step-indicator">
                        <div class="step active" data-step="1">
                            <div class="step-number">1</div>
                            <div class="step-label">Thông tin giao hàng</div>
                        </div>
                        <div class="step" data-step="2">
                            <div class="step-number">2</div>
                            <div class="step-label">Phương thức thanh toán</div>
                        </div>
                        <div class="step" data-step="3">
                            <div class="step-number">3</div>
                            <div class="step-label">Xác nhận đơn hàng</div>
                        </div>
                    </div>

                    <!-- Step 1: Shipping Information -->
                    <div class="step-content active" id="step-1">
                        <div class="card shadow">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-shipping-fast me-2"></i>
                                    Thông tin giao hàng
                                </h5>
                            </div>
                            <div class="card-body">
                                <form id="shipping-form">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="recipient_name" class="form-label">
                                                <i class="fas fa-user me-1"></i>
                                                Tên người nhận *
                                            </label>
                                            <input type="text" class="form-control" id="recipient_name" name="recipient_name" 
                                                   value="{{ Auth::user()->name ?? '' }}" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="recipient_phone" class="form-label">
                                                <i class="fas fa-phone me-1"></i>
                                                Số điện thoại *
                                            </label>
                                            <input type="tel" class="form-control" id="recipient_phone" name="recipient_phone" 
                                                   value="{{ Auth::user()->phone ?? '' }}" required>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="shipping_address" class="form-label">
                                            <i class="fas fa-map-marker-alt me-1"></i>
                                            Địa chỉ giao hàng *
                                        </label>
                                        <textarea class="form-control" id="shipping_address" name="shipping_address" 
                                                  rows="3" required placeholder="Nhập địa chỉ chi tiết (số nhà, đường, phường/xã, quận/huyện, tỉnh/thành phố)">{{ Auth::user()->address ?? '' }}</textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="shipping_notes" class="form-label">
                                            <i class="fas fa-sticky-note me-1"></i>
                                            Ghi chú giao hàng
                                        </label>
                                        <textarea class="form-control" id="shipping_notes" name="shipping_notes" 
                                                  rows="2" placeholder="Ghi chú thêm cho việc giao hàng (không bắt buộc)"></textarea>
                                    </div>
                                </form>
                                
                                <!-- Quick navigation for step 1 -->
                                <div class="mt-4 text-end">
                                    <button type="button" class="btn btn-primary" onclick="nextStep()">
                                        Tiếp tục đến thanh toán
                                        <i class="fas fa-arrow-right ms-2"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Payment Method -->
                    <div class="step-content" id="step-2">
                        <div class="card shadow">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-credit-card me-2"></i>
                                    Phương thức thanh toán
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="payment-methods">
                                    <div class="payment-method">
                                        <input type="radio" id="payment-cod" name="payment_method" value="cod" checked>
                                        <label for="payment-cod" class="payment-method-label">
                                            <div class="payment-method-icon">
                                                <i class="fas fa-money-bill-wave"></i>
                                            </div>
                                            <div class="payment-method-info">
                                                <h6>Thanh toán khi nhận hàng (COD)</h6>
                                                <p>Thanh toán bằng tiền mặt khi nhận hàng</p>
                                            </div>
                                        </label>
                                    </div>
                                    
                                    <div class="payment-method">
                                        <input type="radio" id="payment-bank" name="payment_method" value="bank_transfer">
                                        <label for="payment-bank" class="payment-method-label">
                                            <div class="payment-method-icon">
                                                <i class="fas fa-university"></i>
                                            </div>
                                            <div class="payment-method-info">
                                                <h6>Chuyển khoản ngân hàng</h6>
                                                <p>Chuyển khoản trước khi giao hàng</p>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <!-- Bank Transfer Information -->
                                <div id="bank-info" class="mt-4" style="display: none; border: 2px solid #007bff; padding: 20px; border-radius: 10px; background-color: #f8f9fa;">
                                    <div class="alert alert-info">
                                        <h6><i class="fas fa-info-circle me-2"></i>Thông tin chuyển khoản</h6>
                                        <div class="bank-details">
                                            <div class="bank-header mb-3">
                                                <div class="bank-logo">
                                                    <i class="fas fa-university text-primary"></i>
                                                </div>
                                                <div class="bank-info">
                                                    <h6 class="mb-1">MBBANK</h6>
                                                    <small class="text-muted">Ngân hàng TMCP Quân đội</small>
                                                </div>
                                            </div>
                                            <div class="account-details">
                                                <div class="detail-item">
                                                    <span class="detail-label"><i class="fas fa-credit-card me-2"></i>Số tài khoản:</span>
                                                    <span class="detail-value" id="account-number">09868690262</span>
                                                    <button class="btn btn-sm btn-outline-primary ms-2" onclick="copyToClipboard('09868690262')">
                                                        <i class="fas fa-copy"></i>
                                                    </button>
                                                </div>
                                                <div class="detail-item">
                                                    <span class="detail-label"><i class="fas fa-user me-2"></i>Chủ tài khoản:</span>
                                                    <span class="detail-value">TRINH XUAN THINH</span>
                                                </div>
                                                <div class="detail-item">
                                                    <span class="detail-label"><i class="fas fa-file-text me-2"></i>Nội dung:</span>
                                                    <span class="detail-value" id="transfer-content">Thanh toan don hang</span>
                                                    <button class="btn btn-sm btn-outline-primary ms-2" onclick="copyToClipboard(document.getElementById('transfer-content').textContent)">
                                                        <i class="fas fa-copy"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-3">
                                            <p class="text-muted small">
                                                <i class="fas fa-exclamation-triangle me-1"></i>
                                                Vui lòng chuyển khoản đúng số tiền và nội dung để đơn hàng được xử lý nhanh chóng.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Simple Bank Info (Conditional Display) -->
                                <div id="simple-bank-info" class="mt-4 p-3 bg-light border rounded" style="border: 2px solid #007bff !important; display: none;">
                                    <h6 class="text-primary"><i class="fas fa-university me-2"></i>🏦 THÔNG TIN TÀI KHOẢN MBBANK</h6>
                                    
                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <strong>💳 Số tài khoản:</strong><br>
                                                    <span class="text-primary font-weight-bold" style="font-size: 18px;">09868690262</span>
                                                </div>
                                                <div class="col-md-6">
                                                    <strong>👤 Chủ tài khoản:</strong><br>
                                                    <span class="text-primary font-weight-bold" style="font-size: 18px;">TRINH XUAN THINH</span>
                                                </div>
                                            </div>
                                            <div class="row mt-2">
                                                <div class="col-md-6">
                                                    <strong>🏛️ Ngân hàng:</strong><br>
                                                    <span class="text-primary font-weight-bold" style="font-size: 18px;">MBBANK</span>
                                                </div>
                                                <div class="col-md-6">
                                                    <strong>📝 Nội dung:</strong><br>
                                                    <span class="text-primary font-weight-bold" id="simple-transfer-content" style="font-size: 18px;">Thanh toan don hang</span>
                                                </div>
                                            </div>
                                            <div class="mt-3">
                                                <button class="btn btn-success btn-sm" onclick="copyToClipboard('09868690262')">
                                                    <i class="fas fa-copy me-1"></i>Copy số tài khoản
                                                </button>
                                                <button class="btn btn-info btn-sm ms-2" onclick="copyToClipboard(document.getElementById('simple-transfer-content').textContent)">
                                                    <i class="fas fa-copy me-1"></i>Copy nội dung
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-md-4 text-center">
                                            <div class="qr-code-container">
                                                <div class="qr-code">
                                                    <div class="qr-code-inner" id="qr-code-container">
                                                        <!-- QR Code will be generated here -->
                                                        <div class="qr-placeholder">
                                                            <i class="fas fa-qrcode" style="font-size: 48px; color: #dc2626;"></i>
                                                            <p class="mt-2 text-muted">QR Code sẽ hiển thị ở đây</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="qr-labels mt-2">
                                                    <div class="qr-label">
                                                        <span class="qr-label-text">VIET</span>
                                                        <span class="qr-label-text qr-label-bold">QR</span>
                                                    </div>
                                                    <div class="qr-label">
                                                        <span class="qr-label-text">napas</span>
                                                        <span class="qr-label-text qr-label-green">247</span>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Quick navigation for step 2 -->
                                <div class="mt-4 text-end">
                                    <button type="button" class="btn btn-primary" onclick="nextStep()">
                                        Tiếp tục đến xác nhận
                                        <i class="fas fa-arrow-right ms-2"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 3: Order Confirmation -->
                    <div class="step-content" id="step-3">
                        <div class="card shadow">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-check-circle me-2"></i>
                                    Xác nhận đơn hàng
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="order-summary">
                                    <h6>Thông tin giao hàng:</h6>
                                    <div id="shipping-summary" class="summary-item"></div>
                                    
                                    <h6 class="mt-3">Phương thức thanh toán:</h6>
                                    <div id="payment-summary" class="summary-item"></div>
                                    
                                    <h6 class="mt-3">Sản phẩm đã chọn:</h6>
                                    <div id="items-summary" class="summary-item"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step Navigation -->
                    <div class="step-navigation mt-4">
                        <button type="button" class="btn btn-secondary" id="prev-step" style="display: none;">
                            <i class="fas fa-arrow-left me-2"></i>
                            Quay lại
                        </button>
                        <button type="button" class="btn btn-primary" id="next-step">
                            Tiếp tục
                            <i class="fas fa-arrow-right ms-2"></i>
                        </button>
                        <button type="button" class="btn btn-success" id="place-order" style="display: none;">
                            <i class="fas fa-check me-2"></i>
                            Đặt hàng
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Order Summary -->
                <div class="order-summary-card">
                    <div class="card shadow">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-receipt me-2"></i>
                                Tóm tắt đơn hàng
                            </h5>
                        </div>
                        <div class="card-body">
                            <div id="cart-items-summary">
                                <div class="text-center p-3">
                                    <div class="spinner-border text-primary" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                    <p class="mt-2">Đang tải...</p>
                                </div>
                            </div>
                            
                            <div class="summary-totals">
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
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.checkout-section {
    padding: 2rem 0;
    min-height: 70vh;
}
.checkout-header {
    text-align: center;
    margin-bottom: 3rem;
}
.checkout-title {
    font-size: 2.5rem;
    font-weight: 700;
}
.checkout-subtitle {
    color: var(--text-light);
    font-size: 1.1rem;
}
.step-indicator {
    display: flex;
    justify-content: space-between;
    margin-bottom: 2rem;
    position: relative;
}
.step-indicator::before {
    content: '';
    position: absolute;
    top: 20px;
    left: 0;
    right: 0;
    height: 2px;
    background: #e2e8f0;
    z-index: 1;
}
.step {
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
    z-index: 2;
}
.step-number {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #e2e8f0;
    color: #6c757d;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    margin-bottom: 0.5rem;
    transition: all 0.3s ease;
}
.step.active .step-number {
    background: var(--primary-color);
    color: white;
}
.step.completed .step-number {
    background: #10b981;
    color: white;
}
.step-label {
    font-size: 0.9rem;
    font-weight: 500;
    text-align: center;
    color: var(--text-light);
}
.step.active .step-label {
    color: var(--primary-color);
    font-weight: 600;
}
.step-content {
    display: none;
}
.step-content.active {
    display: block;
}
.payment-methods {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}
.payment-method {
    position: relative;
}
.payment-method input[type="radio"] {
    display: none;
}
.payment-method-label {
    display: flex;
    align-items: center;
    padding: 1.5rem;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
}
.payment-method input[type="radio"]:checked + .payment-method-label {
    border-color: var(--primary-color);
    background: rgba(102, 126, 234, 0.05);
}
.payment-method-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: var(--primary-color);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    margin-right: 1rem;
}
.payment-method-info h6 {
    margin: 0 0 0.25rem 0;
    font-weight: 600;
}
.payment-method-info p {
    margin: 0;
    color: var(--text-light);
    font-size: 0.9rem;
}
.bank-details {
    background: white;
    padding: 1.5rem;
    border-radius: 12px;
    margin-top: 1rem;
    border: 1px solid #e2e8f0;
}
.bank-header {
    display: flex;
    align-items: center;
    padding-bottom: 1rem;
    border-bottom: 1px solid #e2e8f0;
}
.bank-logo {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 1rem;
}
.bank-logo i {
    font-size: 1.5rem;
    color: white;
}
.account-details {
    padding-top: 1rem;
}
.detail-item {
    display: flex;
    align-items: center;
    margin-bottom: 1rem;
    padding: 0.75rem;
    background: #f8f9fa;
    border-radius: 8px;
}
.detail-label {
    font-weight: 600;
    color: #374151;
    min-width: 140px;
}
.detail-value {
    font-weight: 700;
    color: var(--primary-color);
    margin-left: 0.5rem;
    font-family: 'Courier New', monospace;
    background: #e3f2fd;
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
}
.step-navigation {
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.summary-item {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 8px;
    margin-bottom: 1rem;
}
.summary-totals {
    border-top: 1px solid #e2e8f0;
    padding-top: 1rem;
}
.summary-item {
    display: flex;
    justify-content: space-between;
    padding: 0.75rem 0;
}
.summary-total {
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--primary-color);
    border-top: 2px solid #e2e8f0;
    margin-top: 1rem;
    padding-top: 1rem;
}

/* QR Code Styles */
.qr-code-container {
    display: inline-block;
    text-align: center;
}

.qr-code {
    width: 120px;
    height: 120px;
    background: white;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    padding: 8px;
    display: inline-block;
    margin: 0 auto;
}

.qr-code-inner {
    width: 100%;
    height: 100%;
    position: relative;
}

.qr-pattern {
    width: 100%;
    height: 100%;
    position: relative;
}

.qr-corner {
    position: absolute;
    width: 20px;
    height: 20px;
    background: #dc2626;
    border-radius: 4px;
}

.qr-corner-tl {
    top: 0;
    left: 0;
}

.qr-corner-tr {
    top: 0;
    right: 0;
}

.qr-corner-bl {
    bottom: 0;
    left: 0;
}

.qr-data {
    position: absolute;
    top: 25px;
    left: 25px;
    width: calc(100% - 50px);
    height: calc(100% - 50px);
}

.qr-row {
    display: flex;
    height: 8px;
    margin-bottom: 2px;
}

.qr-cell {
    width: 8px;
    height: 8px;
    margin-right: 2px;
    background: white;
}

.qr-cell.qr-black {
    background: #dc2626;
}

.qr-labels {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 8px;
    font-size: 10px;
    font-weight: bold;
}

.qr-label {
    display: flex;
    align-items: center;
}

.qr-label-text {
    color: #374151;
}

.qr-label-bold {
    color: #dc2626;
    font-weight: bold;
}

.qr-label-green {
    color: #059669;
    font-weight: bold;
}

.qr-placeholder {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 100%;
    color: #6b7280;
}
.order-summary-card {
    position: sticky;
    top: 2rem;
}
</style>

<script>
let currentStep = 1;
let cartData = [];
let cartWithDetails = [];

document.addEventListener('DOMContentLoaded', function() {
    loadCartData();
    setupEventListeners();
});

async function loadCartData() {
    cartData = JSON.parse(localStorage.getItem('cart')) || [];
    if (cartData.length === 0) {
        alert('Giỏ hàng trống!');
        window.location.href = '{{ route("cart") }}';
        return;
    }
    
    // Load book details from API
    await loadBookDetails();
}

async function loadBookDetails() {
    const bookIds = cartData.map(item => item.id);
    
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
        cartWithDetails = cartData.map(cartItem => {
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

        updateOrderSummary();
    } catch (error) {
        console.error('Error loading book details:', error);
        // Fallback to basic cart data
        cartWithDetails = cartData;
        updateOrderSummary();
    }
}

function setupEventListeners() {
    // Payment method change
    document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
        radio.addEventListener('change', function() {
            console.log('Payment method changed to:', this.value);
            const bankInfo = document.getElementById('bank-info');
            const simpleBankInfo = document.getElementById('simple-bank-info');
            console.log('Bank info element:', bankInfo);
            console.log('Simple bank info element:', simpleBankInfo);
            
            if (this.value === 'bank_transfer') {
                // Show both bank info sections
                if (bankInfo) {
                    bankInfo.style.display = 'block';
                    console.log('Showing bank info');
                }
                if (simpleBankInfo) {
                    simpleBankInfo.style.display = 'block';
                    console.log('Showing simple bank info');
                }
                updateTransferContent();
                // Generate QR code immediately
                setTimeout(() => {
                    generateQRCode(document.getElementById('simple-transfer-content').textContent);
                }, 100);
            } else {
                // Hide both bank info sections
                if (bankInfo) {
                    bankInfo.style.display = 'none';
                    console.log('Hiding bank info');
                }
                if (simpleBankInfo) {
                    simpleBankInfo.style.display = 'none';
                    console.log('Hiding simple bank info');
                }
            }
        });
    });

    // Navigation buttons
    document.getElementById('next-step').addEventListener('click', nextStep);
    document.getElementById('prev-step').addEventListener('click', prevStep);
    document.getElementById('place-order').addEventListener('click', placeOrder);
}

function nextStep() {
    if (currentStep === 1) {
        if (!validateShippingForm()) return;
        showStep(2);
    } else if (currentStep === 2) {
        if (!validatePaymentForm()) return;
        showStep(3);
        updateOrderConfirmation();
    }
}

function prevStep() {
    if (currentStep === 2) {
        showStep(1);
    } else if (currentStep === 3) {
        showStep(2);
    }
}

function showStep(step) {
    // Hide all steps
    document.querySelectorAll('.step-content').forEach(content => {
        content.classList.remove('active');
    });
    
    // Show current step
    document.getElementById(`step-${step}`).classList.add('active');
    
    // Update step indicator
    document.querySelectorAll('.step').forEach((stepEl, index) => {
        stepEl.classList.remove('active', 'completed');
        if (index + 1 < step) {
            stepEl.classList.add('completed');
        } else if (index + 1 === step) {
            stepEl.classList.add('active');
        }
    });
    
    // Update navigation buttons
    const prevBtn = document.getElementById('prev-step');
    const nextBtn = document.getElementById('next-step');
    const placeBtn = document.getElementById('place-order');
    
    prevBtn.style.display = step > 1 ? 'block' : 'none';
    nextBtn.style.display = step < 3 ? 'block' : 'none';
    placeBtn.style.display = step === 3 ? 'block' : 'none';
    
    currentStep = step;
}

function validateShippingForm() {
    const name = document.getElementById('recipient_name').value.trim();
    const phone = document.getElementById('recipient_phone').value.trim();
    const address = document.getElementById('shipping_address').value.trim();
    
    if (!name || !phone || !address) {
        alert('Vui lòng điền đầy đủ thông tin giao hàng!');
        return false;
    }
    return true;
}

function validatePaymentForm() {
    const paymentMethod = document.querySelector('input[name="payment_method"]:checked');
    if (!paymentMethod) {
        alert('Vui lòng chọn phương thức thanh toán!');
        return false;
    }
    return true;
}

function updateOrderSummary() {
    const cartItemsContainer = document.getElementById('cart-items-summary');
    
    if (cartWithDetails.length === 0) {
        cartItemsContainer.innerHTML = '<p class="text-muted">Không có sản phẩm nào</p>';
        return;
    }
    
    const subtotal = cartWithDetails.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    const total = subtotal;

    cartItemsContainer.innerHTML = cartWithDetails.map(item => `
        <div class="d-flex align-items-center mb-3">
            <img src="${item.image}" alt="${item.title}" 
                 style="width: 50px; height: 70px; object-fit: cover; border-radius: 6px;"
                 onerror="this.src='https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&w=400&q=80'">
            <div class="flex-grow-1 ms-3">
                <h6 class="mb-1">${item.title}</h6>
                <p class="text-muted mb-1">Số lượng: ${item.quantity}</p>
                <strong>${formatCurrency(item.price * item.quantity)}</strong>
            </div>
        </div>
    `).join('');

    document.getElementById('subtotal').textContent = formatCurrency(subtotal);
    document.getElementById('total-amount').textContent = formatCurrency(total);
}

function updateOrderConfirmation() {
    // Shipping summary
    const name = document.getElementById('recipient_name').value;
    const phone = document.getElementById('recipient_phone').value;
    const address = document.getElementById('shipping_address').value;
    
    document.getElementById('shipping-summary').innerHTML = `
        <p><strong>Tên:</strong> ${name}</p>
        <p><strong>Số điện thoại:</strong> ${phone}</p>
        <p><strong>Địa chỉ:</strong> ${address}</p>
    `;
    
    // Payment summary
    const paymentMethod = document.querySelector('input[name="payment_method"]:checked');
    const methodText = paymentMethod.value === 'bank_transfer' ? 'Chuyển khoản ngân hàng' : 'Thanh toán khi nhận hàng';
    
    document.getElementById('payment-summary').innerHTML = `
        <p><strong>Phương thức:</strong> ${methodText}</p>
    `;
    
    // Items summary
    document.getElementById('items-summary').innerHTML = `
        <div class="table-responsive">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Số lượng</th>
                        <th>Giá</th>
                    </tr>
                </thead>
                <tbody>
                    ${cartWithDetails.map(item => `
                        <tr>
                            <td>${item.title}</td>
                            <td>${item.quantity}</td>
                            <td>${formatCurrency(item.price * item.quantity)}</td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
        </div>
    `;
}

function updateTransferContent() {
    const orderNumber = 'ORD' + Date.now();
    const transferContent = `Thanh toan don hang ${orderNumber}`;
    document.getElementById('transfer-content').textContent = transferContent;
    document.getElementById('simple-transfer-content').textContent = transferContent;
    
    // Generate QR code for bank transfer
    generateQRCode(transferContent);
}

function generateQRCode(content) {
    const qrContainer = document.getElementById('qr-code-container');
    if (qrContainer) {
        console.log('Generating QR code for:', content);
        
        // Clear existing QR code
        qrContainer.innerHTML = '';
        
        // Create QR code with bank transfer information
        const qrData = {
            bankBin: '970422', // MBBANK BIN
            accountNo: '09868690262',
            amount: calculateTotal(),
            content: content
        };
        
        console.log('QR Data:', qrData);
        
        // Try to generate QR code using QRCode library
        if (typeof QRCode !== 'undefined') {
            QRCode.toCanvas(qrContainer, JSON.stringify(qrData), {
                width: 100,
                height: 100,
                color: {
                    dark: '#dc2626',
                    light: '#ffffff'
                },
                margin: 2
            }, function (error) {
                if (error) {
                    console.error('QR Code generation error:', error);
                    showStaticQRCode(qrContainer);
                } else {
                    console.log('QR Code generated successfully');
                }
            });
        } else {
            console.log('QRCode library not loaded, showing static QR');
            showStaticQRCode(qrContainer);
        }
    } else {
        console.error('QR container not found');
    }
}

function showStaticQRCode(container) {
    container.innerHTML = `
        <div class="qr-pattern">
            <div class="qr-corner qr-corner-tl"></div>
            <div class="qr-corner qr-corner-tr"></div>
            <div class="qr-corner qr-corner-bl"></div>
            <div class="qr-data">
                <div class="qr-row">
                    <div class="qr-cell"></div>
                    <div class="qr-cell"></div>
                    <div class="qr-cell qr-black"></div>
                    <div class="qr-cell qr-black"></div>
                    <div class="qr-cell qr-black"></div>
                    <div class="qr-cell"></div>
                    <div class="qr-cell qr-black"></div>
                </div>
                <div class="qr-row">
                    <div class="qr-cell"></div>
                    <div class="qr-cell qr-black"></div>
                    <div class="qr-cell"></div>
                    <div class="qr-cell qr-black"></div>
                    <div class="qr-cell"></div>
                    <div class="qr-cell qr-black"></div>
                    <div class="qr-cell"></div>
                </div>
                <div class="qr-row">
                    <div class="qr-cell qr-black"></div>
                    <div class="qr-cell"></div>
                    <div class="qr-cell qr-black"></div>
                    <div class="qr-cell"></div>
                    <div class="qr-cell qr-black"></div>
                    <div class="qr-cell"></div>
                    <div class="qr-cell qr-black"></div>
                </div>
                <div class="qr-row">
                    <div class="qr-cell qr-black"></div>
                    <div class="qr-cell qr-black"></div>
                    <div class="qr-cell"></div>
                    <div class="qr-cell qr-black"></div>
                    <div class="qr-cell"></div>
                    <div class="qr-cell qr-black"></div>
                    <div class="qr-cell qr-black"></div>
                </div>
                <div class="qr-row">
                    <div class="qr-cell qr-black"></div>
                    <div class="qr-cell"></div>
                    <div class="qr-cell qr-black"></div>
                    <div class="qr-cell"></div>
                    <div class="qr-cell qr-black"></div>
                    <div class="qr-cell"></div>
                    <div class="qr-cell qr-black"></div>
                </div>
                <div class="qr-row">
                    <div class="qr-cell"></div>
                    <div class="qr-cell qr-black"></div>
                    <div class="qr-cell"></div>
                    <div class="qr-cell qr-black"></div>
                    <div class="qr-cell"></div>
                    <div class="qr-cell qr-black"></div>
                    <div class="qr-cell"></div>
                </div>
                <div class="qr-row">
                    <div class="qr-cell qr-black"></div>
                    <div class="qr-cell"></div>
                    <div class="qr-cell qr-black"></div>
                    <div class="qr-cell qr-black"></div>
                    <div class="qr-cell qr-black"></div>
                    <div class="qr-cell"></div>
                    <div class="qr-cell qr-black"></div>
                </div>
            </div>
        </div>
    `;
}

function calculateTotal() {
    return cartWithDetails.reduce((sum, item) => sum + (item.price * item.quantity), 0);
}

function formatCurrency(number) {
    return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(number);
}

function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        // Show success message
        const button = event.target.closest('button');
        const originalHTML = button.innerHTML;
        button.innerHTML = '<i class="fas fa-check"></i>';
        button.classList.remove('btn-outline-primary');
        button.classList.add('btn-success');
        
        setTimeout(() => {
            button.innerHTML = originalHTML;
            button.classList.remove('btn-success');
            button.classList.add('btn-outline-primary');
        }, 2000);
    }).catch(function(err) {
        console.error('Could not copy text: ', err);
        alert('Không thể copy. Vui lòng copy thủ công: ' + text);
    });
}



async function checkStockBeforeOrder() {
    const orderData = {
        cart: cartData,
        recipient_name: document.getElementById('recipient_name').value,
        recipient_phone: document.getElementById('recipient_phone').value,
        shipping_address: document.getElementById('shipping_address').value,
        shipping_notes: document.getElementById('shipping_notes').value,
        payment_method: document.querySelector('input[name="payment_method"]:checked').value
    };
    
    try {
        const response = await fetch('{{ route("orders.checkStock") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ cart: cartData })
        });
        
        const data = await response.json();
        
        if (response.ok && data.success) {
            return true; // Tất cả sách đều có đủ số lượng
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
            return false;
        }
    } catch (error) {
        console.error('Error checking stock:', error);
        alert('Có lỗi xảy ra khi kiểm tra tồn kho!');
        return false;
    }
}

async function placeOrder() {
    if (!confirm('Bạn có chắc muốn đặt hàng?')) return;
    
    // Kiểm tra tồn kho trước khi đặt hàng
    const stockAvailable = await checkStockBeforeOrder();
    if (!stockAvailable) {
        return; // Dừng nếu không đủ tồn kho
    }
    
    const orderData = {
        cart: cartData,
        recipient_name: document.getElementById('recipient_name').value,
        recipient_phone: document.getElementById('recipient_phone').value,
        shipping_address: document.getElementById('shipping_address').value,
        shipping_notes: document.getElementById('shipping_notes').value,
        payment_method: document.querySelector('input[name="payment_method"]:checked').value
    };
    
    const placeBtn = document.getElementById('place-order');
    const originalText = placeBtn.innerHTML;
    placeBtn.disabled = true;
    placeBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Đang xử lý...';
    
    try {
        const response = await fetch('{{ route("orders.store") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(orderData)
        });
        
        const data = await response.json();
        
        if (data.success) {
            // Clear cart
            localStorage.removeItem('cart');
            
            // Redirect to success page
            window.location.href = data.redirect_url;
        } else {
            // Hiển thị thông báo lỗi chi tiết
            let errorMessage = data.error;
            
            if (data.stock_issues) {
                errorMessage += '\n\nChi tiết:\n';
                data.stock_issues.forEach(issue => {
                    errorMessage += '• ' + issue + '\n';
                });
            }
            
            alert(errorMessage);
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Có lỗi xảy ra khi đặt hàng!');
    } finally {
        placeBtn.disabled = false;
        placeBtn.innerHTML = originalText;
    }
}
</script>
@endsection 