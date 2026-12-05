<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('don_hang', function (Blueprint $table) {
            $table->string('ten_nguoi_nhan', 100)->nullable();
            $table->string('so_dien_thoai', 20)->nullable();
            $table->text('dia_chi_giao_hang')->nullable();
            $table->text('ghi_chu_giao_hang')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('don_hang', function (Blueprint $table) {
            $table->dropColumn([
                'ten_nguoi_nhan',
                'so_dien_thoai',
                'dia_chi_giao_hang',
                'ghi_chu_giao_hang',
            ]);
        });
    }
};
