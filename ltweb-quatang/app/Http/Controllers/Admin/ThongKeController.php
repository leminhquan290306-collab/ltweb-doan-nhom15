<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ThongKeController extends Controller
{
    public function index(Request $request)
    {
        // Kiểm tra khoảng thời gian
        $validated = $request->validate([
            'tu_ngay' => ['nullable', 'date'],
            'den_ngay' => ['nullable', 'date', 'after_or_equal:tu_ngay'],
        ], [
            'tu_ngay.date' => 'Ngày bắt đầu không hợp lệ.',
            'den_ngay.date' => 'Ngày kết thúc không hợp lệ.',
            'den_ngay.after_or_equal' => 'Ngày kết thúc phải sau hoặc bằng ngày bắt đầu.',
        ]);

        $tuNgay = $validated['tu_ngay']
            ?? now()->startOfMonth()->toDateString();

        $denNgay = $validated['den_ngay']
            ?? now()->toDateString();

        /*
         * Hiện database chỉ có trạng thái "moi".
         * Tạm tính các đơn đã tạo để thống kê.
         */

        // 1. Tổng doanh thu đơn hàng
        $tongDoanhThu = DB::table('don_hang')
            ->where('trang_thai', 'moi')
            ->whereDate('ngay_tao', '>=', $tuNgay)
            ->whereDate('ngay_tao', '<=', $denNgay)
            ->sum('tong_tien');

        // 2. Doanh thu theo dịp tặng
        $doanhThuTheoDip = DB::table('chi_tiet_don as ct')
            ->join('don_hang as dh', 'dh.id', '=', 'ct.don_hang_id')
            ->join('san_pham_dip as spd', 'spd.san_pham_id', '=', 'ct.san_pham_id')
            ->join('dip_tang as dt', 'dt.id', '=', 'spd.dip_tang_id')
            ->where('dh.trang_thai', 'moi')
            ->whereDate('dh.ngay_tao', '>=', $tuNgay)
            ->whereDate('dh.ngay_tao', '<=', $denNgay)
            ->select(
                'dt.id',
                'dt.ten',
                DB::raw('SUM(ct.so_luong * ct.don_gia) as tong_doanh_thu')
            )
            ->groupBy('dt.id', 'dt.ten')
            ->orderByDesc('tong_doanh_thu')
            ->get();

        // 3. Top sản phẩm được chọn nhiều nhất
        $topSanPhams = DB::table('chi_tiet_don as ct')
            ->join('don_hang as dh', 'dh.id', '=', 'ct.don_hang_id')
            ->join('san_pham as sp', 'sp.id', '=', 'ct.san_pham_id')
            ->where('dh.trang_thai', 'moi')
            ->whereDate('dh.ngay_tao', '>=', $tuNgay)
            ->whereDate('dh.ngay_tao', '<=', $denNgay)
            ->select(
                'sp.id',
                'sp.ten',
                DB::raw('SUM(ct.so_luong) as so_luot_chon')
            )
            ->groupBy('sp.id', 'sp.ten')
            ->orderByDesc('so_luot_chon')
            ->limit(10)
            ->get();

        return view('admin.thong_ke.index', compact(
            'tuNgay',
            'denNgay',
            'tongDoanhThu',
            'doanhThuTheoDip',
            'topSanPhams'
        ));
    }
}
