@extends('layouts.app')

@section('title', 'Đơn hàng cần gói - GIFTSMART')

@section('content')
<main class="container">
    <section class="card">
        <h2>📦 {{ $tenNhom }}</h2>

        <form method="GET" action="{{ route('nhan-vien.don-hang.index') }}">
            <label for="ngay">Chọn ngày giao hàng:</label>
            <input
                type="date"
                id="ngay"
                name="ngay"
                value="{{ $ngay }}"
                required
            >
            <button type="submit" class="btn btn--chinh">Lọc đơn hàng</button>
        </form>
    </section>

    <section class="card">
        <h3>
    {{ $tenNhom }} ngày {{ \Carbon\Carbon::parse($ngay)->format('d/m/Y') }}
</h3>

        @forelse ($donHangs as $don)
            <article class="card">
                <h4>Đơn hàng #{{ $don->id }}</h4>

                <p><strong>Người nhận:</strong> {{ $don->ten_nguoi_nhan }}</p>
                <p><strong>Số điện thoại:</strong> {{ $don->so_dien_thoai }}</p>
                <p><strong>Địa chỉ:</strong> {{ $don->dia_chi_giao_hang }}</p>
                <p><strong>Ghi chú:</strong> {{ $don->ghi_chu_giao_hang ?: 'Không có' }}</p>
                <p><strong>Tổng tiền:</strong> {{ number_format($don->tong_tien, 0, ',', '.') }}đ</p>
                <p><strong>Trạng thái:</strong> {{ $don->trang_thai }}</p>

                <a href="{{ route('nhan-vien.don-hang.show', $don->id) }}"
                   class="btn btn--chinh">
                    Xem và in phiếu gói
                </a>
            </article>
        @empty
            <p>Không có đơn hàng cần gói trong ngày này.</p>
        @endforelse
    </section>
</main>
@endsection