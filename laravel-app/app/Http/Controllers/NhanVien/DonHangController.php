<?php

namespace App\Http\Controllers\NhanVien;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Notifications\StaffPackingCompleted;

class DonHangController extends Controller
{

public function index(Request $request)
{
    if (auth()->user()->vai_tro !== 'nhan_vien') {
        abort(403);
    }

    
$ngay = $request->input('ngay', now()->toDateString());

$cacNhom = [
    'tat-ca' => [
        'ten' => 'Tất cả đơn hàng',
        'trang_thai' => [
            'moi',
            'da_xac_nhan',
            'dang_dong_goi',
            'dang_giao',
            'hoan_thanh',
            'da_huy',
        ],
    ],
    'can-dong-goi' => [
        'ten' => 'Đơn hàng cần đóng gói',
        'trang_thai' => ['da_xac_nhan'],
    ],
    'dang-dong-goi' => [
        'ten' => 'Đơn hàng đang đóng gói',
        'trang_thai' => ['dang_dong_goi'],
    ],
    'dang-giao' => [
        'ten' => 'Đơn hàng đang giao',
        'trang_thai' => ['dang_giao'],
    ],
    'hoan-thanh' => [
        'ten' => 'Đơn hàng đã hoàn thành',
        'trang_thai' => ['hoan_thanh'],
    ],
    'da-huy' => [
        'ten' => 'Đơn hàng đã hủy',
        'trang_thai' => ['da_huy'],
    ],
];

$nhom = $request->input('nhom', 'can-dong-goi');

if (!isset($cacNhom[$nhom])) {
    $nhom = 'can-dong-goi';
}

$query = DB::table('don_hang')
    ->whereIn('trang_thai', $cacNhom[$nhom]['trang_thai']);

if ($nhom !== 'tat-ca') {
    $query->whereDate('ngay_giao_hang', $ngay);
}

$donHangs = $query
    ->orderByDesc('ngay_tao')
    ->orderByDesc('id')
    ->get();

$tenNhom = $cacNhom[$nhom]['ten'];


    return view('nhan-vien.don-hang.index', compact(
        'donHangs',
        'ngay',
        'nhom',
        'tenNhom'
    ));
}

    public function show($id)
    {
        if (auth()->user()->vai_tro !== 'nhan_vien') {
            abort(403);
        }

        $donHang = DB::table('don_hang')
            ->where('id', $id)
            ->first();

        if (!$donHang) {
            abort(404);
        }

        // Sản phẩm mua thông thường
        $sanPhamThuong = DB::table('chi_tiet_don')
            ->join('san_pham', 'chi_tiet_don.san_pham_id', '=', 'san_pham.id')
            ->where('chi_tiet_don.don_hang_id', $id)
            ->select(
                'san_pham.ten',
                'chi_tiet_don.so_luong',
                'chi_tiet_don.don_gia'
            )
            ->get();

        // Hộp quà và các món quà bên trong
        $hopQuas = DB::table('don_hang_hop_qua')
            ->where('don_hang_id', $id)
            ->get();

        foreach ($hopQuas as $hopQua) {
            $hopQua->chi_tiet = DB::table('chi_tiet_hop_qua')
                ->where('don_hang_hop_qua_id', $hopQua->id)
                ->get();
        }

        return view('nhan-vien.don-hang.show', compact(
            'donHang',
            'sanPhamThuong',
            'hopQuas'
        ));
    }
    public function reportPacked($id)
{
    if (auth()->user()->vai_tro !== 'nhan_vien') {
        abort(403);
    }

    $donHang = DB::table('don_hang')
        ->where('id', $id)
        ->first();

    if (!$donHang) {
        abort(404);
    }

if ($donHang->trang_thai !== 'da_xac_nhan') {
    return back()->withErrors([
        'trang_thai' => 'Chỉ có thể xác nhận đóng gói với đơn hàng đã được xác nhận.',
    ]);
}

    $admins = User::where('vai_tro', 'quan_tri')->get();

    foreach ($admins as $admin) {
        $admin->notify(new StaffPackingCompleted($id));
    }

    return back()->with(
        'thong_bao',
        'Đã gửi thông báo đóng gói hoàn tất đến quản trị viên.'
    );
}
}