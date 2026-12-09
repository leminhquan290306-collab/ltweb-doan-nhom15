@extends('layouts.app')

@section('title', 'Đơn hàng của tôi - Quà Tặng Thông Minh')

@section('content')
<main>
    <section class="card trang-don-hang">
        <h2>Lịch sử đơn hàng của tôi</h2>

        @if ($thanhCongId)
            <div class="trang-don-hang__thanh-cong">
                🎉 Đặt hàng thành công! Mã đơn hàng của bạn là:
                <strong>#{{ $thanhCongId }}</strong>
            </div>
        @endif

        @if ($danhSachDonHang->isEmpty())
            <p>Bạn chưa có đơn hàng nào.</p>
            <a class="btn btn--chinh" href="{{ route('products.index') }}">
                Tiếp tục mua sắm
            </a>
        @else
            @foreach ($danhSachDonHang as $donHang)
                <div class="trang-don-hang__the" id="don-hang-{{ $donHang->id }}">
                    <h3>
                        Đơn hàng #{{ $donHang->id }}
                        - <small>Ngày đặt: {{ $donHang->ngay_tao }}</small>
                    </h3>

                    @php
    $nhanTrangThai = [
        'moi' => 'Mới',
        'da_xac_nhan' => 'Đã xác nhận',
        'dang_dong_goi' => 'Đang đóng gói',
        'dang_giao' => 'Đang giao',
        'hoan_thanh' => 'Hoàn thành',
        'da_huy' => 'Đã hủy',
    ];
@endphp

<p>
    Trạng thái:
    <strong>
        {{ $nhanTrangThai[$donHang->trang_thai] ?? $donHang->trang_thai }}
    </strong>
</p>
<hr>

<p>
    Trạng thái thanh toán:
    @if ($donHang->trang_thai_thanh_toan === 'da_thanh_toan')
        <strong style="color: green;">Đã thanh toán</strong>
    @elseif ($donHang->trang_thai_thanh_toan === 'cho_xac_nhan')
        <strong style="color: #b45309;">
            Đã báo thanh toán - Chờ cửa hàng xác nhận
        </strong>
    @else
        <strong style="color: #6b7280;">Chờ thanh toán</strong>
    @endif
</p>

@if (
    $donHang->trang_thai_thanh_toan !== 'da_thanh_toan'
    && $donHang->trang_thai !== 'da_huy'
)
    <a class="btn btn--chinh"
       href="{{ route('orders.payment', $donHang->id) }}">
        Thanh toán ngay bằng QR BIDV
    </a>
@endif

@if ($errors->has('huy_don'))
    <p style="color: red;">
        {{ $errors->first('huy_don') }}
    </p>
@endif

@if (
    $donHang->trang_thai_thanh_toan !== 'da_thanh_toan'
    && in_array($donHang->trang_thai, ['moi', 'da_xac_nhan'])
)
    <form action="{{ route('orders.cancel', $donHang->id) }}"
          method="POST"
          style="margin-top: 12px;"
          onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này không?');">
        @csrf

        <button type="submit"
                class="btn"
                style="background: #dc2626; color: white;">
            Hủy đơn hàng
        </button>
    </form>
@endif

@if ($donHang->ten_nguoi_nhan)
    <section class="card">
        <h4>Thông tin giao hàng</h4>

        <p>
            Người nhận:
            <strong>{{ $donHang->ten_nguoi_nhan }}</strong>
        </p>

        <p>
            Số điện thoại:
            {{ $donHang->so_dien_thoai }}
        </p>

        <p>
            Địa chỉ giao hàng:
            {{ $donHang->dia_chi_giao_hang }}
        </p>

        @if ($donHang->ghi_chu_giao_hang)
            <p>
                Ghi chú:
                {{ $donHang->ghi_chu_giao_hang }}
            </p>
        @endif
    </section>
@endif

                    <p>
                        Tổng tiền:
                        <strong class="trang-don-hang__gia">
                            {{ number_format($donHang->tong_tien, 0, ',', '.') }} đ
                        </strong>
                    </p>

                    @if (!empty($chiTietTheoDon[$donHang->id]) && count($chiTietTheoDon[$donHang->id]))
                        <h4>Sản phẩm mua thông thường:</h4>

                        <ul>
                            @foreach ($chiTietTheoDon[$donHang->id] as $chiTiet)
                                <li>
                                    {{ $chiTiet->ten }}
                                    - Số lượng: {{ $chiTiet->so_luong }}
                                    - Đơn giá:
                                    {{ number_format($chiTiet->don_gia, 0, ',', '.') }} đ
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    @if (!empty($hopQuaTheoDon[$donHang->id]) && count($hopQuaTheoDon[$donHang->id]))
                        <h4>Hộp quà đã đặt:</h4>

                        @foreach ($hopQuaTheoDon[$donHang->id] as $hopQua)
                            <article class="card">
                                <h4>{{ $hopQua->ten_hop }}</h4>

                                <p>
                                    Giá hộp:
                                    {{ number_format($hopQua->gia_hop, 0, ',', '.') }} đ
                                </p>

                                <h5>Món quà bên trong:</h5>

                                <ul>
                                    @foreach ($chiTietHopQua[$hopQua->id] ?? [] as $chiTiet)
                                        <li>
                                            {{ $chiTiet->ten_qua }}
                                            - Số lượng: {{ $chiTiet->so_luong }}
                                            - Đơn giá:
                                            {{ number_format($chiTiet->don_gia, 0, ',', '.') }} đ
                                        </li>
                                    @endforeach
                                </ul>

                                <h5>Thiệp chúc mừng:</h5>
                                @if ($hopQua->co_thiep)
                                    <p>Có sử dụng thiệp</p>
                                    @if ($hopQua->ten_thiep)
                                        <p>Mẫu thiệp: {{ $hopQua->ten_thiep }}</p>
                                    @endif
                                @else
                                    <p>Không sử dụng thiệp</p>
                                @endif
                                <p>
                                    Phí thiệp:
                                    <strong>{{ number_format($hopQua->gia_thiep ?? 0, 0, ',', '.') }} đ</strong>
                                </p>

                                <h5>Lời chúc:</h5>
                                @if ($hopQua->cach_viet_loi_chuc === 'tu_viet')
                                    <p>Khách hàng tự viết</p>
                                @elseif ($hopQua->cach_viet_loi_chuc === 'cua_hang_viet')
                                    <p>Nhờ cửa hàng viết giúp</p>
                                @else
                                    <p>Không có lời chúc</p>
                                @endif

                                @if ($hopQua->loi_chuc)
                                    <p>{{ $hopQua->loi_chuc }}</p>
                                @endif
                            </article>
                        @endforeach
                    @endif
                                    @if (!empty($hopMauTheoDon[$donHang->id]) && count($hopMauTheoDon[$donHang->id]))
                    <h4>Hộp quà mẫu đã đặt:</h4>

                    @foreach ($hopMauTheoDon[$donHang->id] as $hopMau)
                        <article class="card">
                            <h4>{{ $hopMau->ten_hop }}</h4>

                            @if ($hopMau->anh)
                                <img
                                    src="{{ asset('storage/' . $hopMau->anh) }}"
                                    alt="{{ $hopMau->ten_hop }}"
                                    style="max-width: 150px;"
                                >
                            @endif

                            <p>
                                Giá trọn bộ:
                                <strong>{{ number_format($hopMau->gia_hop, 0, ',', '.') }} đ</strong>
                            </p>

                            <p>Số lượng hộp: {{ $hopMau->so_luong }}</p>

                            <h5>Món quà bên trong mỗi hộp:</h5>

                            <ul>
                                @foreach ($chiTietHopMau[$hopMau->id] ?? [] as $chiTiet)
                                    <li>
                                        {{ $chiTiet->ten_qua }}
                                        - Số lượng: {{ $chiTiet->so_luong }}
                                    </li>
                                @endforeach
                            </ul>

                            <p>
                                Thành tiền:
                                <strong>
                                    {{ number_format($hopMau->gia_hop * $hopMau->so_luong, 0, ',', '.') }} đ
                                </strong>
                            </p>
                        </article>
                    @endforeach
                @endif
                </div>
            @endforeach
        @endif
    </section>
</main>
@endsection
