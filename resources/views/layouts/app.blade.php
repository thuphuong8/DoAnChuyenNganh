<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>IVY moda - @yield('title', 'Trang chủ')</title>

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

    <!-- MENU NỮ -->
    <li class="nav-item dropdown position-static">
      <a href="#" class="nav-link text-dark fw-bold px-3 dropdown-toggle">NỮ</a>
      <div class="dropdown-menu w-100 mt-0 border-0 shadow-sm p-4">
        <div class="container">
          <div class="row">

            <div class="col-md-2">
              <a href="#" class="d-block text-dark mb-2">ALL ITEMS</a>
              <a href="#" class="d-block text-dark mb-2">NEW ARRIVAL</a>
              <a href="#" class="d-block text-danger fw-semibold mb-2">HOT ITEMS ONLINE - SALE 50% ++</a>
            </div>

            <div class="col-md-2">
              <a href="#" class="d-block text-dark mb-2">ÁO</a>
              <a href="#" class="d-block text-dark mb-2">Áo sơ mi</a>
              <a href="#" class="d-block text-dark mb-2">Áo thun</a>
              <a href="#" class="d-block text-dark mb-2">Áo croptop</a>
              <a href="#" class="d-block text-dark mb-2">Áo len</a>
              <a href="#" class="d-block text-dark mb-2">Đồ lót 50k - 150k</a>
            </div>

            <div class="col-md-2">
              <a href="#" class="d-block text-dark mb-2">ÁO KHOÁC</a>
              <a href="#" class="d-block text-dark mb-2">Áo vest / blazer</a>
              <a href="#" class="d-block text-dark mb-2">Áo dạ / măng tô</a>
              <a href="#" class="d-block text-dark mb-2">Áo phao</a>
              <a href="#" class="d-block text-dark mb-2">Áo gile</a>
            </div>

            <div class="col-md-2">
              <a href="#" class="d-block text-dark mb-2">SET BỘ</a>
              <a href="#" class="d-block text-dark mb-2">Set bộ công sở</a>
              <a href="#" class="d-block text-dark mb-2">Set bộ co-ords</a>
              <a href="#" class="d-block text-dark mb-2">Set bộ thun / len</a>
            </div>

            <div class="col-md-2">
              <a href="#" class="d-block text-dark mb-2">QUẦN & JUMPSUIT</a>
              <a href="#" class="d-block text-dark mb-2">Quần dài</a>
              <a href="#" class="d-block text-dark mb-2">Quần jeans</a>
              <a href="#" class="d-block text-dark mb-2">Quần lửng / short</a>
              <a href="#" class="d-block text-dark mb-2">Jumpsuit</a>
            </div>

            <div class="col-md-2">
              <a href="#" class="d-block text-dark mb-2">ĐẦM / ÁO DÀI</a>
              <a href="#" class="d-block text-dark mb-2">Đầm công sở</a>
              <a href="#" class="d-block text-dark mb-2">Đầm voan hoa / maxi</a>
              <a href="#" class="d-block text-dark mb-2">Đầm thun</a>
              <a href="#" class="d-block text-dark mb-2">Áo dài</a>
            </div>

          </div>
        </div>
      </div>
    </li>

    <!-- MENU NAM -->
    <li class="nav-item dropdown position-static">
      <a href="#" class="nav-link text-dark fw-bold px-3 dropdown-toggle">NAM</a>
      <div class="dropdown-menu w-100 mt-0 border-0 shadow-sm p-4">
        <div class="container">
          <div class="row">

            <div class="col-md-2">
              <a href="#" class="d-block text-dark mb-2">SALE OUTLET - Hàng giá cuối từ 150K</a>
              <a href="#" class="d-block text-dark mb-2">ALL ITEMS</a>
              <a href="#" class="d-block text-dark mb-2">NEW ARRIVAL</a>
            </div>

            <div class="col-md-3">
              <a href="#" class="d-block text-dark mb-2">Áo</a>
              <a href="#" class="d-block text-dark mb-2">Áo thun</a>
              <a href="#" class="d-block text-dark mb-2">Áo polo</a>
              <a href="#" class="d-block text-dark mb-2">Áo sơ mi</a>
              <a href="#" class="d-block text-dark mb-2">Áo len</a>
              <a href="#" class="d-block text-dark mb-2">Áo khoác</a>
            </div>

            <div class="col-md-3">
             <a href="#" class="d-block text-dark mb-2">Quần</a>
              <a href="#" class="d-block text-dark mb-2">Quần dài</a>
              <a href="#" class="d-block text-dark mb-2">Quần jeans</a>
              <a href="#" class="d-block text-dark mb-2">Quần lửng / short</a>
            </div>

          </div>
        </div>
      </div>
    </li>

    <li class="nav-item dropdown position-static">
  <a href="#" class="nav-link text-danger fw-bold px-3 dropdown-toggle"> SALE OUTLET - HÀNG GIÁ CUỐI TỪ 150K</a>
  <div class="dropdown-menu w-100 mt-0 border-0 shadow-sm p-4">
    <div class="container">
      <div class="row">
        <div class="col-md-2">
          <a href="#" class="d-block text-danger fw-semibold mb-2">Từ 50-150k</a>
          <a href="#" class="d-block text-danger fw-semibold mb-2">Từ 200-250k</a>
          <a href="#" class="d-block text-danger fw-semibold mb-2">Từ 300-350k</a>
          <a href="#" class="d-block text-danger fw-semibold mb-2">Từ 400-500k</a>
        </div>
      </div>
    </div>
  </div>
</li>

    <li class="nav-item dropdown position-static">
  <a href="#" class="nav-link text-dark fw-bold px-3 dropdown-toggle"> BỘ SƯU TẬP </a>
  <div class="dropdown-menu w-100 mt-0 border-0 shadow-sm p-4">
    <div class="container">
      <div class="row">
        <div class="col-md-3">
          <a href="#" class="d-block text-dark mb-2">Nữ</a>
          <a href="#" class="d-block text-dark mb-2">HERITAGE OF GRACE</a>
          <a href="#" class="d-block text-dark mb-2">MAUVE MIST</a>
          <a href="#" class="d-block text-dark mb-2">BLUE ESSENCE</a>
          <a href="#" class="d-block text-dark mb-2">LA SOPHIA</a>
          <a href="#" class="d-block text-dark mb-2">PEONY ROMANCE</a>
          <a href="#" class="d-block text-dark mb-2">POISE IN STYLE</a>
          <a href="#" class="d-block text-dark mb-2">GIAO THỜI</a>
          <a href="#" class="d-block text-dark mb-2">CHARMING NOTES</a>
        </div>
      </div>
    </div>
  </div>
</li>

  </ul>
</nav>


        <!-- Tìm kiếm + icon -->
        <div class="d-flex align-items-center" style="gap: 20px;">
          <!-- Search -->
          <form class="d-flex" role="search" style="width: 220px;">
            <input class="form-control form-control-sm border-dark rounded-pill" 
                   type="search" placeholder="Tìm kiếm..." aria-label="Search">
          </form>

          <!-- Tài khoản -->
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

          <!-- Giỏ hàng -->
          <a href="{{ route('cart.index') }}" class="text-dark position-relative">
            <i class="bi bi-bag fs-5"></i>
            @if(session('cart') && count(session('cart')) > 0)
              <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                {{ count(session('cart')) }}
              </span>
            @endif
          </a>
        </div>
      </div>
    </div>
  </header>

  {{-- Flash messages --}}
  <main class="mt-3">
    <div class="container">
      @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          {{ session('error') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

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
  <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
