@extends('layouts.admin')

@section('title', 'Chi tiết bình luận - Admin Dashboard')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Chi tiết bình luận</h1>
        <div>
            <button type="button" class="btn btn-info me-2" onclick="testFunction()">
                <i class="fas fa-bug me-2"></i>Test JavaScript
            </button>
            <a href="{{ route('admin.comments.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Quay lại
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Comment Details Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Thông tin bình luận</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="font-weight-bold text-dark">ID:</label>
                                <p class="text-muted">{{ $comment->id }}</p>
                            </div>
                            
                            <div class="mb-3">
                                <label class="font-weight-bold text-dark">Trạng thái:</label>
                                <div>
                                    <span class="badge {{ $comment->status_badge_class }}">
                                        {{ $comment->status_text }}
                                    </span>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="font-weight-bold text-dark">Ngày tạo:</label>
                                <p class="text-muted">{{ $comment->created_at->format('d/m/Y H:i:s') }}</p>
                            </div>
                            
                            <div class="mb-3">
                                <label class="font-weight-bold text-dark">Ngày cập nhật:</label>
                                <p class="text-muted">{{ $comment->updated_at->format('d/m/Y H:i:s') }}</p>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="font-weight-bold text-dark">Người dùng:</label>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-user-circle fa-2x text-primary me-2"></i>
                                    <div>
                                        <p class="mb-0 font-weight-bold">{{ $comment->user->name }}</p>
                                        <small class="text-muted">{{ $comment->user->email }}</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="font-weight-bold text-dark">Sách:</label>
                                <div class="d-flex align-items-center">
                                    <img src="{{ $comment->book->image_url }}" 
                                         alt="{{ $comment->book->title }}" 
                                         class="me-2" style="width: 50px; height: 70px; object-fit: cover;">
                                    <div>
                                        <p class="mb-0 font-weight-bold">{{ $comment->book->title }}</p>
                                        <small class="text-muted">{{ $comment->book->author }}</small>
                                    </div>
                                </div>
                            </div>
                            
                            @if($comment->parent_id)
                            <div class="mb-3">
                                <label class="font-weight-bold text-dark">Bình luận cha:</label>
                                <p class="text-muted">ID: {{ $comment->parent_id }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="font-weight-bold text-dark">Nội dung bình luận:</label>
                        <div class="border rounded p-3 bg-light">
                            <p class="mb-0">{{ $comment->content }}</p>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="d-flex gap-2">
                                                 @if($comment->status === 'pending')
                             <button type="button" class="btn btn-success approve-comment" 
                                     data-comment-id="{{ $comment->id }}"
                                     onclick="console.log('Approve button clicked via onclick'); testApprove({{ $comment->id }});">
                                 <i class="fas fa-check me-2"></i>Duyệt bình luận
                             </button>
                             <button type="button" class="btn btn-danger reject-comment" 
                                     data-comment-id="{{ $comment->id }}"
                                     onclick="console.log('Reject button clicked via onclick'); testReject({{ $comment->id }});">
                                 <i class="fas fa-times me-2"></i>Từ chối bình luận
                             </button>
                         @endif
                        
                        <form action="{{ route('admin.comments.destroy', $comment->id) }}" 
                              method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" 
                                    onclick="return confirm('Bạn có chắc muốn xóa bình luận này?')">
                                <i class="fas fa-trash me-2"></i>Xóa bình luận
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <!-- User Info Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Thông tin người dùng</h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <i class="fas fa-user-circle fa-4x text-primary"></i>
                    </div>
                    <div class="mb-2">
                        <label class="font-weight-bold text-dark">Tên:</label>
                        <p class="text-muted">{{ $comment->user->name }}</p>
                    </div>
                    <div class="mb-2">
                        <label class="font-weight-bold text-dark">Email:</label>
                        <p class="text-muted">{{ $comment->user->email }}</p>
                    </div>
                    <div class="mb-2">
                        <label class="font-weight-bold text-dark">Vai trò:</label>
                        <p class="text-muted">{{ ucfirst($comment->user->role ?? 'user') }}</p>
                    </div>
                    <div class="mb-2">
                        <label class="font-weight-bold text-dark">Ngày tham gia:</label>
                        <p class="text-muted">{{ $comment->user->created_at->format('d/m/Y') }}</p>
                    </div>
                </div>
            </div>
            
            <!-- Book Info Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Thông tin sách</h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <img src="{{ $comment->book->image_url }}" 
                             alt="{{ $comment->book->title }}" 
                             style="width: 100px; height: 140px; object-fit: cover; border-radius: 8px;">
                    </div>
                    <div class="mb-2">
                        <label class="font-weight-bold text-dark">Tiêu đề:</label>
                        <p class="text-muted">{{ $comment->book->title }}</p>
                    </div>
                    <div class="mb-2">
                        <label class="font-weight-bold text-dark">Tác giả:</label>
                        <p class="text-muted">{{ $comment->book->author }}</p>
                    </div>
                    <div class="mb-2">
                        <label class="font-weight-bold text-dark">Danh mục:</label>
                        <p class="text-muted">{{ $comment->book->category->name ?? 'Không có' }}</p>
                    </div>
                    <div class="mb-2">
                        <label class="font-weight-bold text-dark">Giá:</label>
                        <p class="text-muted">{{ number_format($comment->book->price) }} VNĐ</p>
                    </div>
                    <div class="text-center">
                        <a href="{{ route('books.show', $comment->book->id) }}" 
                           target="_blank" class="btn btn-primary btn-sm">
                            <i class="fas fa-external-link-alt me-2"></i>Xem sách
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Replies Section -->
    @if($comment->replies->count() > 0)
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        Bình luận trả lời ({{ $comment->replies->count() }})
                    </h6>
                </div>
                <div class="card-body">
                    @foreach($comment->replies as $reply)
                    <div class="reply-item border-bottom pb-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-reply fa-lg text-info me-2"></i>
                                <div>
                                    <span class="font-weight-bold">{{ $reply->user->name }}</span>
                                    <small class="text-muted ms-2">{{ $reply->created_at->format('d/m/Y H:i') }}</small>
                                </div>
                            </div>
                                                                <span class="badge {{ $reply->status_badge_class }}">
                                        {{ $reply->status_text }}
                                    </span>
                        </div>
                        <div class="reply-content mt-2">
                            <p class="mb-0">{{ $reply->content }}</p>
                        </div>
                        <div class="reply-actions mt-2">
                            @if($reply->status === 'pending')
                                <button type="button" class="btn btn-success btn-sm approve-reply" 
                                        data-reply-id="{{ $reply->id }}">
                                    <i class="fas fa-check me-1"></i>Duyệt
                                </button>
                                <button type="button" class="btn btn-danger btn-sm reject-reply" 
                                        data-reply-id="{{ $reply->id }}">
                                    <i class="fas fa-times me-1"></i>Từ chối
                                </button>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    console.log('Comment detail page loaded');
    console.log('jQuery version:', $.fn.jquery);
    console.log('jQuery loaded:', typeof $ !== 'undefined');
    
    // Check if buttons exist
    console.log('Approve button found:', $('.approve-comment').length);
    console.log('Reject button found:', $('.reject-comment').length);
    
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
                    $('.badge').removeClass().addClass('badge bg-success');
                    $('.badge').text('Đã duyệt');
                    
                    // Hide action buttons
                    $('.approve-comment, .reject-comment').hide();
                    
                    // Show success message
                    if (typeof toastr !== 'undefined') {
                        toastr.success(response.message);
                    } else {
                        alert(response.message);
                    }
                    
                    // Reload page after 1 second
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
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
                    $('.badge').removeClass().addClass('badge bg-danger');
                    $('.badge').text('Từ chối');
                    
                    // Hide action buttons
                    $('.approve-comment, .reject-comment').hide();
                    
                    // Show success message
                    if (typeof toastr !== 'undefined') {
                        toastr.success(response.message);
                    } else {
                        alert(response.message);
                    }
                    
                    // Reload page after 1 second
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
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

    // Approve reply
    $('.approve-reply').click(function() {
        const replyId = $(this).data('reply-id');
        const button = $(this);
        
        $.ajax({
            url: `/admin/comments/${replyId}/approve`,
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    // Update status badge
                    button.closest('.reply-item').find('.badge').removeClass().addClass('badge badge-success');
                    button.closest('.reply-item').find('.badge').text('Đã duyệt');
                    
                    // Hide action buttons
                    button.closest('.reply-actions').find('.approve-reply, .reject-reply').hide();
                    
                    toastr.success(response.message);
                }
            },
            error: function() {
                toastr.error('Có lỗi xảy ra khi duyệt bình luận trả lời!');
            }
        });
    });

    // Reject reply
    $('.reject-reply').click(function() {
        const replyId = $(this).data('reply-id');
        const button = $(this);
        
        $.ajax({
            url: `/admin/comments/${replyId}/reject`,
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    // Update status badge
                    button.closest('.reply-item').find('.badge').removeClass().addClass('badge badge-danger');
                    button.closest('.reply-item').find('.badge').text('Từ chối');
                    
                    // Hide action buttons
                    button.closest('.reply-actions').find('.approve-reply, .reject-reply').hide();
                    
                    toastr.success(response.message);
                }
            },
            error: function() {
                toastr.error('Có lỗi xảy ra khi từ chối bình luận trả lời!');
            }
        });
    });
});

// Test function - Global scope
window.testFunction = function() {
    console.log('Test function called!');
    alert('JavaScript is working!');
    
    // Test jQuery
    if (typeof $ !== 'undefined') {
        console.log('jQuery is working');
        console.log('Found approve button:', $('.approve-comment').length);
        console.log('Found reject button:', $('.reject-comment').length);
        
        // Test button data
        $('.approve-comment').each(function() {
            console.log('Approve button data:', $(this).data());
        });
        
        $('.reject-comment').each(function() {
            console.log('Reject button data:', $(this).data());
        });
    } else {
        console.log('jQuery is NOT working');
    }
};

// Test approve function - Global scope
window.testApprove = function(commentId) {
    console.log('testApprove called with ID:', commentId);
    alert('Approve button clicked! Comment ID: ' + commentId);
    
    // Test AJAX call
    if (typeof $ !== 'undefined') {
        console.log('Making AJAX call to approve comment...');
        $.ajax({
            url: `/admin/comments/${commentId}/approve`,
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                console.log('Approve success:', response);
                alert('Duyệt thành công: ' + response.message);
                location.reload();
            },
            error: function(xhr, status, error) {
                console.error('Approve error:', xhr, status, error);
                alert('Lỗi khi duyệt: ' + error);
            }
        });
    } else {
        alert('jQuery không hoạt động!');
    }
};

// Test reject function - Global scope
window.testReject = function(commentId) {
    console.log('testReject called with ID:', commentId);
    alert('Reject button clicked! Comment ID: ' + commentId);
    
    // Test AJAX call
    if (typeof $ !== 'undefined') {
        console.log('Making AJAX call to reject comment...');
        $.ajax({
            url: `/admin/comments/${commentId}/reject`,
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                console.log('Reject success:', response);
                alert('Từ chối thành công: ' + response.message);
                location.reload();
            },
            error: function(xhr, status, error) {
                console.error('Reject error:', xhr, status, error);
                alert('Lỗi khi từ chối: ' + error);
            }
        });
    } else {
        alert('jQuery không hoạt động!');
    }
};
</script>
@endpush
