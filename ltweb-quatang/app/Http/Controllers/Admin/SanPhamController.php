<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\SanPham;
use App\Models\DanhMuc;
use App\Models\DipTang;
use App\Models\LichSuKho;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SanPhamController extends Controller
{
    public function index(Request $request)
    {
        $query = SanPham::with(['danhMuc', 'dipTangs']);

        // Tìm kiếm theo tên sản phẩm
        if ($request->filled('keyword')) {
            $query->where('ten', 'like', '%' . $request->keyword . '%');
        }

        // Lọc theo danh mục
        if ($request->filled('danh_muc_id')) {
            $query->where('danh_muc_id', $request->danh_muc_id);
        }

        // Lọc theo dịp tặng
        if ($request->filled('dip_tang_id')) {
            $query->whereHas('dipTangs', function ($q) use ($request) {
                $q->where('dip_tang.id', $request->dip_tang_id);
            });
        }

        $sanPhams = $query->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $danhMucs = DanhMuc::withCount('sanPhams')
            ->orderBy('ten')
            ->get();

        $dipTangs = DipTang::orderBy('ten')->get();

        return view(
            'admin.san-pham.index',
            compact('sanPhams', 'danhMucs', 'dipTangs')
        );
    }

    // Giao diện thêm sản phẩm sử dụng popup tại trang index
    public function create()
    {
        return redirect()->route('admin.san-pham.index');
    }

    // Thêm sản phẩm
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ten' => 'required|string|max:200',
            'danh_muc_id' => 'required|exists:danh_muc,id',
            'gia' => 'required|integer|min:1000|max:4294967295',
            'ton_kho' => 'required|integer|min:0|max:1000000',
            'anh' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'mo_ta' => 'nullable|string',
            'dip_tang_ids' => 'nullable|array',
            'dip_tang_ids.*' => 'integer|exists:dip_tang,id',
        ]);

        // Xử lý ảnh
        if ($request->hasFile('anh')) {
            $validated['anh'] = $request->file('anh')
                ->store('products', 'public');
        }

        $validated['ngay_tao'] = now();

        $dipTangIds = $validated['dip_tang_ids'] ?? [];
        unset($validated['dip_tang_ids']);

        DB::transaction(function () use ($validated, $dipTangIds) {
            $sanPham = SanPham::create($validated);

            // Lưu các dịp tặng được chọn
            $sanPham->dipTangs()->sync($dipTangIds);

            // Ghi lịch sử kho nếu sản phẩm có tồn kho ban đầu
            $tonKhoBanDau = (int) $sanPham->ton_kho;

            if ($tonKhoBanDau > 0) {
                LichSuKho::create([
                    'san_pham_id' => $sanPham->id,
                    'ten_san_pham' => $sanPham->ten,
                    'loai' => 'nhap_hang',
                    'so_luong_thay_doi' => $tonKhoBanDau,
                    'ton_kho_truoc' => 0,
                    'ton_kho_sau' => $tonKhoBanDau,
                    'ly_do' => 'Tồn kho ban đầu khi thêm sản phẩm',
                ]);
            }
        });

        return redirect()->route('admin.san-pham.index')
            ->with('success', 'Thêm sản phẩm thành công!');
    }

    // Giao diện sửa sản phẩm sử dụng popup tại trang index
    public function edit(SanPham $sanPham)
    {
        return redirect()->route('admin.san-pham.index');
    }

    // Cập nhật sản phẩm
    public function update(Request $request, SanPham $sanPham)
    {
        $validated = $request->validate([
            'ten' => 'required|string|max:200',
            'danh_muc_id' => 'required|exists:danh_muc,id',
            'gia' => 'required|integer|min:1000|max:4294967295',
            'ton_kho' => 'required|integer|min:0|max:1000000',
            'anh' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'mo_ta' => 'nullable|string',
            'remove_anh' => 'nullable|boolean',
            'dip_tang_ids' => 'nullable|array',
            'dip_tang_ids.*' => 'integer|exists:dip_tang,id',
        ]);

        $anhCu = $sanPham->anh;
        $anhCanXoa = false;

        // Xử lý ảnh mới hoặc xóa ảnh cũ
        if ($request->hasFile('anh')) {
            $validated['anh'] = $request->file('anh')
                ->store('products', 'public');

            $anhCanXoa = true;

        } elseif ($request->boolean('remove_anh')) {
            $validated['anh'] = null;
            $anhCanXoa = true;

        } else {
            unset($validated['anh']);
        }

        unset($validated['remove_anh']);

        $dipTangIds = $validated['dip_tang_ids'] ?? [];
        unset($validated['dip_tang_ids']);

        DB::transaction(function () use (
            $sanPham,
            $validated,
            $dipTangIds
        ) {
            // Khóa bản ghi để tránh cập nhật tồn kho đồng thời
            $sanPhamCanSua = SanPham::whereKey($sanPham->id)
                ->lockForUpdate()
                ->firstOrFail();

            $tonKhoTruoc = (int) $sanPhamCanSua->ton_kho;
            $tonKhoSau = (int) $validated['ton_kho'];
            $chenhLech = $tonKhoSau - $tonKhoTruoc;

            // Cập nhật thông tin sản phẩm
            $sanPhamCanSua->update($validated);

            // Cập nhật các dịp tặng
            $sanPhamCanSua->dipTangs()->sync($dipTangIds);

            // Chỉ ghi lịch sử khi tồn kho thực sự thay đổi
            if ($chenhLech !== 0) {
                LichSuKho::create([
                    'san_pham_id' => $sanPhamCanSua->id,
                    'ten_san_pham' => $sanPhamCanSua->ten,
                    'loai' => 'dieu_chinh',
                    'so_luong_thay_doi' => $chenhLech,
                    'ton_kho_truoc' => $tonKhoTruoc,
                    'ton_kho_sau' => $tonKhoSau,
                    'ly_do' => 'Điều chỉnh tồn kho từ trang quản lý sản phẩm',
                ]);
            }
        });

        // Chỉ xóa ảnh cũ sau khi cập nhật dữ liệu thành công
        if (
            $anhCanXoa &&
            $anhCu &&
            !str_starts_with($anhCu, 'images/')
        ) {
            Storage::disk('public')->delete($anhCu);
        }

        return redirect()->route('admin.san-pham.index')
            ->with('success', 'Cập nhật sản phẩm thành công!');
    }

    // Xóa sản phẩm
    public function destroy(SanPham $sanPham)
    {
        $daTrongDonHang = DB::table('chi_tiet_don')
            ->where('san_pham_id', $sanPham->id)
            ->exists();

        if ($daTrongDonHang) {
            return redirect()->route('admin.san-pham.index')
                ->with('error', 'Không thể xóa sản phẩm đã xuất hiện trong đơn hàng.');
        }

        $sanPham->delete();

        return redirect()->route('admin.san-pham.index')
            ->with('success', 'Xóa sản phẩm thành công!');
    }
}
