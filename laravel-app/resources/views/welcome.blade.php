@extends('layouts.app')

@section('title', 'Quà Tặng Thông Minh - Tư vấn và mua sắm quà tặng')

@section('content')
<main class="trang-chu">

    <section class="hero">
        <h2>Tìm món quà phù hợp</h2>
        <p>
            Bạn đang phân vân không biết nên tặng gì cho người thân,
            bạn bè hoặc đồng nghiệp? Website giúp bạn tìm kiếm và
            lựa chọn món quà dựa trên người nhận, dịp tặng và ngân sách.
        </p>
        <p>
            Thay vì mất nhiều thời gian tìm kiếm, bạn có thể sử dụng
            công cụ tư vấn để nhận được những gợi ý phù hợp.
        </p>
    </section>

    <section class="card">
        <h2 class="card__title">Những khó khăn khi chọn quà</h2>
        <ul>
            <li>Không biết món quà nào phù hợp với người nhận.</li>
            <li>Khó lựa chọn quà theo sở thích cá nhân.</li>
            <li>Mất nhiều thời gian tìm kiếm sản phẩm.</li>
            <li>Khó kiểm soát món quà trong phạm vi ngân sách.</li>
        </ul>
    </section>

    <section class="card">
        <h2 class="card__title">Quy trình lựa chọn quà</h2>
        <ol>
            <li>Nhập thông tin về người nhận và dịp tặng.</li>
            <li>Nhận các gợi ý quà phù hợp.</li>
            <li>Xem sản phẩm và lựa chọn món quà.</li>
        </ol>
    </section>

    <section class="card">
        <h2 class="card__title">Các nhóm quà phổ biến</h2>
        <ul>
            <li>Quà sinh nhật</li>
            <li>Quà kỷ niệm</li>
            <li>Quà dành cho gia đình</li>
            <li>Quà dành cho bạn bè</li>
            <li>Quà dành cho đồng nghiệp</li>
        </ul>
    </section>

    <section class="card">
        <h2 class="card__title">Danh sách sản phẩm từ MySQL</h2>

        <div class="product-scroll-container">
            <div class="product-grid">
                @forelse ($danhSachSanPham as $sp)
                    <div class="product-item">
                        <div>
                            <img
                                src="{{ asset($sp->anh ?: 'images/hop-qua.jpg') }}"
                                alt="{{ $sp->ten }}">

                            <h3 title="{{ $sp->ten }}">
                                {{ $sp->ten }}
                            </h3>

                            <p class="trang-chu-thong-tin-san-pham">
                                Danh mục:
                                <strong>{{ $sp->ten_danh_muc }}</strong>
                            </p>

                            <p class="trang-chu-gia-san-pham">
                                Giá: {{ number_format($sp->gia, 0, ',', '.') }} đ
                            </p>
                        </div>

                        <div>
                            <p class="trang-chu-thong-tin-san-pham">
                                Tồn kho:
                                @if ($sp->ton_kho > 0)
                                    {{ $sp->ton_kho }}
                                @else
                                    <span class="trang-chu-het-hang">Hết hàng</span>
                                @endif
                            </p>

                            <a
                                href="{{ url('/chi-tiet?id=' . $sp->id) }}"
                                class="trang-chu-xem-chi-tiet">
                                Xem chi tiết
                            </a>
                        </div>
                    </div>
                @empty
                    <p>Chưa có sản phẩm nào trong cơ sở dữ liệu.</p>
                @endforelse
            </div>
        </div>
    </section>

    @if ($danhSachDaXem->isNotEmpty())
        <section class="card">
            <h2 class="card__title">Sản phẩm bạn đã xem gần đây</h2>

            <div class="product-grid trang-chu-san-pham-da-xem">
                @foreach ($danhSachDaXem as $sp)
                    <div class="product-item trang-chu-san-pham-da-xem-item">
                        <div>
                            <img
                                src="{{ asset($sp->anh ?: 'images/hop-qua.jpg') }}"
                                alt=""
                                class="trang-chu-anh-da-xem">

                            <h3
                                title="{{ $sp->ten }}"
                                class="trang-chu-ten-da-xem">
                                {{ $sp->ten }}
                            </h3>

                            <p class="trang-chu-gia-da-xem">
                                {{ number_format($sp->gia, 0, ',', '.') }} đ
                            </p>
                        </div>

                        <div class="trang-chu-lien-ket-da-xem">
                            <a href="{{ url('/chi-tiet?id=' . $sp->id) }}">
                                Xem lại
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <section class="card">
        <h2 class="card__title">Khám phá website</h2>

        <figure>
            <img
                src="{{ asset('images/hop-qua.jpg') }}"
                alt="Hộp quà được chuẩn bị để tặng"
                width="400"
                height="300"
                class="anh-responsive"
                loading="lazy">

            <figcaption>
                Gợi ý quà tặng được lựa chọn theo nhu cầu của người dùng.
            </figcaption>
        </figure>

        <p>
            <a class="btn btn--chinh" href="{{ url('/lien-he') }}">
                Bắt đầu liên hệ
            </a>
        </p>
    </section>

    <section class="card" id="thoi-tiet">
        <h2 class="card__title">Thời tiết Đà Nẵng</h2>

        <p id="thong-bao-thoi-tiet" aria-live="polite">
            Đang tải dữ liệu thời tiết...
        </p>

        <div id="du-lieu-thoi-tiet">
            <p>Nhiệt độ: <strong id="nhiet-do">--</strong></p>
            <p>Độ ẩm: <strong id="do-am">--</strong></p>
            <p>Trạng thái: <strong id="trang-thai-thoi-tiet">--</strong></p>
        </div>

        <h3>Public REST API sử dụng</h3>
        <p>
            API:
            <code id="url-api-thoi-tiet">https://api.open-meteo.com/v1/forecast</code>
        </p>

        <p>Phản hồi JSON rút gọn:</p>
        <pre id="json-thoi-tiet" aria-live="polite">Đang tải...</pre>
    </section>

    <noscript>
        <p>
            JavaScript đang bị tắt. Nội dung giới thiệu website
            vẫn có thể được xem, nhưng dữ liệu thời tiết trực tuyến
            không được cập nhật.
        </p>
    </noscript>

</main>
@endsection
