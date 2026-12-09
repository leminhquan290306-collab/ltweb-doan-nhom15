<?php

namespace App\Http\Middleware;

use App\Models\GioHangNguoiDung;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SyncUserCart
{
    public function handle(Request $request, Closure $next): Response
    {
        // Lấy giỏ hàng riêng của tài khoản đang đăng nhập
        $user = Auth::user();

        if ($user) {
            $gioHangNguoiDung = GioHangNguoiDung::where(
                'nguoi_dung_id',
                $user->id
            )->first();

            if ($gioHangNguoiDung) {
                $request->session()->put(
                    'gio_hang',
                    $gioHangNguoiDung->gio_hang ?? []
                );

                $request->session()->put(
                    'gio_hang_hop_qua',
                    $gioHangNguoiDung->gio_hang_hop_qua ?? []
                );

                $request->session()->put(
                    'gio_hang_hop_mau',
                    $gioHangNguoiDung->gio_hang_hop_mau ?? []
                );
            }
        }

        $response = $next($request);

        // Lưu lại giỏ hàng sau khi xử lý request
        $user = Auth::user();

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

        return $response;
    }
}