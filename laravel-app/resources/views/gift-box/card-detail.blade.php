@extends('layouts.app')

@section('title', $thiep['ten'] . ' - Quà Tặng Thông Minh')

@section('content')
<main>
    <section class="card card-detail">
        <h2>💌 Chi tiết mẫu thiệp</h2>

        <div class="card-detail-design card-{{ $thiep['mau'] }}">
            @if ($maThiep === 'sinh_nhat')
                <span>🎂</span>
                <strong>Happy Birthday</strong>
                <small>Chúc mừng sinh nhật</small>
            @elseif ($maThiep === 'chuc_mung')
                <span>🎉</span>
                <strong>Congratulations</strong>
                <small>Chúc mừng thành công</small>
            @elseif ($maThiep === 'tinh_yeu')
                <span>♥</span>
                <strong>With Love</strong>
                <small>Gửi trọn yêu thương</small>
            @elseif ($maThiep === 'cam_on')
                <span>🌷</span>
                <strong>Thank You</strong>
                <small>Lời cảm ơn chân thành</small>
            @else
                <span>✦</span>
                <strong>Special Edition</strong>
                <small>Thiết kế sang trọng</small>
            @endif
        </div>

        <div class="card-detail-info">
            <h3>{{ $thiep['ten'] }}</h3>

            <p class="card-detail-price">
                {{ $thiep['gia'] === 0 ? 'Miễn phí' : number_format($thiep['gia'], 0, ',', '.') . 'đ' }}
            </p>

            @if ($maThiep === 'sinh_nhat')
                <p>Mẫu thiệp dành cho dịp sinh nhật, gửi lời chúc tuổi mới vui vẻ, hạnh phúc và nhiều may mắn.</p>
            @elseif ($maThiep === 'chuc_mung')
                <p>Mẫu thiệp phù hợp để chúc mừng thành công, khai trương, tốt nghiệp hoặc những cột mốc đáng nhớ.</p>
            @elseif ($maThiep === 'tinh_yeu')
                <p>Mẫu thiệp ngọt ngào dành cho người thương, giúp bạn gửi gắm tình cảm và sự quan tâm.</p>
            @elseif ($maThiep === 'cam_on')
                <p>Mẫu thiệp nhẹ nhàng để gửi lời cảm ơn chân thành đến người thân, bạn bè hoặc đồng nghiệp.</p>
            @else
                <p>Mẫu thiệp cao cấp với phong cách sang trọng, thích hợp cho những dịp đặc biệt và món quà ý nghĩa.</p>
            @endif

            <p style="margin-top: 18px;">
                <a href="{{ route('gift-box.cards') }}">← Quay lại danh sách thiệp</a>
            </p>
        </div>
    </section>
</main>

<style>
.card-detail {
    max-width: 850px;
    margin: 0 auto;
}

.card-detail-design {
    min-height: 300px;
    border-radius: 14px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 14px;
    text-align: center;
    padding: 24px;
    color: #713047;
    margin: 24px 0;
}

.card-detail-design span {
    font-size: 64px;
}

.card-detail-design strong {
    font-size: 28px;
}

.card-detail-design small {
    font-size: 15px;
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
    border: 4px double #d6b56d;
}

.card-detail-info {
    line-height: 1.7;
}

.card-detail-price {
    color: #be185d;
    font-size: 22px;
    font-weight: 700;
}
</style>
@endsection
