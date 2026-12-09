@extends('layouts.app')

@section('title', 'Chi tiết đơn hàng - Admin')

@section('content')
<main class="container">
    <section class="card">
        <h2>Chi tiết đơn hàng #{{ $donHang->id }}</h2>

        <h3>Thông tin khách hàng</h3>
        <p><strong>Họ tên:</strong> {{ $donHang->ho_ten }}</p>
        <p><strong>Email:</strong> {{ $donHang->email }}</p>
        <p><strong>Ngày đặt:</strong> {{ $donHang->ngay_tao }}</p>
        <hr>

<h3>Thông tin thanh toán</h3>

<p>
    <strong>Phương thức:</strong> Chuyển khoản ngân hàng BIDV (QR)
</p>

<p>
    <strong>Trạng thái thanh toán:</strong>

    @if ($donHang->trang_thai_thanh_toan === 'da_thanh_toan')
        <span style="color: green; font-weight: bold;">
            Đã thanh toán
        </span>
    @elseif ($donHang->trang_thai_thanh_toan === 'cho_xac_nhan')
        <span style="color: #b45309; font-weight: bold;">
            Khách đã báo thanh toán - Chờ kiểm tra BIDV
        </span>
    @else
        <span style="color: #6b7280; font-weight: bold;">
            Chờ thanh toán
        </span>
    @endif
</p>

@if (
    $donHang->trang_thai_thanh_toan === 'cho_xac_nhan'
    && $donHang->trang_thai !== 'da_huy'
)
    <form method="POST"
          action="{{ route('admin.orders.confirm-payment', $donHang->id) }}"
          onsubmit="return confirm('Bạn đã kiểm tra tài khoản BIDV và chắc chắn đã nhận được tiền?');">
        @csrf
        <button type="submit">
            Xác nhận đã nhận tiền
        </button>
    </form>
@endif

@if ($errors->has('thanh_toan'))
    <p style="color: red;">{{ $errors->first('thanh_toan') }}</p>
@endif

<h3>Thông tin giao hàng</h3>

@if ($donHang->ten_nguoi_nhan)
    <p>
        <strong>Người nhận:</strong>
        {{ $donHang->ten_nguoi_nhan }}
    </p>

    <p>
        <strong>Số điện thoại:</strong>
        {{ $donHang->so_dien_thoai }}
    </p>

    <p>
        <strong>Địa chỉ giao hàng:</strong>
        {{ $donHang->dia_chi_giao_hang }}
    </p>

    @if ($donHang->ghi_chu_giao_hang)
        <p>
            <strong>Ghi chú:</strong>
            {{ $donHang->ghi_chu_giao_hang }}
        </p>
    @endif
@else
    <p>Đơn hàng chưa có thông tin giao hàng.</p>
@endif

        @php
            $nhanTrangThai = [
                'moi' => 'Mới',
                'da_xac_nhan' => 'Đã xác nhận',
                'dang_dong_goi' => 'Đang đóng gói',
                'dang_giao' => 'Đang giao',
                'hoan_thanh' => 'Hoàn thành',
                'da_huy' => 'Đã hủy',
            ];
        @endphp

        <p>
            <strong>Trạng thái:</strong>
            {{ $nhanTrangThai[$donHang->trang_thai] ?? $donHang->trang_thai }}
        </p>

        @php
            $cacTrangThai = [
                'moi' => 'Mới',
                'da_xac_nhan' => 'Đã xác nhận',
                'dang_dong_goi' => 'Đang đóng gói',
                'dang_giao' => 'Đang giao',
                'hoan_thanh' => 'Hoàn thành',
                'da_huy' => 'Đã hủy',
            ];

            $trangThaiKeTiep = [
    'moi' => ['da_xac_nhan', 'da_huy'],
    'da_xac_nhan' => ['dang_giao', 'da_huy'],
    'dang_dong_goi' => ['dang_giao'],
    'dang_giao' => ['hoan_thanh'],
    'hoan_thanh' => [],
    'da_huy' => [],
];

            $cacLuaChon = $trangThaiKeTiep[$donHang->trang_thai] ?? [];
        @endphp

        <h3>Cập nhật trạng thái đơn hàng</h3>

        @if (session('thong_bao'))
            <p style="color: green;">{{ session('thong_bao') }}</p>
        @endif

        @if ($errors->has('trang_thai'))
            <p style="color: red;">{{ $errors->first('trang_thai') }}</p>
        @endif

        @if (count($cacLuaChon) > 0)
            <form method="POST" action="{{ route('admin.orders.update-status', $donHang->id) }}">
                @csrf

                <label for="trang_thai">Chọn trạng thái mới:</label>
                <select name="trang_thai" id="trang_thai" required>
                    @foreach ($cacLuaChon as $maTrangThai)
                        <option value="{{ $maTrangThai }}">
                            {{ $cacTrangThai[$maTrangThai] }}
                        </option>
                    @endforeach
                </select>

                <button type="submit">Cập nhật trạng thái</button>
            </form>
        @else
            <p>Đơn hàng đã kết thúc, không thể cập nhật trạng thái nữa.</p>
        @endif

        <h3>Danh sách sản phẩm</h3>

        @if ($chiTietDonHang->isEmpty())
            <p>Đơn hàng chưa có sản phẩm.</p>
        @else
            <div style="overflow-x:auto">
                <table>
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Số lượng</th>
                            <th>Đơn giá</th>
                            <th>Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($chiTietDonHang as $item)
                            <tr>
                                <td>{{ $item->ten }}</td>
                                <td>{{ $item->so_luong }}</td>
                                <td>{{ number_format($item->don_gia, 0, ',', '.') }} đ</td>
                                <td>{{ number_format($item->don_gia * $item->so_luong, 0, ',', '.') }} đ</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <h3>Chi tiết hộp quà thiết kế</h3>

        @if ($danhSachHopQua->isEmpty())
            <p>Đơn hàng không có hộp quà thiết kế.</p>
        @else
            @foreach ($danhSachHopQua as $index => $hopQua)
                <section class="card" style="margin: 15px 0; padding: 15px;">
                    <h4>Hộp quà {{ $index + 1 }}: {{ $hopQua->ten_hop }}</h4>

                    <p>
                        <strong>Giá hộp:</strong>
                        {{ number_format($hopQua->gia_hop, 0, ',', '.') }} đ
                    </p>

                    <h5>Món quà bên trong</h5>

                    @if ($hopQua->chiTietQua->isEmpty())
                        <p>Chưa có món quà trong hộp.</p>
                    @else
                        <div style="overflow-x:auto">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Tên quà</th>
                                        <th>Số lượng</th>
                                        <th>Đơn giá</th>
                                        <th>Thành tiền</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($hopQua->chiTietQua as $qua)
                                        <tr>
                                            <td>{{ $qua->ten_qua }}</td>
                                            <td>{{ $qua->so_luong }}</td>
                                            <td>{{ number_format($qua->don_gia, 0, ',', '.') }} đ</td>
                                            <td>{{ number_format($qua->don_gia * $qua->so_luong, 0, ',', '.') }} đ</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                    <h5>Thông tin thiệp và lời chúc</h5>

                    @if ($hopQua->co_thiep)
                        <p><strong>Thiệp:</strong> {{ $hopQua->ten_thiep ?: 'Thiệp đã chọn' }}</p>
                        <p><strong>Giá thiệp:</strong> {{ number_format($hopQua->gia_thiep, 0, ',', '.') }} đ</p>

<p>
    <strong>Cách viết lời chúc:</strong>
    @if ($hopQua->cach_viet_loi_chuc === 'tu_viet')
        Khách tự viết lời chúc
    @elseif ($hopQua->cach_viet_loi_chuc === 'cua_hang_viet')
        Nhờ cửa hàng viết giúp
    @else
        Chưa chọn
    @endif
</p>

@if ($hopQua->cach_viet_loi_chuc === 'cua_hang_viet')
    <p>
        <strong>Nội dung cần ghi lên thiệp:</strong>
        {{ $hopQua->loi_chuc ?: 'Khách chưa cung cấp nội dung.' }}
    </p>
@endif
                    @else
                        <p>Khách không chọn thiệp và lời chúc.</p>
                    @endif
                </section>
            @endforeach
        @endif

        <h3>Chi tiết hộp quà mẫu</h3>

        @if ($danhSachHopMau->isEmpty())
            <p>Đơn hàng không có hộp quà mẫu.</p>
        @else
            @foreach ($danhSachHopMau as $index => $hopMau)
                <section class="card" style="margin: 15px 0; padding: 15px;">
                    <h4>Hộp quà mẫu {{ $index + 1 }}: {{ $hopMau->ten_hop }}</h4>

                    @if ($hopMau->anh)
                        <img src="{{ asset('storage/' . $hopMau->anh) }}"
                             alt="{{ $hopMau->ten_hop }}"
                             style="max-width: 150px; height: auto;">
                    @endif

                    <p>
                        <strong>Giá trọn bộ:</strong>
                        {{ number_format($hopMau->gia_hop, 0, ',', '.') }} đ
                    </p>

                    <p>
                        <strong>Số lượng đặt:</strong>
                        {{ $hopMau->so_luong }}
                    </p>

                    <h5>Món quà bên trong mỗi hộp</h5>

                    @if ($hopMau->chiTietQua->isEmpty())
                        <p>Chưa có thông tin món quà bên trong.</p>
                    @else
                        <div style="overflow-x:auto">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Tên quà</th>
                                        <th>Số lượng mỗi hộp</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($hopMau->chiTietQua as $qua)
                                        <tr>
                                            <td>{{ $qua->ten_qua }}</td>
                                            <td>{{ $qua->so_luong }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                    <p>
                        <strong>Thành tiền:</strong>
                        {{ number_format($hopMau->gia_hop * $hopMau->so_luong, 0, ',', '.') }} đ
                    </p>
                </section>
            @endforeach
        @endif

        <h3>
            Tổng tiền:
            {{ number_format($donHang->tong_tien, 0, ',', '.') }} đ
        </h3>

        <a href="{{ route('admin.orders.index') }}">← Quay lại danh sách đơn hàng</a>
    </section>
</main>
@endsection
