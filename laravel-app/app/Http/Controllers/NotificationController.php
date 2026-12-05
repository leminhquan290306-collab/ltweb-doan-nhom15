<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // Hiển thị danh sách thông báo của khách hàng
    public function index()
    {
        $thongBaos = auth()->user()
            ->notifications()
            ->latest()
            ->paginate(10);

        $soChuaDoc = auth()->user()
            ->unreadNotifications()
            ->count();

        return view('notifications.index', compact(
            'thongBaos',
            'soChuaDoc'
        ));
    }

    // Đánh dấu thông báo đã đọc và mở đơn hàng liên quan
   public function read($id)
{
    $thongBao = auth()->user()
        ->notifications()
        ->where('id', $id)
        ->firstOrFail();

    $thongBao->markAsRead();

    $url = $thongBao->data['url'] ?? route('orders.index');

    return redirect($url);
}
}
