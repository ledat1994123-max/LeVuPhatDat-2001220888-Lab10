@extends('admin.layout')

@section('title', 'Thêm tin tức mới')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Thông tin tin tức</h5>
            </div>
            <div class="card-body">
                <form id="createForm" action="#" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="danh_muc_id" class="form-label">Danh mục <span class="text-danger">*</span></label>
                        <select class="form-select" id="danh_muc_id" name="danh_muc_id" required>
                            <option value="">-- Chọn danh mục --</option>
                            @foreach($danhMucs as $dm)
                                <option value="{{ $dm->id }}">{{ $dm->ten_danh_muc }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="tieude" class="form-label">Tiêu đề <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="tieude" name="tieude" required>
                    </div>

                    <div class="mb-3">
                        <label for="tomtat" class="form-label">Tóm tắt <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="tomtat" name="tomtat" rows="3" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="noidung" class="form-label">Nội dung <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="noidung" name="noidung" rows="8" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="hinhanh" class="form-label">Hình ảnh</label>
                        <input type="file" class="form-control" id="hinhanh" name="hinhanh" accept="image/*">
                        <div class="form-text">Chọn file hình ảnh (jpg, png, gif). Tối đa 2MB.</div>
                    </div>

                    <div class="mb-3">
                        <label for="ngaydang" class="form-label">Ngày đăng</label>
                        <input type="datetime-local" class="form-control" id="ngaydang" name="ngaydang" 
                               value="{{ date('Y-m-d\TH:i') }}">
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
                    <button type="submit" form="createForm" class="btn btn-primary">
                        <i class="fas fa-save"></i> Lưu tin tức
                    </button>
                    <a href="{{ route('admin.tintuc.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Quay lại
                    </a>
                </div>

                <hr>

                <div class="alert alert-info">
                    <strong><i class="fas fa-info-circle"></i> Lưu ý:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Các trường có dấu * là bắt buộc</li>
                        <li>Tiêu đề nên ngắn gọn, súc tích</li>
                        <li>Tóm tắt nên dài 100-200 ký tự</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Preview card -->
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Xem trước</h5>
            </div>
            <div class="card-body">
                <div id="preview" class="text-muted">
                    <small>Nhập thông tin để xem trước tin tức...</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('createForm');
    const preview = document.getElementById('preview');
    
    // Preview functionality
    function updatePreview() {
        const tieude = document.getElementById('tieude').value;
        const tomtat = document.getElementById('tomtat').value;
        const danhMucSelect = document.getElementById('danh_muc_id');
        const danhMuc = danhMucSelect.options[danhMucSelect.selectedIndex].text;
        
        if (tieude || tomtat) {
            preview.innerHTML = `
                <div class="card">
                    <div class="card-body p-3">
                        ${danhMucSelect.value ? `<span class="badge bg-info mb-2">${danhMuc}</span>` : ''}
                        <h6 class="card-title">${tieude || 'Tiêu đề tin tức...'}</h6>
                        <p class="card-text"><small class="text-muted">${tomtat || 'Tóm tắt tin tức...'}</small></p>
                    </div>
                </div>
            `;
        } else {
            preview.innerHTML = '<small class="text-muted">Nhập thông tin để xem trước tin tức...</small>';
        }
    }
    
    // Bind events
    ['tieude', 'tomtat', 'danh_muc_id'].forEach(id => {
        document.getElementById(id).addEventListener('input', updatePreview);
    });
    
    // Form submit handler (demo only)
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        alert('Đây chỉ là giao diện demo. Chức năng lưu sẽ được triển khai trong phần backend!');
    });
});
</script>
@endsection