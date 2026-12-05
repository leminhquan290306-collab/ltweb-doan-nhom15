<?php

namespace App\Http\Controllers\NhanVien;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DonHangController extends Controller
{
    public function index(Request $request)
    {
        if (auth()->user()->vai_tro !== 'nhan_vien') {
            abort(403);
        }

        $ngay = $request->input('ngay', now()->toDateString());

        $donHangs = DB::table('don_hang')
            ->whereDate('ngay_giao_hang', $ngay)
            ->whereIn('trang_thai', ['da_xac_nhan', 'dang_dong_goi'])
            ->orderBy('ngay_giao_hang')
            ->orderBy('id')
            ->get();

               return view('nhan-vien.don-hang.index', compact('donHangs', 'ngay'));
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
}