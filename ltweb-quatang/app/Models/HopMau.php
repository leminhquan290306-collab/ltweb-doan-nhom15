<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class HopMau extends Model
{
    protected $table = 'hop_mau';

    protected $fillable = [
        'kieu_hop_id',
        'ten',
        'gia',
        'anh',
        'mo_ta',
        'trang_thai',
    ];

    protected $casts = [
        'gia' => 'decimal:2',
        'trang_thai' => 'boolean',
    ];

    public function kieuHop(): BelongsTo
    {
        return $this->belongsTo(KieuHop::class, 'kieu_hop_id');
    }

    public function sanPhams(): BelongsToMany
    {
        return $this->belongsToMany(
            SanPham::class,
            'hop_mau_san_pham',
            'hop_mau_id',
            'san_pham_id'
        )->withPivot('so_luong')->withTimestamps();
    }
}
