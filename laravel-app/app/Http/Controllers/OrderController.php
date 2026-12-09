<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HopMau;
use App\Notifications\PaymentStatusUpdated;
use App\Models\User;    
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $danhSachDonHang = DB::table('don_hang')
            ->where('nguoi_dung_id', Auth::id())
            ->orderByDesc('id')
            ->get();

        $chiTietTheoDon = [];
$hopQuaTheoDon = [];
$chiTietHopQua = [];

$hopMauTheoDon = [];
$chiTietHopMau = [];

        foreach ($danhSachDonHang as $donHang) {
            $chiTietTheoDon[$donHang->id] = DB::table('chi_tiet_don as ct')
                ->join('san_pham as sp', 'ct.san_pham_id', '=', 'sp.id')
                ->where('ct.don_hang_id', $donHang->id)
                ->select('ct.*', 'sp.ten')
                ->get();

            $hopQuaTheoDon[$donHang->id] = DB::table('don_hang_hop_qua')
                ->where('don_hang_id', $donHang->id)
                ->get();

            foreach ($hopQuaTheoDon[$donHang->id] as $hopQua) {
                $chiTietHopQua[$hopQua->id] = DB::table('chi_tiet_hop_qua')
                    ->where('don_hang_hop_qua_id', $hopQua->id)
                    ->get();
            }
            // Lấy hộp quà mẫu trong đơn hàng
$hopMauTheoDon[$donHang->id] = DB::table('don_hang_hop_mau')
    ->where('don_hang_id', $donHang->id)
    ->get();

foreach ($hopMauTheoDon[$donHang->id] as $hopMau) {
    $chiTietHopMau[$hopMau->id] = DB::table('chi_tiet_don_hop_mau')
        ->where('don_hang_hop_mau_id', $hopMau->id)
        ->get();
}   
        }

        $thanhCongId = $request->query('thanh-cong');

        return view('orders.index', compact(
    'danhSachDonHang',
    'chiTietTheoDon',
    'hopQuaTheoDon',
    'chiTietHopQua',
    'hopMauTheoDon',
    'chiTietHopMau',
    'thanhCongId'
));
    }

public function payment($id)
{
    $donHang = DB::table('don_hang')
        ->where('id', $id)
        ->where('nguoi_dung_id', Auth::id())
        ->first();

    if (!$donHang) {
        abort(404);
    }

    return view('orders.payment', compact('donHang'));
}
public function baoDaThanhToan($id)
{
    $donHang = DB::table('don_hang')
        ->where('id', $id)
        ->where('nguoi_dung_id', Auth::id())
        ->first();

    abort_if(!$donHang, 404);

    if ($donHang->trang_thai === 'da_huy') {
        return back()->withErrors([
            'thanh_toan' => 'Đơn hàng đã hủy, không thể báo thanh toán.',
        ]);
    }

    if ($donHang->trang_thai_thanh_toan === 'da_thanh_toan') {
        return back()->with('thong_bao', 'Đơn hàng đã được xác nhận thanh toán.');
    }

    if ($donHang->trang_thai_thanh_toan === 'cho_xac_nhan') {
        return back()->with('thong_bao', 'Bạn đã báo thanh toán. Vui lòng chờ cửa hàng kiểm tra.');
    }

    DB::table('don_hang')
        ->where('id', $id)
        ->update([
            'trang_thai_thanh_toan' => 'cho_xac_nhan',
        ]);

    $admins = User::where('vai_tro', 'quan_tri')->get();

    foreach ($admins as $admin) {
        $admin->notify(
            new PaymentStatusUpdated($id, 'cho_xac_nhan')
        );
    }

    return redirect()->route('orders.payment', $id)
        ->with('thong_bao', 'Đã gửi thông báo thanh toán. Cửa hàng sẽ kiểm tra giao dịch BIDV.');
}

public function checkout(Request $request)
{
    $gioHangGoc = $request->session()->get('gio_hang', []);
    $gioHangHopQuaGoc = $request->session()->get('gio_hang_hop_qua', []);
    $gioHangHopMauGoc = $request->session()->get('gio_hang_hop_mau', []);

    $luaChon = $request->session()->get('gio_hang_thanh_toan', []);

    if (empty($luaChon)) {
        return redirect()->route('cart.index')
            ->withErrors(['gio_hang' => 'Vui lòng chọn món muốn thanh toán.']);
    }

    $idsSanPham = array_map('strval', $luaChon['san_pham'] ?? []);
    $maHopQua = $luaChon['hop_qua'] ?? [];
    $idsHopMau = array_map('strval', $luaChon['hop_mau'] ?? []);

    $gioHang = array_intersect_key(
        $gioHangGoc,
        array_flip($idsSanPham)
    );

    $gioHangHopQua = array_intersect_key(
        $gioHangHopQuaGoc,
        array_flip($maHopQua)
    );

    $gioHangHopMau = array_intersect_key(
        $gioHangHopMauGoc,
        array_flip($idsHopMau)
    );

    if (empty($gioHang) && empty($gioHangHopQua) && empty($gioHangHopMau)) {
        $request->session()->forget('gio_hang_thanh_toan');

        return redirect()->route('cart.index')
            ->withErrors(['gio_hang' => 'Các món đã chọn không còn trong giỏ hàng.']);
    }

    $ids = array_map('intval', array_keys($gioHang));

    foreach ($gioHangHopQua as $hopQua) {
        $ids[] = (int) ($hopQua['san_pham_hop_id'] ?? 0);
        $ids[] = (int) ($hopQua['san_pham_qua_id'] ?? 0);
    }

    $sanPhams = DB::table('san_pham')
        ->whereIn('id', array_filter(array_unique($ids)))
        ->get()
        ->keyBy('id');

    $danhSach = [];
    $danhSachHopQua = [];
    $danhSachHopMau = [];

    $tongTienThuong = 0;
    $tongTienHopQua = 0;
    $tongTienHopMau = 0;

    foreach ($gioHang as $id => $soLuong) {
        $sanPham = $sanPhams->get((int) $id);

        if (!$sanPham || (int) $soLuong < 1) {
            return redirect()->route('cart.index')
                ->withErrors(['gio_hang' => 'Có sản phẩm không hợp lệ trong giỏ hàng.']);
        }

        $thanhTien = (int) $sanPham->gia * (int) $soLuong;

        $danhSach[] = [
            'sanPham' => $sanPham,
            'soLuong' => (int) $soLuong,
            'thanhTien' => $thanhTien,
        ];

        $tongTienThuong += $thanhTien;
    }

    foreach ($gioHangHopQua as $maHop => $hopQua) {
        $hop = $sanPhams->get((int) ($hopQua['san_pham_hop_id'] ?? 0));
        $qua = $sanPhams->get((int) ($hopQua['san_pham_qua_id'] ?? 0));
        $soLuongQua = (int) ($hopQua['so_luong'] ?? 0);

        if (!$hop || !$qua || $soLuongQua < 1
            || !str_starts_with($hop->ten, 'Hộp quà')
            || str_starts_with($qua->ten, 'Hộp quà')) {
            return redirect()->route('cart.index')
                ->withErrors(['gio_hang' => 'Thông tin một hộp quà không hợp lệ.']);
        }

        $thanhTienQua = (int) $qua->gia * $soLuongQua;
        $thanhTienHop = (int) $hop->gia;
        $giaThiep = !empty($hopQua['co_thiep'])
            ? max(0, (int) ($hopQua['gia_thiep'] ?? 0))
            : 0;
        $thanhTien = $thanhTienQua + $thanhTienHop + $giaThiep;

        $danhSachHopQua[] = [
            'maHop' => $maHop,
            'hop' => $hop,
            'qua' => $qua,
            'soLuongQua' => $soLuongQua,
            'thanhTienQua' => $thanhTienQua,
            'thanhTienHop' => $thanhTienHop,
            'giaThiep' => $giaThiep,
            'thanhTien' => $thanhTien,
            'coThiep' => (bool) ($hopQua['co_thiep'] ?? false),
            'tenThiep' => $hopQua['ten_thiep'] ?? null,
            'cachVietLoiChuc' => $hopQua['cach_viet_loi_chuc'] ?? null,
            'loiChuc' => $hopQua['loi_chuc'] ?? null,
        ];

        $tongTienHopQua += $thanhTien;
    }

    // Lấy thông tin các hộp quà mẫu được chọn
    $hopMaus = HopMau::with('sanPhams')
        ->where('trang_thai', true)
        ->whereIn('id', array_map('intval', array_keys($gioHangHopMau)))
        ->get()
        ->keyBy('id');

    foreach ($gioHangHopMau as $id => $soLuong) {
        $hopMau = $hopMaus->get((int) $id);
        $soLuong = (int) $soLuong;

        if (!$hopMau || $soLuong < 1 || $hopMau->sanPhams->isEmpty()) {
            return redirect()->route('cart.index')
                ->withErrors(['gio_hang' => 'Có hộp quà mẫu không hợp lệ hoặc đã ngừng bán.']);
        }

        $danhSachHopMau[] = [
            'hopMau' => $hopMau,
            'soLuong' => $soLuong,
            'thanhTien' => (float) $hopMau->gia * $soLuong,
        ];

        // Chỉ tính giá trọn bộ, không cộng giá từng món bên trong
        $tongTienHopMau += (float) $hopMau->gia * $soLuong;
    }

    $tongTien = $tongTienThuong + $tongTienHopQua + $tongTienHopMau;

    $nguoiDung = Auth::user();

return view('orders.checkout', compact(
    'danhSach',
    'danhSachHopQua',
    'danhSachHopMau',
    'tongTienThuong',
    'tongTienHopQua',
    'tongTienHopMau',
    'tongTien',
    'nguoiDung'
));
}


public function store(Request $request)
{

    $validated = $request->validate([
        'ten_nguoi_nhan' => ['required', 'string', 'max:100'],
        'so_dien_thoai' => [
            'required',
            'string',
            'max:20',
            'regex:/^[0-9+\s().-]{8,20}$/',
        ],
        'dia_chi_giao_hang' => ['required', 'string', 'max:1000'],
'ngay_giao_hang' => ['required', 'date', 'after_or_equal:today'],
'ghi_chu_giao_hang' => ['nullable', 'string', 'max:1000'],
    ], [
        'ten_nguoi_nhan.required' => 'Vui lòng nhập họ tên người nhận.',
        'so_dien_thoai.required' => 'Vui lòng nhập số điện thoại người nhận.',
        'so_dien_thoai.regex' => 'Số điện thoại không hợp lệ.',
        'dia_chi_giao_hang.required' => 'Vui lòng nhập địa chỉ giao hàng.',
        'ngay_giao_hang.required' => 'Vui lòng chọn ngày giao hàng.',
'ngay_giao_hang.after_or_equal' => 'Ngày giao hàng không được trước hôm nay.',
    ]);

    $gioHangGoc = $request->session()->get('gio_hang', []);
    $gioHangHopQuaGoc = $request->session()->get('gio_hang_hop_qua', []);
    $gioHangHopMauGoc = $request->session()->get('gio_hang_hop_mau', []);

    $luaChon = $request->session()->get('gio_hang_thanh_toan', []);

    if (empty($luaChon)) {
        return redirect()->route('cart.index')
            ->withErrors(['gio_hang' => 'Vui lòng chọn món muốn thanh toán.']);
    }

    $idsSanPham = array_map('strval', $luaChon['san_pham'] ?? []);
    $maHopQua = $luaChon['hop_qua'] ?? [];
    $idsHopMau = array_map('strval', $luaChon['hop_mau'] ?? []);

    $gioHang = array_intersect_key(
        $gioHangGoc,
        array_flip($idsSanPham)
    );

    $gioHangHopQua = array_intersect_key(
        $gioHangHopQuaGoc,
        array_flip($maHopQua)
    );
    $gioHangHopMau = array_intersect_key(
    $gioHangHopMauGoc,
    array_flip($idsHopMau)
);

   if (empty($gioHang) && empty($gioHangHopQua) && empty($gioHangHopMau)) {
        $request->session()->forget('gio_hang_thanh_toan');

        return redirect()->route('cart.index')
            ->withErrors(['gio_hang' => 'Các món đã chọn không còn trong giỏ hàng.']);
    }
        try {
            $donHangId = DB::transaction(function () use ($gioHang, $gioHangHopQua, $gioHangHopMau, $validated) {
                // Gộp số lượng cần kiểm tra tồn kho của từng sản phẩm
                $soLuongCan = [];

                foreach ($gioHang as $id => $soLuong) {
                    $id = (int) $id;
                    $soLuong = (int) $soLuong;

                    if ($id < 1 || $soLuong < 1) {
                        throw new \RuntimeException('Thông tin giỏ hàng không hợp lệ.');
                    }

                    $soLuongCan[$id] = ($soLuongCan[$id] ?? 0) + $soLuong;
                }

                foreach ($gioHangHopQua as $hopQua) {
                    $idHop = (int) ($hopQua['san_pham_hop_id'] ?? 0);
                    $idQua = (int) ($hopQua['san_pham_qua_id'] ?? 0);
                    $soLuongQua = (int) ($hopQua['so_luong'] ?? 0);

                    if ($idHop < 1 || $idQua < 1 || $soLuongQua < 1) {
                        throw new \RuntimeException('Thông tin hộp quà không hợp lệ.');
                    }

                    $soLuongCan[$idHop] = ($soLuongCan[$idHop] ?? 0) + 1;
                    $soLuongCan[$idQua] = ($soLuongCan[$idQua] ?? 0) + $soLuongQua;
                }
                // Tính số lượng quà cần xuất kho cho hộp quà mẫu
$hopMaus = HopMau::with('sanPhams')
    ->where('trang_thai', true)
    ->whereIn('id', array_map('intval', array_keys($gioHangHopMau)))
    ->lockForUpdate()
    ->get()
    ->keyBy('id');

foreach ($gioHangHopMau as $idHopMau => $soLuongHop) {
    $idHopMau = (int) $idHopMau;
    $soLuongHop = (int) $soLuongHop;

    $hopMau = $hopMaus->get($idHopMau);

    if (!$hopMau || $soLuongHop < 1 || $hopMau->sanPhams->isEmpty()) {
        throw new \RuntimeException('Hộp quà mẫu không hợp lệ hoặc không còn hoạt động.');
    }

    foreach ($hopMau->sanPhams as $sanPham) {
        if (str_starts_with($sanPham->ten, 'Hộp quà')) {
            throw new \RuntimeException('Hộp quà mẫu chỉ được chứa các món quà hợp lệ.');
        }

        $soLuongQuaCan = (int) $sanPham->pivot->so_luong * $soLuongHop;

        $soLuongCan[$sanPham->id] = ($soLuongCan[$sanPham->id] ?? 0) + $soLuongQuaCan;
    }
}

                $sanPhams = DB::table('san_pham')
                    ->whereIn('id', array_keys($soLuongCan))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                // Kiểm tra sản phẩm và tồn kho trước khi tạo đơn
                foreach ($soLuongCan as $id => $soLuong) {
                    $sanPham = $sanPhams->get($id);

                    if (!$sanPham) {
                        throw new \RuntimeException('Một sản phẩm trong giỏ không còn tồn tại.');
                    }

                    if ($soLuong > $sanPham->ton_kho) {
                        throw new \RuntimeException(
                            "Sản phẩm '{$sanPham->ten}' không đủ số lượng trong kho."
                        );
                    }
                }

                $tongTien = 0;

                foreach ($gioHang as $id => $soLuong) {
                    $tongTien += (int) $sanPhams->get((int) $id)->gia * (int) $soLuong;
                }

                foreach ($gioHangHopQua as $hopQua) {
                    $hop = $sanPhams->get((int) $hopQua['san_pham_hop_id']);
                    $qua = $sanPhams->get((int) $hopQua['san_pham_qua_id']);
                    $soLuongQua = (int) $hopQua['so_luong'];

                    if (!str_starts_with($hop->ten, 'Hộp quà')
                        || str_starts_with($qua->ten, 'Hộp quà')) {
                        throw new \RuntimeException('Loại sản phẩm trong hộp quà không hợp lệ.');
                    }

                    $giaThiep = !empty($hopQua['co_thiep'])
                        ? max(0, (int) ($hopQua['gia_thiep'] ?? 0))
                        : 0;

                    $tongTien += (int) $hop->gia
                        + ((int) $qua->gia * $soLuongQua)
                        + $giaThiep;
                }
                // Cộng giá trọn bộ hộp quà mẫu
foreach ($gioHangHopMau as $idHopMau => $soLuongHop) {
    $hopMau = $hopMaus->get((int) $idHopMau);

    $tongTien += (float) $hopMau->gia * (int) $soLuongHop;
}


$donHangId = DB::table('don_hang')->insertGetId([
    'nguoi_dung_id' => Auth::id(),
    'ten_nguoi_nhan' => $validated['ten_nguoi_nhan'],
    'so_dien_thoai' => $validated['so_dien_thoai'],
    'dia_chi_giao_hang' => $validated['dia_chi_giao_hang'],
    'ghi_chu_giao_hang' => $validated['ghi_chu_giao_hang'] ?? null,
    'ngay_giao_hang' => $validated['ngay_giao_hang'],
    'tong_tien' => $tongTien,
    'trang_thai' => 'moi',
    'ngay_tao' => now(),
]);

                // Lưu sản phẩm mua thông thường
                foreach ($gioHang as $id => $soLuong) {
                    $sanPham = $sanPhams->get((int) $id);

                    DB::table('chi_tiet_don')->insert([
                        'don_hang_id' => $donHangId,
                        'san_pham_id' => $sanPham->id,
                        'so_luong' => (int) $soLuong,
                        'don_gia' => $sanPham->gia,
                    ]);
                }

                // Lưu từng hộp quà và món quà bên trong
                foreach ($gioHangHopQua as $hopQua) {
                    $hop = $sanPhams->get((int) $hopQua['san_pham_hop_id']);
                    $qua = $sanPhams->get((int) $hopQua['san_pham_qua_id']);
                    $soLuongQua = (int) $hopQua['so_luong'];

                    $donHangHopQuaId = DB::table('don_hang_hop_qua')->insertGetId([
                        'don_hang_id' => $donHangId,
                        'san_pham_hop_id' => $hop->id,
                        'ten_hop' => $hop->ten,
                        'gia_hop' => $hop->gia,
                        'co_thiep' => (bool) ($hopQua['co_thiep'] ?? false),
                        'ten_thiep' => !empty($hopQua['co_thiep'])
                            ? ($hopQua['ten_thiep'] ?? null) : null,
                        'gia_thiep' => !empty($hopQua['co_thiep'])
                            ? max(0, (int) ($hopQua['gia_thiep'] ?? 0))
                            : 0,
                        'cach_viet_loi_chuc' => $hopQua['cach_viet_loi_chuc'] ?? null,
                        'loi_chuc' => $hopQua['loi_chuc'] ?? null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    DB::table('chi_tiet_hop_qua')->insert([
                        'don_hang_hop_qua_id' => $donHangHopQuaId,
                        'san_pham_qua_id' => $qua->id,
                        'ten_qua' => $qua->ten,
                        'so_luong' => $soLuongQua,
                        'don_gia' => $qua->gia,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
                // Lưu hộp quà mẫu và danh sách quà bên trong
                foreach ($gioHangHopMau as $idHopMau => $soLuongHop) {
                    $hopMau = $hopMaus->get((int) $idHopMau);

                    $donHangHopMauId = DB::table('don_hang_hop_mau')->insertGetId([
                        'don_hang_id' => $donHangId,
                        'hop_mau_id' => $hopMau->id,
                        'ten_hop' => $hopMau->ten,
                        'gia_hop' => $hopMau->gia,
                        'so_luong' => (int) $soLuongHop,
                        'anh' => $hopMau->anh,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    foreach ($hopMau->sanPhams as $sanPham) {
                        DB::table('chi_tiet_don_hop_mau')->insert([
                            'don_hang_hop_mau_id' => $donHangHopMauId,
                            'san_pham_id' => $sanPham->id,
                            'ten_qua' => $sanPham->ten,
                            'so_luong' => (int) $sanPham->pivot->so_luong,
                            'anh' => $sanPham->anh,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
                // Trừ tồn kho một lần cho từng sản phẩm
                foreach ($soLuongCan as $id => $soLuong) {
                    DB::table('san_pham')
                        ->where('id', $id)
                        ->decrement('ton_kho', $soLuong);
                }

                return $donHangId;
            });

// Chỉ xóa những sản phẩm thông thường đã thanh toán
$gioHangConLai = $request->session()->get('gio_hang', []);

foreach (array_keys($gioHang) as $id) {
    unset($gioHangConLai[$id]);
}

$request->session()->put('gio_hang', $gioHangConLai);

// Chỉ xóa những hộp quà đã thanh toán
$gioHangHopQuaConLai = $request->session()->get('gio_hang_hop_qua', []);

foreach (array_keys($gioHangHopQua) as $maHop) {
    unset($gioHangHopQuaConLai[$maHop]);
}

$request->session()->put('gio_hang_hop_qua', $gioHangHopQuaConLai);
// Chỉ xóa những hộp quà mẫu đã thanh toán
$gioHangHopMauConLai = $request->session()->get('gio_hang_hop_mau', []);

foreach (array_keys($gioHangHopMau) as $idHopMau) {
    unset($gioHangHopMauConLai[$idHopMau]);
}

$request->session()->put('gio_hang_hop_mau', $gioHangHopMauConLai);

// Xóa thông tin lựa chọn thanh toán sau khi đặt hàng thành công
$request->session()->forget('gio_hang_thanh_toan');

            return redirect()->route('orders.payment', [
    'id' => $donHangId,
]);

        } catch (Throwable $e) {
            Log::error('Lỗi đặt hàng Laravel: ' . $e->getMessage());

            return back()->withErrors([
                'dat_hang' => $e instanceof \RuntimeException
                    ? $e->getMessage()
                    : 'Đặt hàng chưa thành công. Vui lòng thử lại sau.',
            ]);
        }
    }public function confirmPayment($id)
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

    return back()->with('thong_bao', 'Đã xác nhận thanh toán thành công.');
}
public function cancel($id)
{
    $donHang = DB::table('don_hang')
        ->where('id', $id)
        ->where('nguoi_dung_id', Auth::id())
        ->first();

    if (!$donHang) {
        abort(404);
    }

    if ($donHang->trang_thai_thanh_toan === 'da_thanh_toan') {
        return back()->withErrors([
            'huy_don' => 'Đơn hàng đã thanh toán, vui lòng liên hệ cửa hàng nếu cần hỗ trợ.',
        ]);
    }

    if (!in_array($donHang->trang_thai, ['moi', 'da_xac_nhan'])) {
        return back()->withErrors([
            'huy_don' => 'Đơn hàng hiện tại không thể hủy.',
        ]);
    }

    DB::table('don_hang')
        ->where('id', $id)
        ->where('nguoi_dung_id', Auth::id())
        ->update([
            'trang_thai' => 'da_huy',
        ]);

    return back()->with('thong_bao', 'Đã hủy đơn hàng thành công.');
}
}
