<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LichSuKho;
use App\Models\SanPham;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TonKhoController extends Controller
{
    /**
     * Trang tổng quan và danh sách tồn kho.
     */
    public function index(Request $request)
    {
        $query = SanPham::with('danhMuc');

        // Tìm kiếm theo tên sản phẩm
        if ($request->filled('keyword')) {
            $keyword = trim($request->keyword);

            $query->where('ten', 'like', '%' . $keyword . '%');
        }

        // Lọc theo tình trạng tồn kho
        if ($request->trang_thai === 'het_hang') {
            $query->where('ton_kho', 0);
        } elseif ($request->trang_thai === 'sap_het') {
            // Sắp hết hàng: từ 1 đến 10 sản phẩm
            $query->whereBetween('ton_kho', [1, 10]);
        } elseif ($request->trang_thai === 'con_hang') {
            // Còn hàng: trên 10 sản phẩm
            $query->where('ton_kho', '>', 10);
        }

        // Danh sách sản phẩm có phân trang
        $sanPhams = $query
            ->orderBy('ton_kho', 'asc')
            ->paginate(10)
            ->withQueryString();

        // Toàn bộ sản phẩm để chọn trong modal
        $tatCaSanPhams = SanPham::orderBy('ten')
            ->get(['id', 'ten', 'ton_kho']);

        // Thống kê toàn bộ kho, không phụ thuộc bộ lọc
        $tongSanPham = SanPham::count();

        $tongTonKho = SanPham::sum('ton_kho');

        // Tổng số sản phẩm sắp hết hàng
        $sanPhamSapHet = SanPham::whereBetween('ton_kho', [1, 10])
            ->count();

        // Tổng số sản phẩm hết hàng
        $sanPhamHetHang = SanPham::where('ton_kho', 0)
            ->count();

        return view('admin.ton_kho.index', compact(
            'sanPhams',
            'tatCaSanPhams',
            'tongSanPham',
            'tongTonKho',
            'sanPhamSapHet',
            'sanPhamHetHang'
        ));
    }

    /**
     * Nhập thêm hàng vào kho.
     */
    public function nhapHang(Request $request)
    {
        $validated = $request->validate([
            'san_pham_id' => [
                'required',
                'integer',
                'exists:san_pham,id'
            ],
            'so_luong' => [
                'required',
                'integer',
                'min:1',
                'max:1000000'
            ],
            'ly_do' => [
                'nullable',
                'string',
                'max:255'
            ],
        ], [
            'san_pham_id.required' => 'Vui lòng chọn sản phẩm.',
            'san_pham_id.exists' => 'Sản phẩm không tồn tại.',
            'so_luong.required' => 'Vui lòng nhập số lượng.',
            'so_luong.integer' => 'Số lượng nhập phải là số nguyên.',
            'so_luong.min' => 'Số lượng nhập phải lớn hơn 0.',
            'so_luong.max' => 'Số lượng nhập quá lớn.',
        ]);

        DB::transaction(function () use ($validated) {

            $sanPham = SanPham::whereKey($validated['san_pham_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $tonKhoTruoc = (int) $sanPham->ton_kho;
            $soLuongNhap = (int) $validated['so_luong'];

            $tonKhoSau = $tonKhoTruoc + $soLuongNhap;

            // Kiểm tra giới hạn số lượng
            if ($tonKhoSau > 4294967295) {
                throw ValidationException::withMessages([
                    'so_luong' => 'Tổng tồn kho vượt giới hạn cho phép.',
                ]);
            }

            // Cập nhật tồn kho
            $sanPham->ton_kho = $tonKhoSau;
            $sanPham->save();

            // Ghi lịch sử nhập hàng
            LichSuKho::create([
                'san_pham_id' => $sanPham->id,
                'ten_san_pham' => $sanPham->ten,
                'loai' => 'nhap_hang',
                'so_luong_thay_doi' => $soLuongNhap,
                'ton_kho_truoc' => $tonKhoTruoc,
                'ton_kho_sau' => $tonKhoSau,
                'ly_do' => $validated['ly_do'] ?? 'Nhập thêm hàng',
            ]);
        });

        return redirect()
            ->route('admin.ton-kho.index')
            ->with('success', 'Nhập hàng thành công!');
    }

    /**
     * Điều chỉnh tồn kho về số lượng thực tế.
     */
    public function dieuChinh(Request $request)
    {
        $validated = $request->validate([
            'san_pham_id' => [
                'required',
                'integer',
                'exists:san_pham,id'
            ],
            'ton_kho_moi' => [
                'required',
                'integer',
                'min:0',
                'max:1000000'
            ],
            'ly_do' => [
                'required',
                'string',
                'max:255'
            ],
        ], [
            'san_pham_id.required' => 'Vui lòng chọn sản phẩm.',
            'san_pham_id.exists' => 'Sản phẩm không tồn tại.',
            'ton_kho_moi.required' => 'Vui lòng nhập tồn kho thực tế.',
            'ton_kho_moi.integer' => 'Tồn kho phải là số nguyên.',
            'ton_kho_moi.min' => 'Tồn kho không được âm.',
            'ly_do.required' => 'Vui lòng nhập lý do điều chỉnh.',
        ]);

        DB::transaction(function () use ($validated) {

            $sanPham = SanPham::whereKey($validated['san_pham_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $tonKhoTruoc = (int) $sanPham->ton_kho;
            $tonKhoSau = (int) $validated['ton_kho_moi'];

            // Số lượng chênh lệch
            $chenhLech = $tonKhoSau - $tonKhoTruoc;

            // Không ghi lịch sử nếu số lượng không thay đổi
            if ($chenhLech === 0) {
                throw ValidationException::withMessages([
                    'ton_kho_moi' => 'Số lượng mới trùng với tồn kho hiện tại.',
                ]);
            }

            // Cập nhật tồn kho
            $sanPham->ton_kho = $tonKhoSau;
            $sanPham->save();

            // Ghi lịch sử điều chỉnh
            LichSuKho::create([
                'san_pham_id' => $sanPham->id,
                'ten_san_pham' => $sanPham->ten,
                'loai' => 'dieu_chinh',
                'so_luong_thay_doi' => $chenhLech,
                'ton_kho_truoc' => $tonKhoTruoc,
                'ton_kho_sau' => $tonKhoSau,
                'ly_do' => $validated['ly_do'],
            ]);
        });

        return redirect()
            ->route('admin.ton-kho.index')
            ->with('success', 'Điều chỉnh tồn kho thành công!');
    }

    /**
     * Xem lịch sử nhập hàng và điều chỉnh tồn kho.
     */
    public function lichSu(Request $request)
    {
        $query = LichSuKho::query();

        // Tìm kiếm theo tên sản phẩm
        if ($request->filled('keyword')) {
            $keyword = trim($request->keyword);

            $query->where(
                'ten_san_pham',
                'like',
                '%' . $keyword . '%'
            );
        }

        // Lọc theo loại thao tác
        if (in_array($request->loai, ['nhap_hang', 'dieu_chinh'], true)) {
            $query->where('loai', $request->loai);
        }

        // Danh sách lịch sử
        $lichSu = $query
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.ton_kho.lich-su', compact('lichSu'));
    }
}
