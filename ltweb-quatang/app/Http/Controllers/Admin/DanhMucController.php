<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DanhMuc;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class DanhMucController extends Controller
{
    // Hiển thị danh sách danh mục
    public function index()
    {
        return redirect()->route('admin.san-pham.index');
    }

    // Không sử dụng trang thêm riêng vì đã có modal
    public function create()
    {
        return redirect()->route('admin.san-pham.index');
    }

    // Lưu danh mục mới
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ten' => 'required|string|max:100|unique:danh_muc,ten',
        ], [
            'ten.required' => 'Vui lòng nhập tên danh mục.',
            'ten.max' => 'Tên danh mục không được vượt quá 100 ký tự.',
            'ten.unique' => 'Tên danh mục này đã tồn tại.',
        ]);

        $slugGoc = Str::slug($validated['ten']);
        $slug = $slugGoc;
        $dem = 1;

        while (DanhMuc::where('slug', $slug)->exists()) {
            $slug = $slugGoc . '-' . $dem;
            $dem++;
        }

        DanhMuc::create([
            'ten' => $validated['ten'],
            'slug' => $slug,
        ]);

        return redirect()->route('admin.san-pham.index')
            ->with('success', 'Thêm danh mục thành công!');
    }

    // Không sử dụng trang sửa riêng vì đã có modal
    public function edit(DanhMuc $danh_muc)
    {
        return redirect()->route('admin.san-pham.index');
    }

    // Cập nhật danh mục
    public function update(Request $request, DanhMuc $danh_muc)
    {
        $validated = $request->validate([
            'ten' => 'required|string|max:100|unique:danh_muc,ten,' . $danh_muc->id,
        ], [
            'ten.required' => 'Vui lòng nhập tên danh mục.',
            'ten.max' => 'Tên danh mục không được vượt quá 100 ký tự.',
            'ten.unique' => 'Tên danh mục này đã tồn tại.',
        ]);

        $slugGoc = Str::slug($validated['ten']);
        $slug = $slugGoc;
        $dem = 1;

        while (
            DanhMuc::where('slug', $slug)
                ->where('id', '!=', $danh_muc->id)
                ->exists()
        ) {
            $slug = $slugGoc . '-' . $dem;
            $dem++;
        }

        $danh_muc->update([
            'ten' => $validated['ten'],
            'slug' => $slug,
        ]);

        return redirect()->route('admin.san-pham.index')
            ->with('success', 'Cập nhật danh mục thành công!');
    }

    // Xóa danh mục
    public function destroy(DanhMuc $danh_muc)
    {
        $coSanPham = DB::table('san_pham')
            ->where('danh_muc_id', $danh_muc->id)
            ->exists();

        if ($coSanPham) {
            return redirect()->route('admin.san-pham.index')
                ->with('error', 'Không thể xóa danh mục đang có sản phẩm.');
        }

        $danh_muc->delete();

        return redirect()->route('admin.san-pham.index')
            ->with('success', 'Xóa danh mục thành công!');
    }
}
