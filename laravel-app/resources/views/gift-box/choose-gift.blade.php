@extends('layouts.app')

@section('title', 'Chọn món quà - Quà Tặng Thông Minh')

@section('content')
<main>
    <section class="card">
        <h2>🎁 Thiết kế hộp quà của bạn</h2>

        <p>Bước 1: Chọn món quà bạn muốn tặng.</p>
        <p>Sau khi chọn quà, bạn sẽ được chọn hộp đựng phù hợp.</p>

        @if ($dsQua->isEmpty())
            <p>Hiện chưa có món quà nào còn hàng.</p>
        @else
            <div class="luoi-san-pham">
                @foreach ($dsQua as $qua)
                    <article class="card">
                        @if ($qua->anh)
                            <figure>
                                <img
                                    src="{{ asset($qua->anh) }}"
                                    alt="{{ $qua->ten }}"
                                    class="anh-responsive"
                                    loading="lazy"
                                >
                            </figure>
                        @endif

                        <h3 class="card__title">{{ $qua->ten }}</h3>

                        <p>
                            Giá:
                            <strong>{{ number_format($qua->gia, 0, ',', '.') }} đ</strong>
                        </p>

                        <p>Còn {{ $qua->ton_kho }} sản phẩm</p>

                        <form method="POST" action="{{ route('gift-box.store-gift') }}">
                            @csrf
                            <input type="hidden" name="san_pham_qua_id" value="{{ $qua->id }}">

                            <label for="so-luong-qua-{{ $qua->id }}">
                                Số lượng:
                            </label>

                            <input
                                type="number"
                                id="so-luong-qua-{{ $qua->id }}"
                                name="so_luong"
                                min="1"
                                max="{{ $qua->ton_kho }}"
                                value="1"
                                required
                            >

                            <button type="submit" class="btn btn--chinh">
                                Chọn món quà này
                            </button>
                        </form>
                    </article>
                @endforeach
            </div>
        @endif

        <p>
            <a href="{{ route('products.index') }}">Quay lại danh sách sản phẩm</a>
        </p>
    </section>
</main>
@endsection
