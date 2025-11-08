@extends('layout')

@section('title', 'Danh sách tin tức')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Danh sách tin tức</h1>
    <a href="{{ route('admin.tintuc.index') }}" class="btn btn-outline-primary">
        <i class="fas fa-cog"></i> Quản trị
    </a>
</div>

<!-- Bài tập 05 & 07: Include search form partial -->
@include('partials.search-form')

@if($dsTin->isEmpty())
    <div class="alert alert-warning text-center">
        <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
        <h5>Không tìm thấy bài viết nào</h5>
        <p class="mb-0">
            @if(request('search') || request('danh_muc'))
                Không có bài viết nào phù hợp với điều kiện tìm kiếm.
            @else
                Chưa có bài viết nào được đăng.
            @endif
        </p>
    </div>
@else
    <div class="row g-4">
        @foreach($dsTin as $tin)
        <div class="col-md-6 col-lg-4">
            <x-news.card :tin="$tin" />
        </div>
        @endforeach
    </div>
    
    <!-- Bài tập 07: Phân trang -->
    @if($dsTin->hasPages())
    <div class="mt-5 d-flex justify-content-center">
        <nav aria-label="Phân trang tin tức">
            {{ $dsTin->links() }}
        </nav>
    </div>
    @endif
@endif
@endsection

@push('scripts')
<script>
// Auto-submit form when category changes
document.getElementById('danh_muc').addEventListener('change', function() {
    if (this.value !== '') {
        this.form.submit();
    }
});

// Search on Enter key
document.getElementById('search').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        this.form.submit();
    }
});
</script>
@endpush