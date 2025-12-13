@extends('layouts.app')

@section('title', 'Đăng nhập')

@section('content')
<div class="container py-5" style="max-width: 450px;">
    <h3 class="text-center fw-bold mb-4">Đăng nhập</h3>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        {{-- Email --}}
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email"
                   name="email"
                   id="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}"
                   required
                   autofocus
                   autocomplete="email">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Mật khẩu --}}
        <div class="mb-3">
            <label for="password" class="form-label">Mật khẩu</label>
            <input type="password"
                   name="password"
                   id="password"
                   class="form-control @error('password') is-invalid @enderror"
                   required
                   autocomplete="current-password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-dark w-100 mt-3">
            <i class="bi bi-box-arrow-in-right"></i> Đăng nhập
        </button>
    </form>

    <div class="text-center mt-3">
        <small>Chưa có tài khoản? <a href="{{ route('register') }}">Đăng ký ngay</a></small>
    </div>
</div>
@endsection
