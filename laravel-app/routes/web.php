<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\GiftBoxController;
use App\Http\Controllers\NotificationController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', [RegisterController::class, 'showRegister'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/danh-sach', [ProductController::class, 'index'])->name('products.index');
Route::view('/yeu-thich', 'products.favorites')
    ->name('products.favorites.page');

Route::get('/api/yeu-thich', [ProductController::class, 'danhSachYeuThich'])
    ->name('products.favorites');
Route::get('/chi-tiet/{id}', [ProductController::class, 'show'])
    ->whereNumber('id')
    ->name('products.show');

Route::post('/gio-hang/them', [ProductController::class, 'themVaoGio'])->name('cart.add');

use App\Http\Controllers\CartController;

Route::get('/gio-hang', [CartController::class, 'index'])->name('cart.index');
Route::post('/gio-hang/cap-nhat', [CartController::class, 'capNhat'])->name('cart.update');
Route::post('/gio-hang/xoa', [CartController::class, 'xoa'])->name('cart.remove');
Route::post('/gio-hang/xoa-hop-qua', [CartController::class, 'xoaHopQua'])->name('cart.remove-gift-box');
Route::get('/gio-hang/sua-hop-qua/{maHop}', [GiftBoxController::class, 'suaHopQua'])
    ->name('gift-box.edit');
Route::post('/gio-hang/xoa-tat-ca', [CartController::class, 'xoaTatCa'])->name('cart.clear');

use App\Http\Controllers\OrderController;

Route::middleware('auth')->group(function () {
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

        return redirect()->route('admin.orders.index');
    });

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
