@extends('layouts.admin')

@section('title', 'Quản lý Sách')

@section('content')
<style>
    /* Custom scrollbar for books table */
    .books-table-container {
        max-height: 600px;
        overflow-y: auto;
        overflow-x: hidden;
        border-radius: 8px;
    }

    .books-table-container::-webkit-scrollbar {
        width: 8px;
    }

    .books-table-container::-webkit-scrollbar-track {
        background: #f8fafc;
        border-radius: 10px;
    }

    .books-table-container::-webkit-scrollbar-thumb {
        background: linear-gradient(135deg, #3b82f6, #1e40af);
        border-radius: 10px;
    }

    .books-table-container::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(135deg, #1e40af, #3b82f6);
    }

    /* Firefox scrollbar for books table */
    .books-table-container {
        scrollbar-width: thin;
        scrollbar-color: #3b82f6 #f8fafc;
    }

    /* Keep table header sticky */
    .books-table-container .table thead th {
        position: sticky;
        top: 0;
        background: #f8fafc;
        z-index: 10;
        border-bottom: 2px solid #e2e8f0;
    }
</style>

<div class="mb-2">
    <div class="p-3 rounded-3" style="background: linear-gradient(90deg, #6366f1 0%, #60a5fa 100%); color: #fff;">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fw-bold mb-0"><i class="fas fa-books me-2"></i>Quản lý Sách</h4>
                <div class="fs-6">Quản lý và chỉnh sửa thông tin sách trong hệ thống</div>
            </div>
            <div>
                <a href="{{ route('admin.books.create') }}" class="btn btn-light">
                    <i class="fas fa-plus me-1"></i>Thêm sách mới
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive books-table-container">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="60">ID</th>
                        <th width="80">Hình ảnh</th>
                        <th>Tên sách</th>
                        <th>Tác giả</th>
                        <th>Danh mục</th>
                        <th>Giá</th>
                        <th>Số lượng</th>
                        <th width="150">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($books as $book)
                    <tr>
                        <td class="fw-bold text-muted">{{ $book->id }}</td>
                        <td>
                            @if($book->image)
                                <img src="{{ $book->image }}" 
                                     alt="{{ $book->title }}" 
                                     class="img-thumbnail" 
                                     style="width: 50px; height: 65px; object-fit: cover; border-radius: 6px;">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                     style="width: 50px; height: 65px;">
                                    <i class="fas fa-image text-muted"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $book->title }}</div>
                            @if($book->description)
                                <small class="text-muted">{{ Str::limit($book->description, 50) }}</small>
                            @endif
                        </td>
                        <td>
                            <span class="fw-medium">{{ $book->author }}</span>
                            @if($book->publisher)
                                <br><small class="text-muted">{{ $book->publisher }}</small>
                            @endif
                        </td>
                        <td>
                            @if($book->category)
                                <span class="badge bg-primary">{{ $book->category->name }}</span>
                            @else
                                <span class="badge bg-secondary">Chưa phân loại</span>
                            @endif
                        </td>
                        <td>
                            <span class="fw-bold text-success">{{ number_format($book->price) }} ₫</span>
                        </td>
                        <td>
                            @if($book->quantity <= 10)
                                <span class="badge bg-danger">{{ $book->quantity }} cuốn</span>
                            @elseif($book->quantity <= 20)
                                <span class="badge bg-warning">{{ $book->quantity }} cuốn</span>
                            @else
                                <span class="badge bg-success">{{ $book->quantity }} cuốn</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.books.edit', $book->id) }}" 
                                   class="btn btn-sm btn-outline-warning" 
                                   title="Chỉnh sửa">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.books.destroy', $book->id) }}" 
                                      method="POST" 
                                      style="display:inline;" 
                                      onsubmit="return confirm('Bạn có chắc muốn xóa cuốn sách này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-sm btn-outline-danger" 
                                            title="Xóa">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <div class="text-muted">
                                <i class="fas fa-book fa-3x mb-3"></i>
                                <h6 class="fw-semibold">Chưa có sách nào</h6>
                                <p class="small">Hãy thêm sách đầu tiên để bắt đầu</p>
                                <a href="{{ route('admin.books.create') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus me-1"></i>Thêm sách mới
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($books->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $books->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
