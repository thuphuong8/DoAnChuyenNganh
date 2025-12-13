@extends('layouts.app')
@section('title', ' Nam')
@section('content')
<div class="container py-4">

    <div class="row">

        <!-- ========== FILTER SIDEBAR ========== -->
        <div class="col-lg-3 col-md-4 mb-4">
            <div class="p-3 border rounded" style="box-shadow:var(--card-shadow);">
                
                <h5 class="fw-bold">Size</h5>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox"> <label class="form-check-label">S</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox"> <label class="form-check-label">M</label>
                </div>
                <hr>

                <h5 class="fw-bold">Màu sắc</h5>
                <div class="d-flex flex-wrap gap-2 mb-2">
                    <span class="swatch" style="background:#000;"></span>
                    <span class="swatch" style="background:#c7c7c7;"></span>
                    <span class="swatch" style="background:#b30000;"></span>
                    <span class="swatch" style="background:#294fa3;"></span>
                </div>
                <hr>

                <h5 class="fw-bold">Mức giá</h5>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="price"> <label class="form-check-label">Dưới 300k</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="price"> <label class="form-check-label">300k - 600k</label>
                </div>
                <hr>

                <h5 class="fw-bold">Chiết khấu</h5>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox"> <label class="form-check-label">10% - 30%</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox"> <label class="form-check-label">30% - 50%</label>
                </div>
            </div>
        </div>

        <!-- ========== PRODUCT GRID ========== -->
        <div class="col-lg-9 col-md-8">
            <div class="row g-4">

                @php
                    $products = [
                        ['name'=>'Áo Hai Dây Phối Bèo Nora','image'=>'/images/demo1.jpg','price'=>545000,'old_price'=>1090000,'colors'=>['#000','#ae846c'],'badge'=>'NEW','sale'=>50],
                        ['name'=>'Set Bộ Công Sở Essential','image'=>'/images/demo2.jpg','price'=>695000,'old_price'=>null,'colors'=>['#000','#eee'],'badge'=>'NEW','sale'=>null],
                        ['name'=>'Đầm Dạo Phố Lily','image'=>'/images/demo3.jpg','price'=>450000,'old_price'=>700000,'colors'=>['#294fa3','#c7c7c7'],'badge'=>null,'sale'=>30],
                        ['name'=>'Set Bộ Thể Thao','image'=>'/images/demo4.jpg','price'=>390000,'old_price'=>null,'colors'=>['#b30000','#000'],'badge'=>null,'sale'=>null],
                        ['name'=>'Áo Kiểu Tay Phồng','image'=>'/images/demo5.jpg','price'=>620000,'old_price'=>820000,'colors'=>['#ae846c','#c7c7c7'],'badge'=>'NEW','sale'=>20],
                        ['name'=>'Set Bộ Công Sở Minimal','image'=>'/images/demo6.jpg','price'=>780000,'old_price'=>980000,'colors'=>['#000','#294fa3'],'badge'=>null,'sale'=>null],
                        ['name'=>'Đầm Dạ Hội Elegant','image'=>'/images/demo7.jpg','price'=>1500000,'old_price'=>1800000,'colors'=>['#b30000','#000'],'badge'=>'NEW','sale'=>15],
                        ['name'=>'Set Bộ Hè Năng Động','image'=>'/images/demo8.jpg','price'=>520000,'old_price'=>null,'colors'=>['#c7c7c7','#ae846c'],'badge'=>null,'sale'=>null],
                        ['name'=>'Áo Sơ Mi Linen','image'=>'/images/demo9.jpg','price'=>410000,'old_price'=>650000,'colors'=>['#000','#c7c7c7'],'badge'=>null,'sale'=>30],
                        ['name'=>'Set Bộ Công Sở Chic','image'=>'/images/demo10.jpg','price'=>720000,'old_price'=>900000,'colors'=>['#294fa3','#b30000'],'badge'=>'NEW','sale'=>20],
                        ['name'=>'Đầm Maxi Hoa','image'=>'/images/demo11.jpg','price'=>880000,'old_price'=>1100000,'colors'=>['#c7c7c7','#ae846c'],'badge'=>null,'sale'=>25],
                        ['name'=>'Set Bộ Thu Đông','image'=>'/images/demo12.jpg','price'=>950000,'old_price'=>1200000,'colors'=>['#000','#294fa3'],'badge'=>null,'sale'=>15],
                        ['name'=>'Áo Kiểu Nữ Cổ Tim','image'=>'/images/demo13.jpg','price'=>560000,'old_price'=>780000,'colors'=>['#b30000','#000'],'badge'=>'NEW','sale'=>10],
                        ['name'=>'Set Bộ Công Sở Classic','image'=>'/images/demo14.jpg','price'=>800000,'old_price'=>1000000,'colors'=>['#c7c7c7','#294fa3'],'badge'=>null,'sale'=>null],
                        ['name'=>'Đầm Body Fit','image'=>'/images/demo15.jpg','price'=>670000,'old_price'=>850000,'colors'=>['#ae846c','#000'],'badge'=>null,'sale'=>15],
                        ['name'=>'Set Bộ Dạo Phố','image'=>'/images/demo16.jpg','price'=>480000,'old_price'=>650000,'colors'=>['#294fa3','#c7c7c7'],'badge'=>'NEW','sale'=>20],
                        ['name'=>'Áo Khoác Cardigan','image'=>'/images/demo17.jpg','price'=>990000,'old_price'=>1200000,'colors'=>['#b30000','#000'],'badge'=>null,'sale'=>null],
                        ['name'=>'Set Bộ Hè Nữ','image'=>'/images/demo18.jpg','price'=>530000,'old_price'=>700000,'colors'=>['#000','#ae846c'],'badge'=>null,'sale'=>10],
                        ['name'=>'Đầm Xòe Vintage','image'=>'/images/demo19.jpg','price'=>820000,'old_price'=>1000000,'colors'=>['#c7c7c7','#294fa3'],'badge'=>'NEW','sale'=>15],
                        ['name'=>'Set Bộ Công Sở Modern','image'=>'/images/demo20.jpg','price'=>770000,'old_price'=>950000,'colors'=>['#000','#b30000'],'badge'=>null,'sale'=>null],
                        ['name'=>'Set Bộ Công Sở Modern','image'=>'/images/demo20.jpg','price'=>770000,'old_price'=>950000,'colors'=>['#000','#b30000'],'badge'=>null,'sale'=>null],
                    ];
                @endphp

                @foreach($products as $product)
                <div class="col-md-4 col-sm-6">
                    <div class="card product position-relative">
                        @if($product['badge'])
                        <span class="badge-ivy">{{ $product['badge'] }}</span>
                        @endif

                        @if($product['sale'])
                        <span class="sale-circle">-{{ $product['sale'] }}%</span>
                        @endif

                        <img src="{{ $product['image'] }}" class="card-img-top" alt="">

                        <div class="card-body">
                            <h6>{{ $product['name'] }}</h6>
                            <div class="product-swatches">
                                @foreach($product['colors'] as $color)
                                <span class="swatch" style="background:{{ $color }};"></span>
                                @endforeach
                            </div>
                            <p class="price">
                                {{ number_format($product['price'], 0, ',', '.') }}₫
                                @if($product['old_price'])
                                <span class="text-muted text-decoration-line-through">
                                    {{ number_format($product['old_price'], 0, ',', '.') }}₫
                                </span>
                                @endif
                            </p>
                        </div>

                        <div class="add-lock">
                            <i class="bi bi-bag"></i>
                        </div>
                    </div>
                </div>
                @endforeach

            </div>
        </div>

    </div>
</div>
@endsection
