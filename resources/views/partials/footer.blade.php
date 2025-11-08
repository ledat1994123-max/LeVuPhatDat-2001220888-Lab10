<!-- Footer -->
<footer class="bg-dark text-light mt-5">
    <div class="container py-4">
        <div class="row">
            <div class="col-md-6">
                <h5><i class="fas fa-newspaper"></i> Tin Tức 24H</h5>
                <p class="mb-0">Website tin tức công nghệ hàng đầu Việt Nam</p>
                <small class="text-muted">Cập nhật tin tức mới nhất về công nghệ, lập trình, framework...</small>
            </div>
            <div class="col-md-3">
                <h6>Danh mục</h6>
                <ul class="list-unstyled">
                    <li><a href="{{ route('tin.index', ['danh_muc' => 1]) }}" class="text-light text-decoration-none">Công nghệ</a></li>
                    <li><a href="{{ route('tin.index', ['danh_muc' => 2]) }}" class="text-light text-decoration-none">Lập trình</a></li>
                    <li><a href="{{ route('tin.index', ['danh_muc' => 3]) }}" class="text-light text-decoration-none">Framework</a></li>
                    <li><a href="{{ route('tin.index', ['danh_muc' => 4]) }}" class="text-light text-decoration-none">Database</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h6>Liên kết</h6>
                <ul class="list-unstyled">
                    <li><a href="{{ route('tin.index') }}" class="text-light text-decoration-none">Trang chủ</a></li>
                    <li><a href="{{ route('admin.tintuc.index') }}" class="text-light text-decoration-none">Quản trị</a></li>
                </ul>
            </div>
        </div>
        <hr class="my-3">
        <div class="row align-items-center">
            <div class="col-md-6">
                <small>&copy; {{ date('Y') }} Tin Tức 24H. All rights reserved.</small>
            </div>
            <div class="col-md-6 text-md-end">
                <small>Powered by Laravel {{ app()->version() }}</small>
            </div>
        </div>
    </div>
</footer>