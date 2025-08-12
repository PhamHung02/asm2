@extends('layouts.admin')

@section('title', 'Chi tiết phiếu nhập kho - ' . $invoice->invoice_number)

@section('content')
<div class="mb-2">
    <div class="p-3 rounded-3" style="background: linear-gradient(90deg, #6366f1 0%, #60a5fa 100%); color: #fff;">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fw-bold mb-0"><i class="fas fa-file-invoice me-2"></i>Chi tiết phiếu nhập kho</h4>
                <div class="fs-6">Phiếu số: {{ $invoice->invoice_number }}</div>
            </div>
            <div>
                <a href="{{ route('admin.stock.invoices') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-left me-1"></i>Quay lại
                </a>
            </div>
        </div>
    </div>
</div>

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
                            <label class="form-label fw-semibold text-muted">Số phiếu</label>
                            <div class="fw-bold text-primary fs-5">{{ $invoice->invoice_number }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-muted">Ngày nhập kho</label>
                            <div class="fw-bold">{{ $invoice->invoice_date->format('d/m/Y') }}</div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-muted">Nhà cung cấp</label>
                            <div class="fw-bold">{{ $invoice->supplier_name }}</div>
                            @if($invoice->supplier_phone)
                                <small class="text-muted">{{ $invoice->supplier_phone }}</small>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-muted">Trạng thái</label>
                            <div>
                                <span class="badge {{ $invoice->getStatusBadgeClass() }} fs-6">
                                    {{ $invoice->getStatusText() }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                
                @if($invoice->notes)
                <div class="mb-3">
                    <label class="form-label fw-semibold text-muted">Ghi chú</label>
                    <div class="p-3 bg-light rounded">{{ $invoice->notes }}</div>
                </div>
                @endif
            </div>
        </div>

        <!-- Chi tiết sách -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold">
                <i class="fas fa-list me-2"></i>Chi tiết sách
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>STT</th>
                                <th>Sách</th>
                                <th>Số lượng</th>
                                <th>Đơn giá</th>
                                <th>Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($invoice->items as $index => $item)
                            <tr>
                                <td class="fw-bold">{{ $index + 1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($item->book->image)
                                            <img src="{{ $item->book->image }}" 
                                                 alt="{{ $item->book->title }}" 
                                                 class="me-2" 
                                                 style="width: 40px; height: 55px; object-fit: cover; border-radius: 6px;">
                                        @else
                                            <div class="bg-light rounded me-2 d-flex align-items-center justify-content-center" 
                                                 style="width: 40px; height: 55px;">
                                                <i class="fas fa-image text-muted"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="fw-semibold">{{ $item->book->title }}</div>
                                            <small class="text-muted">{{ $item->book->author }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-primary fs-6">{{ $item->quantity }} cuốn</span>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ number_format($item->unit_price) }}đ</div>
                                </td>
                                <td>
                                    <div class="fw-bold text-success">{{ number_format($item->total_price) }}đ</div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="4" class="text-end fw-bold">Tổng cộng:</td>
                                <td class="fw-bold text-success fs-5">{{ number_format($invoice->total_amount) }}đ</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Thông tin bổ sung -->
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-header bg-white fw-bold">
                <i class="fas fa-user me-2"></i>Thông tin người tạo
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold text-muted">Người tạo</label>
                    <div class="fw-bold">{{ $invoice->creator->name }}</div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold text-muted">Ngày tạo</label>
                    <div>{{ $invoice->created_at->format('d/m/Y H:i') }}</div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold text-muted">Cập nhật lần cuối</label>
                    <div>{{ $invoice->updated_at->format('d/m/Y H:i') }}</div>
                </div>
            </div>
        </div>

        <!-- Thống kê -->
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-header bg-white fw-bold">
                <i class="fas fa-chart-bar me-2"></i>Thống kê
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span class="fw-semibold">Số loại sách:</span>
                    <span class="fw-bold">{{ $invoice->items->count() }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="fw-semibold">Tổng số lượng:</span>
                    <span class="fw-bold">{{ $invoice->items->sum('quantity') }} cuốn</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <span class="fw-bold">Tổng tiền:</span>
                    <span class="fw-bold text-success">{{ number_format($invoice->total_amount) }}đ</span>
                </div>
            </div>
        </div>

        <!-- Hành động -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold">
                <i class="fas fa-cogs me-2"></i>Hành động
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.stock.invoices') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Quay lại danh sách
                    </a>
                    @if($invoice->status === 'pending')
                    <button class="btn btn-success" onclick="completeInvoice()">
                        <i class="fas fa-check me-2"></i>Hoàn thành phiếu
                    </button>
                    @endif
                    <button class="btn btn-outline-primary" onclick="printInvoice()">
                        <i class="fas fa-print me-2"></i>In phiếu
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function printInvoice() {
    window.print();
}

function completeInvoice() {
    if (confirm('Bạn có chắc muốn hoàn thành phiếu nhập kho này?')) {
        // Có thể thêm AJAX call để hoàn thành phiếu
        alert('Chức năng này sẽ được phát triển sau!');
    }
}
</script>
@endpush 