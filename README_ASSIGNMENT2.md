# Assignment 2 - Website Tin Tức (BookStore)

## Mô tả dự án
Đây là một website quản lý sách với đầy đủ chức năng theo yêu cầu của Assignment 2. Website được xây dựng bằng Laravel framework với giao diện hiện đại và responsive.

## Tính năng chính

### 🏠 **Trang chủ (Home)**
- Hiển thị sách nổi bật theo lượt xem và ngày đăng
- Thống kê tổng quan về website
- Danh sách sách theo từng danh mục
- Giao diện hiện đại với animation

### 📚 **Quản lý sách**
- Xem danh sách tất cả sách
- Tìm kiếm sách theo tiêu đề, tác giả
- Lọc sách theo danh mục
- Sắp xếp sách theo nhiều tiêu chí
- Xem chi tiết sách với lượt xem tự động tăng

### 💬 **Hệ thống bình luận**
- Người dùng đã đăng nhập có thể bình luận
- Bình luận cần được admin duyệt trước khi hiển thị
- Hỗ trợ bình luận trả lời (nested comments)
- Người dùng có thể xóa bình luận của mình

### 🔍 **Tìm kiếm và lọc**
- Tìm kiếm theo tiêu đề hoặc tác giả
- Lọc theo danh mục
- Sắp xếp theo nhiều tiêu chí
- Giao diện tìm kiếm thân thiện

### 👥 **Quản lý người dùng**
- Đăng ký, đăng nhập, đăng xuất
- Phân quyền admin/user
- Quản lý profile cá nhân

### 🛒 **Giỏ hàng và đặt hàng**
- Thêm sách vào giỏ hàng
- Quản lý giỏ hàng
- Đặt hàng với kiểm tra tồn kho
- Theo dõi trạng thái đơn hàng

### ⚙️ **Admin Panel**
- Dashboard với thống kê tổng quan
- Quản lý sách (CRUD)
- Quản lý danh mục (CRUD)
- Quản lý đơn hàng
- Quản lý bình luận (duyệt/từ chối)
- Quản lý kho và nhập xuất
- Biểu đồ thống kê

### 📱 **REST API**
- `/api/books` - Danh sách sách
- `/api/books/{id}` - Chi tiết sách
- `/api/categories/{id}/books` - Sách theo danh mục
- `/api/categories` - Danh sách danh mục

## Cấu trúc dự án

```
PHP3/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/
│   │   │   ├── CommentController.php    # Quản lý bình luận admin
│   │   │   ├── AnalyticsController.php  # Thống kê và biểu đồ
│   │   │   ├── StockController.php      # Quản lý kho
│   │   │   └── CategoryController.php   # Quản lý danh mục
│   │   ├── BookController.php           # Quản lý sách
│   │   ├── CommentController.php        # Xử lý bình luận user
│   │   ├── AuthController.php           # Xác thực
│   │   └── HomeController.php           # Trang chủ
│   ├── Models/
│   │   ├── Book.php                     # Model sách
│   │   ├── Comment.php                  # Model bình luận
│   │   ├── Category.php                 # Model danh mục
│   │   ├── User.php                     # Model người dùng
│   │   └── Order.php                    # Model đơn hàng
│   └── Providers/
├── database/
│   └── migrations/
│       ├── create_comments_table.php    # Bảng bình luận
│       └── add_view_count_to_books.php # Thêm lượt xem
├── resources/views/
│   ├── admin/
│   │   ├── comments/                    # Quản lý bình luận admin
│   │   ├── books/                       # Quản lý sách admin
│   │   ├── categories/                  # Quản lý danh mục admin
│   │   └── dashboard.blade.php          # Dashboard admin
│   ├── books/
│   │   ├── show.blade.php               # Chi tiết sách với bình luận
│   │   └── index.blade.php              # Danh sách sách
│   └── layouts/
└── routes/
    └── web.php                          # Định nghĩa routes
```

## Cài đặt và chạy dự án

### 1. Yêu cầu hệ thống
- PHP >= 8.1
- Composer
- MySQL/MariaDB
- Laragon hoặc XAMPP

### 2. Cài đặt
```bash
# Clone dự án
git clone <repository-url>
cd PHP3

# Cài đặt dependencies
composer install

# Copy file môi trường
cp .env.example .env

# Tạo key ứng dụng
php artisan key:generate

# Cấu hình database trong .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bookstore
DB_USERNAME=root
DB_PASSWORD=

# Chạy migration
php artisan migrate

# Chạy seeder (nếu có)
php artisan db:seed

# Tạo symbolic link cho storage
php artisan storage:link

# Chạy server
php artisan serve
```

### 3. Truy cập website
- **Website chính**: http://localhost:8000
- **Admin panel**: http://localhost:8000/admin/login
- **Tài khoản admin mặc định**: 
  - Email: admin@example.com
  - Password: password

## Tính năng nổi bật

### 🎯 **Hệ thống bình luận hoàn chỉnh**
- Bình luận cần duyệt trước khi hiển thị
- Hỗ trợ bình luận trả lời
- Quản lý bình luận trong admin panel
- Người dùng có thể xóa bình luận của mình

### 📊 **Thống kê và phân tích**
- Dashboard admin với biểu đồ
- Thống kê đơn hàng, doanh thu
- Theo dõi lượt xem sách
- Quản lý kho và nhập xuất

### 🔐 **Bảo mật và phân quyền**
- Middleware admin
- Validation dữ liệu
- CSRF protection
- Phân quyền rõ ràng

### 📱 **Responsive Design**
- Giao diện thân thiện mobile
- CSS Grid và Flexbox
- Animation mượt mà
- Loading states

## API Endpoints

### Public API
```http
GET /api/books                    # Danh sách sách
GET /api/books/{id}              # Chi tiết sách
GET /api/categories              # Danh sách danh mục
GET /api/categories/{id}/books   # Sách theo danh mục
```

### Protected Routes (Auth Required)
```http
POST /comments                    # Tạo bình luận
DELETE /comments/{id}            # Xóa bình luận
GET /books/{id}/comments         # Lấy bình luận của sách
```

## Quản lý bình luận

### Quy trình duyệt bình luận
1. User gửi bình luận → Trạng thái "pending"
2. Admin xem và duyệt/từ chối
3. Bình luận được duyệt → Hiển thị trên website
4. Bình luận bị từ chối → Không hiển thị

### Trạng thái bình luận
- **pending**: Chờ duyệt
- **approved**: Đã duyệt
- **rejected**: Từ chối

## Tính năng tìm kiếm

### Tìm kiếm cơ bản
- Tìm theo tiêu đề sách
- Tìm theo tác giả
- Tìm theo danh mục

### Sắp xếp
- Mới nhất
- Cũ nhất
- Giá tăng/giảm
- Tên A-Z/Z-A
- Lượt xem nhiều nhất

## Quản lý kho

### Tính năng kho
- Theo dõi số lượng tồn kho
- Lịch sử nhập xuất
- Phiếu nhập kho
- Cảnh báo hết hàng

## Đóng góp

1. Fork dự án
2. Tạo feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit thay đổi (`git commit -m 'Add some AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Tạo Pull Request

## License

Dự án này được phát triển cho mục đích học tập và nghiên cứu.

## Liên hệ

- **Tác giả**: [Tên của bạn]
- **Email**: [email@example.com]
- **GitHub**: [github.com/username]

---

**Lưu ý**: Đây là dự án hoàn chỉnh đáp ứng đầy đủ yêu cầu của Assignment 2 về website tin tức với hệ thống bình luận, tìm kiếm, và quản trị admin.
