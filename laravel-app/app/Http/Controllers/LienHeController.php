<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LienHe;

class LienHeController extends Controller
{
// Hiển thị trang liên hệ và lịch sử tư vấn của khách hàng
public function index()
{
    $yeuCauTuVan = collect();

    if (auth()->check()) {
        $yeuCauTuVan = LienHe::where('email', auth()->user()->email)
            ->orderByDesc('ngay_tao')
            ->get();
    }

    return view('lien-he', compact('yeuCauTuVan'));
}
    // Xử lý gửi yêu cầu tư vấn
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ho-ten' => 'required|string|min:2|max:50',
            'email' => 'required|email|max:150',
            'so-dien-thoai' => ['required', 'regex:/^[0-9]{10}$/'],
            'nguoi-nhan' => 'required|string',
            'dip-tang' => 'required|string',
            'ngan-sach' => 'required|integer|min:5000|max:100000000',
            'ngay-can-qua' => 'required|date',
            'so-thich' => 'required|string',
            'dong-y' => 'accepted',
            'anh' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
        ], [
            'ho-ten.required' => 'Vui lòng nhập họ tên.',
            'ho-ten.min' => 'Họ tên phải có ít nhất 2 ký tự.',
            'ho-ten.max' => 'Họ tên không được vượt quá 50 ký tự.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'so-dien-thoai.required' => 'Vui lòng nhập số điện thoại.',
            'so-dien-thoai.regex' => 'Số điện thoại phải gồm đúng 10 chữ số.',
            'nguoi-nhan.required' => 'Vui lòng chọn người nhận quà.',
            'dip-tang.required' => 'Vui lòng chọn dịp tặng quà.',
            'ngan-sach.required' => 'Vui lòng nhập ngân sách.',
            'ngan-sach.integer' => 'Ngân sách phải là số nguyên.',
            'ngan-sach.min' => 'Ngân sách tối thiểu là 5.000đ.',
            'ngan-sach.max' => 'Ngân sách tối đa là 100.000.000đ.',
            'ngay-can-qua.required' => 'Vui lòng chọn ngày cần quà.',
            'so-thich.required' => 'Vui lòng nhập sở thích hoặc yêu cầu.',
            'dong-y.accepted' => 'Bạn cần đồng ý cung cấp thông tin để được tư vấn.',
            'anh.image' => 'Tệp tải lên phải là hình ảnh.',
            'anh.mimes' => 'Chỉ chấp nhận ảnh JPG, PNG hoặc WEBP.',
            'anh.max' => 'Ảnh không được vượt quá 5MB.',
        ]);

        // Lưu ảnh nếu người dùng có tải lên
        $tenAnh = null;

        if ($request->hasFile('anh')) {
            $tenAnh = $request->file('anh')->store('lien-he', 'public');
        }

        // Ghép thông tin tư vấn vào cột noi_dung
        $noiDung = 'SĐT: ' . $validated['so-dien-thoai']
            . ' | Người nhận: ' . $validated['nguoi-nhan']
            . ' | Dịp: ' . $validated['dip-tang']
            . ' | Ngân sách: ' . number_format($validated['ngan-sach'], 0, ',', '.') . 'đ'
            . ' | Ngày cần: ' . $validated['ngay-can-qua']
            . ' | Yêu cầu: ' . $validated['so-thich'];

        if ($tenAnh) {
            $noiDung .= ' | Ảnh: ' . $tenAnh;
        }

        // Lưu vào database
        LienHe::create([
            'ten' => $validated['ho-ten'],
            'email' => $validated['email'],
            'noi_dung' => $noiDung,
        ]);

        return redirect()
            ->route('lien-he')
            ->with('thongBao', 'Gửi yêu cầu tư vấn thành công!');
    }
}
