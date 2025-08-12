@extends('layouts.admin')

@section('title', 'Quản lý Team - BookStore')

@section('content')
<section class="admin-section">
    <div class="container">
        <div class="admin-header">
            <h1 class="admin-title">
                <i class="fas fa-users me-2"></i>
                Quản lý Team Member
            </h1>
            <p class="admin-subtitle">Upload và quản lý ảnh team member</p>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="upload-form-container">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Có lỗi xảy ra:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <h2 class="section-title">Upload ảnh Team Member</h2>
                    
                    <form class="upload-form" method="POST" action="{{ route('admin.team.store') }}" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name" class="form-label">
                                        <i class="fas fa-user me-1"></i>
                                        Tên thành viên *
                                    </label>
                                    <input type="text" 
                                           id="name" 
                                           name="name" 
                                           class="form-control" 
                                           placeholder="Nhập tên thành viên"
                                           value="{{ old('name') }}"
                                           required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="position" class="form-label">
                                        <i class="fas fa-briefcase me-1"></i>
                                        Chức vụ *
                                    </label>
                                    <input type="text" 
                                           id="position" 
                                           name="position" 
                                           class="form-control" 
                                           placeholder="Nhập chức vụ"
                                           value="{{ old('position') }}"
                                           required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="description" class="form-label">
                                <i class="fas fa-info-circle me-1"></i>
                                Mô tả
                            </label>
                            <textarea id="description" 
                                      name="description" 
                                      class="form-control" 
                                      rows="3" 
                                      placeholder="Mô tả về thành viên...">{{ old('description') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="image" class="form-label">
                                <i class="fas fa-image me-1"></i>
                                Ảnh thành viên *
                            </label>
                            <div class="file-upload-container" id="fileUploadContainer">
                                <div class="file-upload-icon">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                </div>
                                <div class="file-upload-text">Kéo thả ảnh hoặc click để chọn</div>
                                <div class="file-upload-hint">Hỗ trợ: JPG, PNG, GIF (Tối đa 5MB)</div>
                                <input type="file" name="image" class="file-input" accept="image/*" required>
                            </div>
                            <div class="preview-container" id="previewContainer">
                                <img src="" alt="Preview" class="preview-image" id="previewImage">
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="submit-btn">
                                <i class="fas fa-upload me-2"></i>
                                Upload Team Member
                            </button>
                            <button type="button" class="reset-btn" onclick="resetForm()">
                                <i class="fas fa-plus me-2"></i>
                                Thêm mới
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="current-team">
                    <h2 class="section-title">Team Member Hiện Tại</h2>
                    
                    <div class="team-list">
                        <div class="team-item">
                            <div class="team-avatar">
                                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=100&q=80" 
                                     alt="Nguyễn Văn An">
                            </div>
                            <div class="team-details">
                                <h4>Nguyễn Văn An</h4>
                                <p>Founder & CEO</p>
                            </div>
                            <div class="team-actions">
                                <button class="btn-edit" title="Chỉnh sửa" onclick="editTeamMember('Nguyễn Văn An', 'Founder & CEO', 'Chuyên gia về công nghệ và quản lý thư viện số', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=300&q=80')">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn-delete" title="Xóa" onclick="deleteTeamMember('Nguyễn Văn An')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>

                        <div class="team-item">
                            <div class="team-avatar">
                                <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=crop&w=100&q=80" 
                                     alt="Trần Thị Bình">
                            </div>
                            <div class="team-details">
                                <h4>Trần Thị Bình</h4>
                                <p>Content Manager</p>
                            </div>
                            <div class="team-actions">
                                <button class="btn-edit" title="Chỉnh sửa" onclick="editTeamMember('Trần Thị Bình', 'Content Manager', 'Chuyên gia về nội dung và marketing', 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=crop&w=300&q=80')">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn-delete" title="Xóa" onclick="deleteTeamMember('Trần Thị Bình')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>

                        <div class="team-item">
                            <div class="team-avatar">
                                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=100&q=80" 
                                     alt="Lê Văn Cường">
                            </div>
                            <div class="team-details">
                                <h4>Lê Văn Cường</h4>
                                <p>Technical Lead</p>
                            </div>
                            <div class="team-actions">
                                <button class="btn-edit" title="Chỉnh sửa" onclick="editTeamMember('Lê Văn Cường', 'Technical Lead', 'Chuyên gia về phát triển phần mềm', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=300&q=80')">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn-delete" title="Xóa" onclick="deleteTeamMember('Lê Văn Cường')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.admin-section {
    padding: 2rem 0;
}

.admin-header {
    text-align: center;
    margin-bottom: 3rem;
}

.admin-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 1rem;
}

.admin-subtitle {
    color: var(--text-light);
    font-size: 1.1rem;
}

.upload-form-container {
    background: var(--white);
    padding: 2rem;
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-light);
    margin-bottom: 2rem;
}

.upload-form .form-group {
    margin-bottom: 1.5rem;
}

.upload-form .form-label {
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 0.5rem;
}

.upload-form .form-control {
    border: 2px solid #e2e8f0;
    border-radius: 10px;
    padding: 0.75rem 1rem;
    transition: var(--transition);
}

.upload-form .form-control:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

.file-upload-container {
    border: 2px dashed #e2e8f0;
    border-radius: 10px;
    padding: 2rem;
    text-align: center;
    cursor: pointer;
    transition: var(--transition);
    position: relative;
}

.file-upload-container:hover {
    border-color: var(--primary-color);
    background: rgba(102, 126, 234, 0.05);
}

.file-upload-icon {
    font-size: 3rem;
    color: var(--primary-color);
    margin-bottom: 1rem;
}

.file-upload-text {
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 0.5rem;
}

.file-upload-hint {
    color: var(--text-light);
    font-size: 0.9rem;
}

.file-input {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    cursor: pointer;
}

.preview-container {
    display: none;
    margin-top: 1rem;
}

.preview-image {
    max-width: 200px;
    border-radius: 10px;
    box-shadow: var(--shadow-light);
}

.submit-btn {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: var(--white);
    border: none;
    padding: 1rem 2rem;
    border-radius: 25px;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: var(--transition);
    display: inline-flex;
    align-items: center;
}

.submit-btn:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-medium);
}

.reset-btn {
    background: linear-gradient(135deg, #6c757d, #495057);
    color: var(--white);
    border: none;
    padding: 1rem 2rem;
    border-radius: 25px;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: var(--transition);
    display: inline-flex;
    align-items: center;
    margin-left: 1rem;
}

.reset-btn:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-medium);
}

.current-team {
    background: var(--white);
    padding: 2rem;
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-light);
}

.team-list {
    margin-top: 1rem;
}

.team-item {
    display: flex;
    align-items: center;
    padding: 1rem;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    margin-bottom: 1rem;
    transition: var(--transition);
}

.team-item:hover {
    box-shadow: var(--shadow-light);
}

.team-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    overflow: hidden;
    margin-right: 1rem;
}

.team-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.team-details {
    flex: 1;
}

.team-details h4 {
    font-size: 1rem;
    font-weight: 600;
    color: var(--text-dark);
    margin: 0 0 0.25rem 0;
}

.team-details p {
    font-size: 0.9rem;
    color: var(--text-light);
    margin: 0;
}

.team-actions {
    display: flex;
    gap: 0.5rem;
}

.btn-edit, .btn-delete {
    width: 35px;
    height: 35px;
    border: none;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: var(--transition);
}

.btn-edit {
    background: var(--primary-color);
    color: var(--white);
}

.btn-delete {
    background: #ef4444;
    color: var(--white);
}

.btn-edit:hover, .btn-delete:hover {
    transform: scale(1.1);
}

@media (max-width: 768px) {
    .admin-title {
        font-size: 2rem;
    }
    
    .current-team {
        margin-top: 2rem;
    }
}
</style>

<script>
// File upload preview
document.getElementById('fileUploadContainer').addEventListener('click', function() {
    document.querySelector('.file-input').click();
});

document.querySelector('.file-input').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        // Validate file size (5MB)
        if (file.size > 5 * 1024 * 1024) {
            alert('File quá lớn! Vui lòng chọn file nhỏ hơn 5MB.');
            this.value = '';
            return;
        }
        
        // Validate file type
        const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
        if (!allowedTypes.includes(file.type)) {
            alert('Chỉ hỗ trợ file JPG, PNG, GIF!');
            this.value = '';
            return;
        }
        
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImage').src = e.target.result;
            document.getElementById('previewContainer').style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
});

// Drag and drop
document.getElementById('fileUploadContainer').addEventListener('dragover', function(e) {
    e.preventDefault();
    this.style.borderColor = 'var(--primary-color)';
    this.style.background = 'rgba(102, 126, 234, 0.05)';
});

document.getElementById('fileUploadContainer').addEventListener('dragleave', function(e) {
    e.preventDefault();
    this.style.borderColor = '#e2e8f0';
    this.style.background = 'transparent';
});

document.getElementById('fileUploadContainer').addEventListener('drop', function(e) {
    e.preventDefault();
    const files = e.dataTransfer.files;
    if (files.length > 0) {
        document.querySelector('.file-input').files = files;
        const event = new Event('change');
        document.querySelector('.file-input').dispatchEvent(event);
    }
});

// Team member management functions
function editTeamMember(name, position, description, imageUrl) {
    // Fill the form with current data
    document.getElementById('name').value = name;
    document.getElementById('position').value = position;
    document.getElementById('description').value = description;
    
    // Show current image preview
    document.getElementById('previewImage').src = imageUrl;
    document.getElementById('previewContainer').style.display = 'block';
    
    // Change form title and button
    document.querySelector('.upload-form-container h2').textContent = 'Chỉnh sửa Team Member';
    document.querySelector('.submit-btn').innerHTML = '<i class="fas fa-save me-2"></i>Lưu thay đổi';
    
    // Scroll to form
    document.querySelector('.upload-form-container').scrollIntoView({ 
        behavior: 'smooth' 
    });
    
    // Show success message
    showNotification('Đã load thông tin ' + name + ' vào form để chỉnh sửa!', 'info');
}

function deleteTeamMember(name) {
    if (confirm('Bạn có chắc chắn muốn xóa ' + name + ' khỏi team?')) {
        // Simulate deletion
        const teamItem = event.target.closest('.team-item');
        teamItem.style.animation = 'fadeOut 0.5s ease-out';
        
        setTimeout(() => {
            teamItem.remove();
            showNotification('Đã xóa ' + name + ' khỏi team!', 'success');
        }, 500);
    }
}

function showNotification(message, type = 'info') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `alert alert-${type === 'success' ? 'success' : 'info'} alert-dismissible fade show position-fixed`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    // Add to page
    document.body.appendChild(notification);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 3000);
}

function resetForm() {
    // Clear form fields
    document.getElementById('name').value = '';
    document.getElementById('position').value = '';
    document.getElementById('description').value = '';
    
    // Clear file input
    document.querySelector('.file-input').value = '';
    
    // Hide preview
    document.getElementById('previewContainer').style.display = 'none';
    
    // Reset form title and button
    document.querySelector('.upload-form-container h2').textContent = 'Upload ảnh Team Member';
    document.querySelector('.submit-btn').innerHTML = '<i class="fas fa-upload me-2"></i>Upload Team Member';
    
    showNotification('Đã reset form để thêm team member mới!', 'info');
}

// Add CSS animation for fade out
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeOut {
        from { opacity: 1; transform: translateX(0); }
        to { opacity: 0; transform: translateX(-100%); }
    }
`;
document.head.appendChild(style);
</script>
@endsection 