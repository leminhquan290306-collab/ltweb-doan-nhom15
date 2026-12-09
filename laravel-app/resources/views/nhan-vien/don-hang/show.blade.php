@extends('layouts.app')

@section('title', 'Phiếu gói hàng - GIFTSMART')

@section('content')
<main class="container">
    <section class="card phieu-goi">
        <h2>📦 PHIẾU GÓI HÀNG #{{ $donHang->id }}</h2>

        <h3>Thông tin giao hàng</h3>
        <p><strong>Người nhận:</strong> {{ $donHang->ten_nguoi_nhan }}</p>
        <p><strong>Số điện thoại:</strong> {{ $donHang->so_dien_thoai }}</p>
        <p><strong>Địa chỉ:</strong> {{ $donHang->dia_chi_giao_hang }}</p>
        <p><strong>Ngày giao:</strong>
            {{ $donHang->ngay_giao_hang ? \Carbon\Carbon::parse($donHang->ngay_giao_hang)->format('d/m/Y') : 'Chưa chọn' }}
        </p>
        <p><strong>Ghi chú giao hàng:</strong>
            {{ $donHang->ghi_chu_giao_hang ?: 'Không có' }}
        </p>

        <hr>

        <h3>Danh sách sản phẩm</h3>

        @foreach ($sanPhamThuong as $sp)
            <p>
                {{ $sp->ten }} — Số lượng: {{ $sp->so_luong }}
            </p>
        @endforeach

        @foreach ($hopQuas as $index => $hopQua)
            <section class="card">
                <h4>🎁 Hộp quà {{ $index + 1 }}: {{ $hopQua->ten_hop }}</h4>

                @foreach ($hopQua->chi_tiet as $chiTiet)
                    <p>
                        - {{ $chiTiet->ten_qua }} — Số lượng: {{ $chiTiet->so_luong }}
                    </p>
                @endforeach

                @if ($hopQua->co_thiep)
                    <hr>
                    <p><strong>💌 Thiệp:</strong> {{ $hopQua->ten_thiep }}</p>
                    <p><strong>Cách viết:</strong>
                        {{ $hopQua->cach_viet_loi_chuc === 'tu_viet' ? 'Khách tự viết' : 'Cửa hàng viết' }}
                    </p>
                    <p><strong>Lời chúc:</strong>
                        {{ $hopQua->loi_chuc ?: 'Khách tự viết lời chúc lên thiệp' }}
                    </p>
                @endif
            </section>
        @endforeach
@if ($donHang->trang_thai === 'da_xac_nhan')
    <form action="{{ route('nhan-vien.don-hang.report-packed', $donHang->id) }}"
          method="POST"
          style="margin-bottom: 15px;">
        @csrf

        <button type="submit" class="btn btn--chinh"
                onclick="return confirm('Xác nhận đơn hàng này đã được đóng gói xong?')">
            📦 Đã đóng gói xong
        </button>
    </form>
@endif
        <h3>Tổng tiền: {{ number_format($donHang->tong_tien, 0, ',', '.') }}đ</h3>

        <button type="button" class="btn btn--chinh nut-in" onclick="window.print()">
            🖨️ In phiếu gói hàng
        </button>

        <a href="{{ route('nhan-vien.don-hang.index') }}" class="btn btn--chinh nut-quay-lai">
            Quay lại danh sách
        </a>
    </section>
</main>

<style>
@media print {
    header, nav, footer,
    .nut-in, .nut-quay-lai,
    .bong-bong-yeu-thich,
    .bong-bong-gio-hang {
        display: none !important;
    }

    body {
        background: white !important;
    }

    .phieu-goi {
        border: none !important;
        box-shadow: none !important;
    }

    @page {
        margin: 15mm;
    }
}
</style>
@endsection