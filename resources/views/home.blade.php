@extends('layouts.app')

@section('content')

<div class="container mt-3">

    {{-- Hiển thị thông báo success / error --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Hiển thị tên người dùng nếu đã đăng nhập --}}
    @auth
        <p class="text-end fw-semibold">Xin chào, {{ Auth::user()->name }}!</p>
    @endauth

</div>

<!-- 🖼️ SLIDER BANNER -->
<div id="mainCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="2"></button>
  </div>

  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="{{ asset('images/banner1.webp') }}" class="d-block w-100" alt="Banner 1">
    </div>
    <div class="carousel-item">
      <img src="{{ asset('images/banner2.webp') }}" class="d-block w-100" alt="Banner 2">
    </div>
    <div class="carousel-item">
      <img src="{{ asset('images/banner3.jpg') }}" class="d-block w-100" alt="Banner 3">
    </div>
  </div>

  <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev" style="opacity:0.3;">
    <span class="carousel-control-prev-icon bg-dark rounded-circle p-3"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next" style="opacity:0.3;">
    <span class="carousel-control-next-icon bg-dark rounded-circle p-3"></span>
  </button>
</div>

<!-- NEW ARRIVAL SECTION – HORIZONTAL SLIDER -->
<section class="py-5 text-center">
  <div class="container">
    <h2 class="fw-bold mb-4">NEW ARRIVAL</h2>
    <!-- Tabs -->
    <ul class="nav justify-content-center mb-4">
      <li class="nav-item">
        <a class="nav-link active fw-semibold text-dark" data-bs-toggle="tab" href="#ivy">IVY moda</a>
      </li>
      <li class="nav-item">
        <a class="nav-link fw-semibold text-secondary" data-bs-toggle="tab" href="#meta">Metagent</a>
      </li>
    </ul>

    <!-- Tab content -->
    <div class="tab-content">
      {{-- IVY moda --}}
      <div class="tab-pane fade show active" id="ivy">
        <div id="carouselIvy" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            @php
            $ivyProducts = [
              ['img'=>'images/a1.webp','name'=>'Áo Nhung Tay Dài Charm Top','price'=>'1.890.000₫'],
              ['img'=>'images/a2.webp','name'=>'Quần Suông Tuytsi Nature','price'=>'1.490.000₫'],
              ['img'=>'images/a3.webp','name'=>'Đầm A Tweed Modern Elegance','price'=>'2.490.000₫'],
              ['img'=>'images/a4.webp','name'=>'Áo len tay dài Parisian Stripe','price'=>'2.190.000₫'],
              ['img'=>'images/a5.webp','name'=>'Aó vest cổ V Tweed Retro','price'=>'1.190.000₫'],
              ['img'=>'images/a6.webp','name'=>'Chân váy bút chì Elegant Bloom','price'=>'1.990.000₫'],
              ['img'=>'images/a7.webp','name'=>'Đầm xòe Elegant Simplicity','price'=>'1.290.000₫'],
              ['img'=>'images/a8.webp','name'=>'Aó Tweed Lilac Elegance','price'=>'2.890.000₫'],
              ['img'=>'images/a9.webp','name'=>'Quần tây ống xuông Adele','price'=>'1.000.000₫'],
              ['img'=>'images/a10.webp','name'=>'Aó thun dài tay Basic Chic','price'=>'1.500.000₫'],
            ];
            $chunks = array_chunk($ivyProducts, 5);
            @endphp

            @foreach($chunks as $index => $chunk)
            <div class="carousel-item @if($index==0) active @endif">
              <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5 g-4">
                @foreach($chunk as $product)
                <div class="col">
                  <div class="card border-0 h-100 shadow-sm position-relative">
                    <span class="position-absolute top-0 start-0 bg-warning text-dark px-3 py-1 rounded-end"
                      style="clip-path: polygon(0 0, 100% 0, 80% 100%, 0% 100%)">NEW</span>
                    <img src="{{ asset($product['img']) }}" class="card-img-top rounded" alt="{{ $product['name'] }}">
                    <div class="card-body text-center">
                      <h6 class="card-title">{{ $product['name'] }}</h6>
                      <p class="fw-bold">{{ $product['price'] }}</p>
                      <div class="d-flex justify-content-center gap-2">
                        <button class="btn btn-light border rounded-circle"><i class="bi bi-heart"></i></button>
                        <button class="btn btn-dark rounded-circle"><i class="bi bi-lock"></i></button>
                      </div>
                    </div>
                  </div>
                </div>
                @endforeach
              </div>
            </div>
            @endforeach

          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carouselIvy" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carouselIvy" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
          </button>
        </div>
      </div>

      {{-- Metagent --}}
      <div class="tab-pane fade" id="meta">
        <div id="carouselMeta" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            @php
            $metaProducts = [
              ['img'=>'images/b1.jpg','name'=>'Quần Khaki Relaxed Move','price'=>'1.490.000₫'],
              ['img'=>'images/b2.jpg','name'=>'Quần dài Relaxed Grip','price'=>'1.190.000₫'],
              ['img'=>'images/b3.jpg','name'=>'Áo thun Regular Meta Supima','price'=>'690.000₫'],
              ['img'=>'images/b4.jpg','name'=>'Áo thun Regular Meta Supima','price'=>'699.000₫'],
              ['img'=>'images/b5.webp','name'=>'Aó sơ mi Regular Tay ngắn Basic','price'=>'495.000₫'],
              ['img'=>'images/b6.jpg','name'=>'Áo thun Regular Supima Clasic','price'=>'790.000₫'],
              ['img'=>'images/b7.jpg','name'=>'Aó Polo Meta Regular','price'=>'890.000₫'],
              ['img'=>'images/b8.webp','name'=>'Forge Pants-Quần dài Tuysti ống đứng','price'=>'1.290.000₫'],
              ['img'=>'images/b9.jpg','name'=>'Aó khoác da lộn Cổ Đức','price'=>'2.490.000₫'],
              ['img'=>'images/b10.jpg','name'=>'Prime Blazer Seersucker túi vuông','price'=>'1.990.000₫'],
            ];
            $chunksMeta = array_chunk($metaProducts, 5);
            @endphp

            @foreach($chunksMeta as $index => $chunk)
            <div class="carousel-item @if($index==0) active @endif">
              <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5 g-4">
                @foreach($chunk as $product)
                <div class="col">
                  <div class="card border-0 h-100 shadow-sm position-relative">
                    <span class="position-absolute top-0 start-0 bg-warning text-dark px-3 py-1 rounded-end"
                      style="clip-path: polygon(0 0, 100% 0, 80% 100%, 0% 100%)">NEW</span>
                    <img src="{{ asset($product['img']) }}" class="card-img-top rounded" alt="{{ $product['name'] }}">
                    <div class="card-body text-center">
                      <h6 class="card-title">{{ $product['name'] }}</h6>
                      <p class="fw-bold">{{ $product['price'] }}</p>
                      <div class="d-flex justify-content-center gap-2">
                        <button class="btn btn-light border rounded-circle"><i class="bi bi-heart"></i></button>
                        <button class="btn btn-dark rounded-circle"><i class="bi bi-lock"></i></button>
                      </div>
                    </div>
                  </div>
                </div>
                @endforeach
              </div>
            </div>
            @endforeach

          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carouselMeta" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carouselMeta" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
          </button>
        </div>
      </div>

    </div>
  </div>
</section>


@endsection
