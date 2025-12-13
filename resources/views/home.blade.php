@extends('layouts.app')

@section('content')

<!-- SLIDER BANNER -->
<div id="mainCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="2"></button>
  </div>

  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="{{ asset('images/banner1.webp') }}" class="d-block w-100">
    </div>
    <div class="carousel-item">
      <img src="{{ asset('images/banner2.webp') }}" class="d-block w-100">
    </div>
    <div class="carousel-item">
      <img src="{{ asset('images/banner3.jpg') }}" class="d-block w-100">
    </div>
  </div>

  <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon bg-dark rounded-circle p-3"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon bg-dark rounded-circle p-3"></span>
  </button>
</div>

{{-- ===================================== NEW ARRIVAL ===================================== --}}
<section class="py-3 text-center">
  <div class="container">
    <h2 class="fw-bold mb-3">NEW ARRIVAL</h2>

    <ul class="nav justify-content-center mb-3">
      <li class="nav-item">
        <a class="nav-link active fw-semibold text-dark" data-bs-toggle="tab" href="#ivy">IVY moda</a>
      </li>
      <li class="nav-item">
        <a class="nav-link fw-semibold text-secondary" data-bs-toggle="tab" href="#meta">Metagent</a>
      </li>
    </ul>

    <div class="tab-content">

      {{-- ====================== IVY ====================== --}}
      <div class="tab-pane fade show active" id="ivy">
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

        <div id="carouselIvy" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">

            @foreach($chunks as $index => $chunk)
              <div class="carousel-item @if($index==0) active @endif">
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5 g-2">

                  @foreach($chunk as $product)
                  <div class="col">
                    <div class="card border-0 h-100 shadow-sm position-relative">

                      <span class="position-absolute top-0 start-0 bg-warning text-dark px-3 py-1 rounded-end"
                        style="clip-path: polygon(0 0, 100% 0, 80% 100%, 0 100%)">
                        NEW
                      </span>

                      <img src="{{ asset($product['img']) }}" class="card-img-top rounded">

                      <div class="card-body text-center">
                        <h6>{{ $product['name'] }}</h6>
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
            <span class="carousel-control-prev-icon"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carouselIvy" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
          </button>

        </div>

      </div>

      {{--  META  --}}
      <div class="tab-pane fade" id="meta">
        @php
          $metaProducts = [
            ['img'=>'images/b1.jpg','name'=>'Quần Khaki Relaxed Move','price'=>'1.490.000₫'],
            ['img'=>'images/b2.jpg','name'=>'Quần dài Relaxed Grip','price'=>'1.190.000₫'],
            ['img'=>'images/b3.jpg','name'=>'Áo thun Regular Meta Supima','price'=>'690.000₫'],
            ['img'=>'images/b4.jpg','name'=>'Áo thun Regular Meta Supima','price'=>'699.000₫'],
['img'=>'images/b5.webp','name'=>'Aó sơ mi Regular Tay ngắn Basic','price'=>'495.000₫'],
            ['img'=>'images/b6.jpg','name'=>'Áo thun Regular Supima Clasic','price'=>'790.000₫'],
            ['img'=>'images/b7.jpg','name'=>'Aó Polo Meta Regular','price'=>'890.000₫'],
            ['img'=>'images/b8.webp','name'=>'Forge Pants','price'=>'1.290.000₫'],
            ['img'=>'images/b9.jpg','name'=>'Aó khoác da lộn Cổ Đức','price'=>'2.490.000₫'],
            ['img'=>'images/b10.jpg','name'=>'Prime Blazer Seersucker','price'=>'1.990.000₫'],
          ];
          $chunksMeta = array_chunk($metaProducts, 5);
        @endphp

        <div id="carouselMeta" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">

            @foreach($chunksMeta as $index => $chunk)
              <div class="carousel-item @if($index==0) active @endif">
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5 g-2">

                  @foreach($chunk as $product)
                    <div class="col">
                      <div class="card border-0 h-100 shadow-sm position-relative">

                        <span class="position-absolute top-0 start-0 bg-warning text-dark px-3 py-1 rounded-end"
                          style="clip-path: polygon(0 0, 100% 0, 80% 100%, 0 100%)">NEW</span>

                        <img src="{{ asset($product['img']) }}" class="card-img-top rounded">

                        <div class="card-body text-center">
                          <h6>{{ $product['name'] }}</h6>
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
            <span class="carousel-control-prev-icon"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carouselMeta" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
          </button>

        </div>
      </div>

    </div>
  </div>
</section>

{{-- ===================================== SALE ===================================== --}}
<section class="py-3 text-center">
  <div class="container">
    <h2 class="fw-bold mb-3 text-danger">ĐỘC QUYỀN ONLINE – SALE UPTO 50% ALL ITEMS</h2>

    <ul class="nav justify-content-center mb-3">
      <li class="nav-item">
<a class="nav-link active fw-semibold text-dark" data-bs-toggle="tab" href="#sale-women">IVY moda</a>
      </li>
      <li class="nav-item">
        <a class="nav-link fw-semibold text-secondary" data-bs-toggle="tab" href="#sale-men">Metagent</a>
      </li>
    </ul>

    <div class="tab-content">

      {{-- ====================== SALE WOMEN ====================== --}}
      <div class="tab-pane fade show active" id="sale-women">

        @php
        $saleWomen = [
          ['img'=>'images/d6.webp','name'=>'Áo vest Blue Tweed Flared','old'=>2290000,'new'=>1832000],
          ['img'=>'images/d7.webp','name'=>'Chân váy bút chì Sunlit','old'=>1390000,'new'=>1112000],
          ['img'=>'images/d8.webp','name'=>'Áo khoác Tweed Pastel Blue','old'=>2290000,'new'=>1832000],
          ['img'=>'images/d9.webp','name'=>'Áo sơ mi tơ Watercolor','old'=>1390000,'new'=>1100000],
          ['img'=>'images/d10.webp','name'=>'Đầm xòe Tweed Metallic','old'=>2290000,'new'=>1832000],
          ['img'=>'images/d1.webp','name'=>'Áo thun phối sơ mi','old'=>1990000,'new'=>1592000],
          ['img'=>'images/d2.webp','name'=>'Đầm Tweed kem tay dài','old'=>2390000,'new'=>1912000],
          ['img'=>'images/d3.webp','name'=>'Áo khoác Tweed ngắn họa tiết','old'=>2990000,'new'=>2392000],
          ['img'=>'images/d4.webp','name'=>'Áo dệt kim thêu hoa Cream','old'=>2490000,'new'=>1250000],
          ['img'=>'images/d5.webp','name'=>'Đầm xòe Embroidered Floral','old'=>2790000,'new'=>1800000],
        ];
        $chunksSaleWomen = array_chunk($saleWomen, 5);
        @endphp

        <div id="carouselSaleWomen" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">

            @foreach($chunksSaleWomen as $index => $chunk)
              <div class="carousel-item @if($index==0) active @endif">
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5 g-2">

                  @foreach($chunk as $product)
                  <div class="col">
                    <div class="card border-0 h-100 shadow-sm position-relative sale-card">

                      <span class="position-absolute top-0 start-0 text-white bg-danger px-2 py-1"
                        style="font-size: 11px; font-weight: 600; clip-path: polygon(0 0, 90% 0, 80% 100%, 0 100%); z-index:10;">Best Seller</span>

                      <span class="position-absolute top-0 end-0 bg-warning text-white px-3 py-1 rounded-start fw-bold"
                        style="clip-path: polygon(20% 0, 100% 0, 100% 100%, 0 100%); z-index:10;">-50%</span>

                      <img src="{{ asset($product['img']) }}" class="card-img-top rounded">

                      <div class="card-body text-center">
                        <h6>{{ $product['name'] }}</h6>

                        <p class="fw-bold text-danger mb-1">{{ number_format($product['new'],0,',','.') }}₫</p>
<p class="text-decoration-line-through small text-secondary">{{ number_format($product['old'],0,',','.') }}₫</p>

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

          <button class="carousel-control-prev" type="button" data-bs-target="#carouselSaleWomen" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carouselSaleWomen" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
          </button>

        </div>
      </div>

      {{-- ====================== SALE MEN ====================== --}}
      <div class="tab-pane fade" id="sale-men">

        @php
        $saleMen = [
          ['img'=>'images/e1.jpg','name'=>'Áo thun slimfit','old'=>699000,'new'=>250000],
          ['img'=>'images/e2.jpg','name'=>'Chino Jacket - Áo khoác nam kéo khóa','old'=>1490000,'new'=>1192000],
          ['img'=>'images/e3.jpg','name'=>'Áo sơ mi Slim fit Basic ','old'=>1290000,'new'=>690000],
          ['img'=>'images/e4.jpg','name'=>'Quần shorts regular fit cạp chun','old'=>790000,'new'=>390000],
          ['img'=>'images/e5.webp','name'=>'Áo sơ mi nam','old'=>990000,'new'=>300000],
          ['img'=>'images/e6.webp','name'=>'Forge Pants - Quần dài Tuytsi ống đứng','old'=>1290000,'new'=>903000],
          ['img'=>'images/e7.jpg','name'=>'Áo khoác','old'=>2990000,'new'=>897000],
          ['img'=>'images/e8.jpg','name'=>'Áo thun trơn ICY Summer','old'=>699000,'new'=>240000],
          ['img'=>'images/e9.jpg','name'=>'Suede Jacket - Áo khoác sơ mi da lộn','old'=>2249000,'new'=>350000],
          ['img'=>'images/e10.jpg','name'=>'Áo khoác chần bông','old'=>2190000,'new'=>7790000],
        ];
        $chunksSaleMen = array_chunk($saleMen, 5);
        @endphp

        <div id="carouselSaleMen" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">

            @foreach($chunksSaleMen as $index => $chunk)
              <div class="carousel-item @if($index==0) active @endif">
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5 g-2">

                  @foreach($chunk as $product)
                  <div class="col">
                    <div class="card border-0 h-100 shadow-sm position-relative sale-card">

                      <span class="position-absolute top-0 start-0 text-white bg-danger px-2 py-1"
style="font-size: 11px; font-weight: 600; clip-path: polygon(0 0, 90% 0, 80% 100%, 0 100%); z-index:10;">Best Seller</span>

                      <span class="position-absolute top-0 end-0 bg-warning text-white px-3 py-1 rounded-start fw-bold"
                        style="clip-path: polygon(20% 0, 100% 0, 100% 100%, 0 100%); z-index:10;">-50%</span>

                      <img src="{{ asset($product['img']) }}" class="card-img-top rounded">

                      <div class="card-body text-center">
                        <h6>{{ $product['name'] }}</h6>

                        <p class="fw-bold text-danger mb-1">{{ number_format($product['new'],0,',','.') }}₫</p>
                        <p class="text-decoration-line-through small text-secondary">{{ number_format($product['old'],0,',','.') }}₫</p>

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

          <button class="carousel-control-prev" type="button" data-bs-target="#carouselSaleMen" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carouselSaleMen" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
          </button>

        </div>
      </div>

    </div>
  </div>
</section>

{{-- ===================================== NEW COLLECTION 2025 ===================================== --}}
<section class="py-5 text-center">
    <h2 class="fw-bold mb-4">NEW COLLECTION 2025</h2>

    <div class="container">

        @php
            $collections = [
                'images/c1.webp',
                'images/c2.webp',
                'images/c3.webp',
                'images/c4.webp',
            ];
        @endphp

        <div class="row g-4">

            @foreach($collections as $img)
                <div class="col-12 col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                        <img src="{{ asset($img) }}"
                             class="w-100"
                             style="border-radius: 20px; object-fit: cover;">
                    </div>
                </div>
            @endforeach

        </div>

    </div>
</section>


@endsection