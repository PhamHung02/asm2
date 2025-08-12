@extends('layouts.admin')

@section('title', 'Quản lý kho')

@section('content')
<div class="mb-2">
    <div class="p-3 rounded-3" style="background: linear-gradient(90deg, #6366f1 0%, #60a5fa 100%); color: #fff;">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fw-bold mb-0"><i class="fas fa-warehouse me-2"></i>Quản lý kho</h4>
                <div class="fs-6">Theo dõi và quản lý tồn kho sách</div>
            </div>
            <div>
                <a href="{{ route('admin.stock.invoices.create') }}" class="btn btn-light">
                    <i class="fas fa-plus me-1"></i>Tạo phiếu nhập kho
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Thống kê tổng quan -->
<div class="row g-3 mb-4">
    <div class="col-lg-3 col-md-6">
        <div class="stats-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="fs-4 fw-bold text-primary mb-1">{{ number_format($stats['total_books']) }}</div>
                    <div class="text-muted fw-semibold">Tổng sách</div>
                    <div class="text-primary small mt-2">
                        <i class="fas fa-book me-1"></i> 
                        Các loại sách trong kho
                    </div>
                </div>
                <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                    <i class="fas fa-books fa-2x text-primary"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6">
        <div class="stats-card warning">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="fs-4 fw-bold text-warning mb-1">{{ number_format($stats['low_stock']) }}</div>
                    <div class="text-muted fw-semibold">Sắp hết hàng</div>
                    <div class="text-warning small mt-2">
                        <i class="fas fa-exclamation-triangle me-1"></i> 
                        ≤ 10 cuốn
                    </div>
                </div>
                <div class="bg-warning bg-opacity-10 p-3 rounded-circle">
                    <i class="fas fa-exclamation-triangle fa-2x text-warning"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6">
        <div class="stats-card danger">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="fs-4 fw-bold text-danger mb-1">{{ number_format($stats['out_of_stock']) }}</div>
                    <div class="text-muted fw-semibold">Hết hàng</div>
                    <div class="text-danger small mt-2">
                        <i class="fas fa-times-circle me-1"></i> 
                        Cần bổ sung ngay
                    </div>
                </div>
                <div class="bg-danger bg-opacity-10 p-3 rounded-circle">
                    <i class="fas fa-times-circle fa-2x text-danger"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6">
        <div class="stats-card success">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="fs-4 fw-bold text-success mb-1">{{ number_format($stats['total_value']) }}đ</div>
                    <div class="text-muted fw-semibold">Giá trị kho</div>
                    <div class="text-success small mt-2">
                        <i class="fas fa-dollar-sign me-1"></i> 
                        Tổng giá trị
                    </div>
                </div>
                <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                    <i class="fas fa-dollar-sign fa-2x text-success"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Sách sắp hết hàng -->
    <div class="col-lg-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold">
                <i class="fas fa-exclamation-triangle me-2 text-warning"></i>Sách sắp hết hàng
            </div>
            <div class="card-body">
                @if($lowStockBooks->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($lowStockBooks as $book)
                        <div class="list-group-item border-0 px-0 mb-2 bg-light rounded-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    @if($book->image)
                                        <img src="{{ $book->image }}" 
                                             alt="{{ $book->title }}" 
                                             class="me-2" 
                                             style="width: 40px; height: 55px; object-fit: cover; border-radius: 6px;">
                                    @else
                                        <div class="bg-light rounded me-2 d-flex align-items-center justify-content-center" 
                                             style="width: 40px; height: 55px;">
                                            <i class="fas fa-image text-muted"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <h6 class="mb-0 fw-semibold">{{ $book->title }}</h6>
                                        <small class="text-muted">{{ $book->author }}</small>
                                    </div>
                                </div>
                                <div class="text-end">
                                    @if($book->quantity == 0)
                                        <span class="badge bg-danger">Hết hàng</span>
                                    @else
                                        <span class="badge bg-warning">{{ $book->quantity }} cuốn</span>
                                    @endif
                                    <div class="mt-1">
                                        <a href="{{ route('admin.books.edit', $book->id) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center text-muted py-3">
                        <i class="fas fa-check-circle fa-2x mb-2 text-success"></i>
                        <h6 class="fw-semibold">Tất cả sách đều đủ tồn kho</h6>
                        <p class="small">Không có sách nào cần bổ sung</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Lịch sử giao dịch gần đây -->
    <div class="col-lg-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold">
                <i class="fas fa-history me-2"></i>Lịch sử giao dịch gần đây
            </div>
            <div class="card-body">
                @if($recentMovements->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recentMovements as $movement)
                        <div class="list-group-item border-0 px-0 mb-2 bg-light rounded-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h6 class="mb-0 fw-semibold">{{ $movement->book->title }}</h6>
                                    <small class="text-muted">{{ $movement->getReferenceText() }}</small>
                                </div>
                                <div class="text-end">
                                    <span class="badge {{ $movement->getTypeBadgeClass() }}">
                                        {{ $movement->getTypeText() }}
                                    </span>
                                    <div class="mt-1">
                                        <small class="text-muted">{{ $movement->quantity }} cuốn</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center text-muted py-3">
                        <i class="fas fa-history fa-2x mb-2 text-muted"></i>
                        <h6 class="fw-semibold">Chưa có giao dịch nào</h6>
                        <p class="small">Lịch sử giao dịch sẽ xuất hiện ở đây</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Phiếu nhập kho gần đây -->
<div class="card shadow-sm border-0 mt-3">
    <div class="card-header bg-white fw-bold">
        <i class="fas fa-file-invoice me-2"></i>Phiếu nhập kho gần đây
    </div>
    <div class="card-body">
        @if($recentInvoices->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Số phiếu</th>
                            <th>Nhà cung cấp</th>
                            <th>Ngày nhập</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                            <th>Người tạo</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentInvoices as $invoice)
                        <tr>
                            <td class="fw-bold">{{ $invoice->invoice_number }}</td>
                            <td>{{ $invoice->supplier_name }}</td>
                            <td>{{ $invoice->invoice_date->format('d/m/Y') }}</td>
                            <td class="fw-bold text-success">{{ number_format($invoice->total_amount) }}đ</td>
                            <td>
                                <span class="badge {{ $invoice->getStatusBadgeClass() }}">
                                    {{ $invoice->getStatusText() }}
                                </span>
                            </td>
                            <td>{{ $invoice->creator->name }}</td>
                            <td>
                                <a href="{{ route('admin.stock.invoices.show', $invoice) }}" 
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center text-muted py-3">
                <i class="fas fa-file-invoice fa-2x mb-2 text-muted"></i>
                <h6 class="fw-semibold">Chưa có phiếu nhập kho nào</h6>
                <p class="small">Tạo phiếu nhập kho đầu tiên để bắt đầu</p>
                <a href="{{ route('admin.stock.invoices.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus me-1"></i>Tạo phiếu nhập kho
                </a>
            </div>
        @endif
    </div>
</div>
@endsection 