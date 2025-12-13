@extends('layouts.app')

@section('title', 'Đăng ký tài khoản')

@section('content')
<div class="container py-5" style="max-width: 500px;">
    <h3 class="text-center fw-bold mb-4">Đăng ký tài khoản</h3>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        {{-- Họ và tên --}}
        <div class="mb-3">
            <label for="name" class="form-label">Họ và tên</label>
            <input type="text"
                   name="name"
                   id="name"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name') }}"
                   required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Email --}}
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email"
                   name="email"
                   id="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}"
                   required>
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
                   required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Xác nhận mật khẩu --}}
        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Xác nhận mật khẩu</label>
            <input type="password"
                   name="password_confirmation"
                   id="password_confirmation"
                   class="form-control"
                   required>
        </div>

        <button type="submit" class="btn btn-dark w-100 mt-3">
            <i class="bi bi-person-plus"></i> Đăng ký
        </button>
    </form>

    <div class="text-center mt-3">
        <small>Đã có tài khoản? <a href="{{ route('login') }}">Đăng nhập ngay</a></small>
    </div>
</div>
@endsection
