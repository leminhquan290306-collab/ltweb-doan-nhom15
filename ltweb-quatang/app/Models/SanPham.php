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

    // Một sản phẩm có thể phù hợp với nhiều dịp tặng
    public function dipTangs(): BelongsToMany
    {
        return $this->belongsToMany(
            DipTang::class,
            'san_pham_dip',
            'san_pham_id',
            'dip_tang_id'
        );
    }
}
