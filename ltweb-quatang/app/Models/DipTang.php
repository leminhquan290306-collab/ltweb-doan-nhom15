<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\SanPham;

class DipTang extends Model
{
    protected $table = 'dip_tang';

    public $timestamps = false;

    protected $fillable = [
        'ten',
        'slug',
        'mo_ta',
        'trang_thai',
    ];

    // Một dịp tặng có thể áp dụng cho nhiều sản phẩm
    public function sanPhams(): BelongsToMany
    {
        return $this->belongsToMany(
            SanPham::class,
            'san_pham_dip',
            'dip_tang_id',
            'san_pham_id'
        );
    }
}
