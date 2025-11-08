@extends('layouts.app')

@section('title', 'Xác minh email')

@section('content')
<div class="container text-center py-5" style="max-width: 600px;">

    {{-- ✅ Thông báo --}}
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

    {{-- ✅ Chào user nếu đã đăng nhập --}}
    @auth
        <p class="fw-semibold">Xin chào, {{ Auth::user()->name }} 👋</p>
    @endauth

    {{-- 📨 Nội dung chính --}}
    <h3 class="mt-3 fw-bold">Xác minh địa chỉ email của bạn</h3>
    <p class="text-muted mt-2">
        Chúng tôi đã gửi một liên kết xác minh đến địa chỉ email của bạn.<br>
        Vui lòng kiểm tra hộp thư (và cả mục Spam nếu cần).
    </p>

    {{-- 🔁 Gửi lại email xác minh --}}
    <form method="POST" action="{{ route('verification.send') }}" class="mt-4">
        @csrf
        <button type="submit" class="btn btn-primary px-4">
            <i class="bi bi-envelope"></i> Gửi lại email xác minh
        </button>
    </form>

</div>
@endsection
