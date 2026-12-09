@extends('layouts.app')

@section('title', 'Hộp quà mẫu - Quà Tặng Thông Minh')

@section('content')
<main>
    <section class="danh-sach-san-pham">
        <h2>Hộp quà mẫu</h2>

        <p>Những hộp quà được cửa hàng phối sẵn, bạn có thể xem thành phần và mua nguyên hộp.</p>

        @if ($hopMaus->isEmpty())
            <p>Hiện chưa có hộp quà mẫu nào đang được bán.</p>
        @else
            <div class="luoi-san-pham">
                @foreach ($hopMaus as $hopMau)
                    <article class="card">
                        <figure>
                            @if ($hopMau->anh)
                                <img
                                    src="{{ asset('storage/' . $hopMau->anh) }}"
                                    alt="{{ $hopMau->ten }}"
                                    class="anh-responsive"
                                    loading="lazy"
                                >
                            @endif
                        </figure>

                        <h3 class="card__title">{{ $hopMau->ten }}</h3>

                        @if ($hopMau->kieuHop)
                            <p>Kiểu hộp: <strong>{{ $hopMau->kieuHop->ten }}</strong></p>
                        @endif

                        <p>
                            Giá:
                            <strong>{{ number_format($hopMau->gia, 0, ',', '.') }} đ</strong>
                        </p>

                        <p>Gồm {{ $hopMau->sanPhams->count() }} loại quà.</p>

                        <p>{{ $hopMau->mo_ta }}</p>

                        <div class="danh-sach-thao-tac">
                            <a
                                class="btn btn--chinh"
                                href="{{ route('hop-mau.show', $hopMau->id) }}"
                            >
                                Xem chi tiết
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            {{ $hopMaus->links() }}
        @endif
    </section>
</main>
@endsection