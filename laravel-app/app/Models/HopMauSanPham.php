<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HopMauSanPham extends Model
{
    protected $table = 'hop_mau_san_pham';

    protected $fillable = [
        'hop_mau_id',
        'san_pham_id',
        'so_luong',
    ];

    public function hopMau(): BelongsTo
    {
        return $this->belongsTo(HopMau::class, 'hop_mau_id');
    }

    public function sanPham(): BelongsTo
    {
        return $this->belongsTo(SanPham::class, 'san_pham_id');
    }
}
