<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gio_hang_nguoi_dung', function (Blueprint $table) {
            $table->id();

            $table->unsignedInteger('nguoi_dung_id')->unique();

            $table->json('gio_hang')->nullable();
            $table->json('gio_hang_hop_qua')->nullable();
            $table->json('gio_hang_hop_mau')->nullable();

            $table->timestamps();

            $table->foreign('nguoi_dung_id')
                ->references('id')
                ->on('nguoi_dung')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gio_hang_nguoi_dung');
    }
};
