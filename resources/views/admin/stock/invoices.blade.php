@extends('layouts.admin')

@section('title', 'Phiếu nhập kho')

@section('content')
<div class="mb-2">
    <div class="p-3 rounded-3" style="background: linear-gradient(90deg, #6366f1 0%, #60a5fa 100%); color: #fff;">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fw-bold mb-0"><i class="fas fa-file-invoice me-2"></i>Phiếu nhập kho</h4>
                <div class="fs-6">Quản lý các phiếu nhập kho sách</div>
            </div>
            <div>
                <a href="{{ route('admin.stock.invoices.create') }}" class="btn btn-light">
                    <i class="fas fa-plus me-1"></i>Tạo phiếu mới
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        @if($invoices->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Số phiếu</th>
                            <th>Nhà cung cấp</th>
                            <th>Ngày nhập</th>
                            <th>Số lượng sách</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                            <th>Người tạo</th>
                            <th>Ngày tạo</th>
                            <th width="100">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoices as $invoice)
                        <tr>
                            <td>
                                <div class="fw-bold text-primary">{{ $invoice->invoice_number }}</div>
                                @if($invoice->notes)
                                    <small class="text-muted">{{ Str::limit($invoice->notes, 30) }}</small>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $invoice->supplier_name }}</div>
                                @if($invoice->supplier_phone)
                                    <small class="text-muted">{{ $invoice->supplier_phone }}</small>
                                @endif
                            </td>
                            <td>{{ $invoice->invoice_date->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge bg-info">{{ $invoice->items->count() }} loại</span>
                                <div class="small text-muted">
                                    {{ $invoice->items->sum('quantity') }} cuốn
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold text-success">{{ number_format($invoice->total_amount) }}đ</div>
                            </td>
                            <td>
                                <span class="badge {{ $invoice->getStatusBadgeClass() }}">
                                    {{ $invoice->getStatusText() }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $invoice->creator->name }}</div>
                            </td>
                            <td>
                                <div>{{ $invoice->created_at->format('d/m/Y') }}</div>
                                <small class="text-muted">{{ $invoice->created_at->format('H:i') }}</small>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.stock.invoices.show', $invoice) }}" 
                                       class="btn btn-sm btn-outline-primary" 
                                       title="Xem chi tiết">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if($invoice->status === 'pending')
                                    <button class="btn btn-sm btn-outline-success" 
                                            title="Hoàn thành phiếu">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            @if($invoices->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $invoices->links() }}
            </div>
            @endif
        @else
            <div class="text-center text-muted py-5">
                <i class="fas fa-file-invoice fa-3x mb-3 text-muted"></i>
                <h5 class="fw-semibold">Chưa có phiếu nhập kho nào</h5>
                <p class="text-muted">Tạo phiếu nhập kho đầu tiên để bắt đầu quản lý kho</p>
                <a href="{{ route('admin.stock.invoices.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Tạo phiếu nhập kho
                </a>
            </div>
        @endif
    </div>
</div>
@endsection 