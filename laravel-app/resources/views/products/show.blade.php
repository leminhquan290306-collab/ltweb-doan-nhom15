@extends('layouts.app')

@section('title', $sanPham->ten . ' - Quà Tặng Thông Minh')

@section('content')
<main>
    <section class="chi-tiet-san-pham">
        <p><a href="{{ route('products.index') }}">← Quay lại danh sách sản phẩm</a></p>

        <article class="card">
            @if ($sanPham->anh)
                <img
                    src="{{ asset($sanPham->anh) }}"
                    alt="{{ $sanPham->ten }}"
                    class="anh-responsive"
                >
            @endif

            <h2>{{ $sanPham->ten }}</h2>

            <p>Danh mục: <strong>{{ $sanPham->ten_danh_muc }}</strong></p>

            <p>Giá:
                <strong>{{ number_format($sanPham->gia, 0, ',', '.') }} đ</strong>
            </p>

            <p>Số lượng còn: {{ $sanPham->ton_kho }}</p>

            <p>Mô tả: {{ $sanPham->mo_ta ?: 'Chưa có mô tả.' }}</p>

            <button
                type="button"
                class="nut-yeu-thich"
                data-nut-yeu-thich
                data-id="{{ $sanPham->id }}"
                aria-pressed="false"
            >
                ♡ Yêu thích
            </button>

            @if ((int) $sanPham->ton_kho > 0)
                <form method="POST" action="{{ route('cart.add') }}">
                    @csrf
                    <input type="hidden" name="id" value="{{ $sanPham->id }}">

                    <label for="so-luong">Số lượng:</label>
                    <input
                        type="number"
                        id="so-luong"
                        name="so-luong"
                        value="1"
                        min="1"
                        max="{{ $sanPham->ton_kho }}"
                        required
                    >

                    <button type="submit" class="nut-them-gio">
                        🛒 Thêm vào giỏ hàng
                    </button>
                </form>
            @else
                <p>Sản phẩm hiện đã hết hàng.</p>
            @endif
        </article>
    </section>
</main>
@endsection

@section('scripts')
<script type="module" src="{{ asset('js/yeu-thich-giao-dien.js') }}"></script>
@endsection
