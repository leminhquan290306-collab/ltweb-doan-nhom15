<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LienHe extends Model
{
    protected $table = 'lien_he';

protected $fillable = [
    'ten',
    'email',
    'noi_dung',
    'cau_tra_loi',
    'trang_thai',
    'ngay_tra_loi',
];

    const CREATED_AT = 'ngay_tao';
    const UPDATED_AT = null;
}