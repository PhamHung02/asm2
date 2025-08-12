@extends('layouts.app')

@section('title', 'Về chúng tôi - BookStore')

@section('content')
<section class="about-section">
    <div class="container">
        <!-- Hero Banner -->
        <div class="about-hero">
            <div class="about-hero-content">
                <h1 class="about-title">Về Sách Hay 24H</h1>
                <p class="about-subtitle">Nơi kết nối tri thức và đam mê đọc sách</p>
            </div>
        </div>

        <!-- Mission Section -->
        <div class="mission-section">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="mission-content">
                        <h2 class="section-title">Sứ mệnh của chúng tôi</h2>
                        <p class="mission-text">
                            BookStore được thành lập với mục tiêu mang đến cho độc giả một không gian 
                            lưu trữ và chia sẻ tri thức một cách hiệu quả. Chúng tôi tin rằng mỗi cuốn sách 
                            đều chứa đựng những giá trị vô giá và có thể thay đổi cuộc sống của con người.
                        </p>
                        <p class="mission-text">
                            Với bộ sưu tập sách đa dạng từ nhiều lĩnh vực khác nhau, chúng tôi mong muốn 
                            trở thành người bạn đồng hành tin cậy trên hành trình khám phá tri thức của bạn.
                        </p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="mission-image">
                        <img src="https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&w=600&q=80" 
                             alt="Mission" class="img-fluid rounded">
                    </div>
                </div>
            </div>
        </div>

        <!-- Values Section -->
        <div class="values-section">
            <h2 class="section-title text-center mb-5">Giá trị cốt lõi</h2>
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <h3 class="value-title">Tri thức</h3>
                        <p class="value-text">Chia sẻ và lan tỏa tri thức đến mọi người</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <h3 class="value-title">Đam mê</h3>
                        <p class="value-text">Nuôi dưỡng đam mê đọc sách và học hỏi</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3 class="value-title">Cộng đồng</h3>
                        <p class="value-text">Xây dựng cộng đồng yêu sách</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <h3 class="value-title">Chất lượng</h3>
                        <p class="value-text">Đảm bảo chất lượng nội dung và dịch vụ</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Team Section -->
        <div class="team-section">
            <h2 class="section-title text-center mb-5">Đội ngũ của chúng tôi</h2>
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="team-card">
                        <div class="team-image">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=300&q=80" 
                                 alt="Nguyễn Văn An - Founder & CEO" class="img-fluid">
                        </div>
                        <div class="team-info">
                            <h3 class="team-name">Nguyễn Văn An</h3>
                            <p class="team-position">Founder & CEO</p>
                            <p class="team-description">Chuyên gia về công nghệ và quản lý thư viện số</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="team-card">
                        <div class="team-image">
                            <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=crop&w=300&q=80" 
                                 alt="Trần Thị Bình - Content Manager" class="img-fluid">
                        </div>
                        <div class="team-info">
                            <h3 class="team-name">Trần Thị Bình</h3>
                            <p class="team-position">Content Manager</p>
                            <p class="team-description">Chuyên gia về nội dung và biên tập sách</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="team-card">
                        <div class="team-image">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=300&q=80" 
                                 alt="Lê Văn Cường - Technical Lead" class="img-fluid">
                        </div>
                        <div class="team-info">
                            <h3 class="team-name">Lê Văn Cường</h3>
                            <p class="team-position">Technical Lead</p>
                            <p class="team-description">Chuyên gia phát triển hệ thống và công nghệ</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.about-section {
    padding: 2rem 0;
}

.about-hero {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    padding: 4rem 0;
    text-align: center;
    color: var(--white);
    border-radius: var(--border-radius);
    margin-bottom: 3rem;
}

.about-title {
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 1rem;
}

.about-subtitle {
    font-size: 1.2rem;
    opacity: 0.9;
}

.mission-section {
    padding: 4rem 0;
}

.mission-content {
    padding-right: 2rem;
}

.mission-text {
    font-size: 1.1rem;
    line-height: 1.8;
    color: var(--text-light);
    margin-bottom: 1.5rem;
}

.mission-image img {
    box-shadow: var(--shadow-medium);
}

.values-section {
    padding: 4rem 0;
    background: var(--bg-light);
    border-radius: var(--border-radius);
    margin: 3rem 0;
}

.value-card {
    text-align: center;
    padding: 2rem;
    background: var(--white);
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-light);
    transition: var(--transition);
    height: 100%;
}

.value-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-medium);
}

.value-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    color: var(--white);
    font-size: 2rem;
}

.value-title {
    font-size: 1.3rem;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 1rem;
}

.value-text {
    color: var(--text-light);
    line-height: 1.6;
}

.team-section {
    padding: 4rem 0;
}

.team-card {
    background: var(--white);
    border-radius: var(--border-radius);
    overflow: hidden;
    box-shadow: var(--shadow-light);
    transition: var(--transition);
}

.team-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-medium);
}

.team-image {
    height: 250px;
    overflow: hidden;
}

.team-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: var(--transition);
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
}

.team-image img:not([src]), 
.team-image img[src=""],
.team-image img[src*="placeholder"] {
    display: none;
}

.team-image img:not([src]) + .team-image::after,
.team-image img[src=""] + .team-image::after,
.team-image img[src*="placeholder"] + .team-image::after {
    content: '👤';
    font-size: 3rem;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: var(--white);
}

.team-card:hover .team-image img {
    transform: scale(1.1);
}

.team-info {
    padding: 1.5rem;
}

.team-name {
    font-size: 1.2rem;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 0.5rem;
}

.team-position {
    color: var(--primary-color);
    font-weight: 500;
    margin-bottom: 1rem;
}

.team-description {
    color: var(--text-light);
    line-height: 1.6;
    font-size: 0.95rem;
}

@media (max-width: 768px) {
    .about-title {
        font-size: 2rem;
    }
    
    .mission-content {
        padding-right: 0;
        margin-bottom: 2rem;
    }
}
</style>

<script>
// Handle image loading errors
document.addEventListener('DOMContentLoaded', function() {
    const teamImages = document.querySelectorAll('.team-image img');
    
    teamImages.forEach(img => {
        img.addEventListener('error', function() {
            // Create fallback content
            const fallback = document.createElement('div');
            fallback.className = 'team-image-fallback';
            fallback.innerHTML = `
                <div class="fallback-content">
                    <i class="fas fa-user"></i>
                    <span>${this.alt.split(' - ')[0]}</span>
                </div>
            `;
            
            // Replace broken image with fallback
            this.style.display = 'none';
            this.parentNode.appendChild(fallback);
        });
    });
});
</script>

<style>
.team-image-fallback {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--white);
}

.fallback-content {
    text-align: center;
}

.fallback-content i {
    font-size: 3rem;
    margin-bottom: 0.5rem;
    display: block;
}

.fallback-content span {
    font-size: 1rem;
    font-weight: 600;
}
</style>
@endsection 