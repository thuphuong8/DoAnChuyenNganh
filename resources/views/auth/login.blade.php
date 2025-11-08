@extends('layouts.app')

@section('title', 'Đăng nhập')

@section('content')
<div class="container py-5" style="max-width: 450px;">
  <h3 class="text-center fw-bold mb-4">Đăng nhập</h3>

  {{-- Thông báo --}}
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

  <form method="POST" action="{{ route('login') }}">
    @csrf

    <div class="mb-3">
      <label for="email" class="form-label">Email</label>
      <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" required autofocus>
      @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
      @enderror
    </div>

    <div class="mb-3">
      <label for="password" class="form-label">Mật khẩu</label>
      <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required>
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
