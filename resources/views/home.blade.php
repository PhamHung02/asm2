@extends('layouts.app')

@section('title', 'Trang chủ - BookStore')

@section('content')
<style>
/* Fahasa-style Design */
:root {
    --fahasa-red: #d70018;
    --fahasa-orange: #ff6b35;
    --fahasa-yellow: #ffd23f;
    --fahasa-dark: #1a1a1a;
    --fahasa-gray: #f5f5f5;
    --fahasa-light-gray: #e8e8e8;
    --fahasa-text: #333333;
    --fahasa-text-light: #666666;
    --fahasa-white: #ffffff;
    --fahasa-shadow: 0 2px 8px rgba(0,0,0,0.1);
    --fahasa-shadow-hover: 0 4px 16px rgba(0,0,0,0.15);
    --fahasa-border-radius: 8px;
    --fahasa-transition: all 0.3s ease;
}

/* Reset and base styles */
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 0;
    overflow-x: hidden;
    scroll-behavior: smooth;
}

/* Hero Slider */
.hero-slider {
    position: relative;
    height: 500px;
    overflow: hidden;
    margin-bottom: 60px;
}

.slider-container {
    position: relative;
    height: 100%;
}

.slider-slide {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    transition: opacity 0.8s ease-in-out;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}

.slider-slide.active {
    opacity: 1;
}

.slider-content {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    text-align: center;
    color: var(--fahasa-white);
    z-index: 2;
    max-width: 800px;
    width: 90%;
}

.slider-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(215, 0, 24, 0.7) 0%, rgba(255, 107, 53, 0.7) 100%);
    z-index: 1;
}

.slider-title {
    font-size: clamp(2rem, 4vw, 3rem);
    font-weight: 700;
    margin-bottom: 1rem;
    text-shadow: 0 2px 4px rgba(0,0,0,0.3);
}

.slider-subtitle {
    font-size: clamp(1rem, 2vw, 1.2rem);
    margin-bottom: 2rem;
    opacity: 0.9;
    text-shadow: 0 1px 2px rgba(0,0,0,0.3);
}

.slider-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 1rem 2rem;
    background: var(--fahasa-white);
    color: var(--fahasa-red);
    text-decoration: none;
    border-radius: 50px;
    font-weight: 600;
    transition: var(--fahasa-transition);
    box-shadow: var(--fahasa-shadow-hover);
}

.slider-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    color: var(--fahasa-red);
}

/* Slider Navigation */
.slider-nav {
    position: absolute;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 10px;
    z-index: 3;
}

.slider-dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: rgba(255,255,255,0.5);
    cursor: pointer;
    transition: var(--fahasa-transition);
}

.slider-dot.active {
    background: var(--fahasa-white);
    transform: scale(1.2);
}

.slider-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(255,255,255,0.2);
    color: var(--fahasa-white);
    border: none;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    cursor: pointer;
    transition: var(--fahasa-transition);
    z-index: 3;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
}

.slider-arrow:hover {
    background: rgba(255,255,255,0.3);
    transform: translateY(-50%) scale(1.1);
}

.slider-prev {
    left: 20px;
}

.slider-next {
    right: 20px;
}

/* Hero Section */
.hero-section {
    background: linear-gradient(135deg, var(--fahasa-red) 0%, var(--fahasa-orange) 100%);
    color: var(--fahasa-white);
    padding: 100px 0;
    margin-bottom: 60px;
    position: relative;
    overflow: hidden;
}

.hero-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="dots" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="10" cy="10" r="1" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23dots)"/></svg>');
    opacity: 0.3;
}

.hero-content {
    position: relative;
    z-index: 2;
    text-align: center;
}

.hero-title {
    font-size: clamp(2.5rem, 5vw, 4rem);
    font-weight: 800;
    margin-bottom: 1.5rem;
    line-height: 1.2;
    animation: fadeInUp 1s ease-out;
    text-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

.hero-subtitle {
    font-size: clamp(1.1rem, 2vw, 1.4rem);
    opacity: 0.95;
    margin-bottom: 2rem;
    font-weight: 400;
    animation: fadeInUp 1s ease-out 0.2s both;
    max-width: 800px;
    margin-left: auto;
    margin-right: auto;
}

.hero-buttons {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
    justify-content: center;
    animation: fadeInUp 1s ease-out 0.4s both;
}

.hero-btn {
    padding: 1rem 2rem;
    border-radius: 50px;
    font-weight: 600;
    text-decoration: none;
    transition: var(--fahasa-transition);
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    position: relative;
    overflow: hidden;
    font-size: 1rem;
}

.hero-btn-primary {
    background: var(--fahasa-white);
    color: var(--fahasa-red);
    box-shadow: var(--fahasa-shadow-hover);
}

.hero-btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    color: var(--fahasa-red);
}

.hero-btn-secondary {
    background: rgba(255,255,255,0.1);
    color: var(--fahasa-white);
    border: 2px solid rgba(255,255,255,0.3);
    backdrop-filter: blur(10px);
}

.hero-btn-secondary:hover {
    background: rgba(255,255,255,0.2);
    color: var(--fahasa-white);
    transform: translateY(-3px);
    border-color: rgba(255,255,255,0.5);
}

/* Stats Section */
.stats-section {
    background: var(--fahasa-white);
    padding: 60px 0;
    margin-bottom: 60px;
    box-shadow: var(--fahasa-shadow);
    border: 1px solid var(--fahasa-light-gray);
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 2rem;
}

.stat-item {
    text-align: center;
    padding: 2rem;
    border-radius: var(--fahasa-border-radius);
    background: var(--fahasa-gray);
    transition: var(--fahasa-transition);
    border: 1px solid var(--fahasa-light-gray);
}

.stat-item:hover {
    transform: translateY(-5px);
    box-shadow: var(--fahasa-shadow-hover);
    background: var(--fahasa-white);
}

.stat-number {
    font-size: 2.5rem;
    font-weight: 800;
    color: var(--fahasa-red);
    margin-bottom: 0.5rem;
    display: block;
}

.stat-label {
    font-size: 1rem;
    color: var(--fahasa-text-light);
    font-weight: 500;
}

/* Featured Books Section */
.featured-section {
    padding: 60px 0;
    background: var(--fahasa-gray);
    margin-bottom: 60px;
}

.section-header {
    text-align: center;
    margin-bottom: 3rem;
}

.section-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--fahasa-dark);
    margin-bottom: 1rem;
}

.section-subtitle {
    font-size: 1.1rem;
    color: var(--fahasa-text-light);
    max-width: 600px;
    margin: 0 auto;
}

.books-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 2rem;
    margin-bottom: 3rem;
}

.book-card {
    background: var(--fahasa-white);
    border-radius: var(--fahasa-border-radius);
    overflow: hidden;
    box-shadow: var(--fahasa-shadow);
    transition: var(--fahasa-transition);
    border: 1px solid var(--fahasa-light-gray);
}

.book-card:hover {
    transform: translateY(-8px);
    box-shadow: var(--fahasa-shadow-hover);
}

.book-image-container {
    position: relative;
    height: 250px;
    overflow: hidden;
}

.book-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: var(--fahasa-transition);
}

.book-card:hover .book-image {
    transform: scale(1.05);
}

.book-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(215, 0, 24, 0.9);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: var(--fahasa-transition);
}

.book-card:hover .book-overlay {
    opacity: 1;
}

.book-overlay-btn {
    color: var(--fahasa-white);
    text-decoration: none;
    padding: 0.8rem 1.5rem;
    border: 2px solid var(--fahasa-white);
    border-radius: 25px;
    font-weight: 600;
    transition: var(--fahasa-transition);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.book-overlay-btn:hover {
    background: var(--fahasa-white);
    color: var(--fahasa-red);
}

.book-content {
    padding: 1.5rem;
}

.book-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--fahasa-dark);
    margin-bottom: 0.5rem;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.book-author {
    font-size: 0.9rem;
    color: var(--fahasa-text-light);
    margin-bottom: 1rem;
}

.book-price {
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--fahasa-red);
    margin-bottom: 1rem;
}

.book-category {
    display: inline-block;
    background: var(--fahasa-red);
    color: var(--fahasa-white);
    padding: 0.3rem 0.8rem;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: 500;
    margin-bottom: 1rem;
}

.book-actions {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.book-btn {
    flex: 1;
    padding: 0.6rem 1rem;
    border: none;
    border-radius: 5px;
    font-size: 0.9rem;
    font-weight: 500;
    cursor: pointer;
    transition: var(--fahasa-transition);
    text-decoration: none;
    text-align: center;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.3rem;
}

.book-btn-primary {
    background: var(--fahasa-red);
    color: var(--fahasa-white);
}

.book-btn-primary:hover {
    background: #b30015;
    color: var(--fahasa-white);
}

.book-btn-secondary {
    background: var(--fahasa-orange);
    color: var(--fahasa-white);
}

.book-btn-secondary:hover {
    background: #e55a2b;
    color: var(--fahasa-white);
}

.book-btn-outline {
    background: transparent;
    color: var(--fahasa-red);
    border: 1px solid var(--fahasa-red);
}

.book-btn-outline:hover {
    background: var(--fahasa-red);
    color: var(--fahasa-white);
}

/* Categories Section */
.categories-section {
    padding: 60px 0;
    background: var(--fahasa-white);
    margin-bottom: 60px;
}

.categories-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 2rem;
}

.category-card {
    background: var(--fahasa-gray);
    border-radius: var(--fahasa-border-radius);
    padding: 2rem;
    text-align: center;
    transition: var(--fahasa-transition);
    border: 1px solid var(--fahasa-light-gray);
    text-decoration: none;
    color: var(--fahasa-text);
}

.category-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--fahasa-shadow-hover);
    background: var(--fahasa-white);
    color: var(--fahasa-text);
}

.category-icon {
    font-size: 3rem;
    color: var(--fahasa-red);
    margin-bottom: 1rem;
}

.category-name {
    font-size: 1.2rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.category-count {
    font-size: 0.9rem;
    color: var(--fahasa-text-light);
}

/* CTA Section */
.cta-section {
    background: linear-gradient(135deg, var(--fahasa-red) 0%, var(--fahasa-orange) 100%);
    color: var(--fahasa-white);
    padding: 80px 0;
    text-align: center;
    margin-bottom: 60px;
}

.cta-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 1rem;
}

.cta-subtitle {
    font-size: 1.1rem;
    opacity: 0.9;
    margin-bottom: 2rem;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

.cta-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 1rem 2rem;
    background: var(--fahasa-white);
    color: var(--fahasa-red);
    text-decoration: none;
    border-radius: 50px;
    font-weight: 600;
    transition: var(--fahasa-transition);
    box-shadow: var(--fahasa-shadow-hover);
}

.cta-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    color: var(--fahasa-red);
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

/* Responsive Design */
@media (max-width: 768px) {
    .hero-slider {
        height: 400px;
    }
    
    .slider-title {
        font-size: 1.8rem;
    }
    
    .slider-subtitle {
        font-size: 1rem;
    }
    
    .hero-section {
        padding: 60px 0;
    }
    
    .hero-title {
        font-size: 2rem;
    }
    
    .hero-subtitle {
        font-size: 1rem;
    }
    
    .hero-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .hero-btn {
        width: 100%;
        max-width: 300px;
        justify-content: center;
    }
    
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .books-grid {
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    }
    
    .categories-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .slider-arrow {
        width: 40px;
        height: 40px;
        font-size: 1rem;
    }
    
    .slider-prev {
        left: 10px;
    }
    
    .slider-next {
        right: 10px;
    }
}

@media (max-width: 480px) {
    .hero-slider {
        height: 350px;
    }
    
    .slider-title {
        font-size: 1.5rem;
    }
    
    .slider-subtitle {
        font-size: 0.9rem;
    }
    
    .hero-section {
        padding: 40px 0;
    }
    
    .hero-title {
        font-size: 1.8rem;
    }
    
    .hero-subtitle {
        font-size: 0.9rem;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .books-grid {
        grid-template-columns: 1fr;
    }
    
    .categories-grid {
        grid-template-columns: 1fr;
    }
    
    .section-title {
        font-size: 2rem;
    }
    
    .cta-title {
        font-size: 2rem;
    }
}

/* Fix for scroll issues */
html {
    scroll-behavior: smooth;
}

body {
    overflow-x: hidden;
    position: relative;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 1rem;
}

/* Ensure proper stacking context */
.hero-slider,
.hero-section,
.stats-section,
.featured-section,
.categories-section,
.cta-section {
    position: relative;
    z-index: 1;
}
</style>

<!-- Hero Slider -->
<section class="hero-slider">
    <div class="slider-container">
        <!-- Slide 1 -->
        <div class="slider-slide active" style="background-image: url('https://images.unsplash.com/photo-1481627834876-b7833e8f5570?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1920&q=80');">
            <div class="slider-overlay"></div>
            <div class="slider-content">
                <h2 class="slider-title">Khám phá thế giới sách</h2>
                <p class="slider-subtitle">Hàng nghìn cuốn sách hay nhất, mới nhất và đa dạng nhất đang chờ bạn khám phá</p>
                <a href="{{ route('books.index') }}" class="slider-btn">
                    <i class="fas fa-search"></i>
                    Khám phá ngay
                </a>
            </div>
        </div>
        <!-- Slide 2 -->
        <div class="slider-slide" style="background-image: url('https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1920&q=80');">
            <div class="slider-overlay"></div>
            <div class="slider-content">
                <h2 class="slider-title">Sách mới nhất 2024</h2>
                <p class="slider-subtitle">Cập nhật những cuốn sách mới nhất từ các tác giả nổi tiếng trong và ngoài nước</p>
                <a href="{{ route('books.index') }}" class="slider-btn">
                    <i class="fas fa-book-open"></i>
                    Xem sách mới
                </a>
            </div>
        </div>
        <!-- Slide 3 -->
        <div class="slider-slide" style="background-image: url('https://images.unsplash.com/photo-1512820790803-83ca734da794?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1920&q=80');">
            <div class="slider-overlay"></div>
            <div class="slider-content">
                <h2 class="slider-title">Ưu đãi đặc biệt</h2>
                <p class="slider-subtitle">Giảm giá lên đến 50% cho các cuốn sách bán chạy nhất tháng</p>
                <a href="{{ route('books.index') }}" class="slider-btn">
                    <i class="fas fa-tags"></i>
                    Xem ưu đãi
                </a>
            </div>
        </div>
    </div>
    <!-- Slider Navigation -->
    <div class="slider-nav">
        <div class="slider-dot active" data-slide="0"></div>
        <div class="slider-dot" data-slide="1"></div>
        <div class="slider-dot" data-slide="2"></div>
    </div>
    <!-- Slider Arrows -->
    <button class="slider-arrow slider-prev">
        <i class="fas fa-chevron-left"></i>
    </button>
    <button class="slider-arrow slider-next">
        <i class="fas fa-chevron-right"></i>
    </button>
</section>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">
                <i class="fas fa-book-open me-3"></i>
                Khám phá thế giới sách
            </h1>
            <p class="hero-subtitle">Hàng nghìn cuốn sách hay nhất, mới nhất và đa dạng nhất đang chờ bạn khám phá</p>
            <div class="hero-buttons">
                <a href="{{ route('books.index') }}" class="hero-btn hero-btn-primary">
                    <i class="fas fa-search"></i>
                    Khám phá ngay
                </a>
                <a href="{{ route('cart') }}" class="hero-btn hero-btn-secondary">
                    <i class="fas fa-shopping-cart"></i>
                    Xem giỏ hàng
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item">
                <span class="stat-number" data-target="252">0</span>
                <div class="stat-label">Cuốn sách</div>
            </div>
            <div class="stat-item">
                <span class="stat-number" data-target="10">0</span>
                <div class="stat-label">Danh mục</div>
            </div>
            <div class="stat-item">
                <span class="stat-number" data-target="3">0</span>
                <div class="stat-label">Người dùng</div>
            </div>
            <div class="stat-item">
                <span class="stat-number" data-target="24">0</span>
                <div class="stat-label">Hỗ trợ khách hàng</div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Books Section -->
<section class="featured-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Sách nổi bật</h2>
            <p class="section-subtitle">Những cuốn sách được yêu thích nhất và mới nhất trong bộ sưu tập của chúng tôi</p>
        </div>
        
        <div class="books-grid">
            @foreach($featuredBooks as $book)
            <div class="book-card">
                <div class="book-image-container">
                    @if($book->image_url)
                        <img src="{{ $book->image_url }}" 
                             alt="{{ $book->title }}" 
                             class="book-image">
                    @else
                        <div style="display: flex; align-items: center; justify-content: center; height: 100%; background: var(--fahasa-gray); color: var(--fahasa-text-light);">
                            <i class="fas fa-book" style="font-size: 3rem;"></i>
                        </div>
                    @endif
                    <div class="book-overlay">
                        <a href="{{ route('books.show', $book->id) }}" class="book-overlay-btn">
                            <i class="fas fa-eye"></i> Xem chi tiết
                        </a>
                    </div>
                </div>
                <div class="book-content">
                    <h3 class="book-title">{{ $book->title }}</h3>
                    <p class="book-author">Tác giả: {{ $book->author }}</p>
                    <div class="book-price">{{ number_format($book->price) }} VNĐ</div>
                    @if($book->category)
                        <span class="book-category">{{ $book->category->name }}</span>
                    @endif
                    <div class="book-actions">
                        <a href="{{ route('books.show', $book->id) }}" class="book-btn book-btn-outline">
                            <i class="fas fa-eye"></i> Chi tiết
                        </a>
                        <button class="book-btn book-btn-secondary add-to-cart" data-book-id="{{ $book->id }}">
                            <i class="fas fa-shopping-cart"></i> Giỏ
                        </button>
                        <button class="book-btn book-btn-primary buy-now" data-book-id="{{ $book->id }}">
                            <i class="fas fa-bolt"></i> Mua
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="categories-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Danh mục sách</h2>
            <p class="section-subtitle">Khám phá sách theo chủ đề yêu thích của bạn</p>
        </div>
        
        <div class="categories-grid">
            @foreach($categories as $category)
            <a href="{{ route('books.index', ['category' => $category->id]) }}" class="category-card">
                <div class="category-icon">
                    @if($category->name == 'Khoa học')
                        <i class="fas fa-atom"></i>
                    @elseif($category->name == 'Văn học')
                        <i class="fas fa-book-open"></i>
                    @elseif($category->name == 'Thiếu nhi')
                        <i class="fas fa-child"></i>
                    @elseif($category->name == 'Kinh doanh')
                        <i class="fas fa-chart-line"></i>
                    @elseif($category->name == 'Lịch sử')
                        <i class="fas fa-landmark"></i>
                    @else
                        <i class="fas fa-book"></i>
                    @endif
                </div>
                <h3 class="category-name">{{ $category->name }}</h3>
                <p class="category-count">{{ $category->books_count ?? 0 }} cuốn sách</p>
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <h2 class="cta-title">Sẵn sàng khám phá?</h2>
        <p class="cta-subtitle">Hãy bắt đầu hành trình đọc sách của bạn ngay hôm nay với những cuốn sách hay nhất</p>
        <a href="{{ route('books.index') }}" class="cta-btn">
            <i class="fas fa-rocket"></i>
            Khám phá ngay
        </a>
    </div>
</section>

<script>
    // Slider functionality
let currentSlide = 0;
const slides = document.querySelectorAll('.slider-slide');
const dots = document.querySelectorAll('.slider-dot');
const prevBtn = document.querySelector('.slider-prev');
const nextBtn = document.querySelector('.slider-next');

function showSlide(index) {
    slides.forEach(slide => slide.classList.remove('active'));
    dots.forEach(dot => dot.classList.remove('active'));
    
    slides[index].classList.add('active');
    dots[index].classList.add('active');
}

function nextSlide() {
    currentSlide = (currentSlide + 1) % slides.length;
    showSlide(currentSlide);
}

function prevSlide() {
    currentSlide = (currentSlide - 1 + slides.length) % slides.length;
    showSlide(currentSlide);
}

// Auto-play slider
let slideInterval = setInterval(nextSlide, 5000);

// Event listeners
prevBtn.addEventListener('click', () => {
    clearInterval(slideInterval);
    prevSlide();
    slideInterval = setInterval(nextSlide, 5000);
});

nextBtn.addEventListener('click', () => {
    clearInterval(slideInterval);
    nextSlide();
    slideInterval = setInterval(nextSlide, 5000);
});

dots.forEach((dot, index) => {
    dot.addEventListener('click', () => {
        clearInterval(slideInterval);
        currentSlide = index;
        showSlide(currentSlide);
        slideInterval = setInterval(nextSlide, 5000);
    });
});

// Pause auto-play on hover
const slider = document.querySelector('.hero-slider');
slider.addEventListener('mouseenter', () => clearInterval(slideInterval));
slider.addEventListener('mouseleave', () => {
    slideInterval = setInterval(nextSlide, 5000);
});

// Shopping cart functionality
function addToCart(bookId) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    const existingItem = cart.find(item => item.id === bookId);
    
    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({ id: bookId, quantity: 1 });
    }
    
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartBadge();
    showNotification('Đã thêm sách vào giỏ hàng!', 'success');
}

function buyNow(bookId) {
    addToCart(bookId);
    // Redirect to checkout or cart page
    window.location.href = '{{ route("cart") }}';
}

// Event listeners for cart buttons
document.querySelectorAll('.add-to-cart').forEach(button => {
    button.addEventListener('click', function() {
        const bookId = this.dataset.bookId;
        addToCart(bookId);
    });
});

document.querySelectorAll('.buy-now').forEach(button => {
    button.addEventListener('click', function() {
        const bookId = this.dataset.bookId;
        buyNow(bookId);
    });
});

function updateCartBadge() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    const cartBadge = document.querySelector('.cart-badge');
    
    if (cartBadge) {
        cartBadge.textContent = totalItems;
        if (totalItems === 0) {
            cartBadge.style.display = 'none';
        } else {
            cartBadge.style.display = 'inline';
        }
    }
}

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
});

// Simplified animations without causing scroll issues
document.addEventListener('DOMContentLoaded', function() {
    // Simple fade-in animation for cards
    const cards = document.querySelectorAll('.book-card, .category-card, .stat-item');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, { threshold: 0.1 });
    
    cards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(card);
    });
    
    // Counter animation for stats
    const statsObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.querySelectorAll('.stat-number').forEach(stat => {
                    const target = parseInt(stat.dataset.target);
                    if (!isNaN(target)) {
                        animateCounter(stat, target);
                    }
                });
                statsObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });
    
    const statsSection = document.querySelector('.stats-section');
    if (statsSection) {
        statsObserver.observe(statsSection);
    }
});

function animateCounter(element, target) {
    let current = 0;
    const increment = target / 100;
    const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
            current = target;
            clearInterval(timer);
        }
        element.textContent = Math.floor(current);
    }, 20);
}

// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
@endsection