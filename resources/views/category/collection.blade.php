@extends('layouts.app')

@section('title', 'Bộ Sưu Tập')

@section('content')
<div class="container py-3">

  <h2 class="fw-bold mb-4">BỘ SƯU TẬP MỚI</h2>

  <div class="row">
    
    <!-- FILTER -->
    <div class="col-md-3">
      <div class="border p-3 rounded">
        <h5 class="fw-bold">Phong cách</h5>
        <hr>
        <h5 class="fw-bold">Màu sắc</h5>
        <hr>
        <h5 class="fw-bold">Chất liệu</h5>
        <hr>
        <h5 class="fw-bold">Thể loại</h5>
      </div>
    </div>

    <!-- PRODUCT GRID -->
    <div class="col-md-9">
      <div class="row g-4">

        <!-- SAMPLE PRODUCT -->
        <div class="col-md-4">
          <div class="card product position-relative">

              <span class="badge-ivy">NEW</span>

              <img src="{{ asset('images/collection1.jpg') }}" class="card-img-top" alt="">

              <div class="card-body">
                <h6>Váy Xòe Thiết Kế Limited</h6>
                <p class="price">1.290.000₫</p>
              </div>

              <div class="add-lock">
                <i class="bi bi-bag"></i>
              </div>

          </div>
        </div>

        <!-- Copy thêm sản phẩm vào đây -->

      </div>
    </div>

  </div>
</div>
@endsection
