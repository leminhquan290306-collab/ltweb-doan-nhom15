
@extends('layouts.app')

@section('title', 'Liên hệ và tư vấn - Quà Tặng Thông Minh')

@section('body-class', 'trang')

@section('content')
<main class="container trang-lien-he">
    <section class="form-lien-he trang-lien-he__card">
        <h2>Đăng ký tư vấn quà tặng</h2>

        <p id="thong-bao-lien-he"
           class="trang-lien-he__thong-bao
           @if ($errors->any()) trang-lien-he__thong-bao--loi
           @elseif (session('thongBao')) trang-lien-he__thong-bao--thanh-cong
           @endif"
           role="status"
           aria-live="polite">
            @if ($errors->any())
                Vui lòng kiểm tra lại thông tin trong biểu mẫu.
            @elseif (session('thongBao'))
                {{ session('thongBao') }}
            @endif
        </p>

        @if ($errors->any())
            <div class="thong-bao-loi trang-lien-he__loi" role="alert">
                <ul class="trang-lien-he__danh-sach-loi">
                    @foreach ($errors->all() as $loi)
                        <li>{{ $loi }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="form-lien-he"
              action="{{ route('lien-he.store') }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf

            <fieldset class="trang-lien-he__fieldset">
                <legend class="trang-lien-he__legend">
                    Thông tin người gửi
                </legend>

                <p class="trang-lien-he__truong">
                    <label for="ho-ten">Họ và tên:</label><br>
                    <input type="text"
                           id="ho-ten"
                           name="ho-ten"
                           value="{{ old('ho-ten') }}"
                           minlength="2"
                           maxlength="50"
                           pattern="[A-Za-zÀ-ỹ\s]{2,50}"
                           required>
                    <span id="loi-ho-ten">@error('ho-ten'){{ $message }}@enderror</span>
                </p>

                <p class="trang-lien-he__truong">
                    <label for="email">Email:</label><br>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           required>
                    <span id="loi-email">@error('email'){{ $message }}@enderror</span>
                </p>

                <p class="trang-lien-he__truong">
                    <label for="so-dien-thoai">
                        Số điện thoại (10 chữ số):
                    </label><br>
                    <input type="tel"
                           id="so-dien-thoai"
                           name="so-dien-thoai"
                           value="{{ old('so-dien-thoai') }}"
                           pattern="[0-9]{10}"
                           maxlength="10"
                           required>
                    <span id="loi-so-dien-thoai">@error('so-dien-thoai'){{ $message }}@enderror</span>
                </p>

                <p class="trang-lien-he__truong">
                    <label for="nguoi-nhan">Người nhận quà:</label><br>
                    <select id="nguoi-nhan" name="nguoi-nhan" required>
                        <option value="">-- Chọn người nhận --</option>
                        @foreach (['Bạn bè', 'Người yêu', 'Gia đình', 'Đồng nghiệp'] as $nguoiNhan)
                            <option value="{{ $nguoiNhan }}"
                                @selected(old('nguoi-nhan') === $nguoiNhan)>
                                {{ $nguoiNhan }}
                            </option>
                        @endforeach
                    </select>
                    <span id="loi-nguoi-nhan">@error('nguoi-nhan'){{ $message }}@enderror</span>
                </p>

                <p class="trang-lien-he__truong">
                    <label for="dip-tang">Dịp tặng:</label><br>
                    <select id="dip-tang" name="dip-tang" required>
                        <option value="">-- Chọn dịp tặng --</option>
                        @foreach (['Sinh nhật', 'Kỷ niệm', 'Ngày lễ', 'Khác'] as $dipTang)
                            <option value="{{ $dipTang }}"
                                @selected(old('dip-tang') === $dipTang)>
                                {{ $dipTang }}
                            </option>
                        @endforeach
                    </select>
                    <span id="loi-dip-tang">@error('dip-tang'){{ $message }}@enderror</span>
                </p>

                <p class="trang-lien-he__truong">
                    <label for="ngan-sach">Ngân sách dự kiến (VNĐ):</label><br>
                    <input type="number"
                           id="ngan-sach"
                           name="ngan-sach"
                           min="5000"
                           max="100000000"
                           step="1000"
                           value="{{ old('ngan-sach') }}"
                           required>
                    <span id="loi-ngan-sach">@error('ngan-sach'){{ $message }}@enderror</span>
                </p>

                <p class="trang-lien-he__truong">
                    <label for="ngay-can-qua">Ngày cần quà:</label><br>
                    <input type="date"
                           id="ngay-can-qua"
                           name="ngay-can-qua"
                           value="{{ old('ngay-can-qua') }}"
                           required>
                    <span id="loi-ngay-can-qua">@error('ngay-can-qua'){{ $message }}@enderror</span>
                </p>

                <p class="trang-lien-he__truong">
                    <label for="so-thich">
                        Sở thích hoặc yêu cầu cụ thể:
                    </label><br>
                    <textarea id="so-thich"
                              name="so-thich"
                              rows="4"
                              required>{{ old('so-thich') }}</textarea>
                    <span id="loi-so-thich">@error('so-thich'){{ $message }}@enderror</span>
                </p>

                <p class="trang-lien-he__truong">
                    <label for="anh">Ảnh tham khảo (không bắt buộc):</label><br>
                    <input type="file"
                           id="anh"
                           name="anh"
                           accept="image/jpeg,image/png,image/webp"
                           class="trang-lien-he__tep">
                    <span id="loi-anh">@error('anh'){{ $message }}@enderror</span>
                </p>

                <p class="trang-lien-he__dong-y">
                    <label class="trang-lien-he__nhan-dong-y">
                        <input type="checkbox"
                               id="dong-y"
                               name="dong-y"
                               value="1"
                               @checked(old('dong-y'))
                               required>
                        <span>
                            Tôi đồng ý cung cấp thông tin để được tư vấn.
                        </span>
                    </label>
                    <span id="loi-dong-y">@error('dong-y'){{ $message }}@enderror</span>
                </p>
            </fieldset>

            <div class="trang-lien-he__nut-nhom">
                <button type="submit"
                        id="nut-gui-lien-he"
                        class="trang-lien-he__nut-gui">
                    Gửi yêu cầu tư vấn
                </button>

                <button type="reset"
                        class="trang-lien-he__nut-nhap-lai">
                    Nhập lại
                </button>
            </div>
        </form>
    </section>

@auth
    @if ($yeuCauTuVan->isNotEmpty())
        <section class="lich-su-tu-van">
            <h2>Lịch sử yêu cầu tư vấn của bạn</h2>

            @foreach ($yeuCauTuVan as $yeuCau)
                <article class="lich-su-tu-van__item">
                    <h3>Yêu cầu tư vấn #{{ $yeuCau->id }}</h3>

                    <p>
                        <strong>Ngày gửi:</strong>
                        {{ $yeuCau->ngay_tao }}
                    </p>

                    <p>
                        <strong>Nội dung yêu cầu:</strong>
                    </p>
                    <p>{{ $yeuCau->noi_dung }}</p>

                    @if ($yeuCau->trang_thai === 'da_tra_loi')
                        <div class="phan-hoi-tu-van">
                            <h4>Phản hồi từ quản trị viên</h4>
                            <p>{{ $yeuCau->cau_tra_loi }}</p>
                            <small>
                                Ngày trả lời: {{ $yeuCau->ngay_tra_loi }}
                            </small>
                        </div>
                    @else
                        <p>Yêu cầu của bạn đang chờ quản trị viên phản hồi.</p>
                    @endif
                </article>
            @endforeach
        </section>
    @endif
@endauth

</main>
@endsection

@section('scripts')
<script src="{{ asset('js/trang-lien-he.js') }}" defer></script>
@endsection
