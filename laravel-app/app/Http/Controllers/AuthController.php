<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'mat_khau' => ['required', 'string'],
        ]);

        $user = \App\Models\User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['mat_khau'], $user->mat_khau)) {
            return back()
                ->withErrors(['email' => 'Email hoặc mật khẩu không chính xác.'])
                ->onlyInput('email');
        }

        Auth::login($user);
        $request->session()->regenerate();

if ($user->vai_tro === 'quan_tri') {
    return redirect('/admin');
}

if ($user->vai_tro === 'nhan_vien') {
    return redirect('/nhan-vien/don-hang');
}

return redirect('/');
    }

public function logout(Request $request)
{
    // Lưu tạm giỏ hàng trước khi đăng xuất
    $gioHang = $request->session()->get('gio_hang', []);
    $gioHangHopQua = $request->session()->get('gio_hang_hop_qua', []);

    // Đăng xuất tài khoản hiện tại
    Auth::logout();

    // Hủy session cũ và tạo CSRF token mới
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    // Khôi phục giỏ hàng
    $request->session()->put('gio_hang', $gioHang);
    $request->session()->put('gio_hang_hop_qua', $gioHangHopQua);

    return redirect('/login');
}
}
