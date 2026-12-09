@extends('layouts.app')

@section('title', 'Giỏ hàng - Quà Tặng Thông Minh')

@section('content')
<main>
    <section class="card">
        <h2 class="card__title">Giỏ hàng</h2>

        @if (session('thong_bao'))
            <p role="status">{{ session('thong_bao') }}</p>
        @endif

        @if ($errors->any())
            <p role="alert">{{ $errors->first() }}</p>
        @endif

        @if (empty($danhSach) && empty($danhSachHopQua) && empty($danhSachHopMau))
            <p>Giỏ hàng hiện đang trống.</p>
            <p>
                <a class="btn btn--chinh" href="{{ route('products.index') }}">
                    Tiếp tục mua sắm
                </a>
            </p>
        @else
            <p>
                Tổng số sản phẩm:
                <strong>{{ $tongSoLuong }}</strong>
            </p>

            @if (!empty($danhSach))
                <section>
                    <h3>Sản phẩm mua thông thường</h3>

                    <div class="luoi-san-pham">
                        @foreach ($danhSach as $item)
                            @php
                                $sanPham = $item['sanPham'];
                            @endphp

                            <article class="card">
                                <label>
    <input
        type="checkbox"
        name="san_pham[]"
        value="{{ $sanPham->id }}"
        form="form-chon-thanh-toan">
    Chọn thanh toán sản phẩm này
</label>
                                <figure>
                                    <img
                                        src="{{ asset($sanPham->anh) }}"
                                        alt="{{ $sanPham->ten }}"
                                        class="anh-responsive">
                                </figure>

                                <h3 class="card__title">{{ $sanPham->ten }}</h3>

                                <p>
                                    Đơn giá:
                                    <strong>{{ number_format($sanPham->gia, 0, ',', '.') }} đ</strong>
                                </p>

                                <p>
                                    Thành tiền:
                                    <strong>{{ number_format($item['thanhTien'], 0, ',', '.') }} đ</strong>
                                </p>

                                <form method="POST" action="{{ route('cart.update') }}">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $sanPham->id }}">

                                    <label for="so-luong-{{ $sanPham->id }}">
                                        Số lượng:
                                    </label>

                                    <input
                                        type="number"
                                        id="so-luong-{{ $sanPham->id }}"
                                        name="so-luong"
                                        min="1"
                                        max="{{ $sanPham->ton_kho }}"
                                        value="{{ $item['soLuong'] }}"
                                        required>

                                    <button type="submit">Cập nhật</button>
                                </form>

                                <form method="POST" action="{{ route('cart.remove') }}">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $sanPham->id }}">
                                    <button type="submit">Xóa sản phẩm</button>
                                </form>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif

            @if (!empty($danhSachHopQua))
                <section>
                    <h3>Hộp quà đã thiết kế</h3>

                    <div class="luoi-san-pham">
                        @foreach ($danhSachHopQua as $item)
                            <article class="card">
                                <label>
                                    <input
                                        type="checkbox"
                                        name="hop_qua[]"
                                        value="{{ $item['maHop'] }}"
                                        form="form-chon-thanh-toan">
                                    Chọn thanh toán hộp quà này
                                </label>

                                <h3 class="card__title">
                                    {{ $item['hop']->ten }}
                                </h3>

                                <p>
                                    Hộp:
                                    {{ number_format($item['thanhTienHop'], 0, ',', '.') }} đ
                                </p>

                                <p>
                                    Món quà: {{ $item['qua']->ten }}
                                </p>

                                <p>
                                    Số lượng quà: {{ $item['soLuongQua'] }}
                                </p>

                                <p>
                                    Giá quà:
                                    {{ number_format($item['thanhTienQua'], 0, ',', '.') }} đ
                                </p>

                                @if ($item['coThiep'])
                                    <p>Thiệp: {{ $item['tenThiep'] }}</p>
                                    <p>
                                        Phí thiệp:
                                        {{ number_format($item['giaThiep'], 0, ',', '.') }} đ
                                    </p>
                                @endif

                                @if ($item['loiChuc'])
                                    <p>Lời chúc: {{ $item['loiChuc'] }}</p>
                                @endif

                                <p>
                                    Thành tiền:
                                    <strong>
                                        {{ number_format($item['thanhTien'], 0, ',', '.') }} đ
                                    </strong>
                                </p>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif


                        @if (!empty($danhSachHopMau))
                <section>
                    <h3>Hộp quà mẫu</h3>

                    <div class="luoi-san-pham">
                        @foreach ($danhSachHopMau as $item)
                            <article class="card">
                                <label>
                                    <input
                                        type="checkbox"
                                        name="hop_mau[]"
                                        value="{{ $item['hopMau']->id }}"
                                        form="form-chon-thanh-toan">
                                    Chọn thanh toán hộp quà mẫu này
                                </label>

                                @if ($item['hopMau']->anh)
                                    <figure>
                                        <img
                                            src="{{ asset('storage/' . $item['hopMau']->anh) }}"
                                            alt="{{ $item['hopMau']->ten }}"
                                            class="anh-responsive">
                                    </figure>
                                @endif

                                <h3 class="card__title">
                                    {{ $item['hopMau']->ten }}
                                </h3>

                                <p>
                                    Giá trọn bộ:
                                    <strong>
                                        {{ number_format($item['hopMau']->gia, 0, ',', '.') }} đ
                                    </strong>
                                </p>

                                <p>Số lượng: {{ $item['soLuong'] }}</p>

                                <p>
                                    Thành tiền:
                                    <strong>
                                        {{ number_format($item['thanhTien'], 0, ',', '.') }} đ
                                    </strong>
                                </p>

                                <h4>Thành phần bên trong</h4>

                                @foreach ($item['hopMau']->sanPhams as $sanPham)
                                    <p>
                                        {{ $sanPham->ten }}
                                        — {{ $sanPham->pivot->so_luong }} món/hộp
                                    </p>
                                @endforeach

                                <form method="POST" action="{{ route('cart.remove-gift-template') }}">
                                    @csrf
                                    <input
                                        type="hidden"
                                        name="id"
                                        value="{{ $item['hopMau']->id }}">
                                    <button type="submit">Xóa hộp quà mẫu</button>
                                </form>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif

            <section class="card">
                <h3>Tổng cộng</h3>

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

                <p>
                    Thành tiền:
                    <strong>{{ number_format($tongTien, 0, ',', '.') }} đ</strong>
                </p>

                <form method="POST" action="{{ route('cart.clear') }}">
                    @csrf
                    <button type="submit">Xóa tất cả</button>
                </form>

<form
    id="form-chon-thanh-toan"
    method="POST"
    action="{{ route('cart.select-checkout') }}">

    @csrf

    <button
        type="submit"
        class="btn btn--chinh gio-hang__nut-dat-hang">
        Thanh toán món đã chọn ➔
    </button>
</form>
            </section>
        @endif
    </section>
</main>
@endsection
