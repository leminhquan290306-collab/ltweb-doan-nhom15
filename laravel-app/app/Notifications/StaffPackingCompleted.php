<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class StaffPackingCompleted extends Notification
{
    use Queueable;

    protected $orderId;

    public function __construct($orderId)
    {
        $this->orderId = $orderId;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'don_hang_id' => $this->orderId,
            'tieu_de' => 'Nhân viên đã đóng gói xong',
            'noi_dung' => 'Đơn hàng #' . $this->orderId . ' đã được nhân viên đóng gói xong. Vui lòng kiểm tra và xác nhận giao hàng.',
            'url' => url('/admin/don-hang/' . $this->orderId),
        ];
    }
}
