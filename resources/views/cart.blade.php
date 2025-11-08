@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4 text-center">🛒 Giỏ hàng của bạn</h2>

    @if(count($cart) > 0)
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Hình ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Tổng</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cart as $id => $item)
                    <tr>
                        <td><img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" width="70"></td>
                        <td>{{ $item['name'] }}</td>
                        <td>{{ number_format($item['price']) }}₫</td>
                        <td>{{ $item['quantity'] }}</td>
                        <td>{{ number_format($item['price'] * $item['quantity']) }}₫</td>
                        <td>
                            <a href="{{ route('cart.remove', $id) }}" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i> Xoá
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="text-end">
            <a href="/" class="btn btn-secondary">⬅ Tiếp tục mua hàng</a>
        </div>
    @else
        <div class="text-center py-5">
            <p class="fs-5">🛍️ Giỏ hàng của bạn đang trống.</p>
            <a href="/" class="btn btn-primary">Mua ngay</a>
        </div>
    @endif
</div>
@endsection
