<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DipTang;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DipTangController extends Controller
{
    // Thêm dịp tặng
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ten' => 'required|string|max:100|unique:dip_tang,ten',
            'mo_ta' => 'nullable|string',
        ], [
            'ten.required' => 'Vui lòng nhập tên dịp tặng.',
            'ten.max' => 'Tên dịp tặng không được vượt quá 100 ký tự.',
            'ten.unique' => 'Dịp tặng này đã tồn tại.',
        ]);

        $slugGoc = Str::slug($validated['ten']);
        $slug = $slugGoc;
        $dem = 1;

        while (DipTang::where('slug', $slug)->exists()) {
            $slug = $slugGoc . '-' . $dem;
            $dem++;
        }

        DipTang::create([
            'ten' => $validated['ten'],
            'slug' => $slug,
            'mo_ta' => $validated['mo_ta'] ?? null,
            'trang_thai' => 1,
        ]);

        return redirect()->route('admin.san-pham.index')
            ->with('success', 'Thêm dịp tặng thành công!');
    }

    // Cập nhật dịp tặng
    public function update(Request $request, DipTang $dip_tang)
    {
        $validated = $request->validate([
            'ten' => 'required|string|max:100|unique:dip_tang,ten,' . $dip_tang->id,
            'mo_ta' => 'nullable|string',
            'trang_thai' => 'required|boolean',
        ], [
            'ten.required' => 'Vui lòng nhập tên dịp tặng.',
            'ten.max' => 'Tên dịp tặng không được vượt quá 100 ký tự.',
            'ten.unique' => 'Dịp tặng này đã tồn tại.',
        ]);

        $slugGoc = Str::slug($validated['ten']);
        $slug = $slugGoc;
        $dem = 1;

        while (
            DipTang::where('slug', $slug)
                ->where('id', '!=', $dip_tang->id)
                ->exists()
        ) {
            $slug = $slugGoc . '-' . $dem;
            $dem++;
        }

        $dip_tang->update([
            'ten' => $validated['ten'],
            'slug' => $slug,
            'mo_ta' => $validated['mo_ta'] ?? null,
            'trang_thai' => $validated['trang_thai'],
        ]);

        return redirect()->route('admin.san-pham.index')
            ->with('success', 'Cập nhật dịp tặng thành công!');
    }

    // Xóa dịp tặng
    public function destroy(DipTang $dip_tang)
    {
        $dip_tang->delete();

        return redirect()->route('admin.san-pham.index')
            ->with('success', 'Xóa dịp tặng thành công!');
    }
}
