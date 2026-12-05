
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hop_mau_san_pham', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('hop_mau_id');
            $table->unsignedInteger('san_pham_id');

            $table->unsignedInteger('so_luong')->default(1);

            $table->timestamps();

            $table->foreign('hop_mau_id')
                ->references('id')
                ->on('hop_mau')
                ->cascadeOnDelete();

            $table->foreign('san_pham_id')
                ->references('id')
                ->on('san_pham')
                ->restrictOnDelete();

            $table->unique(
                ['hop_mau_id', 'san_pham_id'],
                'hop_mau_san_pham_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hop_mau_san_pham');
    }
};
