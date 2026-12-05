<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KieuHop;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KieuHopController extends Controller
{
    // Hiển thị danh sách kiểu hộp
    public function index(Request $request)
    {
        $query = KieuHop::query();

        // Tìm kiếm theo tên
        if ($request->filled('keyword')) {
            $query->where('ten', 'like', '%' . $request->keyword . '%');
        }

        // Lọc theo trạng thái
        if ($request->filled('trang_thai')) {
            $query->where('trang_thai', $request->trang_thai);
        }

        $kieuHops = $query
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.kieu-hop.index', compact('kieuHops'));
    }

    // Thêm kiểu hộp
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ten' => 'required|string|max:150|unique:kieu_hop,ten',
            'suc_chua_toi_da' => 'required|integer|min:1',
            'gia' => 'required|numeric|min:0',
            'trang_thai' => 'nullable|boolean',
        ], [
            'ten.required' => 'Vui lòng nhập tên kiểu hộp.',
            'ten.unique' => 'Tên kiểu hộp đã tồn tại.',
            'ten.max' => 'Tên kiểu hộp không được vượt quá 150 ký tự.',
            'suc_chua_toi_da.required' => 'Vui lòng nhập sức chứa tối đa.',
            'suc_chua_toi_da.integer' => 'Sức chứa phải là số nguyên.',
            'suc_chua_toi_da.min' => 'Sức chứa phải lớn hơn 0.',
            'gia.required' => 'Vui lòng nhập giá hộp.',
            'gia.numeric' => 'Giá hộp phải là số.',
            'gia.min' => 'Giá hộp không được âm.',
        ]);

        $validated['trang_thai'] = $request->boolean('trang_thai');

        KieuHop::create($validated);

        return redirect()
            ->route('admin.kieu-hop.index')
            ->with('success', 'Thêm kiểu hộp thành công!');
    }

    // Cập nhật kiểu hộp
    public function update(Request $request, $id)
    {
        $kieuHop = KieuHop::findOrFail($id);

        $validated = $request->validate([
            'ten' => [
                'required',
                'string',
                'max:150',
                Rule::unique('kieu_hop', 'ten')->ignore($kieuHop->id),
            ],
            'suc_chua_toi_da' => 'required|integer|min:1',
            'gia' => 'required|numeric|min:0',
            'trang_thai' => 'nullable|boolean',
        ], [
            'ten.required' => 'Vui lòng nhập tên kiểu hộp.',
            'ten.unique' => 'Tên kiểu hộp đã tồn tại.',
            'ten.max' => 'Tên kiểu hộp không được vượt quá 150 ký tự.',
            'suc_chua_toi_da.required' => 'Vui lòng nhập sức chứa tối đa.',
            'suc_chua_toi_da.integer' => 'Sức chứa phải là số nguyên.',
            'suc_chua_toi_da.min' => 'Sức chứa phải lớn hơn 0.',
            'gia.required' => 'Vui lòng nhập giá hộp.',
            'gia.numeric' => 'Giá hộp phải là số.',
            'gia.min' => 'Giá hộp không được âm.',
        ]);

        $validated['trang_thai'] = $request->boolean('trang_thai');

        $kieuHop->update($validated);

        return redirect()
            ->route('admin.kieu-hop.index')
            ->with('success', 'Cập nhật kiểu hộp thành công!');
    }

    // Xóa kiểu hộp
    public function destroy($id)
    {
        $kieuHop = KieuHop::findOrFail($id);

        $kieuHop->delete();

        return redirect()
            ->route('admin.kieu-hop.index')
            ->with('success', 'Xóa kiểu hộp thành công!');
    }
}
