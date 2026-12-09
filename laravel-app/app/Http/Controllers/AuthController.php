<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\GioHangNguoiDung;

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

// Tải giỏ hàng riêng của tài khoản vừa đăng nhập
$gioHangNguoiDung = GioHangNguoiDung::where(
    'nguoi_dung_id',
    $user->id
)->first();

$request->session()->put(
    'gio_hang',
    $gioHangNguoiDung?->gio_hang ?? []
);

$request->session()->put(
    'gio_hang_hop_qua',
    $gioHangNguoiDung?->gio_hang_hop_qua ?? []
);

$request->session()->put(
    'gio_hang_hop_mau',
    $gioHangNguoiDung?->gio_hang_hop_mau ?? []
);

// Xóa trạng thái tạo hộp và thanh toán tạm thời
$request->session()->forget([
    'gio_hang_thanh_toan',
    'hop_qua_dang_tao',
    'ma_hop_dang_sua',
]);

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
    $user = Auth::user();

    // Lưu giỏ hàng vào tài khoản trước khi đăng xuất
    if ($user) {
        GioHangNguoiDung::updateOrCreate(
            ['nguoi_dung_id' => $user->id],
            [
                'gio_hang' => $request->session()->get('gio_hang', []),
                'gio_hang_hop_qua' => $request->session()->get('gio_hang_hop_qua', []),
                'gio_hang_hop_mau' => $request->session()->get('gio_hang_hop_mau', []),
            ]
        );
    }

    // Đăng xuất và hủy session cũ
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');
}
}
