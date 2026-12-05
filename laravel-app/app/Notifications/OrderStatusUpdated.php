<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OrderStatusUpdated extends Notification
{
    use Queueable;

    protected $orderId;
    protected $status;

    public function __construct($orderId, $status)
    {
        $this->orderId = $orderId;
        $this->status = $status;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $nhanTrangThai = [
            'moi' => 'Mới',
            'da_xac_nhan' => 'Đã xác nhận',
            'dang_dong_goi' => 'Đang đóng gói',
            'dang_giao' => 'Đang giao',
            'hoan_thanh' => 'Hoàn thành',
            'da_huy' => 'Đã hủy',
        ];

        return [
            'don_hang_id' => $this->orderId,
            'trang_thai' => $this->status,
            'ten_trang_thai' => $nhanTrangThai[$this->status] ?? $this->status,
            'noi_dung' => 'Đơn hàng #' . $this->orderId
                . ' đã chuyển sang trạng thái '
                . ($nhanTrangThai[$this->status] ?? $this->status) . '.',
            'url' => url('/don-hang') . '#don-hang-' . $this->orderId,
        ];
    }
}
