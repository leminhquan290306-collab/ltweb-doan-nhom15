<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HopMau;
use App\Models\KieuHop;
use App\Models\SanPham;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class HopMauController extends Controller
{
    public function index(Request $request)
    {
        $query = HopMau::with(['kieuHop', 'sanPhams']);

        if ($request->filled('keyword')) {
            $query->where('ten', 'like', '%' . $request->keyword . '%');
        }

        if ($request->filled('trang_thai')) {
            $query->where('trang_thai', $request->trang_thai);
        }

        $hopMaus = $query->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $kieuHops = KieuHop::where('trang_thai', true)
            ->orderBy('ten')
            ->get();

        $sanPhams = SanPham::orderBy('ten')->get();

        return view('admin.hop-mau.index', compact(
            'hopMaus',
            'kieuHops',
            'sanPhams'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ten' => 'required|string|max:200',
            'kieu_hop_id' => [
                'required',
                Rule::exists('kieu_hop', 'id')->where('trang_thai', true),
            ],
            'gia' => 'required|numeric|min:0',
            'anh' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'mo_ta' => 'nullable|string',
            'trang_thai' => 'nullable|boolean',
            'san_pham_id' => 'required|array|min:1',
            'san_pham_id.*' => 'required|distinct|exists:san_pham,id',
            'so_luong' => 'required|array',
            'so_luong.*' => 'required|integer|min:1',
        ], [
            'ten.required' => 'Vui lòng nhập tên hộp quà mẫu.',
            'ten.max' => 'Tên hộp không được vượt quá 200 ký tự.',
            'kieu_hop_id.required' => 'Vui lòng chọn kiểu hộp.',
            'kieu_hop_id.exists' => 'Kiểu hộp không hợp lệ hoặc đã ngừng hoạt động.',
            'gia.required' => 'Vui lòng nhập giá bán.',
            'gia.numeric' => 'Giá bán phải là số.',
            'gia.min' => 'Giá bán không được âm.',
            'anh.image' => 'File tải lên phải là hình ảnh.',
            'anh.mimes' => 'Ảnh phải có định dạng JPG, JPEG, PNG hoặc WEBP.',
            'anh.max' => 'Ảnh không được vượt quá 2MB.',
            'san_pham_id.required' => 'Vui lòng chọn ít nhất một sản phẩm.',
            'san_pham_id.min' => 'Hộp mẫu phải có ít nhất một sản phẩm.',
            'san_pham_id.*.distinct' => 'Không được chọn trùng sản phẩm.',
            'san_pham_id.*.exists' => 'Có sản phẩm không tồn tại.',
            'so_luong.*.required' => 'Vui lòng nhập số lượng sản phẩm.',
            'so_luong.*.integer' => 'Số lượng phải là số nguyên.',
            'so_luong.*.min' => 'Số lượng phải lớn hơn 0.',
        ]);

        if (count($validated['san_pham_id']) !== count($validated['so_luong'])) {
            return back()->withInput()->withErrors([
                'so_luong' => 'Danh sách sản phẩm và số lượng không khớp.',
            ]);
        }

        $anh = null;

        if ($request->hasFile('anh')) {
            $anh = $request->file('anh')->store('hop-mau', 'public');
        }

        try {
            DB::transaction(function () use ($validated, $request, $anh) {
                $hopMau = HopMau::create([
                    'ten' => $validated['ten'],
                    'kieu_hop_id' => $validated['kieu_hop_id'],
                    'gia' => $validated['gia'],
                    'anh' => $anh,
                    'mo_ta' => $validated['mo_ta'] ?? null,
                    'trang_thai' => $request->boolean('trang_thai'),
                ]);

                $sanPhams = [];

                foreach ($validated['san_pham_id'] as $index => $sanPhamId) {
                    $sanPhams[$sanPhamId] = [
                        'so_luong' => $validated['so_luong'][$index],
                    ];
                }

                $hopMau->sanPhams()->sync($sanPhams);
            });
        } catch (\Throwable $e) {
            if ($anh) {
                Storage::disk('public')->delete($anh);
            }

            throw $e;
        }

        return redirect()
            ->route('admin.hop-mau.index')
            ->with('success', 'Thêm hộp quà mẫu thành công!');
    }

    public function update(Request $request, $id)
    {
        $hopMau = HopMau::findOrFail($id);

        $validated = $request->validate([
            'ten' => 'required|string|max:200',
            'kieu_hop_id' => [
                'required',
                Rule::exists('kieu_hop', 'id')->where('trang_thai', true),
            ],
            'gia' => 'required|numeric|min:0',
            'anh' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'xoa_anh' => 'nullable|in:0,1',
            'mo_ta' => 'nullable|string',
            'trang_thai' => 'nullable|boolean',
            'san_pham_id' => 'required|array|min:1',
            'san_pham_id.*' => 'required|distinct|exists:san_pham,id',
            'so_luong' => 'required|array',
            'so_luong.*' => 'required|integer|min:1',
        ], [
            'ten.required' => 'Vui lòng nhập tên hộp quà mẫu.',
            'ten.max' => 'Tên hộp không được vượt quá 200 ký tự.',
            'kieu_hop_id.required' => 'Vui lòng chọn kiểu hộp.',
            'kieu_hop_id.exists' => 'Kiểu hộp không hợp lệ hoặc đã ngừng hoạt động.',
            'gia.required' => 'Vui lòng nhập giá bán.',
            'gia.numeric' => 'Giá bán phải là số.',
            'gia.min' => 'Giá bán không được âm.',
            'anh.image' => 'File tải lên phải là hình ảnh.',
            'anh.mimes' => 'Ảnh phải có định dạng JPG, JPEG, PNG hoặc WEBP.',
            'anh.max' => 'Ảnh không được vượt quá 2MB.',
            'san_pham_id.required' => 'Vui lòng chọn ít nhất một sản phẩm.',
            'san_pham_id.min' => 'Hộp mẫu phải có ít nhất một sản phẩm.',
            'san_pham_id.*.distinct' => 'Không được chọn trùng sản phẩm.',
            'san_pham_id.*.exists' => 'Có sản phẩm không tồn tại.',
            'so_luong.*.required' => 'Vui lòng nhập số lượng sản phẩm.',
            'so_luong.*.integer' => 'Số lượng phải là số nguyên.',
            'so_luong.*.min' => 'Số lượng phải lớn hơn 0.',
        ]);

        if (count($validated['san_pham_id']) !== count($validated['so_luong'])) {
            return back()->withInput()->withErrors([
                'so_luong' => 'Danh sách sản phẩm và số lượng không khớp.',
            ]);
        }

        // Lưu đường dẫn ảnh cũ trước khi cập nhật
        $anhCu = $hopMau->anh;

        $anhMoi = $anhCu;

        // Nếu người dùng chọn ảnh mới thì ưu tiên ảnh mới
        if ($request->hasFile('anh')) {
            $anhMoi = $request->file('anh')->store('hop-mau', 'public');
        }
        // Nếu không chọn ảnh mới nhưng nhấn X thì xóa ảnh cũ
        elseif ($request->boolean('xoa_anh')) {
            $anhMoi = null;
        }

        try {
            DB::transaction(function () use (
                $hopMau,
                $validated,
                $request,
                $anhMoi
            ) {
                $hopMau->update([
                    'ten' => $validated['ten'],
                    'kieu_hop_id' => $validated['kieu_hop_id'],
                    'gia' => $validated['gia'],
                    'anh' => $anhMoi,
                    'mo_ta' => $validated['mo_ta'] ?? null,
                    'trang_thai' => $request->boolean('trang_thai'),
                ]);

                $sanPhams = [];

                foreach ($validated['san_pham_id'] as $index => $sanPhamId) {
                    $sanPhams[$sanPhamId] = [
                        'so_luong' => $validated['so_luong'][$index],
                    ];
                }

                $hopMau->sanPhams()->sync($sanPhams);
            });
        } catch (\Throwable $e) {
            // Nếu cập nhật thất bại, không giữ lại ảnh mới tải lên
            if ($request->hasFile('anh') && $anhMoi) {
                Storage::disk('public')->delete($anhMoi);
            }

            throw $e;
        }

        // Chỉ xóa ảnh cũ sau khi cập nhật database thành công
        if ($anhCu && $anhCu !== $anhMoi) {
            Storage::disk('public')->delete($anhCu);
        }

        return redirect()
            ->route('admin.hop-mau.index')
            ->with('success', 'Cập nhật hộp quà mẫu thành công!');
    }

    public function destroy($id)
    {
        $hopMau = HopMau::findOrFail($id);

        $anh = $hopMau->anh;

        DB::transaction(function () use ($hopMau) {
            $hopMau->delete();
        });

        if ($anh) {
            Storage::disk('public')->delete($anh);
        }

        return redirect()
            ->route('admin.hop-mau.index')
            ->with('success', 'Xóa hộp quà mẫu thành công!');
    }
}
