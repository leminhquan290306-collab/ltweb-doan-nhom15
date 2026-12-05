@extends('layouts.app')

@section('title', 'Chọn thiệp và lời chúc - Quà Tặng Thông Minh')

@section('content')
<main>
    <section class="card">
        <h2>💌 Bước 3: Chọn thiệp và lời chúc</h2>

        <div class="card" style="background:#f8fafc; margin-bottom:24px;">
            <h3>Thông tin hộp quà</h3>
            <p>Món quà: <strong>{{ $duLieu['ten_qua'] }}</strong></p>
            <p>Số lượng: {{ $duLieu['so_luong'] }}</p>
            <p>Hộp đựng: <strong>{{ $duLieu['ten_hop'] }}</strong></p>
        </div>

        <form method="POST" action="{{ route('gift-box.store-greeting') }}">
            @csrf

            <h3>Bạn có muốn sử dụng thiệp không?</h3>
            <p>Bạn có thể bỏ qua thiệp nếu không có nhu cầu.</p>

            <div class="gift-card-grid">
                @foreach ($danhSachThiep as $ma => $thiep)
                    <label class="gift-card-option">
                        <input
                            type="radio"
                            name="ma_thiep"
                            value="{{ $ma }}"
                            {{ old('ma_thiep', $duLieu['ma_thiep'] ?? 'khong') === $ma ? 'checked' : '' }}
                            required
                        >

                        <span class="gift-card-design gift-card-{{ $thiep['mau'] }}">
                            @if ($ma === 'khong')
                                <span class="gift-card-symbol">✉</span>
                                <strong>Không cần thiệp</strong>
                                <small>Bỏ qua thiệp và lời chúc · 0đ</small>
                            @elseif ($ma === 'sinh_nhat')
                                <span class="gift-card-symbol">🎂</span>
                                <strong>Happy Birthday</strong>
                                <small>Chúc mừng sinh nhật</small>
                            @elseif ($ma === 'chuc_mung')
                                <span class="gift-card-symbol">🎉</span>
                                <strong>Congratulations</strong>
                                <small>Chúc mừng thành công</small>
                            @elseif ($ma === 'tinh_yeu')
                                <span class="gift-card-symbol">♥</span>
                                <strong>With Love</strong>
                                <small>Gửi trọn yêu thương</small>
                            @elseif ($ma === 'cam_on')
                                <span class="gift-card-symbol">🌷</span>
                                <strong>Thank You</strong>
                                <small>Lời cảm ơn chân thành</small>
                            @else
                                <span class="gift-card-symbol">✦</span>
                                <strong>Special Edition</strong>
                                <small>Thiết kế sang trọng</small>
                            @endif
                        </span>

                        <span class="gift-card-info">
                            <strong>{{ $ma === 'khong' ? 'Không cần thiệp' : $thiep['ten'] }}</strong>
                            <span>
                                @if ($ma === 'khong')
                                    0đ
                                @elseif ($thiep['gia'] === 0)
                                    Miễn phí
                                @else
                                    {{ number_format($thiep['gia'], 0, ',', '.') }}đ
                                @endif
                            </span>
                        </span>
                    </label>
                @endforeach
            </div>

            @error('ma_thiep')
                <p style="color:#dc2626;">{{ $message }}</p>
            @enderror

            <div id="gift-message-area" style="margin-top:28px;">
                <hr>
                <h3>💬 Lời chúc dành cho người nhận</h3>
                <p>Bạn có thể tự viết hoặc nhờ cửa hàng viết giúp. Phần lời chúc không tính phí.</p>

                <label for="cach_viet_loi_chuc">Cách viết lời chúc</label>
                                <select
                    id="cach_viet_loi_chuc"
                    name="cach_viet_loi_chuc"
                    style="width:100%; padding:10px; margin:8px 0 16px;"
                >
                    <option value="tu_viet" {{ old('cach_viet_loi_chuc', 'tu_viet') === 'tu_viet' ? 'selected' : '' }}>
                        Tôi tự viết lời chúc
                    </option>
                    <option value="cua_hang_viet" {{ old('cach_viet_loi_chuc') === 'cua_hang_viet' ? 'selected' : '' }}>
                        Nhờ cửa hàng viết giúp
                    </option>
                </select>

        <div id="loi-chuc-input-area">
            <label for="loi_chuc">Nội dung lời chúc</label>
                <textarea
                    id="loi_chuc"
                    name="loi_chuc"
                    rows="4"
                    maxlength="2000"
                    placeholder="Nhập lời chúc của bạn..."
                    style="width:100%; padding:12px; margin-top:8px;"
                >{{ old('loi_chuc') }}            </textarea>
        </div>
        </div>

        <button type="submit" class="btn btn--chinh" style="margin-top:20px;">
                Lưu thiệp và tiếp tục
            </button>
        </form>

        <p style="margin-top:20px;">
            <a href="{{ route('gift-box.choose-box') }}">← Quay lại chọn hộp</a>
        </p>
    </section>
</main>

<style>
.gift-card-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.gift-card-option {
    display: block;
    cursor: pointer;
    border: 2px solid #e5e7eb;
    border-radius: 14px;
    padding: 10px;
    transition: .2s;
}

.gift-card-option:has(input:checked) {
    border-color: #db2777;
    background: #fff1f7;
    box-shadow: 0 0 0 2px #fbcfe8;
}

.gift-card-option input {
    margin: 0 0 10px 3px;
    accent-color: #db2777;
}

.gift-card-design {
    min-height: 155px;
    border-radius: 10px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 9px;
    text-align: center;
    padding: 15px;
    color: #713047;
}

.gift-card-symbol {
    font-size: 38px;
}

.gift-card-design strong {
    font-size: 18px;
}

.gift-card-design small {
    font-size: 12px;
}

.gift-card-none {
    background: repeating-linear-gradient(135deg, #f1f5f9, #f1f5f9 10px, #e2e8f0 10px, #e2e8f0 20px);
    color: #475569;
}

.gift-card-birthday {
    background: linear-gradient(135deg, #ffe4e6, #fbcfe8);
}

.gift-card-congrats {
    background: linear-gradient(135deg, #fef3c7, #fde68a);
    color: #854d0e;
}

.gift-card-love {
    background: linear-gradient(135deg, #fecdd3, #fda4af);
    color: #9f1239;
}

.gift-card-thanks {
    background: linear-gradient(135deg, #dcfce7, #bbf7d0);
    color: #166534;
}

.gift-card-premium {
    background: linear-gradient(135deg, #292524, #57534e);
    color: #fef3c7;
    border: 3px double #d6b56d;
}

.gift-card-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
    padding: 12px 3px 3px;
    font-size: 14px;
}

.gift-card-info span {
    color: #be185d;
    font-weight: 700;
    white-space: nowrap;
}

@media (max-width: 480px) {
    .gift-card-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const radios = document.querySelectorAll('input[name="ma_thiep"]');
    const messageArea = document.getElementById('gift-message-area');
    const greetingMethod = document.getElementById('cach_viet_loi_chuc');
    const greetingInputArea = document.getElementById('loi-chuc-input-area');

    function updateMessageArea() {
        const selected = document.querySelector('input[name="ma_thiep"]:checked');

        if (selected && selected.value === 'khong') {
            messageArea.style.display = 'none';
        } else {
            messageArea.style.display = 'block';
        }

        updateGreetingInput();
    }

    function updateGreetingInput() {
        greetingInputArea.style.display =
            greetingMethod.value === 'cua_hang_viet' ? 'block' : 'none';
    }

    radios.forEach(function (radio) {
        radio.addEventListener('change', updateMessageArea);
    });

    greetingMethod.addEventListener('change', updateGreetingInput);

    updateMessageArea();
});
</script>
@endsection
