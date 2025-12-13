{{-- resources/views/cart.blade.php --}}
@extends('layouts.app')

@section('title', 'Giỏ hàng')

@section('content')
<div class="container py-5">
    <h2 class="mb-4 text-center">🛒 Giỏ hàng của bạn</h2>

    @if(count($cart) > 0)
        <table class="table table-bordered align-middle text-center">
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
                    <tr data-id="{{ $id }}">
                        <td><img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" width="70"></td>
                        <td>{{ $item['name'] }}</td>
                        <td>{{ number_format($item['price']) }}₫</td>
                        <td>
                            <input type="number" class="form-control quantity" value="{{ $item['quantity'] }}" min="1" style="width:80px; margin:auto;">
                        </td>
                        <td class="item-total">{{ number_format($item['price'] * $item['quantity']) }}₫</td>
                        <td>
                            <button class="btn btn-sm btn-outline-danger btn-remove">
                                <i class="bi bi-trash"></i> Xoá
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="text-end">
            <h4>Tổng tiền: <span id="cartTotal">{{ number_format(collect($cart)->sum(function($item){ return $item['price']*$item['quantity']; })) }}₫</span></h4>
            <a href="/" class="btn btn-secondary mt-2">⬅ Tiếp tục mua hàng</a>
        </div>
    @else
        <div class="text-center py-5">
            <p class="fs-5">🛍️ Giỏ hàng của bạn đang trống.</p>
            <a href="/" class="btn btn-primary">Mua ngay</a>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {

    // 🔹 Xoá sản phẩm AJAX
    document.querySelectorAll('.btn-remove').forEach(btn => {
        btn.addEventListener('click', function() {
            const tr = this.closest('tr');
            const id = tr.dataset.id;

            fetch(`/cart/remove/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(res => res.json())
            .then(data => {
                if(data.status === 'success'){
                    tr.remove();
                    updateCartTotal();
                }
            });
        });
    });

    // 🔹 Cập nhật số lượng AJAX
    document.querySelectorAll('.quantity').forEach(input => {
        input.addEventListener('change', function() {
            const tr = this.closest('tr');
            const id = tr.dataset.id;
            let quantity = parseInt(this.value);
            if(quantity < 1) quantity = 1;

            fetch(`/cart/update/${id}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ quantity })
            })
            .then(res => res.json())
            .then(data => {
                if(data.status === 'success'){
                    tr.querySelector('.item-total').textContent = new Intl.NumberFormat('vi-VN').format(data.itemTotal) + '₫';
                    document.getElementById('cartTotal').textContent = new Intl.NumberFormat('vi-VN').format(data.cartTotal) + '₫';
                }
            });
        });
    });

    function updateCartTotal() {
        let total = 0;
        document.querySelectorAll('.item-total').forEach(el => {
            total += parseInt(el.textContent.replace(/\D/g,''));
        });
        document.getElementById('cartTotal').textContent = new Intl.NumberFormat('vi-VN').format(total) + '₫';
    }

});
</script>
@endsection
