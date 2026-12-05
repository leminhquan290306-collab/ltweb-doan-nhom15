@extends('layouts.app')

@section('title', 'Danh sách thiệp - Quà Tặng Thông Minh')

@section('content')
<main>
    <section class="card">
        <h2>💌 Bộ sưu tập thiệp</h2>
        <p>Khám phá những mẫu thiệp ý nghĩa để gửi lời yêu thương đến người nhận.</p>

        <div class="card-list-grid">
            @foreach ($danhSachThiep as $ma => $thiep)
                @if ($ma !== 'khong')
                    <article class="card-item">
                        <div class="card-design card-{{ $thiep['mau'] }}">
                            @if ($ma === 'sinh_nhat')
                                <span>🎂</span>
                                <strong>Happy Birthday</strong>
                                <small>Chúc mừng sinh nhật</small>
                            @elseif ($ma === 'chuc_mung')
                                <span>🎉</span>
                                <strong>Congratulations</strong>
                                <small>Chúc mừng thành công</small>
                            @elseif ($ma === 'tinh_yeu')
                                <span>♥</span>
                                <strong>With Love</strong>
                                <small>Gửi trọn yêu thương</small>
                            @elseif ($ma === 'cam_on')
                                <span>🌷</span>
                                <strong>Thank You</strong>
                                <small>Lời cảm ơn chân thành</small>
                            @else
                                <span>✦</span>
                                <strong>Special Edition</strong>
                                <small>Thiết kế sang trọng</small>
                            @endif
                        </div>

                        <div class="card-item-info">
                            <h3>{{ $thiep['ten'] }}</h3>
                            <p class="card-price">
                                {{ $thiep['gia'] === 0 ? 'Miễn phí' : number_format($thiep['gia'], 0, ',', '.') . 'đ' }}
                            </p>

                            <a class="btn btn--phu"
                               href="{{ route('gift-box.card-detail', $ma) }}">
                                Xem chi tiết
                            </a>

                        </div>
                    </article>
                @endif
            @endforeach
        </div>
    </section>
</main>

<style>
.card-list-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
    gap: 22px;
    margin-top: 24px;
}

.card-item {
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    padding: 12px;
    background: #fff;
}

.card-design {
    min-height: 190px;
    border-radius: 10px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 10px;
    text-align: center;
    padding: 16px;
    color: #713047;
}

.card-design span {
    font-size: 42px;
}

.card-design strong {
    font-size: 19px;
}

.card-design small {
    font-size: 13px;
}

.card-birthday {
    background: linear-gradient(135deg, #ffe4e6, #fbcfe8);
}

.card-congrats {
    background: linear-gradient(135deg, #fef3c7, #fde68a);
    color: #854d0e;
}

.card-love {
    background: linear-gradient(135deg, #fecdd3, #fda4af);
    color: #9f1239;
}

.card-thanks {
    background: linear-gradient(135deg, #dcfce7, #bbf7d0);
    color: #166534;
}

.card-premium {
    background: linear-gradient(135deg, #292524, #57534e);
    color: #fef3c7;
    border: 3px double #d6b56d;
}

.card-item-info {
    padding: 12px 4px 4px;
}

.card-item-info h3 {
    margin: 4px 0 8px;
}

.card-price {
    color: #be185d;
    font-weight: 700;
}

.card-item-info .btn,
.card-item-info form {
    display: block;
    width: 100%;
    margin-top: 10px;
    text-align: center;
}

.card-item-info form button {
    width: 100%;
}

@media (max-width: 480px) {
    .card-list-grid {
        grid-template-columns: 1fr;
    }
}
</style>
@endsection
