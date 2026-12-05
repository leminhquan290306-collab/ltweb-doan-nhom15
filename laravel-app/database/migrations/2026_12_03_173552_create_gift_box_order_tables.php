<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('don_hang_hop_qua', function (Blueprint $table) {
            $table->id();

            $table->unsignedInteger('don_hang_id');
            $table->unsignedInteger('san_pham_hop_id');

            // Lưu thông tin hộp tại thời điểm khách đặt hàng
            $table->string('ten_hop', 200);
            $table->unsignedInteger('gia_hop');

            // Thiệp là tùy chọn và miễn phí
            $table->boolean('co_thiep')->default(false);
            $table->string('ten_thiep', 200)->nullable();
            $table->unsignedInteger('gia_thiep')->default(0);

            // Lời chúc là tùy chọn
            $table->string('cach_viet_loi_chuc', 20)->nullable();
            $table->text('loi_chuc')->nullable();

            $table->timestamps();

            $table->foreign('don_hang_id')
                ->references('id')
                ->on('don_hang')
                ->onDelete('cascade');

            $table->foreign('san_pham_hop_id')
                ->references('id')
                ->on('san_pham')
                ->onDelete('restrict');
        });

        Schema::create('chi_tiet_hop_qua', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('don_hang_hop_qua_id');
            $table->unsignedInteger('san_pham_qua_id');

            // Lưu thông tin món quà tại thời điểm đặt hàng
            $table->string('ten_qua', 200);
            $table->unsignedInteger('so_luong');
            $table->unsignedInteger('don_gia');

            $table->timestamps();

            $table->foreign('don_hang_hop_qua_id')
                ->references('id')
                ->on('don_hang_hop_qua')
                ->onDelete('cascade');

            $table->foreign('san_pham_qua_id')
                ->references('id')
                ->on('san_pham')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chi_tiet_hop_qua');
        Schema::dropIfExists('don_hang_hop_qua');
    }
};
