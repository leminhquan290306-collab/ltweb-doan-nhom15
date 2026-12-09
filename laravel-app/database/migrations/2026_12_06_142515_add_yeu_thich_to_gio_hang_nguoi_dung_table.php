<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gio_hang_nguoi_dung', function (Blueprint $table) {
            $table->json('yeu_thich')->nullable()->after('gio_hang_hop_mau');
        });
    }

    public function down(): void
    {
        Schema::table('gio_hang_nguoi_dung', function (Blueprint $table) {
            $table->dropColumn('yeu_thich');
        });
    }
};