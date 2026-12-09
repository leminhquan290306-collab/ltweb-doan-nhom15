@extends('layouts.app')

@section('title', $hopMau->ten . ' - Quà Tặng Thông Minh')

@section('content')
<main>
    <section class="danh-sach-san-pham">
        <p>
            <a href="{{ route('hop-mau.index') }}">← Quay lại hộp quà mẫu</a>
        </p>

        <article class="card">
            @if ($hopMau->anh)
                <figure>
                    <img
                        src="{{ asset('storage/' . $hopMau->anh) }}"
                        alt="{{ $hopMau->ten }}"
                        class="anh-responsive"
                    >
                </figure>
            @endif

            <h2>{{ $hopMau->ten }}</h2>

            @if ($hopMau->kieuHop)
                <p>Kiểu hộp: <strong>{{ $hopMau->kieuHop->ten }}</strong></p>
            @endif

            <p>
                Giá trọn bộ:
                <strong>{{ number_format($hopMau->gia, 0, ',', '.') }} đ</strong>
            </p>

            <p>{{ $hopMau->mo_ta }}</p>

            <h3>Thành phần bên trong hộp</h3>

            @if ($hopMau->sanPhams->isEmpty())
                <p>Chưa có thông tin thành phần quà.</p>
            @else
                <div class="luoi-san-pham">
                    @foreach ($hopMau->sanPhams as $sanPham)
                        <article class="card">
                            @if ($sanPham->anh)
                                <img
                                    src="{{ asset($sanPham->anh) }}"
                                    alt="{{ $sanPham->ten }}"
                                    class="anh-responsive"
                                    loading="lazy"
                                >
                            @endif

                            <h4>{{ $sanPham->ten }}</h4>
                            <p>Số lượng: {{ $sanPham->pivot->so_luong }}</p>
                        </article>
                    @endforeach
                </div>
            @endif

            <p>
                <strong>Lưu ý:</strong> Đây là hộp quà đã được phối sẵn. Giá hiển thị là giá trọn bộ.
            </p>
            <form method="POST" action="{{ route('hop-mau.cart.add') }}">
    @csrf

    <input type="hidden" name="id" value="{{ $hopMau->id }}">

    <label for="so_luong">Số lượng hộp:</label>
    <input
        type="number"
        id="so_luong"
        name="so_luong"
        min="1"
        value="1"
        required
    >

    <button type="submit" class="btn btn--chinh">
        🛒 Thêm vào giỏ hàng
    </button>
</form>
        </article>
    </section>
</main>
@endsection