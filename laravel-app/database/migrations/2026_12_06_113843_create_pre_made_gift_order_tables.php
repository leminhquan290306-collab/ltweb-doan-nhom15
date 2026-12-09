<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {   
        Schema::create('don_hang_hop_mau', function (Blueprint $table) {
            $table->id();

            $table->unsignedInteger('don_hang_id');
            $table->unsignedBigInteger('hop_mau_id')->nullable();

            // Lưu thông tin hộp mẫu tại thời điểm đặt hàng
            $table->string('ten_hop', 200);
            $table->decimal('gia_hop', 12, 2);
            $table->unsignedInteger('so_luong');

            // Lưu ảnh để giữ lịch sử đơn hàng
            $table->string('anh')->nullable();

            $table->timestamps();

            $table->foreign('don_hang_id')
                ->references('id')
                ->on('don_hang')
                ->onDelete('cascade');

            $table->foreign('hop_mau_id')
                ->references('id')
                ->on('hop_mau')
                ->onDelete('set null');
        });

        Schema::create('chi_tiet_don_hop_mau', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('don_hang_hop_mau_id');
            $table->unsignedInteger('san_pham_id')->nullable();

            // Lưu thông tin món quà tại thời điểm đặt hàng
            $table->string('ten_qua', 200);
            $table->unsignedInteger('so_luong');
            $table->string('anh')->nullable();

            $table->timestamps();

            $table->foreign('don_hang_hop_mau_id')
                ->references('id')
                ->on('don_hang_hop_mau')
                ->onDelete('cascade');

            $table->foreign('san_pham_id')
                ->references('id')
                ->on('san_pham')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chi_tiet_don_hop_mau');
        Schema::dropIfExists('don_hang_hop_mau');
    }
};
