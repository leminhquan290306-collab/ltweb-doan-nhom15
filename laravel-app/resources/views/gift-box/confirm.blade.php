@extends('layouts.app')

@section('title', 'Xác nhận hộp quà - Quà Tặng Thông Minh')

@section('content')
<main>
    <section class="card">
        <h2>🎁 Bước 4: Xác nhận hộp quà</h2>

        <h3>Món quà</h3>
        <p>{{ $duLieu['ten_qua'] }}</p>
        <p>Số lượng: {{ $duLieu['so_luong'] }}</p>
        <p>Đơn giá: {{ number_format($duLieu['don_gia_qua'], 0, ',', '.') }} đ</p>
        <p>
            Thành tiền:
            {{ number_format($duLieu['don_gia_qua'] * $duLieu['so_luong'], 0, ',', '.') }} đ
        </p>

        <hr>

        <h3>Hộp đựng</h3>
        <p>{{ $duLieu['ten_hop'] }}</p>
        <p>Giá hộp: {{ number_format($duLieu['gia_hop'], 0, ',', '.') }} đ</p>

        <hr>

        <h3>Thiệp và lời chúc</h3>

        @if ($duLieu['co_thiep'] ?? false)
            <p>Mẫu thiệp: <strong>{{ $duLieu['ten_thiep'] }}</strong></p>
            <p>
                Phí thiệp:
                <strong>{{ number_format($duLieu['gia_thiep'] ?? 0, 0, ',', '.') }} đ</strong>
            </p>
        @else
            <p>Không sử dụng thiệp.</p>
            <p>Phí thiệp: 0 đ</p>
        @endif

        @if (($duLieu['cach_viet_loi_chuc'] ?? '') === 'tu_viet')
            <p>Cách viết: <strong>Khách tự viết lời chúc lên thiệp.</strong></p>

        @elseif (($duLieu['cach_viet_loi_chuc'] ?? '') === 'cua_hang_viet')
            <p>Cách viết: <strong>Nhờ cửa hàng viết giúp.</strong></p>
            <p>
                Nội dung lời chúc:
                <strong>{{ $duLieu['loi_chuc'] ?: 'Khách chưa cung cấp nội dung.' }}</strong>
            </p>

        @else
            <p>Không có lời chúc.</p>
        @endif

        <p><small>Lời chúc không tính phí.</small></p>

        <hr>

        <h3>Tổng tiền hộp quà</h3>
        <p>
            <strong>{{ number_format($tongTien, 0, ',', '.') }} đ</strong>
        </p>

        <p>
            <a href="{{ route('gift-box.choose-gift') }}">
                ← Thiết kế lại hộp quà
            </a>
        </p>

<form method="POST" action="{{ route('gift-box.add-to-cart') }}">
    @csrf

    <button type="submit" name="hanh_dong" value="them_vao_gio" class="btn">
        🛒 Thêm vào giỏ hàng
    </button>

    <button type="submit" name="hanh_dong" value="mua_ngay" class="btn btn--chinh">
        ⚡ Mua ngay
    </button>
</form>
    </section>
</main>
@endsection
