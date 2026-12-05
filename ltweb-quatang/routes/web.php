
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\TonKhoController;
use App\Http\Controllers\Admin\SanPhamController;
use App\Http\Controllers\Admin\DanhMucController;
use App\Http\Controllers\Admin\DipTangController;
use App\Http\Controllers\Admin\KieuHopController;
use App\Http\Controllers\Admin\HopMauController;
use App\Http\Controllers\Admin\ThongKeController;



Route::prefix('admin')->name('admin.')->group(function () {

// Thống kê kinh doanh
Route::get('/thong-ke', [ThongKeController::class, 'index'])
    ->name('thong-ke.index');

    // Quản lý tồn kho
Route::get('/ton-kho', [TonKhoController::class, 'index'])
    ->name('ton-kho.index');

Route::post('/ton-kho/nhap-hang', [TonKhoController::class, 'nhapHang'])
    ->name('ton-kho.nhap-hang');

Route::post('/ton-kho/dieu-chinh', [TonKhoController::class, 'dieuChinh'])
    ->name('ton-kho.dieu-chinh');

Route::get('/ton-kho/lich-su', [TonKhoController::class, 'lichSu'])
    ->name('ton-kho.lich-su');

    // Quản lý hộp quà mẫu
    Route::get('/hop-mau', [HopMauController::class, 'index'])
        ->name('hop-mau.index');

    Route::post('/hop-mau', [HopMauController::class, 'store'])
        ->name('hop-mau.store');

    Route::put('/hop-mau/{id}', [HopMauController::class, 'update'])
        ->name('hop-mau.update');

    Route::delete('/hop-mau/{id}', [HopMauController::class, 'destroy'])
        ->name('hop-mau.destroy');

    // Quản lý sản phẩm
    Route::resource('san-pham', SanPhamController::class);

    // Quản lý danh mục
    Route::resource('danh-muc', DanhMucController::class)
        ->except(['show']);

    // Quản lý dịp tặng
    Route::post('/dip-tang', [DipTangController::class, 'store'])
        ->name('dip-tang.store');

    Route::put('/dip-tang/{dip_tang}', [DipTangController::class, 'update'])
        ->name('dip-tang.update');

    Route::delete('/dip-tang/{dip_tang}', [DipTangController::class, 'destroy'])
        ->name('dip-tang.destroy');

    // Quản lý kiểu hộp
    Route::get('/kieu-hop', [KieuHopController::class, 'index'])
        ->name('kieu-hop.index');

    Route::post('/kieu-hop', [KieuHopController::class, 'store'])
        ->name('kieu-hop.store');

    Route::put('/kieu-hop/{id}', [KieuHopController::class, 'update'])
        ->name('kieu-hop.update');

    Route::delete('/kieu-hop/{id}', [KieuHopController::class, 'destroy'])
        ->name('kieu-hop.destroy');
});
