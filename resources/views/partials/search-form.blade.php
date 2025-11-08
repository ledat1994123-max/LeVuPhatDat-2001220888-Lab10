<!-- Search and Filter Form -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('tin.index') }}" class="row g-3">
            <div class="col-md-4">
                <label for="danh_muc" class="form-label">
                    <i class="fas fa-filter"></i> Lọc theo danh mục:
                </label>
                <select name="danh_muc" id="danh_muc" class="form-select">
                    <option value="">-- Tất cả danh mục --</option>
                    @foreach($danhMucs as $dm)
                        <option value="{{ $dm->id }}" {{ request('danh_muc') == $dm->id ? 'selected' : '' }}>
                            {{ $dm->ten_danh_muc }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label for="search" class="form-label">
                    <i class="fas fa-search"></i> Tìm kiếm theo tiêu đề:
                </label>
                <input type="text" name="search" id="search" class="form-control" 
                       placeholder="Nhập từ khóa tìm kiếm..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <div class="btn-group w-100">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Tìm
                    </button>
                    <a href="{{ route('tin.index') }}" class="btn btn-outline-secondary" title="Xóa bộ lọc">
                        <i class="fas fa-times"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Filter Results Display -->
@if(request('danh_muc') || request('search'))
<div class="alert alert-info d-flex align-items-center">
    <i class="fas fa-info-circle me-2"></i>
    <div class="flex-grow-1">
        <strong>Kết quả lọc:</strong>
        @if(request('danh_muc'))
            <span class="badge bg-primary ms-1">{{ $danhMucs->find(request('danh_muc'))->ten_danh_muc ?? 'Không xác định' }}</span>
        @endif
        @if(request('search'))
            <span class="badge bg-success ms-1">"{{ request('search') }}"</span>
        @endif
        - Tìm thấy <strong>{{ $dsTin->total() }}</strong> kết quả
    </div>
    <a href="{{ route('tin.index') }}" class="btn btn-sm btn-outline-primary">
        <i class="fas fa-times"></i> Xóa bộ lọc
    </a>
</div>
@endif