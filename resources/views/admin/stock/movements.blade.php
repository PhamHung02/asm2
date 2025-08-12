@extends('layouts.admin')

@section('title', 'Lịch sử kho')

@section('content')
<div class="mb-2">
    <div class="p-3 rounded-3" style="background: linear-gradient(90deg, #6366f1 0%, #60a5fa 100%); color: #fff;">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fw-bold mb-0"><i class="fas fa-exchange-alt me-2"></i>Lịch sử kho</h4>
                <div class="fs-6">Theo dõi lịch sử nhập/xuất kho sách</div>
            </div>
            <div>
                <a href="{{ route('admin.stock.index') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-left me-1"></i>Quay lại
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Bộ lọc -->
<div class="card shadow-sm border-0 mb-3">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label fw-semibold">Sách</label>
                <select name="book_id" class="form-select">
                    <option value="">Tất cả sách</option>
                    @foreach($books as $book)
                        <option value="{{ $book->id }}" {{ request('book_id') == $book->id ? 'selected' : '' }}>
                            {{ $book->title }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Loại</label>
                <select name="type" class="form-select">
                    <option value="">Tất cả</option>
                    <option value="in" {{ request('type') == 'in' ? 'selected' : '' }}>Nhập kho</option>
                    <option value="out" {{ request('type') == 'out' ? 'selected' : '' }}>Xuất kho</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Từ ngày</label>
                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Đến ngày</label>
                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="fas fa-search me-1"></i>Lọc
                </button>
                <a href="{{ route('admin.stock.movements') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-times me-1"></i>Xóa lọc
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        @if($movements->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Thời gian</th>
                            <th>Sách</th>
                            <th>Loại</th>
                            <th>Số lượng</th>
                            <th>Tồn kho trước</th>
                            <th>Tồn kho sau</th>
                            <th>Tham chiếu</th>
                            <th>Người thực hiện</th>
                            <th>Ghi chú</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($movements as $movement)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $movement->created_at->format('d/m/Y') }}</div>
                                <small class="text-muted">{{ $movement->created_at->format('H:i:s') }}</small>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($movement->book->image)
                                        <img src="{{ $movement->book->image }}" 
                                             alt="{{ $movement->book->title }}" 
                                             class="me-2" 
                                             style="width: 40px; height: 55px; object-fit: cover; border-radius: 6px;">
                                    @else
                                        <div class="bg-light rounded me-2 d-flex align-items-center justify-content-center" 
                                             style="width: 40px; height: 55px;">
                                            <i class="fas fa-image text-muted"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-semibold">{{ $movement->book->title }}</div>
                                        <small class="text-muted">{{ $movement->book->author }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge {{ $movement->getTypeBadgeClass() }}">
                                    {{ $movement->getTypeText() }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-bold {{ $movement->type === 'in' ? 'text-success' : 'text-danger' }}">
                                    {{ $movement->type === 'in' ? '+' : '-' }}{{ $movement->quantity }}
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ $movement->quantity_before }}</span>
                            </td>
                            <td>
                                <span class="badge bg-primary">{{ $movement->quantity_after }}</span>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $movement->getReferenceText() }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $movement->creator->name }}</div>
                            </td>
                            <td>
                                @if($movement->notes)
                                    <small class="text-muted">{{ Str::limit($movement->notes, 50) }}</small>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            @if($movements->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $movements->links() }}
            </div>
            @endif
        @else
            <div class="text-center text-muted py-5">
                <i class="fas fa-history fa-3x mb-3 text-muted"></i>
                <h5 class="fw-semibold">Chưa có giao dịch nào</h5>
                <p class="text-muted">Lịch sử giao dịch kho sẽ xuất hiện ở đây</p>
            </div>
        @endif
    </div>
</div>
@endsection 