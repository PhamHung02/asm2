@extends('layouts.admin')

@section('title', 'Quản lý bình luận - Admin Dashboard')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Quản lý bình luận</h1>
        <button type="button" class="btn btn-info" onclick="testFunction()">
            <i class="fas fa-bug me-2"></i>Test JavaScript
        </button>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Tổng bình luận</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-comments fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Chờ duyệt</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['pending'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Đã duyệt</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['approved'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Từ chối</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['rejected'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-times fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Comments Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Danh sách bình luận</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="commentsTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Người dùng</th>
                            <th>Sách</th>
                            <th>Nội dung</th>
                            <th>Trạng thái</th>
                            <th>Ngày tạo</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($comments as $comment)
                        <tr>
                            <td>{{ $comment->id }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm mr-2">
                                        <i class="fas fa-user-circle fa-2x text-gray-400"></i>
                                    </div>
                                    <div>
                                        <div class="font-weight-bold">{{ $comment->user->name }}</div>
                                        <small class="text-muted">{{ $comment->user->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <a href="{{ route('books.show', $comment->book->id) }}" target="_blank" class="text-decoration-none">
                                    {{ Str::limit($comment->book->title, 30) }}
                                </a>
                            </td>
                            <td>
                                <div class="comment-content">
                                    {{ Str::limit($comment->content, 100) }}
                                    @if(strlen($comment->content) > 100)
                                        <button type="button" class="btn btn-link btn-sm p-0 ml-1" 
                                                data-toggle="modal" data-target="#commentModal{{ $comment->id }}">
                                            Xem thêm
                                        </button>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="badge {{ $comment->status_badge_class }}">
                                    {{ $comment->status_text }}
                                </span>
                            </td>
                            <td>{{ $comment->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    @if($comment->status === 'pending')
                                        <button type="button" class="btn btn-success btn-sm approve-comment" 
                                                data-comment-id="{{ $comment->id }}" title="Duyệt">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <button type="button" class="btn btn-danger btn-sm reject-comment" 
                                                data-comment-id="{{ $comment->id }}" title="Từ chối">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    @endif
                                    <a href="{{ route('admin.comments.show', $comment->id) }}" 
                                       class="btn btn-info btn-sm" title="Xem chi tiết">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <form action="{{ route('admin.comments.destroy', $comment->id) }}" 
                                          method="POST" class="d-inline delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Xóa"
                                                onclick="return confirm('Bạn có chắc muốn xóa bình luận này?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        <!-- Comment Modal -->
                        <div class="modal fade" id="commentModal{{ $comment->id }}" tabindex="-1" role="dialog">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Nội dung bình luận</h5>
                                        <button type="button" class="close" data-dismiss="modal">
                                            <span>&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <p>{{ $comment->content }}</p>
                                        <hr>
                                        <small class="text-muted">
                                            <strong>Người dùng:</strong> {{ $comment->user->name }}<br>
                                            <strong>Sách:</strong> {{ $comment->book->title }}<br>
                                            <strong>Ngày:</strong> {{ $comment->created_at->format('d/m/Y H:i') }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center">
                {{ $comments->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Comment Detail Modal -->
<div class="modal fade" id="commentDetailModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Chi tiết bình luận</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" id="commentDetailContent">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    console.log('Admin comments page loaded');
    console.log('jQuery version:', $.fn.jquery);
    console.log('jQuery loaded:', typeof $ !== 'undefined');
    
    // Check if buttons exist
    console.log('Approve buttons found:', $('.approve-comment').length);
    console.log('Reject buttons found:', $('.reject-comment').length);
    
    // Approve comment
    $(document).on('click', '.approve-comment', function() {
        console.log('Approve button clicked');
        const commentId = $(this).data('comment-id');
        const button = $(this);
        
        console.log('Comment ID:', commentId);
        console.log('CSRF Token:', $('meta[name="csrf-token"]').attr('content'));
        
        $.ajax({
            url: `/admin/comments/${commentId}/approve`,
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                console.log('Approve success:', response);
                if (response.success) {
                    // Update status badge
                    const statusCell = button.closest('tr').find('.badge');
                    statusCell.removeClass().addClass('badge bg-success');
                    statusCell.text('Đã duyệt');
                    
                    // Hide action buttons
                    button.closest('.btn-group').html(`
                        <a href="/admin/comments/${commentId}" class="btn btn-info btn-sm" title="Xem chi tiết">
                            <i class="fas fa-eye"></i>
                        </a>
                        <form action="/admin/comments/${commentId}" method="POST" class="d-inline delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" title="Xóa"
                                    onclick="return confirm('Bạn có chắc muốn xóa bình luận này?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    `);
                    
                    // Update statistics
                    updateStats();
                    
                    if (typeof toastr !== 'undefined') {
                        toastr.success(response.message);
                    } else {
                        alert(response.message);
                    }
                }
            },
            error: function(xhr, status, error) {
                console.error('Approve error:', xhr, status, error);
                if (typeof toastr !== 'undefined') {
                    toastr.error('Có lỗi xảy ra khi duyệt bình luận!');
                } else {
                    alert('Có lỗi xảy ra khi duyệt bình luận!');
                }
            }
        });
    });

    // Reject comment
    $(document).on('click', '.reject-comment', function() {
        console.log('Reject button clicked');
        const commentId = $(this).data('comment-id');
        const button = $(this);
        
        console.log('Comment ID:', commentId);
        
        $.ajax({
            url: `/admin/comments/${commentId}/reject`,
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                console.log('Reject success:', response);
                if (response.success) {
                    // Update status badge
                    const statusCell = button.closest('tr').find('.badge');
                    statusCell.removeClass().addClass('badge bg-danger');
                    statusCell.text('Từ chối');
                    
                    // Hide action buttons
                    button.closest('.btn-group').html(`
                        <a href="/admin/comments/${commentId}" class="btn btn-info btn-sm" title="Xem chi tiết">
                            <i class="fas fa-eye"></i>
                        </a>
                        <form action="/admin/comments/${commentId}" method="POST" class="d-inline delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" title="Xóa"
                                    onclick="return confirm('Bạn có chắc muốn xóa bình luận này?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    `);
                    
                    // Update statistics
                    updateStats();
                    
                    if (typeof toastr !== 'undefined') {
                        toastr.success(response.message);
                    } else {
                        alert(response.message);
                    }
                }
            },
            error: function(xhr, status, error) {
                console.error('Reject error:', xhr, status, error);
                if (typeof toastr !== 'undefined') {
                    toastr.error('Có lỗi xảy ra khi từ chối bình luận!');
                } else {
                    alert('Có lỗi xảy ra khi từ chối bình luận!');
                }
            }
        });
    });

    // Update statistics
    function updateStats() {
        $.get('/admin/comments/stats', function(data) {
            // Update stats cards
            $('.border-left-primary .h5').text(data.total);
            $('.border-left-warning .h5').text(data.pending);
            $('.border-left-success .h5').text(data.approved);
            $('.border-left-danger .h5').text(data.rejected);
        });
    }

    // DataTable initialization
    $('#commentsTable').DataTable({
        "order": [[0, "desc"]],
        "pageLength": 25,
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Vietnamese.json"
        }
    });
});

// Test function
function testFunction() {
    console.log('Test function called!');
    alert('JavaScript is working!');
    
    // Test jQuery
    if (typeof $ !== 'undefined') {
        console.log('jQuery is working');
        console.log('Found approve buttons:', $('.approve-comment').length);
        console.log('Found reject buttons:', $('.reject-comment').length);
        
        // Test button click
        $('.approve-comment').each(function() {
            console.log('Button data:', $(this).data());
        });
    } else {
        console.log('jQuery is NOT working');
    }
}
</script>
@endpush
