@extends('layouts.app')

@section('title', 'Thanh toán QR - GIFTSMART')

@section('content')
<main class="container" style="max-width: 760px; margin: 30px auto;">
    <section class="card" style="padding: 25px; text-align: center;">
        <h2>Thanh toán đơn hàng #{{ $donHang->id }}</h2>

        <p>Vui lòng quét mã QR BIDV bên dưới để chuyển khoản.</p>

        <div style="margin: 20px auto;">
            <img
                src="{{ asset('images/bidv-qr-giftsmart.png') }}"
                alt="Mã QR thanh toán BIDV GIFTSMART"
                style="width: 100%; max-width: 320px; height: auto;"
            >
        </div>

        <h3>Số tiền cần thanh toán</h3>
        <p style="font-size: 28px; font-weight: bold; color: #c62828;">
            {{ number_format($donHang->tong_tien, 0, ',', '.') }} VNĐ
        </p>

        <h3>Nội dung chuyển khoản</h3>
        <p style="font-size: 20px; font-weight: bold;">
            GIFTSMART DH{{ $donHang->id }}
        </p>

        <p>Vui lòng nhập đúng số tiền và nội dung chuyển khoản để cửa hàng dễ xác nhận.</p>

        <p style="color: #b45309;">
            Đơn hàng sẽ được xác nhận thanh toán sau khi cửa hàng kiểm tra giao dịch.
        </p>

        <a href="{{ route('orders.index') }}" class="btn btn--chinh">
            Xem đơn hàng của tôi
        </a>
    </section>
</main>
@endsection