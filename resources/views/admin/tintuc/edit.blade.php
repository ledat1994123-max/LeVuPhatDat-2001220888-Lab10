@extends('admin.layout')

@section('title', 'Chỉnh sửa tin tức')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Chỉnh sửa tin tức #{{ $tin->id }}</h5>
            </div>
            <div class="card-body">
                <form id="editForm" action="#" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="danh_muc_id" class="form-label">Danh mục <span class="text-danger">*</span></label>
                        <select class="form-select" id="danh_muc_id" name="danh_muc_id" required>
                            <option value="">-- Chọn danh mục --</option>
                            @foreach($danhMucs as $dm)
                                <option value="{{ $dm->id }}" {{ $tin->danh_muc_id == $dm->id ? 'selected' : '' }}>
                                    {{ $dm->ten_danh_muc }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="tieude" class="form-label">Tiêu đề <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="tieude" name="tieude" 
                               value="{{ $tin->tieude }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="tomtat" class="form-label">Tóm tắt <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="tomtat" name="tomtat" rows="3" required>{{ $tin->tomtat }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="noidung" class="form-label">Nội dung <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="noidung" name="noidung" rows="8" required>{{ $tin->noidung }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="hinhanh" class="form-label">Hình ảnh</label>
                        <input type="file" class="form-control" id="hinhanh" name="hinhanh" accept="image/*">
                        <div class="form-text">Chọn file hình ảnh mới (jpg, png, gif). Để trống nếu không muốn thay đổi.</div>
                    </div>

                    <div class="mb-3">
                        <label for="ngaydang" class="form-label">Ngày đăng</label>
                        <input type="datetime-local" class="form-control" id="ngaydang" name="ngaydang" 
                               value="{{ \Carbon\Carbon::parse($tin->ngaydang)->format('Y-m-d\TH:i') }}">
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Thao tác</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button type="submit" form="editForm" class="btn btn-success">
                        <i class="fas fa-save"></i> Cập nhật tin tức
                    </button>
                    <a href="{{ route('tin.show', $tin->id) }}" class="btn btn-outline-info" target="_blank">
                        <i class="fas fa-eye"></i> Xem chi tiết
                    </a>
                    <a href="{{ route('admin.tintuc.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Quay lại
                    </a>
                </div>

                <hr>

                <div class="alert alert-warning">
                    <strong><i class="fas fa-exclamation-triangle"></i> Lưu ý:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Thay đổi sẽ được lưu ngay lập tức</li>
                        <li>Hình ảnh cũ sẽ bị thay thế nếu tải lên hình mới</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Current image -->
        @if($tin->hinhanh)
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Hình ảnh hiện tại</h5>
            </div>
            <div class="card-body">
                <img src="{{ asset('images/news/' . $tin->hinhanh) }}" 
                     alt="{{ $tin->tieude }}" 
                     class="img-fluid rounded">
            </div>
        </div>
        @endif

        <!-- Info card -->
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Thông tin tin tức</h5>
            </div>
            <div class="card-body">
                <p><strong>ID:</strong> #{{ $tin->id }}</p>
                <p><strong>Tạo lúc:</strong> {{ $tin->created_at->format('d/m/Y H:i') }}</p>
                <p><strong>Cập nhật:</strong> {{ $tin->updated_at->format('d/m/Y H:i') }}</p>
                <p><strong>Danh mục hiện tại:</strong> 
                    @if($tin->danhMuc)
                        <span class="badge bg-info">{{ $tin->danhMuc->ten_danh_muc }}</span>
                    @else
                        <span class="badge bg-secondary">Chưa phân loại</span>
                    @endif
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('editForm');
    
    // Form submit handler (demo only)
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        if (confirm('Bạn có chắc chắn muốn cập nhật tin tức này?')) {
            alert('Đây chỉ là giao diện demo. Chức năng cập nhật sẽ được triển khai trong phần backend!');
        }
    });
});
</script>
@endsection