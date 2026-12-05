<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE nguoi_dung
            MODIFY vai_tro ENUM('khach_hang', 'quan_tri', 'nhan_vien')
            NOT NULL DEFAULT 'khach_hang'
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE nguoi_dung
            MODIFY vai_tro ENUM('khach_hang', 'quan_tri')
            NOT NULL DEFAULT 'khach_hang'
        ");
    }
};