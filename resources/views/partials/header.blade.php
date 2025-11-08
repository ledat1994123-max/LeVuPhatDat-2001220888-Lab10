<!-- Header Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="{{ route('tin.index') }}">
            <i class="fas fa-newspaper"></i> Tin Tức 24H
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('tin.index') ? 'active' : '' }}" 
                       href="{{ route('tin.index') }}">
                        <i class="fas fa-home"></i> Trang chủ
                    </a>
                </li>
                @if(isset($danhMucs))
                    @foreach($danhMucs as $dm)
                    <li class="nav-item">
                        <a class="nav-link {{ request('danh_muc') == $dm->id ? 'active' : '' }}" 
                           href="{{ route('tin.index', ['danh_muc' => $dm->id]) }}">
                            {{ $dm->ten_danh_muc }}
                        </a>
                    </li>
                    @endforeach
                @endif
            </ul>
            
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.tintuc.index') }}">
                        <i class="fas fa-cog"></i> Quản trị
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>