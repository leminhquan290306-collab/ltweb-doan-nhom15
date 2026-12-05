@extends('layouts.app')

@section('title', 'Danh sách quà tặng - Quà Tặng Thông Minh')

@section('content')
<main>
    <section class="danh-sach-san-pham">
        <h2>Danh sách sản phẩm</h2>

        <form method="GET" action="{{ route('products.index') }}">
            <div class="bo-loc-san-pham">
                <p>
                    <label for="tim-kiem">Tìm kiếm sản phẩm:</label>
                    <input
                        type="search"
                        id="tim-kiem"
                        name="tim-kiem"
                        value="{{ $tuKhoa }}"
                        placeholder="Nhập tên sản phẩm..."
                    >
                </p>

                <p>
                    <label for="loc-danh-muc">Lọc theo danh mục:</label>
                    <select id="loc-danh-muc" name="loc-danh-muc">
                        <option value="">Tất cả danh mục</option>
                        @foreach ($dsDanhMuc as $dm)
                            <option
                                value="{{ $dm->id }}"
                                @selected((int) $danhMucId === (int) $dm->id)
                            >
                                {{ $dm->ten }}
                            </option>
                        @endforeach
                    </select>
                </p>

                <p>
                    <label for="gia-toi-da">Giá tối đa:</label>
                    <input
                        type="number"
                        id="gia-toi-da"
                        name="gia-toi-da"
                        min="1"
                        value="{{ $giaToiDa ?: '' }}"
                        placeholder="Nhập giá tối đa..."
                    >
                </p>

                <p>
                    <label for="sap-xep">Sắp xếp:</label>
                    <select id="sap-xep" name="sap-xep">
                        <option value="moi" @selected($sapXep === 'moi')>Mới nhất</option>
                        <option value="gia-tang" @selected($sapXep === 'gia-tang')>Giá tăng dần</option>
                        <option value="gia-giam" @selected($sapXep === 'gia-giam')>Giá giảm dần</option>
                        <option value="ten-tang" @selected($sapXep === 'ten-tang')>Tên A-Z</option>
                        <option value="ten-giam" @selected($sapXep === 'ten-giam')>Tên Z-A</option>
                    </select>
                </p>

                <p>
                    <button type="submit">Lọc sản phẩm</button>
                    <a href="{{ route('products.index') }}">Xóa bộ lọc</a>
                </p>
            </div>
        </form>

        <p aria-live="polite">
            Tìm thấy <strong>{{ $sanPhams->total() }}</strong> sản phẩm.
        </p>

        @if ($sanPhams->isEmpty())
            <p>Không tìm thấy sản phẩm phù hợp.</p>
        @else
            <div id="danh-sach-dong" class="luoi-san-pham">
                @foreach ($sanPhams as $sanPham)
                    <article class="card">
                        <figure>
                            @if ($sanPham->anh)
                                <img
                                    src="{{ asset($sanPham->anh) }}"
                                    alt="{{ $sanPham->ten }}"
                                    class="anh-responsive"
                                    loading="lazy"
                                >
                            @endif
                        </figure>

                        <h3 class="card__title">{{ $sanPham->ten }}</h3>

                        <p>
                            Danh mục:
                            <strong>{{ $sanPham->ten_danh_muc }}</strong>
                        </p>

                        <p>
                            Giá:
                            <strong>{{ number_format($sanPham->gia, 0, ',', '.') }} đ</strong>
                        </p>

                        <p>Số lượng: {{ $sanPham->ton_kho }}</p>

                        <p>{{ $sanPham->mo_ta }}</p>

                        <div class="danh-sach-thao-tac">
                            <a
                                class="btn btn--chinh"
                                href="{{ route('products.show', $sanPham->id) }}"
                            >
                                Xem chi tiết
                            </a>
                            @if (!str_starts_with($sanPham->ten, 'Hộp quà') && $sanPham->ton_kho > 0)
    <form method="POST" action="{{ route('gift-box.store-gift') }}">
        @csrf

        <input
            type="hidden"
            name="san_pham_qua_id"
            value="{{ $sanPham->id }}"
        >

        <input type="hidden" name="so_luong" value="1">

        <button type="submit" class="btn btn--chinh">
            🎁 Chọn món quà này
        </button>
    </form>
@endif

                            <button
                                type="button"
                                class="nut-yeu-thich"
                                data-nut-yeu-thich
                                data-id="{{ $sanPham->id }}"
                                aria-pressed="false"
                            >
                                ♡ Yêu thích
                            </button>

                            <form
                                class="form-them-gio"
                                method="POST"
                                action="{{ route('cart.add') }}"
                            >
                                @csrf
                                <input type="hidden" name="id" value="{{ $sanPham->id }}">
                                <input type="hidden" name="so-luong" value="1">

                                <button type="submit" class="nut-them-gio">
                                    🛒 Thêm vào giỏ
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($sanPhams->hasPages())
                <nav class="phan-trang-danh-sach" aria-label="Phân trang danh sách">
                    @foreach ($sanPhams->getUrlRange(1, $sanPhams->lastPage()) as $trang => $url)
                        <a
                            href="{{ $url }}"
                            class="{{ $trang === $sanPhams->currentPage() ? 'dang-chon' : '' }}"
                        >
                            {{ $trang }}
                        </a>
                    @endforeach
                </nav>
            @endif
        @endif

        <noscript>
            <p>
                JavaScript đang tắt. Chức năng tìm kiếm, lọc và
                sắp xếp vẫn hoạt động trên máy chủ.
            </p>
        </noscript>
    </section>
</main>
@endsection

@section('scripts')
<script src="{{ asset('js/danh-sach.js') }}" defer></script>
<script type="module" src="{{ asset('js/yeu-thich-giao-dien.js') }}"></script>
@endsection
