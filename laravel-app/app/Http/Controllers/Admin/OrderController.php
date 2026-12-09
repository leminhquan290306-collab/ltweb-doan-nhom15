<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Notifications\OrderStatusUpdated;
use App\Notifications\PaymentStatusUpdated;
use App\Models\User;

class OrderController extends Controller
{
    public function index()
    {
        if (auth()->user()->vai_tro !== 'quan_tri') {
            abort(403);
        }

        $danhSachDonHang = DB::table('don_hang as dh')
            ->join('nguoi_dung as nd', 'dh.nguoi_dung_id', '=', 'nd.id')
            ->select(
                'dh.id',
                'dh.nguoi_dung_id',
                'dh.tong_tien',
                'dh.trang_thai',
                'dh.trang_thai_thanh_toan',
                'dh.ngay_tao',
                'nd.ho_ten',
                'nd.email'
            )
            ->orderByDesc('dh.id')
            ->paginate(10);

        return view('admin.orders.index', compact('danhSachDonHang'));
    }

    public function show($id)
    {
        if (auth()->user()->vai_tro !== 'quan_tri') {
            abort(403);
        }

        $donHang = DB::table('don_hang as dh')
            ->join('nguoi_dung as nd', 'dh.nguoi_dung_id', '=', 'nd.id')
            ->where('dh.id', $id)
            ->select(
                'dh.*',
                'nd.ho_ten',
                'nd.email'
            )
            ->first();

        abort_if(!$donHang, 404);

        $chiTietDonHang = DB::table('chi_tiet_don as ct')
            ->join('san_pham as sp', 'ct.san_pham_id', '=', 'sp.id')
            ->where('ct.don_hang_id', $id)
            ->select(
                'ct.san_pham_id',
                'ct.so_luong',
                'ct.don_gia',
                'sp.ten'
            )
            ->get();

        // Lay danh sach hop qua duoc dat trong don hang
        $danhSachHopQua = DB::table('don_hang_hop_qua')
            ->where('don_hang_id', $id)
            ->orderBy('id')
            ->get();

        // Lay cac mon qua ben trong tung hop
        foreach ($danhSachHopQua as $hopQua) {
            $hopQua->chiTietQua = DB::table('chi_tiet_hop_qua')
                ->where('don_hang_hop_qua_id', $hopQua->id)
                ->orderBy('id')
                ->get();
        }
                // Lấy danh sách hộp quà mẫu trong đơn hàng
        $danhSachHopMau = DB::table('don_hang_hop_mau')
            ->where('don_hang_id', $id)
            ->orderBy('id')
            ->get();

        // Lấy các món quà bên trong từng hộp mẫu
        foreach ($danhSachHopMau as $hopMau) {
            $hopMau->chiTietQua = DB::table('chi_tiet_don_hop_mau')
                ->where('don_hang_hop_mau_id', $hopMau->id)
                ->orderBy('id')
                ->get();
        }

                return view('admin.orders.show', compact(
            'donHang',
            'chiTietDonHang',
            'danhSachHopQua',
            'danhSachHopMau'
        ));
    }

    public function updateStatus(Request $request, $id)
    {
        if (!auth()->check() || auth()->user()->vai_tro !== 'quan_tri') {
            abort(403);
        }

        $request->validate([
            'trang_thai' => 'required|in:da_xac_nhan,dang_dong_goi,dang_giao,hoan_thanh,da_huy',
        ]);

        $capNhatThanhCong = DB::transaction(function () use ($request, $id) {
            $donHang = DB::table('don_hang')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            abort_if(!$donHang, 404);

           $luongTrangThai = [
    'moi' => ['da_xac_nhan', 'da_huy'],
    'da_xac_nhan' => ['dang_giao', 'da_huy'],
    'dang_dong_goi' => ['dang_giao'],
    'dang_giao' => ['hoan_thanh'],
    'hoan_thanh' => [],
    'da_huy' => [],
];

            $trangThaiMoi = $request->input('trang_thai');
            $trangThaiHienTai = $donHang->trang_thai;

            if (!in_array(
                $trangThaiMoi,
                $luongTrangThai[$trangThaiHienTai] ?? [],
                true
            )) {
                return false;
            }

            DB::table('don_hang')
                ->where('id', $id)
                ->update(['trang_thai' => $trangThaiMoi]);

            return true;
        });

if (!$capNhatThanhCong) {
    return back()->withErrors([
        'trang_thai' => 'Không thể chuyển đơn hàng sang trạng thái này.',
    ]);
}

// Tìm khách hàng đã đặt đơn
$nguoiDungId = DB::table('don_hang')
    ->where('id', $id)
    ->value('nguoi_dung_id');

$khachHang = User::find($nguoiDungId);

// Gửi thông báo khi cập nhật trạng thái thành công
if ($khachHang) {
    $khachHang->notify(
        new OrderStatusUpdated($id, $request->input('trang_thai'))
    );
}

return back()->with('thong_bao', 'Cập nhật trạng thái đơn hàng thành công.');
    }
    
public function confirmPayment($id)
{
    if (!auth()->check() || auth()->user()->vai_tro !== 'quan_tri') {
        abort(403);
    }

    $donHang = DB::table('don_hang')
        ->where('id', $id)
        ->first();

    abort_if(!$donHang, 404);

    if ($donHang->trang_thai === 'da_huy') {
        return back()->withErrors([
            'thanh_toan' => 'Không thể xác nhận thanh toán cho đơn đã hủy.',
        ]);
    }

    if ($donHang->trang_thai_thanh_toan === 'da_thanh_toan') {
        return back()->with('thong_bao', 'Đơn hàng đã được xác nhận thanh toán.');
    }

    DB::table('don_hang')
        ->where('id', $id)
        ->update([
            'trang_thai_thanh_toan' => 'da_thanh_toan',
        ]);

    $khachHang = User::find($donHang->nguoi_dung_id);

    if ($khachHang) {
        $khachHang->notify(
            new PaymentStatusUpdated($id, 'da_thanh_toan')
        );
    }

    return back()->with('thong_bao', 'Đã xác nhận thanh toán và gửi thông báo cho khách hàng.');
}

}
