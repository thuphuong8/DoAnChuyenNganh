@extends('layouts.app')

@section('title', $product->name ?? 'Chi tiết sản phẩm')

@section('content')
<div class="container py-5">

    <div class="row">
        {{-- Ảnh sản phẩm --}}
        <div class="col-md-6">
            <div class="product-images mb-3">
                <img id="mainImage" src="{{ $product->images[0] ?? 'https://via.placeholder.com/500' }}" class="img-fluid rounded" alt="{{ $product->name }}">
            </div>
            <div class="d-flex gap-2">
                @foreach($product->images as $image)
                    <img src="{{ $image }}" class="img-thumbnail" style="width: 80px; cursor:pointer;" 
                        onclick="document.getElementById('mainImage').src='{{ $image }}'">
                @endforeach
            </div>
        </div>

        {{-- Thông tin sản phẩm --}}
        <div class="col-md-6">
            <h2 class="fw-bold">{{ $product->name }}</h2>

            <div class="mb-3">
                @if($product->sale_price)
                    <span class="text-danger fs-4 fw-bold">{{ number_format($product->sale_price,0,',','.') }}₫</span>
                    <span class="text-muted text-decoration-line-through">{{ number_format($product->price,0,',','.') }}₫</span>
                @else
                    <span class="fs-4 fw-bold">{{ number_format($product->price,0,',','.') }}₫</span>
                @endif
            </div>

            <p>{{ $product->description }}</p>

            {{-- Size --}}
            @if(!empty($product->sizes))
            <div class="mb-3">
                <label class="form-label fw-bold">Size:</label>
                <select id="productSize" class="form-select" style="width:150px;">
                    @foreach($product->sizes as $size)
                        <option value="{{ $size }}">{{ $size }}</option>
                    @endforeach
                </select>
            </div>
            @endif

            {{-- Màu --}}
            @if(!empty($product->colors))
            <div class="mb-3">
                <label class="form-label fw-bold">Màu:</label>
                <select id="productColor" class="form-select" style="width:150px;">
                    @foreach($product->colors as $color)
                        <option value="{{ $color }}">{{ $color }}</option>
                    @endforeach
                </select>
            </div>
            @endif

            {{-- Số lượng --}}
            <div class="mb-3 d-flex align-items-center gap-2">
                <label class="form-label fw-bold mb-0">Số lượng:</label>
                <input type="number" id="productQuantity" class="form-control" style="width:80px;" value="1" min="1">
            </div>

            {{-- Nút thêm vào giỏ hàng --}}
            <button id="addToCartBtn" class="btn btn-primary btn-lg mt-3" data-id="{{ $product->id }}">
                🛒 Thêm vào giỏ hàng
            </button>
            <span id="cartMessage" class="text-success ms-3"></span>
        </div>
    </div>

    {{-- Sản phẩm liên quan --}}
    <div class="mt-5">
        <h4 class="fw-bold mb-4">Sản phẩm liên quan</h4>
        <div class="row">
            @foreach($relatedProducts as $item)
            <div class="col-6 col-md-3 mb-4">
                <div class="card h-100">
                    <img src="{{ $item->images[0] ?? 'https://via.placeholder.com/300' }}" class="card-img-top" alt="{{ $item->name }}">
                    <div class="card-body text-center">
                        <h6 class="card-title">{{ $item->name }}</h6>
                        <p class="card-text fw-bold">{{ number_format($item->price,0,',','.') }}₫</p>
                        <a href="{{ route('product.detail', $item->id) }}" class="btn btn-sm btn-outline-primary">Xem chi tiết</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const btnAdd = document.getElementById('addToCartBtn');
    const quantityInput = document.getElementById('productQuantity');
    const sizeSelect = document.getElementById('productSize');
    const colorSelect = document.getElementById('productColor');
    const cartMessage = document.getElementById('cartMessage');

    btnAdd.addEventListener('click', function() {
        const productId = this.dataset.id;
        const quantity = parseInt(quantityInput.value) || 1;
        const size = sizeSelect ? sizeSelect.value : null;
        const color = colorSelect ? colorSelect.value : null;

        fetch("{{ route('cart.add') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ 
                id: productId, 
                quantity: quantity,
                size: size,
                color: color
            })
        })
        .then(res => res.json())
        .then(data => {
            if(data.status === 'success'){
                cartMessage.textContent = data.message + ` (Tổng: ${data.totalItems} sản phẩm)`;
                const cartIcon = document.getElementById('cartCount');
                if(cartIcon) cartIcon.textContent = data.totalItems;
            } else {
                cartMessage.textContent = data.message;
            }
            setTimeout(() => cartMessage.textContent = '', 3000);
        })
        .catch(err => console.error(err));
    });
});
</script>
@endsection
