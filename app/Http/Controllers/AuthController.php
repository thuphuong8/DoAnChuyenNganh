<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Verified;

class AuthController extends Controller
{
    // Trang đăng nhập
    public function showLogin()
    {
        return view('auth.login');
    }

    // Trang đăng ký
    public function showRegister()
    {
        return view('auth.register');
    }

    // Xử lý login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            $user = Auth::user();

            if (!$user->hasVerifiedEmail()) {
                Auth::logout();
                return redirect()->route('verification.notice')
                                 ->with('error', 'Vui lòng xác minh email trước khi đăng nhập!');
            }

            $request->session()->regenerate();
            return redirect()->route('home')->with('success', 'Đăng nhập thành công! Chào mừng ' . $user->name);
        }

        return back()->with('error', 'Sai email hoặc mật khẩu!');
    }

    // Xử lý đăng ký
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Gửi email xác minh
        $user->sendEmailVerificationNotification();

        return redirect()->route('verification.notice')->with(
            'success',
            'Đăng ký thành công! Vui lòng kiểm tra email (' . $user->email . ') để xác minh tài khoản.'
        );
    }

    // Xác minh email từ link
    public function verify(Request $request, $id, $hash)
    {
        $user = User::findOrFail($id);

        if (!hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
            return redirect()->route('login')->with('error', 'Liên kết xác minh không hợp lệ!');
        }

        if (!$user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
            event(new Verified($user));
        }

        return redirect()->route('login')->with('success', 'Xác minh email thành công! Bạn có thể đăng nhập ngay.');
    }

    // Gửi lại email xác minh
    public function resendVerification(Request $request)
    {
        $user = $request->user();
        if ($user) {
            $user->sendEmailVerificationNotification();
            return back()->with('success', 'Đã gửi lại email xác minh!');
        }
        return redirect()->route('login')->with('error', 'Bạn cần đăng nhập để gửi lại email.');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Đăng xuất thành công!');
    }
}
