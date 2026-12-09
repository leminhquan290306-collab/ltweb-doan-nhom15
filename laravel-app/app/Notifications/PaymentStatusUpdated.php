<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PaymentStatusUpdated extends Notification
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
        if ($this->status === 'cho_xac_nhan') {
            $noiDung = 'Khách hàng đã báo chuyển khoản cho đơn hàng #' . $this->orderId . '. Vui lòng kiểm tra tài khoản BIDV.';
            $url = url('/admin/don-hang/' . $this->orderId);
            $tenTrangThai = 'Khách đã báo thanh toán - Chờ kiểm tra';
        } else {
            $noiDung = 'Đơn hàng #' . $this->orderId . ' đã được cửa hàng xác nhận thanh toán thành công.';
            $url = url('/don-hang') . '#don-hang-' . $this->orderId;
            $tenTrangThai = 'Đã thanh toán';
        }

        return [
            'don_hang_id' => $this->orderId,
            'trang_thai_thanh_toan' => $this->status,
            'ten_trang_thai' => $tenTrangThai,
            'noi_dung' => $noiDung,
            'url' => $url,
        ];
    }
}
