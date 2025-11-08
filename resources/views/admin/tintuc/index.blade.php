@extends('admin.layout')

@section('title', 'Quản lý tin tức')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <p class="text-muted mb-0">Quản lý toàn bộ tin tức trên website</p>
    </div>
    <a href="{{ route('admin.tintuc.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Thêm tin tức mới
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Hình ảnh</th>
                        <th>Tiêu đề</th>
                        <th>Danh mục</th>
                        <th>Ngày đăng</th>
                        <th width="150">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dsTin as $tin)
                    <tr>
                        <td class="align-middle">
                            <strong>#{{ $tin->id }}</strong>
                        </td>
                        <td class="align-middle">
                            @if($tin->hinhanh)
                                <img src="{{ asset('images/news/' . $tin->hinhanh) }}" 
                                     alt="{{ $tin->tieude }}" 
                                     class="rounded" 
                                     style="width: 60px; height: 40px; object-fit: cover;">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                     style="width: 60px; height: 40px;">
                                    <i class="fas fa-image text-muted"></i>
                                </div>
                            @endif
                        </td>
                        <td class="align-middle">
                            <div>
                                <strong>{{ Str::limit($tin->tieude, 50) }}</strong>
                                <br>
                                <small class="text-muted">{{ Str::limit($tin->tomtat, 80) }}</small>
                            </div>
                        </td>
                        <td class="align-middle">
                            @if($tin->danhMuc)
                                <span class="badge bg-info">{{ $tin->danhMuc->ten_danh_muc }}</span>
                            @else
                                <span class="badge bg-secondary">Chưa phân loại</span>
                            @endif
                        </td>
                        <td class="align-middle">
                            <small>
                                {{ \Carbon\Carbon::parse($tin->ngaydang)->format('d/m/Y H:i') }}
                            </small>
                        </td>
                        <td class="align-middle">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('tin.show', $tin->id) }}" 
                                   class="btn btn-outline-info" 
                                   title="Xem chi tiết" target="_blank">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.tintuc.edit', $tin->id) }}" 
                                   class="btn btn-outline-warning" 
                                   title="Chỉnh sửa">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button class="btn btn-outline-danger" 
                                        title="Xóa" 
                                        onclick="confirmDelete({{ $tin->id }})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            <div class="text-muted">
                                <i class="fas fa-inbox fa-3x mb-3"></i>
                                <p>Chưa có tin tức nào. <a href="{{ route('admin.tintuc.create') }}">Thêm tin tức đầu tiên</a></p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Phân trang -->
@if($dsTin->hasPages())
<div class="d-flex justify-content-center mt-4">
    {{ $dsTin->links() }}
</div>
@endif

@endsection

@section('scripts')
<script>
function confirmDelete(id) {
    if (confirm('Bạn có chắc chắn muốn xóa tin tức này?')) {
        // Ở đây sẽ gửi request delete (chỉ là giao diện nên chưa implement)
        alert('Chức năng xóa sẽ được triển khai trong phần backend!');
    }
}
</script>
@endsection