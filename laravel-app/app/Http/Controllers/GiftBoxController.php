<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class GiftBoxController extends Controller
{
    /**
     * Bước 1: Hiển thị danh sách món quà.
     */
    public function chonQua()
    {
        $dsQua = DB::table('san_pham')
            ->where('ten', 'not like', 'Hộp quà%')
            ->where('ton_kho', '>', 0)
            ->orderBy('ten')
            ->get();

        return view('gift-box.choose-gift', compact('dsQua'));
    }

    /**
     * Lưu món quà khách đã chọn.
     */
    public function luuQua(Request $request)
    {
        $validated = $request->validate([
            'san_pham_qua_id' => ['required', 'integer', 'min:1'],
            'so_luong' => ['required', 'integer', 'min:1'],
        ]);

        $qua = DB::table('san_pham')
            ->where('id', $validated['san_pham_qua_id'])
            ->where('ten', 'not like', 'Hộp quà%')
            ->first();

        if (!$qua) {
            return back()->withErrors([
                'san_pham_qua_id' => 'Món quà không tồn tại.',
            ]);
        }

        if ($qua->ton_kho < $validated['so_luong']) {
            return back()->withErrors([
                'so_luong' => 'Số lượng món quà vượt quá tồn kho.',
            ]);
        }

        $request->session()->put('hop_qua_dang_tao', [
            'san_pham_qua_id' => (int) $qua->id,
            'ten_qua' => $qua->ten,
            'so_luong' => (int) $validated['so_luong'],
            'don_gia_qua' => (int) $qua->gia,
        ]);

        return redirect()->route('gift-box.choose-box');
    }

    /**
     * Bước 2: Hiển thị danh sách hộp còn hàng.
     */
    public function chonHop(Request $request)
    {
        if (!$request->session()->has('hop_qua_dang_tao')) {
            return redirect()->route('gift-box.choose-gift')
                ->withErrors(['hop_qua' => 'Vui lòng chọn món quà trước.']);
        }

        $dsHop = DB::table('san_pham')
            ->where('ten', 'like', 'Hộp quà%')
            ->where('ton_kho', '>', 0)
            ->orderBy('gia')
            ->get();

        return view('gift-box.choose-box', compact('dsHop'));
    }

    /**
     * Lưu hộp khách đã chọn.
     */
    public function luuHop(Request $request)
    {
        if (!$request->session()->has('hop_qua_dang_tao')) {
            return redirect()->route('gift-box.choose-gift')
                ->withErrors(['hop_qua' => 'Vui lòng chọn món quà trước.']);
        }

        $validated = $request->validate([
            'san_pham_hop_id' => ['required', 'integer', 'min:1'],
        ]);

        $hop = DB::table('san_pham')
            ->where('id', $validated['san_pham_hop_id'])
            ->where('ten', 'like', 'Hộp quà%')
            ->first();

        if (!$hop || $hop->ton_kho < 1) {
            return back()->withErrors([
                'san_pham_hop_id' => 'Hộp quà không tồn tại hoặc đã hết hàng.',
            ]);
        }

        $duLieu = $request->session()->get('hop_qua_dang_tao');
        $duLieu['san_pham_hop_id'] = (int) $hop->id;
        $duLieu['ten_hop'] = $hop->ten;
        $duLieu['gia_hop'] = (int) $hop->gia;


        $request->session()->put('hop_qua_dang_tao', $duLieu);

        return redirect()->route('gift-box.greeting');
    }


    /**
     * Danh sách mẫu thiệp và giá.
     */
    private function danhSachThiep(): array
    {
        return [
            'khong' => [
                'ten' => 'Không sử dụng thiệp',
                'gia' => 0,
                'mau' => 'none',
            ],
            'sinh_nhat' => [
                'ten' => 'Thiệp sinh nhật',
                'gia' => 0,
                'mau' => 'birthday',
            ],
            'chuc_mung' => [
                'ten' => 'Thiệp chúc mừng',
                'gia' => 10000,
                'mau' => 'congrats',
            ],
            'tinh_yeu' => [
                'ten' => 'Thiệp tình yêu',
                'gia' => 15000,
                'mau' => 'love',
            ],
            'cam_on' => [
                'ten' => 'Thiệp cảm ơn',
                'gia' => 10000,
                'mau' => 'thanks',
            ],
            'cao_cap' => [
                'ten' => 'Thiệp cao cấp',
                'gia' => 20000,
                'mau' => 'premium',
            ],
        ];
    }

    /**
     * Hiển thị danh sách mẫu thiệp.
     */
    public function danhSachThiepTrang()
    {
        $danhSachThiep = $this->danhSachThiep();

        return view('gift-box.cards', compact('danhSachThiep'));
    }

    /**
     * Xem chi tiết một mẫu thiệp.
     */
    public function chiTietThiep(string $ma)
    {
        $danhSachThiep = $this->danhSachThiep();

        abort_unless(isset($danhSachThiep[$ma]) && $ma !== 'khong', 404);

        $thiep = $danhSachThiep[$ma];
        $maThiep = $ma;

        return view('gift-box.card-detail', compact('thiep', 'maThiep'));
    }



    /**
     * Bước 3: Hiển thị lựa chọn thiệp và lời chúc.
     */
    public function greeting(Request $request)
    {
        $duLieu = $request->session()->get('hop_qua_dang_tao');

        if (!$duLieu || empty($duLieu['san_pham_hop_id'])) {
            return redirect()->route('gift-box.choose-gift')
                ->withErrors(['hop_qua' => 'Vui lòng chọn quà và hộp trước.']);
        }

        $danhSachThiep = $this->danhSachThiep();

        return view('gift-box.greeting', compact('duLieu', 'danhSachThiep'));
    }

    /**
     * Lưu lựa chọn thiệp và lời chúc.
     */
    public function luuGreeting(Request $request)
    {
        $duLieu = $request->session()->get('hop_qua_dang_tao');

        if (!$duLieu || empty($duLieu['san_pham_hop_id'])) {
            return redirect()->route('gift-box.choose-gift')
                ->withErrors(['hop_qua' => 'Vui lòng chọn quà và hộp trước.']);
        }

        $danhSachThiep = $this->danhSachThiep();

        $validated = $request->validate([
            'ma_thiep' => ['required', 'string', 'in:' . implode(',', array_keys($danhSachThiep))],
            'cach_viet_loi_chuc' => ['nullable', 'in:tu_viet,cua_hang_viet'],
            'loi_chuc' => ['nullable', 'string', 'max:2000'],
        ]);

        $maThiep = $validated['ma_thiep'];
        $thiep = $danhSachThiep[$maThiep];
        $coThiep = $maThiep !== 'khong';
        $cachViet = $coThiep ? ($validated['cach_viet_loi_chuc'] ?? null) : null;
        $loiChuc = trim($validated['loi_chuc'] ?? '');

        $duLieu['ma_thiep'] = $maThiep;
        $duLieu['co_thiep'] = $coThiep;
        $duLieu['ten_thiep'] = $coThiep ? $thiep['ten'] : null;
        $duLieu['gia_thiep'] = $thiep['gia'];
        $duLieu['cach_viet_loi_chuc'] = $cachViet;
        $duLieu['loi_chuc'] = $cachViet ? ($loiChuc ?: null) : null;

        $request->session()->put('hop_qua_dang_tao', $duLieu);

        return redirect()->route('gift-box.confirm');
    }


    /**
     * Bước 4: Xem lại thông tin hộp quà trước khi thêm vào giỏ.
     */
    public function xacNhan(Request $request)
    {
        $duLieu = $request->session()->get('hop_qua_dang_tao');

        if (
            !$duLieu ||
            empty($duLieu['san_pham_qua_id']) ||
            empty($duLieu['san_pham_hop_id'])
        ) {
            return redirect()->route('gift-box.choose-gift')
                ->withErrors(['hop_qua' => 'Vui lòng hoàn tất các bước thiết kế hộp quà.']);
        }

        $tongTien = (
            (int) $duLieu['don_gia_qua'] * (int) $duLieu['so_luong']
        ) + (int) $duLieu['gia_hop']
          + (int) ($duLieu['gia_thiep'] ?? 0);

        return view('gift-box.confirm', compact('duLieu', 'tongTien'));
    }


    /**
     * Thêm hộp quà đã thiết kế vào giỏ hàng.
     */
    /**
 * Nạp lại thông tin hộp quà để chỉnh sửa.
 */
public function suaHopQua(Request $request, string $maHop)
{
    $gioHopQua = $request->session()->get('gio_hang_hop_qua', []);

    if (!array_key_exists($maHop, $gioHopQua)) {
        return redirect()->route('cart.index')
            ->withErrors(['hop_qua' => 'Hộp quà không tồn tại trong giỏ hàng.']);
    }

    // Lưu mã hộp gốc để cập nhật đúng hộp khi hoàn tất.
    $request->session()->put('ma_hop_dang_sua', $maHop);

    // Nạp thiết kế cũ vào quy trình chỉnh sửa.
    $request->session()->put('hop_qua_dang_tao', $gioHopQua[$maHop]);

    return redirect()->route('gift-box.choose-gift')
        ->with('thong_bao', 'Bạn đang chỉnh sửa hộp quà đã chọn.');
}
    public function themVaoGio(Request $request)
    {
        $duLieu = $request->session()->get('hop_qua_dang_tao');

        if (
            !$duLieu ||
            empty($duLieu['san_pham_qua_id']) ||
            empty($duLieu['san_pham_hop_id'])
        ) {
            return redirect()->route('gift-box.choose-gift')
                ->withErrors(['hop_qua' => 'Vui lòng hoàn tất thiết kế hộp quà trước.']);
        }

        $qua = DB::table('san_pham')
            ->where('id', $duLieu['san_pham_qua_id'])
            ->first();

        $hop = DB::table('san_pham')
            ->where('id', $duLieu['san_pham_hop_id'])
            ->first();

        if (
            !$qua || !$hop ||
            strncmp($qua->ten, 'Hộp quà', 8) === 0 ||
            strncmp($hop->ten, 'Hộp quà', 8) !== 0
        ) {
            return redirect()->route('gift-box.choose-gift')
                ->withErrors(['hop_qua' => 'Thông tin món quà hoặc hộp quà không hợp lệ.']);
        }

        if ($qua->ton_kho < $duLieu['so_luong'] || $hop->ton_kho < 1) {
            return back()->withErrors([
                'hop_qua' => 'Món quà hoặc hộp đựng hiện không đủ tồn kho.',
            ]);
        }

        $duLieu['don_gia_qua'] = (int) $qua->gia;
        $duLieu['gia_hop'] = (int) $hop->gia;

$gioHopQua = $request->session()->get('gio_hang_hop_qua', []);
$maHopDangSua = $request->session()->get('ma_hop_dang_sua');

// Nếu đang chỉnh sửa hộp quà cũ
if ($maHopDangSua !== null) {
    if (!array_key_exists($maHopDangSua, $gioHopQua)) {
        $request->session()->forget([
            'ma_hop_dang_sua',
            'hop_qua_dang_tao',
        ]);

        return redirect()->route('cart.index')
            ->withErrors(['hop_qua' => 'Hộp quà cần sửa không còn trong giỏ hàng.']);
    }

    // Ghi đè đúng hộp cũ, giữ nguyên UUID
    $maHop = $maHopDangSua;
    $gioHopQua[$maHop] = $duLieu;

    $request->session()->put('gio_hang_hop_qua', $gioHopQua);
    $request->session()->forget([
        'ma_hop_dang_sua',
        'hop_qua_dang_tao',
    ]);

    return redirect()->route('cart.index')
        ->with('thong_bao', 'Đã cập nhật hộp quà thành công.');
}

// Nếu là thiết kế hộp quà mới
$maHop = (string) Str::uuid();
$gioHopQua[$maHop] = $duLieu;

$request->session()->put('gio_hang_hop_qua', $gioHopQua);
$request->session()->forget('hop_qua_dang_tao');
if ($request->input('hanh_dong') === 'mua_ngay') {
    $request->session()->put('gio_hang_thanh_toan', [
        'san_pham' => [],
        'hop_qua' => [$maHop],
    ]);

    return redirect()->route('orders.checkout')
        ->with('thong_bao', 'Đã chọn hộp quà. Vui lòng kiểm tra thông tin đặt hàng.');
}

        return redirect()->route('cart.index')
            ->with('thong_bao', 'Đã thêm hộp quà thiết kế vào giỏ hàng.');
    }

}
