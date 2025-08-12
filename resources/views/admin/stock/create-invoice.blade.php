@extends('layouts.admin')

@section('title', 'Tạo phiếu nhập kho')

@section('content')
<div class="mb-2">
    <div class="p-3 rounded-3" style="background: linear-gradient(90deg, #6366f1 0%, #60a5fa 100%); color: #fff;">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fw-bold mb-0"><i class="fas fa-plus me-2"></i>Tạo phiếu nhập kho</h4>
                <div class="fs-6">Thêm sách mới vào kho</div>
            </div>
            <div>
                <a href="{{ route('admin.stock.invoices') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-left me-1"></i>Quay lại
                </a>
            </div>
        </div>
    </div>
</div>

<form action="{{ route('admin.stock.invoices.store') }}" method="POST" id="invoiceForm">
    @csrf
    <div class="row">
        <div class="col-lg-8">
            <!-- Thông tin phiếu -->
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header bg-white fw-bold">
                    <i class="fas fa-info-circle me-2"></i>Thông tin phiếu
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="invoice_number" class="form-label fw-semibold">Số phiếu <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="invoice_number" name="invoice_number" 
                                       value="{{ $invoiceNumber }}" readonly>
                                <div class="form-text">Số phiếu được tạo tự động</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="invoice_date" class="form-label fw-semibold">Ngày nhập kho <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('invoice_date') is-invalid @enderror" 
                                       id="invoice_date" name="invoice_date" value="{{ date('Y-m-d') }}" required>
                                @error('invoice_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="supplier_name" class="form-label fw-semibold">Tên nhà cung cấp <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('supplier_name') is-invalid @enderror" 
                                       id="supplier_name" name="supplier_name" value="{{ old('supplier_name') }}" required>
                                @error('supplier_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="supplier_phone" class="form-label fw-semibold">Số điện thoại</label>
                                <input type="text" class="form-control @error('supplier_phone') is-invalid @enderror" 
                                       id="supplier_phone" name="supplier_phone" value="{{ old('supplier_phone') }}">
                                @error('supplier_phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="notes" class="form-label fw-semibold">Ghi chú</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" 
                                  id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Chi tiết sách -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-list me-2"></i>Chi tiết sách
                    </div>
                    <button type="button" class="btn btn-primary btn-sm" onclick="addBookItem()">
                        <i class="fas fa-plus me-1"></i>Thêm sách
                    </button>
                </div>
                <div class="card-body">
                    <div id="bookItems">
                        <!-- Các item sách sẽ được thêm vào đây -->
                    </div>
                    
                    <div class="text-center mt-3" id="noItemsMessage">
                        <i class="fas fa-book fa-2x text-muted mb-2"></i>
                        <p class="text-muted">Chưa có sách nào được thêm</p>
                        <button type="button" class="btn btn-primary" onclick="addBookItem()">
                            <i class="fas fa-plus me-1"></i>Thêm sách đầu tiên
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Tổng kết -->
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header bg-white fw-bold">
                    <i class="fas fa-calculator me-2"></i>Tổng kết
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="fw-semibold">Số loại sách:</span>
                        <span id="totalBooks" class="fw-bold">0</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="fw-semibold">Tổng số lượng:</span>
                        <span id="totalQuantity" class="fw-bold">0</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span class="fw-bold fs-5">Tổng tiền:</span>
                        <span id="totalAmount" class="fw-bold fs-5 text-success">0đ</span>
                    </div>
                </div>
            </div>

            <!-- Hành động -->
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary" id="submitBtn" disabled>
                            <i class="fas fa-save me-2"></i>Tạo phiếu nhập kho
                        </button>
                        <a href="{{ route('admin.stock.invoices') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-2"></i>Hủy
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Template cho item sách -->
<template id="bookItemTemplate">
    <div class="book-item border rounded p-3 mb-3" data-index="">
        <div class="d-flex justify-content-between align-items-start mb-3">
            <h6 class="mb-0">Sách #<span class="item-number"></span></h6>
            <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeBookItem(this)">
                <i class="fas fa-trash"></i>
            </button>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Chọn sách <span class="text-danger">*</span></label>
                    <select class="form-select book-select" name="items[INDEX][book_id]" required>
                        <option value="">Chọn sách...</option>
                        @foreach($books as $book)
                            <option value="{{ $book->id }}" data-price="{{ $book->price }}">
                                {{ $book->title }} - {{ $book->author }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Số lượng <span class="text-danger">*</span></label>
                    <input type="number" class="form-control quantity-input" 
                           name="items[INDEX][quantity]" min="1" value="1" required>
                </div>
            </div>
            <div class="col-md-3">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Đơn giá <span class="text-danger">*</span></label>
                    <input type="number" class="form-control price-input" 
                           name="items[INDEX][unit_price]" min="0" step="1000" required>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Thành tiền</label>
                    <input type="text" class="form-control total-price" readonly>
                </div>
            </div>
        </div>
    </div>
</template>

@endsection

@push('scripts')
<script>
let itemIndex = 0;

function addBookItem() {
    const template = document.getElementById('bookItemTemplate');
    const container = document.getElementById('bookItems');
    const noItemsMessage = document.getElementById('noItemsMessage');
    
    // Ẩn thông báo không có item
    noItemsMessage.style.display = 'none';
    
    // Clone template
    const clone = template.content.cloneNode(true);
    const itemDiv = clone.querySelector('.book-item');
    
    // Cập nhật index
    itemDiv.dataset.index = itemIndex;
    itemDiv.querySelector('.item-number').textContent = itemIndex + 1;
    
    // Cập nhật name attributes
    itemDiv.querySelectorAll('[name*="INDEX"]').forEach(input => {
        input.name = input.name.replace('INDEX', itemIndex);
    });
    
    // Thêm event listeners
    const bookSelect = itemDiv.querySelector('.book-select');
    const quantityInput = itemDiv.querySelector('.quantity-input');
    const priceInput = itemDiv.querySelector('.price-input');
    
    bookSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption.value) {
            priceInput.value = selectedOption.dataset.price;
            calculateItemTotal(itemDiv);
        }
    });
    
    quantityInput.addEventListener('input', () => calculateItemTotal(itemDiv));
    priceInput.addEventListener('input', () => calculateItemTotal(itemDiv));
    
    // Thêm vào container
    container.appendChild(clone);
    itemIndex++;
    
    updateSummary();
    updateSubmitButton();
}

function removeBookItem(button) {
    const itemDiv = button.closest('.book-item');
    itemDiv.remove();
    
    // Cập nhật số thứ tự
    document.querySelectorAll('.book-item').forEach((item, index) => {
        item.querySelector('.item-number').textContent = index + 1;
    });
    
    // Hiển thị thông báo nếu không còn item nào
    if (document.querySelectorAll('.book-item').length === 0) {
        document.getElementById('noItemsMessage').style.display = 'block';
    }
    
    updateSummary();
    updateSubmitButton();
}

function calculateItemTotal(itemDiv) {
    const quantity = parseInt(itemDiv.querySelector('.quantity-input').value) || 0;
    const price = parseInt(itemDiv.querySelector('.price-input').value) || 0;
    const total = quantity * price;
    
    itemDiv.querySelector('.total-price').value = total.toLocaleString('vi-VN') + 'đ';
    
    updateSummary();
}

function updateSummary() {
    let totalBooks = 0;
    let totalQuantity = 0;
    let totalAmount = 0;
    
    document.querySelectorAll('.book-item').forEach(item => {
        const quantity = parseInt(item.querySelector('.quantity-input').value) || 0;
        const price = parseInt(item.querySelector('.price-input').value) || 0;
        
        totalBooks++;
        totalQuantity += quantity;
        totalAmount += quantity * price;
    });
    
    document.getElementById('totalBooks').textContent = totalBooks;
    document.getElementById('totalQuantity').textContent = totalQuantity;
    document.getElementById('totalAmount').textContent = totalAmount.toLocaleString('vi-VN') + 'đ';
}

function updateSubmitButton() {
    const submitBtn = document.getElementById('submitBtn');
    const hasItems = document.querySelectorAll('.book-item').length > 0;
    submitBtn.disabled = !hasItems;
}

// Form validation
document.getElementById('invoiceForm').addEventListener('submit', function(e) {
    const items = document.querySelectorAll('.book-item');
    if (items.length === 0) {
        e.preventDefault();
        alert('Vui lòng thêm ít nhất một sách vào phiếu!');
        return false;
    }
    
    // Kiểm tra từng item
    let isValid = true;
    items.forEach(item => {
        const bookId = item.querySelector('.book-select').value;
        const quantity = item.querySelector('.quantity-input').value;
        const price = item.querySelector('.price-input').value;
        
        if (!bookId || !quantity || !price) {
            isValid = false;
        }
    });
    
    if (!isValid) {
        e.preventDefault();
        alert('Vui lòng điền đầy đủ thông tin cho tất cả sách!');
        return false;
    }
});
</script>
@endpush 