@extends('layouts.app')

@section('title', 'Chọn hộp quà - Quà Tặng Thông Minh')

@section('content')
<main>
    <section class="card">
        <h2>🎁 Bước 2: Chọn hộp đựng quà</h2>

        <p>Bạn đã chọn món quà:</p>

        @php
            $qua = session('hop_qua_dang_tao');
        @endphp

        @if ($qua)
            <p>
                <strong>{{ $qua['ten_qua'] }}</strong>
                – Số lượng: {{ $qua['so_luong'] }}
            </p>

            <p>
                Giá món quà:
                <strong>
                    {{ number_format($qua['don_gia_qua'] * $qua['so_luong'], 0, ',', '.') }} đ
                </strong>
            </p>
        @endif

        @if ($dsHop->isEmpty())
            <p>Hiện chưa có hộp quà nào còn hàng.</p>
        @else
            <div class="luoi-san-pham">
                @foreach ($dsHop as $hop)
                    <article class="card">
                        @if ($hop->anh)
                            <figure>
                                <img
                                    src="{{ asset($hop->anh) }}"
                                    alt="{{ $hop->ten }}"
                                    class="anh-responsive"
                                    loading="lazy"
                                >
                            </figure>
                        @endif

                        <h3 class="card__title">{{ $hop->ten }}</h3>

                        <p>
                            Giá hộp:
                            <strong>{{ number_format($hop->gia, 0, ',', '.') }} đ</strong>
                        </p>

                        <p>Còn {{ $hop->ton_kho }} hộp</p>

                        <form method="POST" action="{{ route('gift-box.store-box') }}">
                            @csrf
                            <input type="hidden" name="san_pham_hop_id" value="{{ $hop->id }}">

                            <button type="submit" class="btn btn--chinh">
                                Chọn hộp này
                            </button>
                        </form>
                    </article>
                @endforeach
            </div>
        @endif

        <p>
            <a href="{{ route('gift-box.choose-gift') }}">
                ← Chọn lại món quà
            </a>
        </p>
    </section>
</main>
@endsection
