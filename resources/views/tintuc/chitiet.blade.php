@extends('layout')

@section('title', $tin->tieude)

@section('content')
<article class="row">
    <div class="col-lg-8 mx-auto">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('tin.index') }}"><i class="fas fa-home"></i> Trang chủ</a>
                </li>
                @if($tin->danhMuc)
                <li class="breadcrumb-item">
                    <a href="{{ route('tin.index', ['danh_muc' => $tin->danhMuc->id]) }}">
                        {{ $tin->danhMuc->ten_danh_muc }}
                    </a>
                </li>
                @endif
                <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($tin->tieude, 50) }}</li>
            </ol>
        </nav>

        <header class="mb-4">
            <!-- Category Badge -->
            @if($tin->danhMuc)
            <div class="mb-2">
                <a href="{{ route('tin.index', ['danh_muc' => $tin->danhMuc->id]) }}" 
                   class="badge bg-primary text-decoration-none">
                    <i class="fas fa-tag"></i> {{ $tin->danhMuc->ten_danh_muc }}
                </a>
            </div>
            @endif

            <h1 class="h2 mb-3">{{ $tin->tieude }}</h1>
            
            <!-- Meta Information -->
            <div class="d-flex align-items-center text-muted small mb-3">
                <span class="me-3">
                    <i class="fas fa-calendar-alt"></i>
                    {{ \Carbon\Carbon::parse($tin->ngaydang)->format('d/m/Y H:i') }}
                </span>
                <span class="me-3">
                    <i class="fas fa-eye"></i>
                    {{ rand(100, 999) }} lượt xem
                </span>
            </div>

            <!-- Summary -->
            <div class="alert alert-light border-start border-primary border-4">
                <strong>{{ $tin->tomtat }}</strong>
            </div>
        </header>

        <!-- Main Image -->
        @if($tin->hinhanh)
        <figure class="mb-4">
            <img src="{{ asset('images/news/' . $tin->hinhanh) }}" 
                 class="img-fluid rounded shadow" 
                 alt="{{ $tin->tieude }}">
            <figcaption class="text-muted small mt-2">
                <i class="fas fa-image"></i> {{ $tin->tieude }}
            </figcaption>
        </figure>
        @endif

        <!-- Content -->
        <div class="content fs-5 lh-lg">
            {!! nl2br(e($tin->noidung)) !!}
        </div>

        <hr class="my-4">

        <!-- Action Buttons -->
        <div class="d-flex justify-content-between align-items-center">
            <a href="{{ route('tin.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Quay lại danh sách
            </a>
            
            <div class="btn-group">
                <button class="btn btn-outline-primary btn-sm" onclick="shareArticle()">
                    <i class="fas fa-share-alt"></i> Chia sẻ
                </button>
                <button class="btn btn-outline-success btn-sm" onclick="printArticle()">
                    <i class="fas fa-print"></i> In bài viết
                </button>
            </div>
        </div>
    </div>
</article>

<!-- Related Articles Section -->
<section class="mt-5">
    <div class="container">
        <h3 class="h4 mb-4">
            <i class="fas fa-newspaper"></i> Tin tức liên quan
        </h3>
        <div class="row">
            <!-- Placeholder for related articles -->
            <div class="col-12">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    Tính năng hiển thị tin tức liên quan sẽ được phát triển trong các phiên bản tiếp theo.
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
function shareArticle() {
    if (navigator.share) {
        navigator.share({
            title: '{{ $tin->tieude }}',
            text: '{{ $tin->tomtat }}',
            url: window.location.href
        });
    } else {
        // Fallback: Copy URL to clipboard
        navigator.clipboard.writeText(window.location.href);
        alert('Đã sao chép link bài viết vào clipboard!');
    }
}

function printArticle() {
    window.print();
}
</script>
@endpush

@push('styles')
<style>
.content {
    line-height: 1.8;
}
.content p {
    margin-bottom: 1.2rem;
}
@media print {
    .btn, .breadcrumb, nav, footer {
        display: none !important;
    }
}
</style>
@endpush