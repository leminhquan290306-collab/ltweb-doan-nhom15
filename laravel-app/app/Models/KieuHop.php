<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KieuHop extends Model
{
    protected $table = 'kieu_hop';

    protected $fillable = [
        'ten',
        'suc_chua_toi_da',
        'gia',
        'trang_thai',
    ];

    protected $casts = [
        'gia' => 'decimal:2',
        'trang_thai' => 'boolean',
    ];
}
