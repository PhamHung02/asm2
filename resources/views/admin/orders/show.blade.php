@extends('layouts.admin')

@section('title', 'Chi tiết đơn hàng - Admin')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-shopping-cart me-2"></i>
            Chi tiết đơn hàng
        </h1>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>
            Quay lại
        </a>
    </div>

    <div class="row">
        <!-- Order Details -->
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        Thông tin đơn hàng #{{ $order->order_number }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="font-weight-bold">Thông tin khách hàng</h6>
                            <p><strong>Tên:</strong> {{ $order->recipient_name }}</p>
                            <p><strong>Số điện thoại:</strong> {{ $order->recipient_phone }}</p>
                            <p><strong>Địa chỉ:</strong> {{ $order->shipping_address }}</p>
                        </div>
                                                    <div class="col-md-6">
                                <h6 class="font-weight-bold">Thông tin đơn hàng</h6>
                                <p><strong>Ngày đặt:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                                <p><strong>Trạng thái:</strong> 
                                    <span class="badge {{ $order->status_badge_class }}">
                                        {{ $order->status_text }}
                                    </span>
                                </p>
                                <p><strong>Phương thức thanh toán:</strong> 
                                    <span class="badge badge-info">{{ $order->payment_method_text }}</span>
                                </p>
                                <p><strong>Trạng thái thanh toán:</strong> 
                                    <span class="badge {{ $order->payment_status === 'paid' ? 'badge-success' : 'badge-warning' }}">
                                        {{ $order->payment_status_text }}
                                    </span>
                                </p>
                                <p><strong>Tổng tiền:</strong> 
                                    <span class="text-success font-weight-bold">
                                        {{ number_format($order->total_amount) }} VNĐ
                                    </span>
                                </p>
                            </div>
                    </div>

                    @if($order->notes)
                    <div class="mt-3">
                        <h6 class="font-weight-bold">Ghi chú</h6>
                        <p class="text-muted">{{ $order->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Order Items -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Sản phẩm đã đặt</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th>Giá</th>
                                    <th>Số lượng</th>
                                    <th>Tổng</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ $item->book_image }}" 
                                                 alt="{{ $item->book_title }}" 
                                                 class="me-3" 
                                                 style="width: 50px; height: 70px; object-fit: cover;">
                                            <div>
                                                <strong>{{ $item->book_title }}</strong><br>
                                                <small class="text-muted">{{ $item->book_author }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ number_format($item->price) }} VNĐ</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td class="text-success font-weight-bold">
                                        {{ number_format($item->total) }} VNĐ
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Tạm tính:</strong></td>
                                    <td class="text-success font-weight-bold">
                                        {{ number_format($order->subtotal) }} VNĐ
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Phí vận chuyển:</strong></td>
                                    <td class="text-success font-weight-bold">
                                        {{ number_format($order->shipping_fee) }} VNĐ
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Tổng cộng:</strong></td>
                                    <td class="text-success font-weight-bold h5">
                                        {{ number_format($order->total_amount) }} VNĐ
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Management -->
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Quản lý trạng thái</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Trạng thái hiện tại:</label>
                        <div class="alert alert-info">
                            <span class="badge {{ $order->status_badge_class }} fs-6">
                                {{ $order->status_text }}
                            </span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Cập nhật trạng thái:</label>
                        <select id="statusSelect" class="form-select">
                            <option value="">Chọn trạng thái mới</option>
                            @if($order->status === 'pending')
                                <option value="confirmed">Đã xác nhận</option>
                                <option value="cancelled">Hủy đơn hàng</option>
                            @elseif($order->status === 'confirmed')
                                <option value="shipped">Đã gửi hàng</option>
                                <option value="cancelled">Hủy đơn hàng</option>
                            @elseif($order->status === 'shipped')
                                <option value="delivered">Đã giao hàng</option>
                            @elseif($order->status === 'delivered')
                                <option value="completed">Hoàn thành</option>
                            @endif
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ghi chú:</label>
                        <textarea id="orderNotes" class="form-control" rows="3" 
                                  placeholder="Thêm ghi chú cho đơn hàng...">{{ $order->notes }}</textarea>
                    </div>

                    <button id="updateStatusBtn" class="btn btn-primary w-100" disabled>
                        <i class="fas fa-save me-2"></i>
                        Cập nhật trạng thái
                    </button>

                    <div id="statusHistory" class="mt-4">
                        <h6 class="font-weight-bold">Lịch sử trạng thái</h6>
                        <div class="timeline">
                            <div class="timeline-item">
                                <div class="timeline-marker bg-primary"></div>
                                <div class="timeline-content">
                                    <strong>Đặt hàng</strong><br>
                                    <small class="text-muted">{{ $order->created_at->format('d/m/Y H:i') }}</small>
                                </div>
                            </div>
                            
                            @if($order->confirmed_at)
                            <div class="timeline-item">
                                <div class="timeline-marker bg-info"></div>
                                <div class="timeline-content">
                                    <strong>Đã xác nhận</strong><br>
                                    <small class="text-muted">{{ $order->confirmed_at->format('d/m/Y H:i') }}</small>
                                </div>
                            </div>
                            @endif
                            
                            @if($order->shipped_at)
                            <div class="timeline-item">
                                <div class="timeline-marker bg-primary"></div>
                                <div class="timeline-content">
                                    <strong>Đã gửi hàng</strong><br>
                                    <small class="text-muted">{{ $order->shipped_at->format('d/m/Y H:i') }}</small>
                                </div>
                            </div>
                            @endif
                            
                            @if($order->delivered_at)
                            <div class="timeline-item">
                                <div class="timeline-marker bg-success"></div>
                                <div class="timeline-content">
                                    <strong>Đã giao hàng</strong><br>
                                    <small class="text-muted">{{ $order->delivered_at->format('d/m/Y H:i') }}</small>
                                </div>
                            </div>
                            @endif
                            
                            @if($order->completed_at)
                            <div class="timeline-item">
                                <div class="timeline-marker bg-success"></div>
                                <div class="timeline-content">
                                    <strong>Hoàn thành</strong><br>
                                    <small class="text-muted">{{ $order->completed_at->format('d/m/Y H:i') }}</small>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e3e6f0;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-marker {
    position: absolute;
    left: -22px;
    top: 5px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 2px solid #fff;
    box-shadow: 0 0 0 2px #e3e6f0;
}

.timeline-content {
    padding-left: 10px;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusSelect = document.getElementById('statusSelect');
    const updateStatusBtn = document.getElementById('updateStatusBtn');
    const orderNotes = document.getElementById('orderNotes');

    statusSelect.addEventListener('change', function() {
        updateStatusBtn.disabled = !this.value;
    });

    updateStatusBtn.addEventListener('click', function() {
        const newStatus = statusSelect.value;
        const notes = orderNotes.value;

        if (!newStatus) {
            alert('Vui lòng chọn trạng thái mới!');
            return;
        }

        if (!confirm('Bạn có chắc muốn cập nhật trạng thái đơn hàng?')) {
            return;
        }

        // Disable button during request
        updateStatusBtn.disabled = true;
        updateStatusBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Đang cập nhật...';

        fetch('{{ route("admin.orders.updateStatus", $order) }}', {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                status: newStatus,
                notes: notes
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Cập nhật trạng thái thành công!');
                location.reload();
            } else {
                alert('Có lỗi xảy ra: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Có lỗi xảy ra khi cập nhật trạng thái!');
        })
        .finally(() => {
            updateStatusBtn.disabled = false;
            updateStatusBtn.innerHTML = '<i class="fas fa-save me-2"></i>Cập nhật trạng thái';
        });
    });
});
</script>
@endsection 