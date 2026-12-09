<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LienHe;

class LienHeController extends Controller
{
    // Kiểm tra quyền quản trị
    private function kiemTraQuanTri()
    {
        if (!auth()->check() || auth()->user()->vai_tro !== 'quan_tri') {
            abort(403, 'Bạn không có quyền truy cập.');
        }
    }

    // Danh sách yêu cầu tư vấn
    public function index()
    {
        $this->kiemTraQuanTri();

        $danhSachLienHe = LienHe::orderByDesc('ngay_tao')
            ->paginate(10);

        return view('admin.lien_he.index', compact('danhSachLienHe'));
    }

    // Xem chi tiết yêu cầu
    public function show($id)
    {
        $this->kiemTraQuanTri();

        $lienHe = LienHe::findOrFail($id);

        return view('admin.lien_he.show', compact('lienHe'));
    }

    // Gửi câu trả lời tư vấn
    public function reply(Request $request, $id)
    {
        $this->kiemTraQuanTri();

        $validated = $request->validate([
            'cau_tra_loi' => 'required|string|max:5000',
        ], [
            'cau_tra_loi.required' => 'Vui lòng nhập nội dung trả lời.',
            'cau_tra_loi.max' => 'Câu trả lời không được vượt quá 5000 ký tự.',
        ]);

        $lienHe = LienHe::findOrFail($id);

        $lienHe->update([
            'cau_tra_loi' => $validated['cau_tra_loi'],
            'trang_thai' => 'da_tra_loi',
            'ngay_tra_loi' => now(),
        ]);

        return redirect()
            ->route('admin.lien-he.show', $lienHe->id)
            ->with('thongBao', 'Đã gửi câu trả lời tư vấn thành công!');
    }
}
