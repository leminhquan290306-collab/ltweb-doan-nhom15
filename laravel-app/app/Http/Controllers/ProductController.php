<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\GioHangNguoiDung;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $tuKhoa = mb_substr(trim((string) $request->query('tim-kiem', '')), 0, 100);
        $danhMucId = filter_var($request->query('loc-danh-muc'), FILTER_VALIDATE_INT);
        $giaToiDa = filter_var($request->query('gia-toi-da'), FILTER_VALIDATE_INT);

        $sapXep = $request->query('sap-xep', 'moi');

        $query = DB::table('san_pham')
            ->join('danh_muc', 'san_pham.danh_muc_id', '=', 'danh_muc.id')
            ->select('san_pham.*', 'danh_muc.ten as ten_danh_muc');

        if ($tuKhoa !== '') {
            $query->where('san_pham.ten', 'like', '%' . addcslashes($tuKhoa, '%_\\') . '%');
        }

        if ($danhMucId !== false && $danhMucId > 0) {
            $query->where('san_pham.danh_muc_id', $danhMucId);
        }

        if ($giaToiDa !== false && $giaToiDa > 0) {
            $query->where('san_pham.gia', '<=', $giaToiDa);
        }

        switch ($sapXep) {
            case 'gia-tang':
                $query->orderBy('san_pham.gia')->orderByDesc('san_pham.id');
                break;
            case 'gia-giam':
                $query->orderByDesc('san_pham.gia')->orderByDesc('san_pham.id');
                break;
            case 'ten-tang':
                $query->orderBy('san_pham.ten')->orderByDesc('san_pham.id');
                break;
            case 'ten-giam':
                $query->orderByDesc('san_pham.ten')->orderByDesc('san_pham.id');
                break;
            default:
                $query->orderByDesc('san_pham.id');
                $sapXep = 'moi';
        }

        $sanPhams = $query->paginate(8)->withQueryString();

        $dsDanhMuc = DB::table('danh_muc')
            ->select('id', 'ten')
            ->orderBy('ten')
            ->get();

        $tongSoLuongGioHang = array_sum(
            $request->session()->get('gio_hang', [])
        );

        return view('products.index', compact(
            'sanPhams',
            'dsDanhMuc',
            'tuKhoa',
            'danhMucId',
            'giaToiDa',
            'sapXep',
            'tongSoLuongGioHang'
        ));
    }

    public function show(int $id)
    {
        $sanPham = DB::table('san_pham')
            ->join('danh_muc', 'san_pham.danh_muc_id', '=', 'danh_muc.id')
            ->select('san_pham.*', 'danh_muc.ten as ten_danh_muc')
            ->where('san_pham.id', $id)
            ->first();

        abort_if(!$sanPham, 404);

        return view('products.show', compact('sanPham'));
    }
        public function danhSachYeuThich(Request $request)
    {
        $validated = $request->validate([
            'ids' => ['nullable', 'array'],
            'ids.*' => ['integer', 'min:1'],
        ]);

        $ids = array_values(array_unique(
            array_map('intval', $validated['ids'] ?? [])
        ));

        if (empty($ids)) {
            return response()->json([
                'sanPhams' => [],
            ]);
        }

        $sanPhams = DB::table('san_pham')
            ->join('danh_muc', 'san_pham.danh_muc_id', '=', 'danh_muc.id')
            ->select('san_pham.*', 'danh_muc.ten as ten_danh_muc')
            ->whereIn('san_pham.id', $ids)
            ->get();

        return response()->json([
            'sanPhams' => $sanPhams,
        ]);
    }
    public function layYeuThichCuaToi(Request $request)
{
    $gioHang = GioHangNguoiDung::firstOrCreate(
        ['nguoi_dung_id' => Auth::id()],
        [
            'gio_hang' => [],
            'gio_hang_hop_qua' => [],
            'gio_hang_hop_mau' => [],
            'yeu_thich' => [],
        ]
    );

    return response()->json([
        'ids' => $gioHang->yeu_thich ?? [],
    ]);
}

public function luuYeuThichCuaToi(Request $request)
{
    $validated = $request->validate([
        'ids' => ['present', 'array'],
        'ids.*' => ['integer', 'min:1'],
    ]);

    $ids = array_values(array_unique(
        array_map('intval', $validated['ids'])
    ));

    $gioHang = GioHangNguoiDung::firstOrCreate(
        ['nguoi_dung_id' => Auth::id()],
        [
            'gio_hang' => [],
            'gio_hang_hop_qua' => [],
            'gio_hang_hop_mau' => [],
            'yeu_thich' => [],
        ]
    );

    $gioHang->yeu_thich = $ids;
    $gioHang->save();

    return response()->json([
        'success' => true,
        'ids' => $ids,
    ]);
}
    public function themVaoGio(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
            'so-luong' => ['required', 'integer', 'min:1'],
        ]);

        $sanPham = DB::table('san_pham')
            ->where('id', $validated['id'])
            ->first();

        if (!$sanPham) {
            $thongBao = 'Sản phẩm không tồn tại.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $thongBao,
                ], 404);
            }

            return back()->withErrors(['gio_hang' => $thongBao]);
        }

        $gioHang = $request->session()->get('gio_hang', []);
        $id = (int) $sanPham->id;
        $soLuongMoi = (int) ($gioHang[$id] ?? 0) + (int) $validated['so-luong'];

        if ($soLuongMoi > (int) $sanPham->ton_kho) {
            $thongBao = 'Số lượng sản phẩm trong giỏ vượt quá tồn kho.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $thongBao,
                ], 422);
            }

            return back()->withErrors(['gio_hang' => $thongBao]);
        }

        $gioHang[$id] = $soLuongMoi;
        $request->session()->put('gio_hang', $gioHang);

        $tongSoLuong = array_sum($gioHang);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Đã thêm sản phẩm vào giỏ hàng.',
                'tongSoLuong' => $tongSoLuong,
            ]);
        }

        return back()->with('success', 'Đã thêm sản phẩm vào giỏ hàng.');
    }
}
