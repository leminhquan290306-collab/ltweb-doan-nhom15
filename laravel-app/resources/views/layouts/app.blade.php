<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Quà Tặng Thông Minh')</title>

    <meta name="description"
          content="Website tư vấn và mua sắm quà tặng thông minh, giúp người dùng tìm món quà phù hợp với người nhận, dịp tặng và ngân sách.">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/jpeg" href="{{ asset('images/hop-qua.jpg') }}">

    <link rel="stylesheet" href="{{ asset('css/01-bien.css') }}">
    <link rel="stylesheet" href="{{ asset('css/02-chuan-hoa.css') }}">
    <link rel="stylesheet" href="{{ asset('css/03-bo-cuc.css') }}">
    <link rel="stylesheet" href="{{ asset('css/04-thanh-phan.css') }}">
    <link rel="stylesheet" href="{{ asset('css/05-tien-ich.css') }}">

    @yield('styles')
</head>

<body
    class="@yield('body-class', 'trang')"
    data-authenticated="{{ auth()->check() ? '1' : '0' }}"
>

<header class="dau-trang">
    <div class="dau-trang-noi-dung">
        <h1>Quà Tặng Thông Minh</h1>

        <p>Gợi ý món quà phù hợp cho những người bạn yêu thương</p>

@if (!auth()->check() || auth()->user()->vai_tro === 'khach_hang')
    <p>
        Yêu thích:
        <strong data-so-luong-yeu-thich>0</strong>
    </p>
@endif
    </div>

    <div class="dau-trang-tai-khoan">
        @auth
            <span class="ten-tai-khoan">
                Xin chào, {{ auth()->user()->ho_ten ?? auth()->user()->email }}!
            </span>

            <a href="{{ url('/thong-tin-ca-nhan') }}">Thông tin cá nhân</a>
    @php
        $soThongBaoChuaDoc = auth()->user()->unreadNotifications()->count();
    @endphp

    <a href="{{ route('notifications.index') }}">
        🔔 Thông báo
        @if ($soThongBaoChuaDoc > 0)
            <span style="color: red; font-weight: bold;">
                ({{ $soThongBaoChuaDoc }})
            </span>
        @endif
        </a>
        
@if (auth()->user()->vai_tro === 'khach_hang')
    <a href="{{ url('/don-hang') }}">📦 Đơn hàng của tôi</a>
@endif

@if (auth()->user()->vai_tro === 'nhan_vien')
    <a href="{{ route('nhan-vien.don-hang.index') }}">📦 Đơn hàng cần gói</a>
@endif

            @if (auth()->user()->vai_tro === 'quan_tri')
                <a href="{{ url('/admin') }}">Quản trị</a>
            @endif

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Đăng xuất</button>
            </form>
        @else
            <a href="{{ route('login') }}">Đăng nhập</a>
            <a href="{{ route('register') }}">Đăng ký</a>
        @endauth
    </div>
</header>


@if (auth()->check() && auth()->user()->vai_tro === 'quan_tri')
    <nav class="menu-quan-tri" aria-label="Menu quản trị">
        <button class="nut-menu" type="button"
                aria-expanded="false"
                aria-controls="menu-quan-tri">
            Menu quản trị
        </button>

        <ul class="menu-list" id="menu-quan-tri">
            <li><a href="{{ url('/admin') }}">Tổng quan</a></li>
            <li><a href="{{ route('admin.orders.index') }}">Đơn hàng</a></li>
            <li>
    <a href="{{ route('admin.lien-he.index') }}">
        Trả lời liên hệ
    </a>
</li>
            <li><a href="{{ route('admin.ton-kho.index') }}">Kho hàng</a></li>
            <li><a href="{{ route('admin.ton-kho.lich-su') }}">Lịch sử kho</a></li>
            <li><a href="{{ route('admin.hop-mau.index') }}">Hộp quà mẫu</a></li>
            <li><a href="{{ route('admin.kieu-hop.index') }}">Kiểu hộp</a></li>
            <li><a href="{{ route('admin.thong-ke.index') }}">Thống kê</a></li>
        </ul>
    </nav>
@else
    <nav aria-label="Điều hướng chính">
        <button class="nut-menu" type="button"
                aria-expanded="false"
                aria-controls="menu-chinh">
            Menu
        </button>

        <ul class="menu-list" id="menu-chinh">


@if (auth()->check() && auth()->user()->vai_tro === 'nhan_vien')
    <li>
        <a href="{{ route('nhan-vien.don-hang.index', ['nhom' => 'tat-ca']) }}">
            📋 Tất cả đơn hàng
        </a>
    </li>
    <li>
        <a href="{{ route('nhan-vien.don-hang.index', ['nhom' => 'can-dong-goi']) }}">
            📦 Đơn hàng cần đóng gói
        </a>
    </li>
    <li>
        <a href="{{ route('nhan-vien.don-hang.index', ['nhom' => 'dang-dong-goi']) }}">
            📦 Đơn hàng đang đóng gói
        </a>
    </li>
    <li>
        <a href="{{ route('nhan-vien.don-hang.index', ['nhom' => 'dang-giao']) }}">
            🚚 Đơn hàng đang giao
        </a>
    </li>
    <li>
        <a href="{{ route('nhan-vien.don-hang.index', ['nhom' => 'hoan-thanh']) }}">
            ✅ Đơn hàng đã hoàn thành
        </a>
    </li>
    <li>
        <a href="{{ route('nhan-vien.don-hang.index', ['nhom' => 'da-huy']) }}">
            ❌ Đơn hàng đã hủy
        </a>
    </li>
@else


                <li><a href="{{ route('home') }}">Trang chủ</a></li>
                <li><a href="{{ url('/danh-sach') }}">Danh sách</a></li>
                <li><a href="{{ route('hop-mau.index') }}">Hộp quà mẫu</a></li>
                <li><a href="{{ url('/lien-he') }}">Liên hệ</a></li>
            @endif
        </ul>
    </nav>
@endif


        @if (!auth()->check() || !in_array(auth()->user()->vai_tro, ['quan_tri', 'nhan_vien']))
            <div class="bong-bong-yeu-thich">
                <a href="{{ route('products.favorites.page') }}" aria-label="Xem sản phẩm yêu thích">
                    ❤️
                    <span class="so-luong-yeu-thich-noi" data-so-luong-yeu-thich>0</span>
                </a>
            </div>

            <div id="bong-bong-gio-hang" class="bong-bong-gio-hang">
                <a href="{{ url('/gio-hang') }}">
                    🛒
                    <span id="so-luong-bong-bong" class="so-luong-bong-bong">
                        {{
                            array_sum(session('gio_hang', []))
                             + collect(session('gio_hang_hop_qua', []))->sum(fn ($item) => (int) ($item['so_luong'] ?? 1) + 1)
                             + array_sum(session('gio_hang_hop_mau', []))
                            }}
                    </span>
                </a>
            </div>
        @endif

@yield('content')

<footer>
    <p>
        &copy; {{ date('Y') }} Quà Tặng Thông Minh. Nhóm 15.
    </p>
</footer>

<script type="module" src="{{ asset('js/main.js') }}"></script>
<script type="module" src="{{ asset('js/trang-chu.js') }}"></script>
<script type="module" src="{{ asset('js/yeu-thich.js') }}"></script>

@yield('scripts')

</body>
</html>
