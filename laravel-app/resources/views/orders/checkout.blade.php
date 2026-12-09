@extends('layouts.app')

@section('title', 'Đặt hàng - Quà Tặng Thông Minh')

@section('content')
<main>
    <section class="card trang-dat-hang">
        <h2>Xác nhận đặt hàng</h2>

        @if ($errors->any())
            <p role="alert" class="trang-dat-hang__loi">
                {{ $errors->first() }}
            </p>
        @endif

        @if (!empty($danhSach))
            <h3>Sản phẩm mua thông thường:</h3>

            <ul class="trang-dat-hang__danh-sach">
                @foreach ($danhSach as $item)
                    <li class="trang-dat-hang__san-pham">
                        <strong>{{ $item['sanPham']->ten }}</strong> -
                        Số lượng: {{ $item['soLuong'] }} -
                        Thành tiền:
                        <strong>{{ number_format($item['thanhTien'], 0, ',', '.') }} đ</strong>
                    </li>
                @endforeach
            </ul>
        @endif

        @if (!empty($danhSachHopQua))
            <h3>Hộp quà đã thiết kế:</h3>

            @foreach ($danhSachHopQua as $index => $item)
                <article class="card">
                    <h4>Hộp quà {{ $index + 1 }}: {{ $item['hop']->ten }}</h4>

                    <p>
                        Giá hộp:
                        <strong>{{ number_format($item['thanhTienHop'], 0, ',', '.') }} đ</strong>
                    </p>

                    <h4>Món quà bên trong</h4>
                    <p>{{ $item['qua']->ten }}</p>
                    <p>Số lượng: {{ $item['soLuongQua'] }}</p>
                    <p>
                        Thành tiền:
                        {{ number_format($item['thanhTienQua'], 0, ',', '.') }} đ
                    </p>

                    <h4>Thiệp chúc mừng</h4>
                    @if ($item['coThiep'])
                        <p>Có sử dụng thiệp{{ $item['tenThiep'] ? ': '.$item['tenThiep'] : '' }}</p>
                    @else
                        <p>Không sử dụng thiệp</p>
                    @endif
                    <p>
                        Phí thiệp:
                        <strong>{{ number_format($item['giaThiep'], 0, ',', '.') }} đ</strong>
                    </p>

                    <h4>Lời chúc</h4>
                    @if ($item['cachVietLoiChuc'] === 'tu_viet')
                        <p>Khách hàng tự viết</p>
                    @elseif ($item['cachVietLoiChuc'] === 'cua_hang_viet')
                        <p>Nhờ cửa hàng viết giúp</p>
                    @else
                        <p>Không có lời chúc</p>
                    @endif

                    @if ($item['loiChuc'])
                        <p>{{ $item['loiChuc'] }}</p>
                    @endif

                    <p>
                        Tổng tiền hộp quà:
                        <strong>{{ number_format($item['thanhTien'], 0, ',', '.') }} đ</strong>
                    </p>
                </article>
            @endforeach
        @endif


        @if (!empty($danhSachHopMau))
            <h3>Hộp quà mẫu đã chọn:</h3>

            @foreach ($danhSachHopMau as $index => $item)
                <article class="card">
                    <h4>Hộp quà mẫu {{ $index + 1 }}: {{ $item['hopMau']->ten }}</h4>

                    @if ($item['hopMau']->anh)
                        <img
                            src="{{ asset('storage/' . $item['hopMau']->anh) }}"
                            alt="{{ $item['hopMau']->ten }}"
                            style="max-width: 150px;"
                        >
                    @endif

                    <p>
                        Giá trọn bộ:
                        <strong>{{ number_format($item['hopMau']->gia, 0, ',', '.') }} đ</strong>
                    </p>

                    <p>Số lượng hộp: {{ $item['soLuong'] }}</p>

                    <h4>Món quà bên trong</h4>
                    <ul>
                        @foreach ($item['hopMau']->sanPhams as $sanPham)
                            <li>
                                {{ $sanPham->ten }}
                                – Số lượng: {{ $sanPham->pivot->so_luong }}
                            </li>
                        @endforeach
                    </ul>

                    <p>
                        Thành tiền:
                        <strong>{{ number_format($item['thanhTien'], 0, ',', '.') }} đ</strong>
                    </p>
                </article>
            @endforeach
        @endif

        <section class="card">
            <h3>Tổng thanh toán</h3>

            @if ($tongTienThuong > 0)
                <p>
                    Sản phẩm thông thường:
                    {{ number_format($tongTienThuong, 0, ',', '.') }} đ
                </p>
            @endif

            @if ($tongTienHopQua > 0)
                <p>
                    Hộp quà đã thiết kế:
                    {{ number_format($tongTienHopQua, 0, ',', '.') }} đ
                </p>
            @endif
                        @if ($tongTienHopMau > 0)
                <p>
                    Hộp quà mẫu:
                    {{ number_format($tongTienHopMau, 0, ',', '.') }} đ
                </p>
            @endif

            <p class="trang-dat-hang__tong-tien">
                Tổng thành tiền:
                <strong class="trang-dat-hang__gia">
                    {{ number_format($tongTien, 0, ',', '.') }} đ
                </strong>
            </p>
        </section>


<form method="POST" action="{{ route('orders.store') }}">
    @csrf

    <section class="card">
        <h3>Thông tin người nhận và giao hàng</h3>

        <div>
            <label for="ten_nguoi_nhan">Họ tên người nhận</label>
            <input
                type="text"
                id="ten_nguoi_nhan"
                name="ten_nguoi_nhan"
                value="{{ old('ten_nguoi_nhan', auth()->user()->ho_ten) }}"
                maxlength="100"
                required
            >
        </div>

        <div>
            <label for="so_dien_thoai">Số điện thoại</label>
            <input
                type="tel"
                id="so_dien_thoai"
                name="so_dien_thoai"
                value="{{ old('so_dien_thoai', $nguoiDung->so_dien_thoai) }}"
                maxlength="20"
                required
            >
        </div>

        <div>
            <label for="dia_chi_giao_hang">Địa chỉ giao hàng</label>
            <textarea
                id="dia_chi_giao_hang"
                name="dia_chi_giao_hang"
                rows="3"
                required
            >{{ old('dia_chi_giao_hang', $nguoiDung->dia_chi) }}</textarea>
        </div>
                <div>
            <label for="ngay_giao_hang">Ngày giao hàng dự kiến</label>
            <input
                type="date"
                id="ngay_giao_hang"
                name="ngay_giao_hang"
                value="{{ old('ngay_giao_hang', date('Y-m-d')) }}"
                min="{{ date('Y-m-d') }}"
                required
            >
        </div>

        <div>
            <label for="ghi_chu_giao_hang">Ghi chú giao hàng (không bắt buộc)</label>
            <textarea
                id="ghi_chu_giao_hang"
                name="ghi_chu_giao_hang"
                rows="3"
            >{{ old('ghi_chu_giao_hang') }}</textarea>
        </div>
    </section>

    <button type="submit" class="btn btn--chinh trang-dat-hang__nut">

                Xác nhận thanh toán & Đặt hàng
            </button>
            <a href="{{ route('cart.index') }}" class="trang-dat-hang__quay-lai">
                Quay lại giỏ hàng
            </a>
        </form>
    </section>
</main>
@endsection
