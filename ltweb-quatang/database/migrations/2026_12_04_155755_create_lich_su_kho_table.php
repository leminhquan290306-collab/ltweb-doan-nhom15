
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lich_su_kho', function (Blueprint $table) {
            $table->id();

            // Liên kết sản phẩm, cho phép null nếu sản phẩm bị xóa
            $table->unsignedInteger('san_pham_id')->nullable();

            // Lưu tên sản phẩm để giữ lịch sử khi sản phẩm bị xóa
            $table->string('ten_san_pham', 200);

            // nhap_hang hoặc dieu_chinh
            $table->string('loai', 30);

            // Số lượng thay đổi: tăng là số dương, giảm là số âm
            $table->integer('so_luong_thay_doi');

            // Tồn kho trước và sau thao tác
            $table->unsignedInteger('ton_kho_truoc');
            $table->unsignedInteger('ton_kho_sau');

            // Lý do nhập hàng hoặc điều chỉnh
            $table->string('ly_do', 255)->nullable();

            $table->timestamps();

            $table->foreign('san_pham_id')
                ->references('id')
                ->on('san_pham')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lich_su_kho');
    }
};
