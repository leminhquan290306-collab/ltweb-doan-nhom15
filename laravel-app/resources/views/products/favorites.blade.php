@extends('layouts.app')

@section('title', 'Sản phẩm yêu thích - Quà Tặng Thông Minh')

@section('content')
<main>
    <section class="danh-sach-san-pham">
        <h2>❤️ Sản phẩm yêu thích</h2>

        <p>Những món quà bạn đã lưu lại.</p>

        <p id="thong-bao-yeu-thich" aria-live="polite">
            Đang tải danh sách yêu thích...
        </p>

        <div
            id="danh-sach-yeu-thich"
            class="luoi-san-pham"
            data-api-url="{{ route('products.favorites') }}"
            data-detail-url="{{ url('/chi-tiet') }}"
            data-cart-url="{{ route('cart.add') }}"
            data-image-base="{{ asset('') }}"
        ></div>

        <p>
            <a href="{{ route('products.index') }}">
                ← Tiếp tục khám phá quà tặng
            </a>
        </p>
    </section>
</main>
@endsection

@section('scripts')
<script type="module" src="{{ asset('js/trang-yeu-thich.js') }}"></script>
@endsection
