<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LichSuKho extends Model
{
    protected $table = 'lich_su_kho';

    protected $fillable = [
        'san_pham_id',
        'ten_san_pham',
        'loai',
        'so_luong_thay_doi',
        'ton_kho_truoc',
        'ton_kho_sau',
        'ly_do',
    ];

    public function sanPham(): BelongsTo
    {
        return $this->belongsTo(SanPham::class, 'san_pham_id');
    }
}
