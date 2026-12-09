<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GioHangNguoiDung extends Model
{
    protected $table = 'gio_hang_nguoi_dung';

    protected $fillable = [
        'nguoi_dung_id',
        'gio_hang',
        'gio_hang_hop_qua',
        'gio_hang_hop_mau',
        'yeu_thich',
    ];

    protected $casts = [
        'gio_hang' => 'array',
        'gio_hang_hop_qua' => 'array',
        'gio_hang_hop_mau' => 'array',
        'yeu_thich' => 'array',
    ];

    public function nguoiDung()
    {
        return $this->belongsTo(User::class, 'nguoi_dung_id');
    }
}
