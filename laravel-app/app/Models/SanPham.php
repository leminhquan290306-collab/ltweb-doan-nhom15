<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class SanPham extends Model
{
    protected $table = 'san_pham';

    public $timestamps = false;

    protected $fillable = [
        'danh_muc_id',
        'ten',
        'gia',
        'ton_kho',
        'anh',
        'mo_ta',
        'ngay_tao',
    ];

    protected $casts = [
        'gia' => 'integer',
        'ton_kho' => 'integer',
        'ngay_tao' => 'datetime',
    ];

    public function danhMuc(): BelongsTo
    {
        return $this->belongsTo(DanhMuc::class, 'danh_muc_id');
    }

    public function hopMaus(): BelongsToMany
    {
        return $this->belongsToMany(
            HopMau::class,
            'hop_mau_san_pham',
            'san_pham_id',
            'hop_mau_id'
        )->withPivot('so_luong')->withTimestamps();
    }
}
