@extends('layouts.app')

@section('title', 'Chỉnh sửa sách - ' . $book->title . ' - BookStore')

@section('content')
<style>
.edit-book-container {
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
    padding: 80px 0;
    margin-bottom: 50px;
    position: relative;
    overflow: hidden;
}

.edit-book-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="edit-grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="50" cy="10" r="0.5" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23edit-grain)"/></svg>');
    opacity: 0.3;
}

.edit-book-content {
    position: relative;
    z-index: 2;
}

.edit-book-title {
    font-size: clamp(2.5rem, 5vw, 3.5rem);
    font-weight: 800;
    color: var(--white);
    margin-bottom: 1rem;
    line-height: 1.2;
}

.edit-book-subtitle {
    font-size: 1.2rem;
    color: rgba(255,255,255,0.9);
    margin-bottom: 0;
}

.form-container {
    background: var(--white);
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-heavy);
    padding: 3rem;
    margin-bottom: 3rem;
    position: relative;
    overflow: hidden;
}

.form-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
}

.form-title {
    font-size: 2rem;
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 2rem;
    text-align: center;
    position: relative;
}

.form-title::after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 4px;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    border-radius: 2px;
}

.current-book-info {
    background: var(--bg-light);
    border-radius: var(--border-radius);
    padding: 2rem;
    margin-bottom: 2rem;
    border-left: 4px solid var(--primary-color);
}

.current-book-title {
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 1rem;
}

.current-book-details {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
}

.current-book-detail {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--text-light);
    font-size: 0.9rem;
}

.current-book-detail i {
    color: var(--primary-color);
    width: 16px;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-label {
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 0.75rem;
    display: block;
    font-size: 0.95rem;
}

.form-control {
    width: 100%;
    padding: 1rem 1.5rem;
    border: 2px solid #e2e8f0;
    border-radius: 15px;
    font-size: 1rem;
    transition: var(--transition);
    background: var(--bg-light);
}

.form-control:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    background: var(--white);
}

.form-control.error {
    border-color: #ef4444;
    box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
}

.form-text {
    font-size: 0.85rem;
    color: var(--text-light);
    margin-top: 0.5rem;
}

.form-control:focus + .form-text {
    color: var(--primary-color);
}

.file-upload-container {
    position: relative;
    border: 2px dashed #e2e8f0;
    border-radius: 15px;
    padding: 2rem;
    text-align: center;
    transition: var(--transition);
    background: var(--bg-light);
    cursor: pointer;
}

.file-upload-container:hover {
    border-color: var(--primary-color);
    background: rgba(102, 126, 234, 0.05);
}

.file-upload-container.dragover {
    border-color: var(--primary-color);
    background: rgba(102, 126, 234, 0.1);
}

.file-upload-icon {
    font-size: 3rem;
    color: var(--text-light);
    margin-bottom: 1rem;
}

.file-upload-text {
    color: var(--text-dark);
    font-weight: 500;
    margin-bottom: 0.5rem;
}

.file-upload-hint {
    color: var(--text-light);
    font-size: 0.9rem;
}

.file-input {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    cursor: pointer;
}

.current-image-container {
    margin-top: 1rem;
    text-align: center;
}

.current-image {
    max-width: 200px;
    max-height: 200px;
    border-radius: 10px;
    box-shadow: var(--shadow-light);
    margin-bottom: 1rem;
}

.current-image-label {
    color: var(--text-light);
    font-size: 0.9rem;
    font-weight: 500;
}

.preview-container {
    margin-top: 1rem;
    display: none;
}

.preview-image {
    max-width: 200px;
    max-height: 200px;
    border-radius: 10px;
    box-shadow: var(--shadow-light);
}

.form-actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
    margin-top: 3rem;
    flex-wrap: wrap;
}

.action-btn {
    padding: 1rem 2.5rem;
    border-radius: 15px;
    font-weight: 600;
    text-decoration: none;
    transition: var(--transition);
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 1rem;
    border: none;
    cursor: pointer;
    position: relative;
    overflow: hidden;
}

.action-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: rgba(255,255,255,0.1);
    transition: var(--transition);
}

.action-btn:hover::before {
    left: 0;
}

.btn-primary {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: var(--white);
    box-shadow: var(--shadow-medium);
}

.btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-heavy);
    color: var(--white);
}

.btn-secondary {
    background: var(--bg-light);
    color: var(--text-dark);
    border: 2px solid #e2e8f0;
}

.btn-secondary:hover {
    background: var(--primary-color);
    color: var(--white);
    border-color: var(--primary-color);
    transform: translateY(-3px);
    box-shadow: var(--shadow-medium);
    text-decoration: none;
}

.btn-danger {
    background: #ef4444;
    color: var(--white);
    box-shadow: var(--shadow-light);
}

.btn-danger:hover {
    background: #dc2626;
    color: var(--white);
    transform: translateY(-3px);
    box-shadow: var(--shadow-medium);
}

.alert {
    border-radius: var(--border-radius);
    border: none;
    box-shadow: var(--shadow-light);
    padding: 1.5rem;
    margin-bottom: 2rem;
    position: relative;
    overflow: hidden;
}

.alert::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 100%;
    background: currentColor;
}

.alert-danger {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: var(--white);
}

.alert-danger ul {
    margin: 0;
    padding-left: 1.5rem;
}

.alert-danger li {
    margin-bottom: 0.5rem;
}

.alert-danger li:last-child {
    margin-bottom: 0;
}

/* Responsive Design */
@media (max-width: 768px) {
    .edit-book-container {
        padding: 60px 0;
    }
    
    .form-container {
        padding: 2rem;
    }
    
    .form-grid {
        grid-template-columns: 1fr;
    }
    
    .current-book-details {
        grid-template-columns: 1fr;
    }
    
    .form-actions {
        flex-direction: column;
        align-items: center;
    }
    
    .action-btn {
        width: 100%;
        max-width: 300px;
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .form-container {
        padding: 1.5rem;
    }
    
    .file-upload-container {
        padding: 1.5rem;
    }
    
    .current-book-info {
        padding: 1.5rem;
    }
}

/* Animations */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.form-container {
    animation: fadeInUp 0.8s ease-out;
}

.current-book-info {
    animation: fadeInUp 0.6s ease-out;
}

.form-group {
    animation: fadeInUp 0.6s ease-out;
}

.form-group:nth-child(1) { animation-delay: 0.1s; }
.form-group:nth-child(2) { animation-delay: 0.2s; }
.form-group:nth-child(3) { animation-delay: 0.3s; }
.form-group:nth-child(4) { animation-delay: 0.4s; }
.form-group:nth-child(5) { animation-delay: 0.5s; }
.form-group:nth-child(6) { animation-delay: 0.6s; }
.form-group:nth-child(7) { animation-delay: 0.7s; }
.form-group:nth-child(8) { animation-delay: 0.8s; }

/* Loading Animation */
.loading-spinner {
    display: inline-block;
    width: 20px;
    height: 20px;
    border: 3px solid rgba(255,255,255,.3);
    border-radius: 50%;
    border-top-color: #fff;
    animation: spin 1s ease-in-out infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}
</style>

<!-- Edit Book Header -->
<section class="edit-book-container">
    <div class="container">
        <div class="edit-book-content text-center">
            <h1 class="edit-book-title">Chỉnh sửa sách</h1>
            <p class="edit-book-subtitle">Cập nhật thông tin cho cuốn sách "{{ $book->title }}"</p>
        </div>
    </div>
</section>

<!-- Form Container -->
<section>
    <div class="container">
        <div class="form-container">
            <h2 class="form-title">
                <i class="fas fa-edit me-2"></i>
                Thông tin sách hiện tại
            </h2>
            
            <!-- Current Book Info -->
            <div class="current-book-info">
                <h3 class="current-book-title">{{ $book->title }}</h3>
                <div class="current-book-details">
                    <div class="current-book-detail">
                        <i class="fas fa-user"></i>
                        <span>{{ $book->author }}</span>
                    </div>
                    <div class="current-book-detail">
                        <i class="fas fa-tag"></i>
                        <span>{{ number_format($book->price) }} VNĐ</span>
                    </div>
                    @if($book->category)
                    <div class="current-book-detail">
                        <i class="fas fa-tags"></i>
                        <span>{{ $book->category->name }}</span>
                    </div>
                    @endif
                    <div class="current-book-detail">
                        <i class="fas fa-clock"></i>
                        <span>Cập nhật: {{ $book->updated_at->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
            </div>
            
    @if($errors->any())
        <div class="alert alert-danger">
                    <h5 class="mb-2">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Có lỗi xảy ra
                    </h5>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
            
            <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data" id="editBookForm">
        @csrf
        @method('PUT')
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="title" class="form-label">
                            <i class="fas fa-book me-1"></i>
                            Tiêu đề sách *
                        </label>
                        <input type="text" 
                               id="title" 
                               name="title" 
                               class="form-control @error('title') error @enderror" 
                               value="{{ old('title', $book->title) }}"
                               placeholder="Nhập tiêu đề sách"
                               required>
                        <div class="form-text">Tiêu đề sách sẽ hiển thị cho người dùng</div>
                        @error('title')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="author" class="form-label">
                            <i class="fas fa-user me-1"></i>
                            Tác giả *
                        </label>
                        <input type="text" 
                               id="author" 
                               name="author" 
                               class="form-control @error('author') error @enderror" 
                               value="{{ old('author', $book->author) }}"
                               placeholder="Nhập tên tác giả"
                               required>
                        <div class="form-text">Tên đầy đủ của tác giả</div>
                        @error('author')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="price" class="form-label">
                            <i class="fas fa-tag me-1"></i>
                            Giá bán (VNĐ) *
                        </label>
                        <input type="number" 
                               id="price" 
                               name="price" 
                               class="form-control @error('price') error @enderror" 
                               value="{{ old('price', $book->price) }}"
                               placeholder="Nhập giá bán"
                               min="0"
                               required>
                        <div class="form-text">Giá bán tính bằng VNĐ</div>
                        @error('price')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="category_id" class="form-label">
                            <i class="fas fa-tags me-1"></i>
                            Danh mục *
                        </label>
                        <select id="category_id" 
                                name="category_id" 
                                class="form-control @error('category_id') error @enderror" 
                                required>
                            <option value="">Chọn danh mục</option>
                            @foreach($categories ?? [] as $category)
                                <option value="{{ $category->id }}" 
                                        {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text">Chọn danh mục phù hợp cho sách</div>
                        @error('category_id')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="isbn" class="form-label">
                            <i class="fas fa-hashtag me-1"></i>
                            ISBN
                        </label>
                        <input type="text" 
                               id="isbn" 
                               name="isbn" 
                               class="form-control @error('isbn') error @enderror" 
                               value="{{ old('isbn', $book->isbn) }}"
                               placeholder="Nhập mã ISBN">
                        <div class="form-text">Mã ISBN của sách (không bắt buộc)</div>
                        @error('isbn')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="published_date" class="form-label">
                            <i class="fas fa-calendar me-1"></i>
                            Ngày xuất bản
                        </label>
                        <input type="date" 
                               id="published_date" 
                               name="published_date" 
                               class="form-control @error('published_date') error @enderror" 
                               value="{{ old('published_date', $book->published_date ? $book->published_date->format('Y-m-d') : '') }}">
                        <div class="form-text">Ngày xuất bản của sách</div>
                        @error('published_date')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="description" class="form-label">
                        <i class="fas fa-info-circle me-1"></i>
                        Mô tả
                    </label>
                    <textarea id="description" 
                              name="description" 
                              class="form-control @error('description') error @enderror" 
                              rows="5"
                              placeholder="Nhập mô tả về sách">{{ old('description', $book->description) }}</textarea>
                    <div class="form-text">Mô tả chi tiết về nội dung sách</div>
                    @error('description')
                        <div class="form-text text-danger">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-image me-1"></i>
                        Hình ảnh sách
                    </label>
                    
                    @if($book->image)
                    <div class="current-image-container">
                        <img src="{{ $book->image_url }}" alt="Current image" class="current-image">
                        <div class="current-image-label">Hình ảnh hiện tại</div>
        </div>
            @endif
                    
                    <div class="file-upload-container" id="fileUploadContainer">
                        <div class="file-upload-icon">
                            <i class="fas fa-cloud-upload-alt"></i>
        </div>
                        <div class="file-upload-text">Kéo thả file hoặc click để chọn hình ảnh mới</div>
                        <div class="file-upload-hint">Hỗ trợ: JPG, PNG, GIF (Tối đa 5MB) - Để trống nếu không muốn thay đổi</div>
                        <input type="file" 
                               name="image" 
                               class="file-input @error('image') error @enderror" 
                               accept="image/*">
        </div>
                    <div class="preview-container" id="previewContainer">
                        <img src="" alt="Preview" class="preview-image" id="previewImage">
        </div>
                    @error('image')
                        <div class="form-text text-danger">{{ $message }}</div>
                    @enderror
        </div>
                
                <div class="form-actions">
                    <button type="submit" class="action-btn btn-primary" id="submitBtn">
                        <i class="fas fa-save"></i>
                        Cập nhật sách
                    </button>
                    <a href="{{ route('books.show', $book->id) }}" class="action-btn btn-secondary">
                        <i class="fas fa-eye"></i>
                        Xem chi tiết
                    </a>
                    <a href="{{ route('books.index') }}" class="action-btn btn-secondary">
                        <i class="fas fa-arrow-left"></i>
                        Quay lại
                    </a>
        </div>
            </form>
        </div>
        </div>
</section>

<script>
// File upload preview
const fileInput = document.querySelector('.file-input');
const fileUploadContainer = document.querySelector('#fileUploadContainer');
const previewContainer = document.querySelector('#previewContainer');
const previewImage = document.querySelector('#previewImage');

fileInput.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                previewContainer.style.display = 'block';
                fileUploadContainer.style.borderColor = '#10b981';
                fileUploadContainer.style.background = 'rgba(16, 185, 129, 0.1)';
            };
            reader.readAsDataURL(file);
        } else {
            alert('Vui lòng chọn file hình ảnh hợp lệ');
            fileInput.value = '';
        }
    } else {
        previewContainer.style.display = 'none';
        fileUploadContainer.style.borderColor = '#e2e8f0';
        fileUploadContainer.style.background = 'var(--bg-light)';
    }
});

// Drag and drop functionality
fileUploadContainer.addEventListener('dragover', function(e) {
    e.preventDefault();
    this.classList.add('dragover');
});

fileUploadContainer.addEventListener('dragleave', function(e) {
    e.preventDefault();
    this.classList.remove('dragover');
});

fileUploadContainer.addEventListener('drop', function(e) {
    e.preventDefault();
    this.classList.remove('dragover');
    
    const files = e.dataTransfer.files;
    if (files.length > 0) {
        fileInput.files = files;
        fileInput.dispatchEvent(new Event('change'));
    }
});

// Form validation
const form = document.getElementById('editBookForm');
const submitBtn = document.getElementById('submitBtn');

form.addEventListener('submit', function(e) {
    const requiredFields = form.querySelectorAll('[required]');
    let isValid = true;
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            field.classList.add('error');
            isValid = false;
        } else {
            field.classList.remove('error');
        }
    });
    
    if (!isValid) {
        e.preventDefault();
        alert('Vui lòng điền đầy đủ thông tin bắt buộc');
        return;
    }
    
    // Show loading state
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<span class="loading-spinner"></span> Đang cập nhật...';
    submitBtn.disabled = true;
    
    // Re-enable after 5 seconds (fallback)
    setTimeout(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }, 5000);
});

// Real-time validation
form.querySelectorAll('input, select, textarea').forEach(field => {
    field.addEventListener('blur', function() {
        if (this.hasAttribute('required') && !this.value.trim()) {
            this.classList.add('error');
        } else {
            this.classList.remove('error');
        }
    });
    
    field.addEventListener('input', function() {
        if (this.classList.contains('error') && this.value.trim()) {
            this.classList.remove('error');
        }
    });
});

// Auto-save draft (optional)
let autoSaveTimer;
form.querySelectorAll('input, select, textarea').forEach(field => {
    field.addEventListener('input', function() {
        clearTimeout(autoSaveTimer);
        autoSaveTimer = setTimeout(() => {
            // Save form data to localStorage
            const formData = new FormData(form);
            const data = {};
            for (let [key, value] of formData.entries()) {
                data[key] = value;
            }
            localStorage.setItem('editBookFormDraft', JSON.stringify(data));
        }, 2000);
    });
});

// Load draft on page load
window.addEventListener('load', function() {
    const draft = localStorage.getItem('editBookFormDraft');
    if (draft) {
        const data = JSON.parse(draft);
        Object.keys(data).forEach(key => {
            const field = form.querySelector(`[name="${key}"]`);
            if (field && !field.value) {
                field.value = data[key];
            }
        });
    }
});

// Clear draft on successful submission
form.addEventListener('submit', function() {
    localStorage.removeItem('editBookFormDraft');
});

// Confirm before leaving with unsaved changes
window.addEventListener('beforeunload', function(e) {
    const formData = new FormData(form);
    let hasChanges = false;
    
    // Check if any field has changed from original values
    const originalValues = {
        title: '{{ $book->title }}',
        author: '{{ $book->author }}',
        price: '{{ $book->price }}',
        category_id: '{{ $book->category_id }}',
        isbn: '{{ $book->isbn }}',
        published_date: '{{ $book->published_date ? $book->published_date->format('Y-m-d') : '' }}',
        description: '{{ $book->description }}'
    };
    
    for (let [key, value] of formData.entries()) {
        if (originalValues[key] !== value) {
            hasChanges = true;
            break;
        }
    }
    
    if (hasChanges) {
        e.preventDefault();
        e.returnValue = 'Bạn có chắc chắn muốn rời khỏi trang? Các thay đổi chưa lưu sẽ bị mất.';
        return e.returnValue;
    }
});
</script>
@endsection 