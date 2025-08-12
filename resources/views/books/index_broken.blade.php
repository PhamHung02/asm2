@extends('layouts.app')

@section('title', 'Danh sách sách - BookStore')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Danh sách sách</h1>
            
            <!-- Search Form -->
            <form method="GET" action="{{ route('books.index') }}" class="mb-4">
                <div class="row">
                    <div class="col-md-6">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Tìm kiếm sách..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-4">
                        <select name="category" class="form-control">
                            <option value="">Tất cả danh mục</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Tìm kiếm</button>
                    </div>
                </div>
            </form>

            <!-- Books Grid -->
            <div class="row">
                @forelse($books as $book)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            @if($book->image)
                                <img src="{{ asset('storage/' . $book->image) }}" class="card-img-top" alt="{{ $book->title }}" style="height: 250px; object-fit: cover;">
                            @else
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 250px;">
                                    <i class="fas fa-book fa-3x text-muted"></i>
                                </div>
                            @endif
                            
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">{{ $book->title }}</h5>
                                <p class="card-text text-muted">{{ $book->author }}</p>
                                @if($book->description)
                                    <p class="card-text">{{ Str::limit($book->description, 100) }}</p>
                                @endif
                                <p class="card-text"><strong>{{ number_format($book->price) }} VNĐ</strong></p>
                                @if($book->category)
                                    <span class="badge bg-primary mb-2">{{ $book->category->name }}</span>
                                @endif
                                
                                <div class="mt-auto">
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('books.show', $book->id) }}" class="btn btn-outline-primary btn-sm flex-fill">
                                            <i class="fas fa-eye"></i> Chi tiết
                                        </a>
                                        @auth
                                            <button onclick="addToCart({{ $book->id }}, '{{ $book->title }}')" class="btn btn-success btn-sm flex-fill">
                                                <i class="fas fa-shopping-cart"></i> Thêm vào giỏ
                                            </button>
                                        @endauth
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center py-5">
                            <i class="fas fa-book-open fa-3x text-muted mb-3"></i>
                            <h4>Không tìm thấy sách nào</h4>
                            <p class="text-muted">Hãy thử tìm kiếm với từ khóa khác.</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($books->hasPages())
                <div class="d-flex justify-content-center">
                    {{ $books->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<script>
// Add to cart function
function addToCart(bookId, bookTitle) {
    // Check if user is logged in
    const isLoggedIn = {{ auth()->check() ? 'true' : 'false' }};
    
    if (!isLoggedIn) {
        alert('Vui lòng đăng nhập để thêm sách vào giỏ hàng!');
        window.location.href = '{{ route("login") }}';
        return;
    }
    
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    
    // Check if book already exists in cart
    const existingItem = cart.find(item => item.id === bookId);
    
    if (existingItem) {
        existingItem.quantity += 1;
        showNotification(`Đã tăng số lượng "${bookTitle}" trong giỏ hàng!`, 'success');
    } else {
        cart.push({
            id: bookId,
            title: bookTitle,
            quantity: 1
        });
        showNotification(`Đã thêm "${bookTitle}" vào giỏ hàng!`, 'success');
    }
    
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartBadge();
}

// Update cart badge function
function updateCartBadge() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    
    const cartBadge = document.getElementById('cart-badge');
    if (cartBadge) {
        cartBadge.textContent = totalItems;
        if (totalItems === 0) {
            cartBadge.style.display = 'none';
        } else {
            cartBadge.style.display = 'inline';
        }
    }
}

// Show notification function
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type === 'success' ? 'success' : type === 'warning' ? 'warning' : 'info'} alert-dismissible fade show position-fixed`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 3000);
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    updateCartBadge();
});
</script>
@endsection
}

.search-btn {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: var(--white);
    border: none;
    padding: 1rem 2rem;
    border-radius: 15px;
    font-weight: 600;
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 0.5rem;
    box-shadow: var(--shadow-light);
}

.search-btn:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-medium);
    color: var(--white);
}

.clear-btn {
    background: var(--bg-light);
    color: var(--text-dark);
    border: 2px solid #e2e8f0;
    padding: 1rem 2rem;
    border-radius: 15px;
    font-weight: 600;
    transition: var(--transition);
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.clear-btn:hover {
    background: var(--primary-color);
    color: var(--white);
    border-color: var(--primary-color);
    text-decoration: none;
}

.filters-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    flex-wrap: wrap;
    gap: 1rem;
}

.results-info {
    color: var(--text-light);
    font-weight: 500;
}

.sort-controls {
    display: flex;
    gap: 1rem;
    align-items: center;
}

.sort-select {
    padding: 0.75rem 1rem;
    border: 2px solid #e2e8f0;
    border-radius: 10px;
    background: var(--white);
    color: var(--text-dark);
    font-weight: 500;
    transition: var(--transition);
}

.sort-select:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.view-toggle {
    display: flex;
    gap: 0.5rem;
    background: var(--bg-light);
    padding: 0.25rem;
    border-radius: 10px;
}

.view-btn {
    padding: 0.5rem;
    border: none;
    background: transparent;
    color: var(--text-light);
    border-radius: 8px;
    transition: var(--transition);
    cursor: pointer;
}

.view-btn.active {
    background: var(--white);
    color: var(--primary-color);
    box-shadow: var(--shadow-light);
}

.book-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 2rem;
    margin-bottom: 3rem;
}

.book-grid.list-view {
    grid-template-columns: 1fr;
}

.book-card {
    background: var(--white);
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-light);
    transition: var(--transition);
    overflow: hidden;
    height: 100%;
    position: relative;
}

.book-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    transform: scaleX(0);
    transition: var(--transition);
}

.book-card:hover::before {
    transform: scaleX(1);
}

.book-card:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-heavy);
}

.book-image-container {
    position: relative;
    overflow: hidden;
    height: 320px;
}

.book-grid.list-view .book-image-container {
    height: 200px;
    width: 150px;
    float: left;
    margin-right: 1.5rem;
}

.book-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: var(--transition);
}

.book-card:hover .book-image {
    transform: scale(1.1);
}

.book-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.8), rgba(118, 75, 162, 0.8));
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: var(--transition);
}

.book-card:hover .book-overlay {
    opacity: 1;
}

.book-overlay-btn {
    background: var(--white);
    color: var(--primary-color);
    border: none;
    padding: 0.75rem 1.5rem;
    border-radius: 25px;
    font-weight: 600;
    text-decoration: none;
    transition: var(--transition);
}

.book-overlay-btn:hover {
    transform: scale(1.1);
    color: var(--primary-color);
}

.book-info {
    padding: 1.5rem;
}

.book-grid.list-view .book-info {
    overflow: hidden;
}

.book-title {
    font-size: 1.3rem;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 0.75rem;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.book-author {
    color: var(--text-light);
    font-size: 1rem;
    margin-bottom: 1rem;
    font-weight: 500;
}

.book-description {
    color: var(--text-light);
    font-size: 0.9rem;
    line-height: 1.6;
    margin-bottom: 1rem;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.book-grid.list-view .book-description {
    -webkit-line-clamp: 2;
}

.book-price {
    font-size: 1.4rem;
    font-weight: 700;
    color: #e53e3e;
    margin-bottom: 1rem;
}

.category-badge {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: var(--white);
    padding: 0.4rem 1rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
    display: inline-block;
    margin-bottom: 1rem;
}

.book-actions {
    display: flex;
    gap: 0.75rem;
    margin-top: 1rem;
}

.book-btn {
    flex: 1;
    padding: 0.75rem;
    border-radius: 10px;
    text-decoration: none;
    text-align: center;
    font-weight: 500;
    transition: var(--transition);
    font-size: 0.9rem;
}

.book-btn-primary {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: var(--white);
}

.book-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-medium);
    color: var(--white);
}

.book-btn-secondary {
    background: var(--bg-light);
    color: var(--text-dark);
    border: 2px solid #e2e8f0;
}

.book-btn-secondary:hover {
    background: var(--primary-color);
    color: var(--white);
    border-color: var(--primary-color);
}

.book-btn-danger {
    background: #ef4444;
    color: var(--white);
    border: none;
}

.book-btn-danger:hover {
    background: #dc2626;
    color: var(--white);
    transform: translateY(-2px);
    box-shadow: var(--shadow-medium);
}

.empty-state {
    text-align: center;
    padding: 4rem 2rem;
    background: var(--white);
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-light);
}

.empty-icon {
    font-size: 4rem;
    color: var(--text-light);
    margin-bottom: 1rem;
}

.empty-title {
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 0.5rem;
}

.empty-text {
    color: var(--text-light);
    margin-bottom: 2rem;
}

.pagination-wrapper {
    display: flex;
    justify-content: center;
    margin-top: 3rem;
}

.pagination {
    display: flex;
    gap: 0.5rem;
    align-items: center;
}

.page-link {
    padding: 0.75rem 1rem;
    border: 2px solid #e2e8f0;
    border-radius: 10px;
    color: var(--text-dark);
    text-decoration: none;
    font-weight: 500;
    transition: var(--transition);
    background: var(--white);
}

.page-link:hover {
    border-color: var(--primary-color);
    color: var(--primary-color);
    text-decoration: none;
}

.page-item.active .page-link {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: var(--white);
    border-color: var(--primary-color);
}

.page-item.disabled .page-link {
    color: var(--text-light);
    border-color: #e2e8f0;
    cursor: not-allowed;
}

/* Responsive Design */
@media (max-width: 768px) {
    .hero-banner {
        padding: 60px 0;
    }
    
    .search-form {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    
    .filters-section {
        flex-direction: column;
        align-items: stretch;
    }
    
    .sort-controls {
        justify-content: space-between;
    }
    
    .book-grid {
        grid-template-columns: 1fr;
    }
    
    .book-grid.list-view .book-image-container {
        float: none;
        width: 100%;
        height: 200px;
        margin-right: 0;
        margin-bottom: 1rem;
    }
    
    .book-actions {
        flex-direction: column;
    }
}

@media (max-width: 480px) {
    .search-section {
        padding: 1.5rem;
    }
    
    .sort-controls {
        flex-direction: column;
        gap: 1rem;
    }
    
    .view-toggle {
        align-self: center;
    }
}

/* Loading Animation */
.loading-spinner {
    display: inline-block;
    width: 20px;
    height: 20px;
    border: 3px solid rgba(102, 126, 234, 0.3);
    border-radius: 50%;
    border-top-color: var(--primary-color);
    animation: spin 1s ease-in-out infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

/* Sidebar Styles */
.books-sidebar {
    background: var(--white);
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-light);
    padding: 0;
    position: sticky;
    top: 2rem;
    margin-bottom: 2rem;
}

.sidebar-section {
    padding: 1.5rem;
    border-bottom: 1px solid #e2e8f0;
}

.sidebar-section:last-child {
    border-bottom: none;
}

.sidebar-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
}

.quick-nav {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.nav-item {
    display: flex;
    align-items: center;
    padding: 0.75rem 1rem;
    border-radius: 8px;
    color: var(--text-dark);
    text-decoration: none;
    transition: var(--transition);
    position: relative;
}

.nav-item:hover {
    background: var(--bg-light);
    color: var(--primary-color);
    text-decoration: none;
}

.nav-item.active {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: var(--white);
}

.nav-item i {
    width: 20px;
    margin-right: 0.75rem;
}

.nav-item .badge {
    background: #ef4444;
    color: var(--white);
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
    border-radius: 10px;
    margin-left: auto;
    min-width: 20px;
    text-align: center;
}

.category-list, .price-filter, .author-list {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.category-item, .price-item, .author-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.5rem 0.75rem;
    border-radius: 6px;
    color: var(--text-dark);
    text-decoration: none;
    transition: var(--transition);
    font-size: 0.9rem;
}

.category-item:hover, .price-item:hover, .author-item:hover {
    background: var(--bg-light);
    color: var(--primary-color);
    text-decoration: none;
}

.category-item.active, .price-item.active {
    background: rgba(102, 126, 234, 0.1);
    color: var(--primary-color);
    font-weight: 600;
}

.category-count {
    background: var(--bg-light);
    color: var(--text-light);
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
    border-radius: 10px;
    min-width: 25px;
    text-align: center;
}

.category-item.active .category-count {
    background: var(--primary-color);
    color: var(--white);
}

.clear-all-filters {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0.75rem;
    background: #fef2f2;
    color: #dc2626;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 600;
    transition: var(--transition);
}

.clear-all-filters:hover {
    background: #dc2626;
    color: var(--white);
    text-decoration: none;
}

/* Fade In Animation */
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

.book-card {
    animation: fadeInUp 0.6s ease-out;
}
</style>

<!-- Hero Banner -->
<section class="hero-banner">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">Danh sách sách</h1>
            <p class="hero-subtitle">Khám phá bộ sưu tập sách phong phú của chúng tôi</p>
        </div>
    </div>
</section>

<!-- Search Section -->
<section class="search-section">
    <div class="container">
        <form method="GET" action="{{ route('books.index') }}" class="search-form">
            <div class="search-group">
                <label for="search">Tìm kiếm sách</label>
                <div class="position-relative">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" 
                           id="search" 
                           name="search" 
                           class="search-input" 
                           placeholder="Nhập tên sách, tác giả..."
                           value="{{ request('search') }}">
                </div>
            </div>
            
            <div class="search-group">
                <label for="category">Danh mục</label>
                <div class="position-relative">
                    <i class="fas fa-tags search-icon"></i>
                    <select id="category" name="category" class="search-input">
                        <option value="">Tất cả danh mục</option>
                        @foreach($categories ?? [] as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="search-btn">
                    <i class="fas fa-search"></i>
                    Tìm kiếm
                </button>
                <a href="{{ route('books.index') }}" class="clear-btn">
                    <i class="fas fa-times"></i>
                    Xóa bộ lọc
                </a>
            </div>
        </form>
    </div>
</section>

<!-- Books Section -->
<section class="books-section">
    <div class="container">
        <div class="row">
            <!-- Sidebar Menu -->
            <div class="col-lg-3 col-md-4">
                <div class="books-sidebar">
                    <!-- Quick Navigation -->
                    <div class="sidebar-section">
                        <h5 class="sidebar-title">
                            <i class="fas fa-compass me-2"></i>
                            Điều hướng nhanh
                        </h5>
                        <div class="quick-nav">
                            <a href="{{ route('home') }}" class="nav-item">
                                <i class="fas fa-home"></i>
                                <span>Trang chủ</span>
                            </a>
                            <a href="{{ route('books.index') }}" class="nav-item active">
                                <i class="fas fa-books"></i>
                                <span>Tất cả sách</span>
                            </a>
                        </div>
                    </div>

                    <!-- Categories Filter -->
                    <div class="sidebar-section">
                        <h5 class="sidebar-title">
                            <i class="fas fa-list me-2"></i>
                            Danh mục sách
                        </h5>
                        <div class="category-list">
                            <a href="{{ route('books.index') }}" 
                               class="category-item {{ !request('category') ? 'active' : '' }}">
                                <span class="category-name">Tất cả danh mục</span>
                                <span class="category-count">{{ $books->total() }}</span>
                            </a>
                            @foreach($categories as $category)
                            <a href="{{ route('books.index', ['category' => $category->id] + request()->query()) }}" 
                               class="category-item {{ request('category') == $category->id ? 'active' : '' }}">
                                <span class="category-name">{{ $category->name }}</span>
                                <span class="category-count">{{ $category->books_count ?? 0 }}</span>
                            </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Price Range Filter -->
                    <div class="sidebar-section">
                        <h5 class="sidebar-title">
                            <i class="fas fa-dollar-sign me-2"></i>
                            Khoảng giá
                        </h5>
                        <div class="price-filter">
                            <div class="price-range">
                                <a href="{{ route('books.index', ['price_range' => 'under-100k'] + request()->except('price_range')) }}" 
                                   class="price-item {{ request('price_range') == 'under-100k' ? 'active' : '' }}">
                                    Dưới 100,000 VNĐ
                                </a>
                                <a href="{{ route('books.index', ['price_range' => '100k-300k'] + request()->except('price_range')) }}" 
                                   class="price-item {{ request('price_range') == '100k-300k' ? 'active' : '' }}">
                                    100,000 - 300,000 VNĐ
                                </a>
                                <a href="{{ route('books.index', ['price_range' => '300k-500k'] + request()->except('price_range')) }}" 
                                   class="price-item {{ request('price_range') == '300k-500k' ? 'active' : '' }}">
                                    300,000 - 500,000 VNĐ
                                </a>
                                <a href="{{ route('books.index', ['price_range' => 'over-500k'] + request()->except('price_range')) }}" 
                                   class="price-item {{ request('price_range') == 'over-500k' ? 'active' : '' }}">
                                    Trên 500,000 VNĐ
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Popular Authors -->
                    <div class="sidebar-section">
                        <h5 class="sidebar-title">
                            <i class="fas fa-user-edit me-2"></i>
                            Tác giả nổi bật
                        </h5>
                        <div class="author-list">
                            @php
                                $popularAuthors = ['Nguyễn Nhật Ánh', 'Tô Hoài', 'Nam Cao', 'Vũ Trọng Phung', 'Ngô Tất Tố'];
                            @endphp
                            @foreach($popularAuthors as $author)
                            <a href="{{ route('books.index', ['search' => $author] + request()->except('search')) }}" 
                               class="author-item">
                                <i class="fas fa-user-circle me-2"></i>
                                {{ $author }}
                            </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Clear Filters -->
                    @if(request()->hasAny(['search', 'category', 'price_range', 'sort']))
                    <div class="sidebar-section">
                        <a href="{{ route('books.index') }}" class="clear-all-filters">
                            <i class="fas fa-times-circle me-2"></i>
                            Xóa tất cả bộ lọc
                        </a>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9 col-md-8">
                <!-- Filters Section -->
                <div class="filters-section">
                    <div class="results-info">
                        <strong>{{ $books->total() }}</strong> sách được tìm thấy
                        @if(request('search'))
                            cho "<strong>{{ request('search') }}</strong>"
                        @endif
                        @if(request('category'))
                            trong danh mục "<strong>{{ $categories->find(request('category'))->name ?? 'Không xác định' }}</strong>"
                        @endif
                    </div>
                    
                    <div class="sort-controls">
                        <select class="sort-select" id="sort-select">
                            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Mới nhất</option>
                            <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Cũ nhất</option>
                            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Giá tăng dần</option>
                            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Giá giảm dần</option>
                            <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Tên A-Z</option>
                            <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Tên Z-A</option>
                        </select>
                        
                        <div class="view-toggle">
                    <button type="button" class="view-btn active" data-view="grid">
                        <i class="fas fa-th"></i>
                    </button>
                    <button type="button" class="view-btn" data-view="list">
                        <i class="fas fa-list"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Books Grid -->
        @if(($books ?? collect())->count() > 0)
        <div class="book-grid" id="books-grid">
            @foreach($books as $book)
            <div class="book-card">
                <div class="book-image-container">
                                            <img src="{{ $book->image_url }}" 
                         alt="{{ $book->title }}" 
                         class="book-image">
                    <div class="book-overlay">
                        <a href="{{ route('books.show', $book->id) }}" class="book-overlay-btn">
                            <i class="fas fa-eye"></i> Xem chi tiết
                        </a>
                    </div>
                </div>
                <div class="book-info">
                    <h3 class="book-title">{{ $book->title }}</h3>
                    <p class="book-author">
                        <i class="fas fa-user me-1"></i>
                        {{ $book->author }}
                    </p>
                    @if($book->description)
                        <p class="book-description">{{ Str::limit($book->description, 120) }}</p>
                    @endif
                    <div class="book-price">
                        <i class="fas fa-tag me-1"></i>
                        {{ number_format($book->price) }} VNĐ
                    </div>
                    @if($book->category)
                        <span class="category-badge">
                            <i class="fas fa-tags me-1"></i>
                            {{ $book->category->name }}
                        </span>
                    @endif
                    <div class="book-actions">
                        <a href="{{ route('books.show', $book->id) }}" class="book-btn book-btn-primary">
                            <i class="fas fa-eye"></i> Chi tiết
                        </a>
                        @auth
                        <button class="book-btn book-btn-secondary" onclick="addToCart({{ $book->id }}, '{{ $book->title }}')">
                            <i class="fas fa-cart-plus"></i> Thêm vào giỏ
                        </button>
                        @endauth
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($books->hasPages())
        <div class="pagination-wrapper">
            {{ $books->appends(request()->query())->links() }}
        </div>
        @endif

        @else
        <!-- Empty State -->
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-books"></i>
            </div>
            <h3 class="empty-title">Không tìm thấy sách nào</h3>
            <p class="empty-text">
                @if(request('search') || request('category'))
                    Không có sách nào phù hợp với bộ lọc của bạn. 
                    <a href="{{ route('books.index') }}" class="text-decoration-none">Xóa bộ lọc</a> để xem tất cả sách.
                @else
                    Chưa có sách nào trong hệ thống. Hãy thêm sách đầu tiên!
                @endif
            </p>
            <a href="{{ route('books.create') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-plus me-2"></i>
                Thêm sách mới
            </a>
        </div>
        @endif
    </div>
</section>

<script>
// View toggle functionality
document.querySelectorAll('.view-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const view = this.dataset.view;
        const grid = document.getElementById('books-grid');
        
        // Update active button
        document.querySelectorAll('.view-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        
        // Update grid class
        if (view === 'list') {
            grid.classList.add('list-view');
        } else {
            grid.classList.remove('list-view');
        }
    });
});

// Sort functionality
document.getElementById('sort-select').addEventListener('change', function() {
    const url = new URL(window.location);
    url.searchParams.set('sort', this.value);
    window.location = url;
});

// Search form enhancement
document.querySelector('.search-form').addEventListener('submit', function(e) {
    const searchInput = document.getElementById('search');
    const categorySelect = document.getElementById('category');
    
    if (!searchInput.value.trim() && !categorySelect.value) {
        e.preventDefault();
        alert('Vui lòng nhập từ khóa tìm kiếm hoặc chọn danh mục');
    }
});

// Auto-submit form when category changes
document.getElementById('category').addEventListener('change', function() {
    if (this.value) {
        this.closest('form').submit();
    }
});

// Loading state for form submission
document.querySelector('.search-form').addEventListener('submit', function() {
    const submitBtn = this.querySelector('.search-btn');
    const originalText = submitBtn.innerHTML;
    
    submitBtn.innerHTML = '<span class="loading-spinner"></span> Đang tìm kiếm...';
    submitBtn.disabled = true;
    
    // Re-enable after 3 seconds (fallback)
    setTimeout(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }, 3000);
});

// Intersection Observer for animations
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

// Observe all book cards
document.querySelectorAll('.book-card').forEach(card => {
    observer.observe(card);
});

// Smooth scroll to top when pagination is clicked
document.querySelectorAll('.pagination a').forEach(link => {
    link.addEventListener('click', function(e) {
        // Don't prevent default, just add smooth scroll
        setTimeout(() => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }, 100);
    });
});



// Add to cart function
function addToCart(bookId, bookTitle) {
    // Check if user is logged in
    const isLoggedIn = {{ auth()->check() ? 'true' : 'false' }};
    
    if (!isLoggedIn) {
        alert('Vui lòng đăng nhập để thêm sách vào giỏ hàng!');
        window.location.href = '{{ route("login") }}';
        return;
    }
    
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    
    // Check if book already exists in cart
    const existingItem = cart.find(item => item.id === bookId);
    
    if (existingItem) {
        existingItem.quantity += 1;
        showNotification(`Đã tăng số lượng "${bookTitle}" trong giỏ hàng!`, 'success');
    } else {
        cart.push({
            id: bookId,
            title: bookTitle,
            quantity: 1
        });
        showNotification(`Đã thêm "${bookTitle}" vào giỏ hàng!`, 'success');
    }
    
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartBadge(); // Update main cart badge if exists
}

// Update main cart badge function
function updateCartBadge() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    
    const cartBadge = document.getElementById('cart-badge');
    if (cartBadge) {
        cartBadge.textContent = totalItems;
        if (totalItems === 0) {
            cartBadge.style.display = 'none';
        } else {
            cartBadge.style.display = 'inline';
        }
    }
}

// Show notification function
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type === 'success' ? 'success' : type === 'warning' ? 'warning' : 'info'} alert-dismissible fade show position-fixed`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 3000);
}

// Initialize cart badge on page load
document.addEventListener('DOMContentLoaded', function() {
    updateCartBadge();
    
    // Update badge when storage changes (from other tabs)
    window.addEventListener('storage', function(e) {
        if (e.key === 'cart') {
            updateCartBadge();
        }
    });
});
</script>

<style>
/* Responsive Styles for Sidebar */
@media (max-width: 768px) {
    .books-sidebar {
        position: static;
        margin-bottom: 1rem;
    }
    
    .sidebar-section {
        padding: 1rem;
    }
    
    .sidebar-title {
        font-size: 1rem;
    }
    
    .nav-item {
        padding: 0.5rem 0.75rem;
    }
    
    .category-item, .price-item, .author-item {
        padding: 0.4rem 0.6rem;
        font-size: 0.85rem;
    }
}

@media (max-width: 576px) {
    .books-sidebar {
        border-radius: 8px;
    }
    
    .sidebar-section {
        padding: 0.75rem;
    }
    
    .quick-nav {
        gap: 0.25rem;
    }
    
    .nav-item {
        padding: 0.5rem;
        font-size: 0.9rem;
    }
    
    .nav-item i {
        width: 16px;
        margin-right: 0.5rem;
    }
}
</style>
@endsection 