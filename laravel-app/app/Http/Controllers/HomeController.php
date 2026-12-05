<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class HomeController extends Controller
{
    public function index()
    {
        $danhSachSanPham = collect();
        $danhSachDaXem = collect();

        try {
            $danhSachSanPham = DB::table('san_pham')
                ->join('danh_muc', 'san_pham.danh_muc_id', '=', 'danh_muc.id')
                ->select('san_pham.*', 'danh_muc.ten as ten_danh_muc')
                ->orderByDesc('san_pham.ngay_tao')
                ->get();

            $cookieRaw = request()->cookie('san_pham_da_xem', '');

            if (is_string($cookieRaw) && strlen($cookieRaw) <= 2048) {
                $cookieIds = json_decode($cookieRaw, true);

                if (is_array($cookieIds)) {
                    $cookieIds = array_slice($cookieIds, 0, 20);

                    $cookieIds = array_values(array_unique(array_filter(
                        $cookieIds,
                        static function ($item): bool {
                            if (is_int($item)) {
                                return $item > 0;
                            }

                            return is_string($item)
                                && ctype_digit($item)
                                && (int) $item > 0;
                        }
                    )));

                    $cookieIds = array_slice($cookieIds, 0, 4);

                    if (!empty($cookieIds)) {
                        $danhSachDaXem = DB::table('san_pham')
                            ->join('danh_muc', 'san_pham.danh_muc_id', '=', 'danh_muc.id')
                            ->select('san_pham.*', 'danh_muc.ten as ten_danh_muc')
                            ->whereIn('san_pham.id', $cookieIds)
                            ->get();
                    }
                }
            }
        } catch (Throwable $e) {
            Log::error('Lỗi truy vấn trang chủ GIFTSMART: ' . $e->getMessage());

            $danhSachSanPham = collect();
            $danhSachDaXem = collect();
        }

        return view('welcome', compact(
            'danhSachSanPham',
            'danhSachDaXem'
        ));
    }
}
