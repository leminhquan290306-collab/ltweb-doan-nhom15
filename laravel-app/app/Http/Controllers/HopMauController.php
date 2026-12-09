<?php

namespace App\Http\Controllers;

use App\Models\HopMau;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HopMauController extends Controller
{
    public function index()
    {
        $hopMaus = HopMau::with(['kieuHop', 'sanPhams'])
            ->where('trang_thai', true)
            ->orderByDesc('id')
            ->paginate(8);

        return view('hop-mau.index', compact('hopMaus'));
    }

    public function show(int $id)
    {
        $hopMau = HopMau::with(['kieuHop', 'sanPhams'])
            ->where('trang_thai', true)
            ->findOrFail($id);

        return view('hop-mau.show', compact('hopMau'));
    }    public function themVaoGio(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
            'so_luong' => ['required', 'integer', 'min:1'],
        ]);

        $hopMau = HopMau::with('sanPhams')
            ->where('trang_thai', true)
            ->findOrFail($validated['id']);

        $soLuongDat = (int) $validated['so_luong'];

        // Kiểm tra tồn kho của từng món quà trong hộp mẫu
        foreach ($hopMau->sanPhams as $sanPham) {
            $soLuongCan = (int) $sanPham->pivot->so_luong * $soLuongDat;

            if ((int) $sanPham->ton_kho < $soLuongCan) {
                return back()->withErrors([
                    'gio_hang' => 'Món quà "' . $sanPham->ten . '" không đủ tồn kho.',
                ]);
            }
        }

        $gioHang = $request->session()->get('gio_hang_hop_mau', []);

        $soLuongMoi = (int) ($gioHang[$hopMau->id] ?? 0) + $soLuongDat;

        // Kiểm tra lại tồn kho theo tổng số lượng trong giỏ
        foreach ($hopMau->sanPhams as $sanPham) {
            $soLuongCan = (int) $sanPham->pivot->so_luong * $soLuongMoi;

            if ((int) $sanPham->ton_kho < $soLuongCan) {
                return back()->withErrors([
                    'gio_hang' => 'Số lượng hộp mẫu vượt quá tồn kho của món quà "' . $sanPham->ten . '".',
                ]);
            }
        }

        $gioHang[$hopMau->id] = $soLuongMoi;

        $request->session()->put('gio_hang_hop_mau', $gioHang);

        return redirect()->route('cart.index')
            ->with('thong_bao', 'Đã thêm hộp quà mẫu vào giỏ hàng.');
    }
}
