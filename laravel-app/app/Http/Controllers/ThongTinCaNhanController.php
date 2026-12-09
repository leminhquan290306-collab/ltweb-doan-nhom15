<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ThongTinCaNhanController extends Controller
{
    public function index()
    {
        $nguoiDung = Auth::user();

        return view('auth.thong-tin-ca-nhan', compact('nguoiDung'));
    }

    public function capNhat(Request $request)
    {
        $request->validate([
            'ho_ten' => ['required', 'string', 'max:255'],
            'so_dien_thoai' => ['nullable', 'string', 'max:20'],
            'dia_chi' => ['nullable', 'string', 'max:1000'],
        ], [
            'ho_ten.required' => 'Vui lòng nhập họ tên.',
            'ho_ten.max' => 'Họ tên không được vượt quá 255 ký tự.',
        ]);

        $nguoiDung = Auth::user();

        $nguoiDung->ho_ten = $request->ho_ten;
        $nguoiDung->so_dien_thoai = $request->so_dien_thoai;
        $nguoiDung->dia_chi = $request->dia_chi;
        $nguoiDung->save();

        return redirect()
            ->route('thong-tin-ca-nhan')
            ->with('success', 'Cập nhật thông tin cá nhân thành công!');
    }
}