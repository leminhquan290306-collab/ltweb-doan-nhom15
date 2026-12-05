@extends('layouts.app')

@section('title', 'Quản lý đơn hàng - Admin')

@section('content')
<main class="container">
    <section class="card">
        <h2>Quản lý đơn hàng</h2>

        @if ($danhSachDonHang->isEmpty())
            <p>Hiện chưa có đơn hàng nào.</p>
        @else
            <div style="overflow-x:auto">
                <table>
                    <thead>
                        <tr>
                            <th>Mã đơn</th>
                            <th>Khách hàng</th>
                            <th>Email</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                            <th>Ngày đặt</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($danhSachDonHang as $donHang)
                            <tr>
                                <td>#{{ $donHang->id }}</td>
                                <td>{{ $donHang->ho_ten }}</td>
                                <td>{{ $donHang->email }}</td>
                                <td>{{ number_format($donHang->tong_tien, 0, ',', '.') }} đ</td>
                                <td>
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
                                    {{ $nhanTrangThai[$donHang->trang_thai] ?? $donHang->trang_thai }}
                                </td>
                                <td>{{ $donHang->ngay_tao }}</td>
                                <td>
                                    <a href="{{ route('admin.orders.show', $donHang->id) }}">
                                        Xem chi tiết
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $danhSachDonHang->links() }}
        @endif
    </section>
</main>
@endsection
