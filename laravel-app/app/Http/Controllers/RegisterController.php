<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class RegisterController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'ho_ten' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:nguoi_dung,email'],
            'mat_khau' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'ho_ten.required' => 'Vui lòng nhập họ tên.',
            'email.required' => 'Vui lòng nhập Gmail.',
            'email.email' => 'Email không hợp lệ.',
            'email.unique' => 'Gmail này đã được đăng ký.',
            'mat_khau.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
            'mat_khau.confirmed' => 'Mật khẩu xác nhận không khớp.',
        ]);

        DB::table('nguoi_dung')->insert([
            'ho_ten' => $validated['ho_ten'],
            'email' => $validated['email'],
            'mat_khau' => Hash::make($validated['mat_khau']),
            'vai_tro' => 'khach_hang',
        ]);

        return redirect()->route('login')
            ->with('success', 'Đăng ký thành công! Hãy đăng nhập.');
    }
}
