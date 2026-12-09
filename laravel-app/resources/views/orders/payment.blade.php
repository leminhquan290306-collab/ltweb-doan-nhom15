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

        @if (session('thong_bao'))
    <div style="padding: 12px; margin: 15px 0; background: #dcfce7; color: #166534; border-radius: 8px;">
        {{ session('thong_bao') }}
    </div>
@endif

@if ($errors->has('thanh_toan'))
    <div style="padding: 12px; margin: 15px 0; background: #fee2e2; color: #991b1b; border-radius: 8px;">
        {{ $errors->first('thanh_toan') }}
    </div>
@endif

@if ($donHang->trang_thai_thanh_toan === 'da_thanh_toan')
    <p style="color: green; font-weight: bold;">
        Đơn hàng đã được cửa hàng xác nhận thanh toán.
    </p>
@elseif ($donHang->trang_thai_thanh_toan === 'cho_xac_nhan')
    <p style="color: #b45309; font-weight: bold;">
        Bạn đã báo thanh toán. Cửa hàng đang kiểm tra giao dịch BIDV.
    </p>
@elseif ($donHang->trang_thai !== 'da_huy')
    <p style="color: #b45309;">
        Sau khi chuyển khoản thành công, hãy nhấn nút bên dưới để báo cửa hàng kiểm tra.
    </p>

    <form method="POST" action="{{ route('orders.report-payment', $donHang->id) }}"
          onsubmit="return confirm('Bạn xác nhận đã chuyển khoản cho đơn hàng này?');">
        @csrf
        <button type="submit" class="btn btn--chinh">
            Tôi đã thanh toán
        </button>
    </form>
@else
    <p style="color: red; font-weight: bold;">
        Đơn hàng đã bị hủy.
    </p>
@endif

        <a href="{{ route('orders.index') }}" class="btn btn--chinh">
            Xem đơn hàng của tôi
        </a>
    </section>
</main>
@endsection