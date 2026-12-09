<?php

use App\Http\Controllers\Admin\LienHeController as AdminLienHeController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\HopMauController as CustomerHopMauController;
use App\Http\Controllers\GiftBoxController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Admin\TonKhoController;
use App\Http\Controllers\Admin\KieuHopController;
use App\Http\Controllers\Admin\HopMauController;
use App\Http\Controllers\Admin\ThongKeController;
use App\Http\Controllers\LienHeController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', [RegisterController::class, 'showRegister'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/danh-sach', [ProductController::class, 'index'])->name('products.index');
Route::get('/hop-qua-mau', [CustomerHopMauController::class, 'index'])
    ->name('hop-mau.index');

Route::get('/hop-qua-mau/{id}', [CustomerHopMauController::class, 'show'])
    ->whereNumber('id')
    ->name('hop-mau.show');
    Route::post('/hop-qua-mau/them-vao-gio', [CustomerHopMauController::class, 'themVaoGio'])
    ->name('hop-mau.cart.add');
Route::view('/yeu-thich', 'products.favorites')
    ->name('products.favorites.page');

Route::get('/api/yeu-thich', [ProductController::class, 'danhSachYeuThich'])
    ->name('products.favorites');
    Route::middleware('auth')->group(function () {
        // Quản lý yêu cầu liên hệ và tư vấn
Route::get('/admin/lien-he', [AdminLienHeController::class, 'index'])
    ->name('admin.lien-he.index');

Route::get('/admin/lien-he/{id}', [AdminLienHeController::class, 'show'])
    ->whereNumber('id')
    ->name('admin.lien-he.show');

Route::post('/admin/lien-he/{id}/tra-loi', [AdminLienHeController::class, 'reply'])
    ->whereNumber('id')
    ->name('admin.lien-he.reply');
    Route::get('/api/yeu-thich/cua-toi', [
        ProductController::class,
        'layYeuThichCuaToi'
    ]);

    Route::post('/api/yeu-thich/cua-toi', [
        ProductController::class,
        'luuYeuThichCuaToi'
    ]);
});
Route::get('/chi-tiet/{id}', [ProductController::class, 'show'])
    ->whereNumber('id')
    ->name('products.show');

Route::post('/gio-hang/them', [ProductController::class, 'themVaoGio'])->name('cart.add');

use App\Http\Controllers\CartController;

Route::get('/gio-hang', [CartController::class, 'index'])->name('cart.index');
Route::post('/gio-hang/cap-nhat', [CartController::class, 'capNhat'])->name('cart.update');
Route::post('/gio-hang/xoa', [CartController::class, 'xoa'])->name('cart.remove');
Route::post('/gio-hang/xoa-hop-qua', [CartController::class, 'xoaHopQua'])->name('cart.remove-gift-box');
Route::post('/gio-hang/xoa-hop-mau', [CartController::class, 'xoaHopMau'])
    ->name('cart.remove-gift-template');
Route::get('/gio-hang/sua-hop-qua/{maHop}', [GiftBoxController::class, 'suaHopQua'])
    ->name('gift-box.edit');
Route::post('/gio-hang/xoa-tat-ca', [CartController::class, 'xoaTatCa'])->name('cart.clear');

use App\Http\Controllers\OrderController;

Route::middleware('auth')->group(function () {
        Route::get('/thong-tin-ca-nhan', [\App\Http\Controllers\ThongTinCaNhanController::class, 'index'])
        ->name('thong-tin-ca-nhan');

    Route::post('/thong-tin-ca-nhan', [\App\Http\Controllers\ThongTinCaNhanController::class, 'capNhat'])
        ->name('thong-tin-ca-nhan.cap-nhat');
    Route::post('/gio-hang/chon-thanh-toan', [CartController::class, 'chonThanhToan'])
    ->name('cart.select-checkout');
    Route::get('/dat-hang', [OrderController::class, 'checkout'])
        ->name('orders.checkout');

    Route::post('/dat-hang', [OrderController::class, 'store'])
        ->name('orders.store');

    Route::get('/don-hang', [OrderController::class, 'index'])
        ->name('orders.index');
        Route::post('/don-hang/{id}/huy', [OrderController::class, 'cancel'])
    ->whereNumber('id')
    ->name('orders.cancel');
        Route::get('/thanh-toan/{id}', [OrderController::class, 'payment'])
    ->name('orders.payment');
    Route::post('/don-hang/{id}/bao-da-thanh-toan', [OrderController::class, 'baoDaThanhToan'])
    ->whereNumber('id')
    ->name('orders.report-payment');
    // Thông báo của khách hàng
    Route::get('/thong-bao', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::post('/thong-bao/{id}/da-doc', [NotificationController::class, 'read'])
        ->name('notifications.read');
});

// Quan ly don hang Admin
Route::middleware('auth')->group(function () {
    Route::get('/admin', function () {
    if (auth()->user()->vai_tro !== 'quan_tri') {
        abort(403);
    }

    $tongDonHang = DB::table('don_hang')->count();

    $donHangMoi = DB::table('don_hang')
        ->where('trang_thai', 'moi')
        ->count();

    $donHangDangXuLy = DB::table('don_hang')
        ->whereIn('trang_thai', [
            'da_xac_nhan',
            'dang_dong_goi',
            'dang_giao'
        ])
        ->count();

    $donHangHoanThanh = DB::table('don_hang')
        ->where('trang_thai', 'hoan_thanh')
        ->count();

    return view('admin.tong-quan', compact(
        'tongDonHang',
        'donHangMoi',
        'donHangDangXuLy',
        'donHangHoanThanh'
    ));
})->name('admin.dashboard');
        // Quan ly hop qua, ton kho va thong ke
    Route::get('/admin/thong-ke', [ThongKeController::class, 'index'])
        ->name('admin.thong-ke.index');

    Route::get('/admin/ton-kho', [TonKhoController::class, 'index'])
        ->name('admin.ton-kho.index');

    Route::post('/admin/ton-kho/nhap-hang', [TonKhoController::class, 'nhapHang'])
        ->name('admin.ton-kho.nhap-hang');

    Route::post('/admin/ton-kho/dieu-chinh', [TonKhoController::class, 'dieuChinh'])
        ->name('admin.ton-kho.dieu-chinh');

    Route::get('/admin/ton-kho/lich-su', [TonKhoController::class, 'lichSu'])
        ->name('admin.ton-kho.lich-su');

    Route::get('/admin/hop-mau', [HopMauController::class, 'index'])
        ->name('admin.hop-mau.index');

    Route::post('/admin/hop-mau', [HopMauController::class, 'store'])
        ->name('admin.hop-mau.store');

    Route::put('/admin/hop-mau/{id}', [HopMauController::class, 'update'])
        ->name('admin.hop-mau.update');

    Route::delete('/admin/hop-mau/{id}', [HopMauController::class, 'destroy'])
        ->name('admin.hop-mau.destroy');

    Route::get('/admin/kieu-hop', [KieuHopController::class, 'index'])
        ->name('admin.kieu-hop.index');

    Route::post('/admin/kieu-hop', [KieuHopController::class, 'store'])
        ->name('admin.kieu-hop.store');

    Route::put('/admin/kieu-hop/{id}', [KieuHopController::class, 'update'])
        ->name('admin.kieu-hop.update');

    Route::delete('/admin/kieu-hop/{id}', [KieuHopController::class, 'destroy'])
        ->name('admin.kieu-hop.destroy');

    Route::get('/admin/don-hang', [
        \App\Http\Controllers\Admin\OrderController::class,
        'index'
    ])->name('admin.orders.index');

    Route::get('/admin/don-hang/{id}', [
        \App\Http\Controllers\Admin\OrderController::class,
        'show'
    ])->whereNumber('id')->name('admin.orders.show');

    Route::post('/admin/don-hang/{id}/trang-thai', [
        \App\Http\Controllers\Admin\OrderController::class,
        'updateStatus'
    ])->whereNumber('id')->name('admin.orders.update-status');
    Route::post('/admin/don-hang/{id}/xac-nhan-thanh-toan', [
    \App\Http\Controllers\Admin\OrderController::class,
    'confirmPayment'
])->whereNumber('id')->name('admin.orders.confirm-payment');
});

// Nhan vien xu ly don hang
Route::middleware('auth')->prefix('nhan-vien')->name('nhan-vien.')->group(function () {
    Route::get('/don-hang', [
        \App\Http\Controllers\NhanVien\DonHangController::class,
        'index'
    ])->name('don-hang.index');

    Route::get('/don-hang/{id}', [
        \App\Http\Controllers\NhanVien\DonHangController::class,
        'show'
    ])->whereNumber('id')->name('don-hang.show');
    Route::post('/don-hang/{id}/bao-da-dong-goi', [
    \App\Http\Controllers\NhanVien\DonHangController::class,
    'reportPacked'
])->whereNumber('id')->name('don-hang.report-packed');
});

// Thiet ke hop qua

// Danh sach va chi tiet thiep
Route::get('/danh-sach-thiep', [GiftBoxController::class, 'danhSachThiepTrang'])
    ->name('gift-box.cards');

Route::get('/chi-tiet-thiep/{ma}', [GiftBoxController::class, 'chiTietThiep'])
    ->whereIn('ma', ['sinh_nhat', 'chuc_mung', 'tinh_yeu', 'cam_on', 'cao_cap'])
    ->name('gift-box.card-detail');



Route::get('/tao-hop-qua', [GiftBoxController::class, 'chonQua'])
    ->name('gift-box.choose-gift');

Route::post('/tao-hop-qua/chon-qua', [GiftBoxController::class, 'luuQua'])
    ->name('gift-box.store-gift');

Route::get('/tao-hop-qua/chon-hop', [GiftBoxController::class, 'chonHop'])
    ->name('gift-box.choose-box');

Route::post('/tao-hop-qua/chon-hop', [GiftBoxController::class, 'luuHop'])
    ->name('gift-box.store-box');

Route::get('/tao-hop-qua/thiep-va-loi-chuc', [GiftBoxController::class, 'greeting'])
    ->name('gift-box.greeting');

Route::post('/tao-hop-qua/thiep-va-loi-chuc', [GiftBoxController::class, 'luuGreeting'])
    ->name('gift-box.store-greeting');

Route::get('/tao-hop-qua/xac-nhan', [GiftBoxController::class, 'xacNhan'])
    ->name('gift-box.confirm');

Route::post('/tao-hop-qua/them-vao-gio', [GiftBoxController::class, 'themVaoGio'])
    ->name('gift-box.add-to-cart');
// Liên hệ và tư vấn
Route::get('/lien-he', [LienHeController::class, 'index'])
    ->name('lien-he');

Route::post('/lien-he', [LienHeController::class, 'store'])
    ->name('lien-he.store');