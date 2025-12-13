<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IVY moda - @yield('title', 'Trang chủ')</title>

    <!-- CSRF token cho AJAX -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- CSS tùy chỉnh -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

@php use Illuminate\Support\Facades\Auth; @endphp

{{-- HEADER --}}
<header class="bg-white shadow-sm sticky-top">
    <div class="container py-2" style="max-width: 1300px; margin: 0 auto;">
        <div class="d-flex align-items-center justify-content-between">
            <!-- Logo -->
            <div class="flex-shrink-0">
                <a href="{{ route('home') }}" class="navbar-brand d-flex align-items-center">
                    <img src="{{ asset('images/logo1.png') }}" alt="IVY moda" height="45">
                </a>
            </div>

            <!-- Menu -->
            <nav class="flex-grow-1 mx-4">
                <ul class="nav justify-content-center align-items-center">
                    <li class="nav-item"><a href="{{ route('category.nu') }}" class="nav-link text-dark fw-bold px-3">NỮ</a></li>
                    <li class="nav-item"><a href="{{ route('category.nam') }}" class="nav-link text-dark fw-bold px-3">NAM</a></li>
                    <li class="nav-item"><a href="{{ route('category.sale') }}" class="nav-link text-danger fw-bold px-3">SALE OUTLET - HÀNG GIÁ CUỐI TỪ 150K</a></li>
                    <li class="nav-item"><a href="{{ route('category.collection') }}" class="nav-link text-dark fw-bold px-3">BỘ SƯU TẬP</a></li>
                </ul>
            </nav>

            <!-- Tìm kiếm + icon -->
            <div class="d-flex align-items-center" style="gap: 20px;">
                <form class="d-flex" role="search" style="width: 220px;">
                    <input class="form-control form-control-sm border-dark rounded-pill"
                           type="search" placeholder="Tìm kiếm..." aria-label="Search">
                </form>

                {{-- Dropdown user --}}
                <div class="dropdown">
                    <a class="text-dark dropdown-toggle" href="#" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person fs-5"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        @guest
                            <li><a class="dropdown-item" href="{{ route('login') }}">Đăng nhập</a></li>
                            <li><a class="dropdown-item" href="{{ route('register') }}">Đăng ký</a></li>
                        @else
                            <li><a class="dropdown-item" href="#">{{ Auth::user()->name }}</a></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="dropdown-item" type="submit">Đăng xuất</button>
                                </form>
                            </li>
                        @endguest
                    </ul>
                </div>

                {{-- Icon giỏ hàng --}}
                <a href="{{ route('cart.index') }}" class="text-dark position-relative">
                    <i class="bi bi-bag fs-5"></i>
                    <span id="cartCount" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        {{ array_sum(array_column(session('cart') ?? [], 'quantity')) ?? 0 }}
                    </span>
                </a>
            </div>
        </div>
    </div>
</header>

{{-- FLASH MESSAGE --}}
<div id="flash-message-container" style="position: fixed; top: 20px; right: 20px; z-index: 1050;">
    @php
        $flashTypes = ['success', 'error', 'warning', 'info'];
        $flashMessage = null;
        $flashType = null;
        foreach ($flashTypes as $type) {
            if (session($type)) {
                $flashType = $type;
                $flashMessage = session($type);
                break;
            }
        }
    @endphp

    @if($flashMessage)
        <div class="alert alert-{{ $flashType == 'error' ? 'danger' : $flashType }} alert-dismissible fade show" role="alert">
            {{ is_array($flashMessage) ? implode(', ', $flashMessage) : $flashMessage }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
</div>

{{-- MAIN CONTENT --}}
<main class="mt-3">
    <div class="container">
        @yield('content')
    </div>
</main>

{{-- FOOTER --}}
<footer class="bg-dark text-white mt-5 py-4">
    <div class="container text-center">
        <p>© 2025 IVY moda | Thời trang hàng đầu Việt Nam</p>
        <p>Theo dõi chúng tôi:
            <a href="#" class="text-white ms-2">Facebook</a>
            <a href="#" class="text-white ms-2">Instagram</a>
        </p>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

{{-- Tự động ẩn flash message sau 3 giây --}}
<script>
document.addEventListener("DOMContentLoaded", function() {
    const alerts = document.querySelectorAll('#flash-message-container .alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.classList.remove('show');
            alert.classList.add('fade');
            setTimeout(() => alert.remove(), 500);
        }, 3000);
    });
});
</script>

{{-- File JS riêng --}}
<script src="{{ asset('js/script.js') }}"></script>

@yield('scripts') {{-- để các trang con thêm JS --}}
</body>
</html>
