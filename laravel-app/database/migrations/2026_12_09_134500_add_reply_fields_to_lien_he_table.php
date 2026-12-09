<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lien_he', function (Blueprint $table) {
            $table->text('cau_tra_loi')->nullable();
            $table->string('trang_thai', 30)
                ->default('cho_xu_ly');
            $table->dateTime('ngay_tra_loi')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('lien_he', function (Blueprint $table) {
            $table->dropColumn([
                'cau_tra_loi',
                'trang_thai',
                'ngay_tra_loi',
            ]);
        });
    }
};
