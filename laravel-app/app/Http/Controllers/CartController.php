<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HopMau;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index(Request $request)
    {
        // Giỏ hàng sản phẩm thông thường
        $gioHang = $request->session()->get('gio_hang', []);
        $danhSach = [];
        $tongTienThuong = 0;
        $tongSoLuong = 0;

        // Giỏ hàng hộp quà tự thiết kế
        $gioHangHopQua = $request->session()->get('gio_hang_hop_qua', []);
        $danhSachHopQua = [];
        $tongTienHopQua = 0;
        // Giỏ hàng hộp quà mẫu
$gioHangHopMau = $request->session()->get('gio_hang_hop_mau', []);
$danhSachHopMau = [];
$tongTienHopMau = 0;

$hopMaus = HopMau::with('sanPhams')
    ->whereIn('id', array_map('intval', array_keys($gioHangHopMau)))
    ->get()
    ->keyBy('id');

foreach ($gioHangHopMau as $id => $soLuong) {
    $hopMau = $hopMaus->get((int) $id);

    if (!$hopMau) {
        continue;
    }

    $soLuong = (int) $soLuong;
    $thanhTien = (float) $hopMau->gia * $soLuong;

    $danhSachHopMau[] = [
        'hopMau' => $hopMau,
        'soLuong' => $soLuong,
        'thanhTien' => $thanhTien,
    ];

    $tongTienHopMau += $thanhTien;
    $tongSoLuong += $soLuong;
}

        // Lấy danh sách ID sản phẩm cần truy vấn
        $ids = [];

        foreach ($gioHang as $id => $soLuong) {
            $ids[] = (int) $id;
        }

        foreach ($gioHangHopQua as $hopQua) {
            if (!empty($hopQua['san_pham_hop_id'])) {
                $ids[] = (int) $hopQua['san_pham_hop_id'];
            }

            if (!empty($hopQua['san_pham_qua_id'])) {
                $ids[] = (int) $hopQua['san_pham_qua_id'];
            }
        }

        $sanPhams = collect();

        if (!empty($ids)) {
            $sanPhams = DB::table('san_pham')
                ->whereIn('id', array_unique($ids))
                ->get()
                ->keyBy('id');
        }

        // Tính tiền sản phẩm thông thường
        foreach ($gioHang as $id => $soLuong) {
            $sanPham = $sanPhams->get((int) $id);

            if (!$sanPham) {
                continue;
            }

            $soLuong = (int) $soLuong;
            $thanhTien = (int) $sanPham->gia * $soLuong;

            $danhSach[] = [
                'sanPham' => $sanPham,
                'soLuong' => $soLuong,
                'thanhTien' => $thanhTien,
            ];

            $tongTienThuong += $thanhTien;
            $tongSoLuong += $soLuong;
        }

        // Tính tiền từng hộp quà đã thiết kế
        foreach ($gioHangHopQua as $maHop => $hopQua) {
            $hop = $sanPhams->get((int) ($hopQua['san_pham_hop_id'] ?? 0));
            $qua = $sanPhams->get((int) ($hopQua['san_pham_qua_id'] ?? 0));

            if (!$hop || !$qua) {
                continue;
            }

            $soLuongQua = (int) ($hopQua['so_luong'] ?? 1);
            $thanhTienQua = (int) $qua->gia * $soLuongQua;
            $thanhTienHop = (int) $hop->gia;
            $giaThiep = (int) ($hopQua['gia_thiep'] ?? 0);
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
            $tongSoLuong += $soLuongQua + 1;
        }

        // Tổng tiền toàn bộ giỏ hàng
        $tongTien = $tongTienThuong + $tongTienHopQua + $tongTienHopMau;

        return view('products.cart', compact(
    'danhSach',
    'danhSachHopQua',
    'danhSachHopMau',
    'tongTien',
    'tongTienThuong',
    'tongTienHopQua',
    'tongTienHopMau',
    'tongSoLuong'
));
    }

    public function capNhat(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
            'so-luong' => ['required', 'integer', 'min:1'],
        ]);

        $sanPham = DB::table('san_pham')
            ->where('id', $validated['id'])
            ->first();

        if (!$sanPham) {
            return back()->withErrors([
                'gio_hang' => 'Sản phẩm không tồn tại.',
            ]);
        }

        if ($validated['so-luong'] > $sanPham->ton_kho) {
            return back()->withErrors([
                'gio_hang' => 'Số lượng vượt quá tồn kho.',
            ]);
        }

        $gioHang = $request->session()->get('gio_hang', []);
        $gioHang[$validated['id']] = $validated['so-luong'];

        $request->session()->put('gio_hang', $gioHang);

        return redirect()->route('cart.index')
            ->with('thong_bao', 'Đã cập nhật giỏ hàng.');
    }

    public function xoa(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $gioHang = $request->session()->get('gio_hang', []);
        unset($gioHang[$validated['id']]);

        $request->session()->put('gio_hang', $gioHang);

        return redirect()->route('cart.index')
            ->with('thong_bao', 'Đã xóa sản phẩm khỏi giỏ hàng.');
    }

    public function xoaHopMau(Request $request)
{
    $validated = $request->validate([
        'id' => ['required', 'integer', 'min:1'],
    ]);

    $gioHangHopMau = $request->session()->get('gio_hang_hop_mau', []);

    unset($gioHangHopMau[$validated['id']]);

    $request->session()->put('gio_hang_hop_mau', $gioHangHopMau);

    return redirect()->route('cart.index')
        ->with('thong_bao', 'Đã xóa hộp quà mẫu khỏi giỏ hàng.');
}

    public function chonThanhToan(Request $request)
{
    $validated = $request->validate([
        'san_pham' => ['nullable', 'array'],
        'san_pham.*' => ['integer', 'min:1'],

        'hop_qua' => ['nullable', 'array'],
        'hop_qua.*' => ['string', 'max:100'],

        'hop_mau' => ['nullable', 'array'],
        'hop_mau.*' => ['integer', 'min:1'],
    ]);

    $gioHang = $request->session()->get('gio_hang', []);
    $gioHangHopQua = $request->session()->get('gio_hang_hop_qua', []);
    $gioHangHopMau = $request->session()->get('gio_hang_hop_mau', []);

    $sanPhamChon = array_unique(array_map(
        'strval',
        $validated['san_pham'] ?? []
    ));

    $hopQuaChon = array_unique(
        $validated['hop_qua'] ?? []
    );

    $hopMauChon = array_unique(array_map(
        'strval',
        $validated['hop_mau'] ?? []
    ));

    $sanPhamChon = array_values(array_filter(
        $sanPhamChon,
        fn ($id) => array_key_exists($id, $gioHang)
    ));

    $hopQuaChon = array_values(array_filter(
        $hopQuaChon,
        fn ($maHop) => array_key_exists($maHop, $gioHangHopQua)
    ));

    $hopMauChon = array_values(array_filter(
        $hopMauChon,
        fn ($id) => array_key_exists($id, $gioHangHopMau)
    ));

    if (
        empty($sanPhamChon)
        && empty($hopQuaChon)
        && empty($hopMauChon)
    ) {
        return redirect()->route('cart.index')
            ->withErrors([
                'gio_hang' => 'Vui lòng chọn ít nhất một món muốn thanh toán.',
            ]);
    }

    $request->session()->put('gio_hang_thanh_toan', [
        'san_pham' => $sanPhamChon,
        'hop_qua' => $hopQuaChon,
        'hop_mau' => $hopMauChon,
    ]);

    return redirect()->route('orders.checkout');
}
    public function xoaTatCa(Request $request)
    {
        $request->session()->forget([
            'gio_hang',
            'gio_hang_hop_qua',
            'gio_hang_hop_mau',
            'gio_hang_thanh_toan',
        ]);

        return redirect()->route('cart.index')
            ->with('thong_bao', 'Đã xóa toàn bộ giỏ hàng.');
    }   
}
