@extends('layouts.admin')

@section('title', 'Chỉnh sửa sách - ' . $book->title)

@section('content')
<div class="mb-2">
    <div class="p-3 rounded-3" style="background: linear-gradient(90deg, #6366f1 0%, #60a5fa 100%); color: #fff;">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fw-bold mb-0"><i class="fas fa-edit me-2"></i>Chỉnh sửa sách</h4>
                <div class="fs-6">Cập nhật thông tin cho cuốn sách "{{ $book->title }}"</div>
            </div>
            <div>
                <a href="{{ route('admin.books.index') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-left me-1"></i>Quay lại danh sách
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white fw-bold">
        <i class="fas fa-info-circle me-2"></i>Thông tin sách hiện tại
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h5 class="fw-bold text-primary">{{ $book->title }}</h5>
                <p class="text-muted mb-2">
                    <i class="fas fa-user me-2"></i>{{ $book->author }}
                </p>
                <p class="text-muted mb-2">
                    <i class="fas fa-tag me-2"></i>{{ $book->category->name ?? 'Chưa phân loại' }}
                </p>
            </div>
            <div class="col-md-6 text-md-end">
                <p class="text-success fw-bold mb-2">
                    <i class="fas fa-dollar-sign me-2"></i>{{ number_format($book->price) }} VNĐ
                </p>
                <p class="text-muted mb-2">
                    <i class="fas fa-boxes me-2"></i>Còn {{ $book->quantity }} cuốn
                </p>
                <p class="text-muted small">
                    <i class="fas fa-clock me-2"></i>Cập nhật: {{ $book->updated_at->format('d/m/Y H:i') }}
                </p>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 mt-3">
    <div class="card-header bg-white fw-bold">
        <i class="fas fa-edit me-2"></i>Chỉnh sửa thông tin
    </div>
    <div class="card-body">
        <form action="{{ route('admin.books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">Tên sách <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                               id="title" name="title" value="{{ old('title', $book->title) }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="author" class="form-label fw-semibold">Tác giả <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('author') is-invalid @enderror" 
                               id="author" name="author" value="{{ old('author', $book->author) }}" required>
                        @error('author')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">Mô tả</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="4">{{ old('description', $book->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="publisher" class="form-label fw-semibold">Nhà xuất bản</label>
                        <input type="text" class="form-control @error('publisher') is-invalid @enderror" 
                               id="publisher" name="publisher" value="{{ old('publisher', $book->publisher) }}">
                        @error('publisher')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="price" class="form-label fw-semibold">Giá <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" class="form-control @error('price') is-invalid @enderror" 
                                           id="price" name="price" value="{{ old('price', $book->price) }}" required>
                                    <span class="input-group-text">VNĐ</span>
                                </div>
                                @error('price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="quantity" class="form-label fw-semibold">Số lượng <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('quantity') is-invalid @enderror" 
                                       id="quantity" name="quantity" value="{{ old('quantity', $book->quantity) }}" required>
                                @error('quantity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="category_id" class="form-label fw-semibold">Danh mục</label>
                        <select class="form-select @error('category_id') is-invalid @enderror" 
                                id="category_id" name="category_id">
                            <option value="">Chọn danh mục</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" 
                                    {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="image" class="form-label fw-semibold">Hình ảnh sách</label>
                        <div class="text-center mb-3">
                            @if($book->image)
                                <img src="{{ $book->image }}" alt="{{ $book->title }}" 
                                     class="img-fluid rounded" style="max-height: 200px; width: auto;">
                            @else
                                <div class="bg-light rounded p-4">
                                    <i class="fas fa-image fa-3x text-muted"></i>
                                    <p class="text-muted mt-2">Chưa có hình ảnh</p>
                                </div>
                            @endif
                        </div>
                        <input type="file" class="form-control @error('image') is-invalid @enderror" 
                               id="image" name="image" accept="image/*">
                        <div class="form-text">Chọn file hình ảnh mới (nếu muốn thay đổi)</div>
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="isbn" class="form-label fw-semibold">ISBN</label>
                        <input type="text" class="form-control @error('isbn') is-invalid @enderror" 
                               id="isbn" name="isbn" value="{{ old('isbn', $book->isbn) }}">
                        @error('isbn')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="published_date" class="form-label fw-semibold">Ngày xuất bản</label>
                        <input type="date" class="form-control @error('published_date') is-invalid @enderror" 
                               id="published_date" name="published_date" 
                               value="{{ old('published_date', $book->published_date ? $book->published_date->format('Y-m-d') : '') }}">
                        @error('published_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4">
                <a href="{{ route('admin.books.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times me-2"></i>Hủy
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Cập nhật sách
                </button>
            </div>
        </form>
    </div>
</div>
@endsection 