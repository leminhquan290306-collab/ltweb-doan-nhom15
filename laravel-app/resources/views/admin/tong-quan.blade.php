@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tổng quan quản trị</h2>
    <p>Chào mừng bạn đến với hệ thống quản trị Quà Tặng Thông Minh.</p>

    <div class="row" style="display: flex; justify-content: center; flex-wrap: wrap; gap: 20px; margin: 25px auto; max-width: 1100px;">
        <div class="col-md-3" style="flex: 1 1 220px; max-width: 250px; text-align: center;">
            <div class="card">
                <div class="card-body">
                    <h5>Tổng đơn hàng</h5>
                    <h2>{{ $tongDonHang }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3" style="flex: 1 1 220px; max-width: 250px; text-align: center;">
            <div class="card">
                <div class="card-body">
                    <h5>Đơn hàng mới</h5>
                    <h2>{{ $donHangMoi }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3" style="flex: 1 1 220px; max-width: 250px; text-align: center;">
            <div class="card">
                <div class="card-body">
                    <h5>Đơn đang xử lý</h5>
                    <h2>{{ $donHangDangXuLy }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3" style="flex: 1 1 220px; max-width: 250px; text-align: center;">
            <div class="card">
                <div class="card-body">
                    <h5>Đơn hoàn thành</h5>
                    <h2>{{ $donHangHoanThanh }}</h2>
                </div>
            </div>
        </div>
    </div>

    <h3>Truy cập nhanh</h3>

    <div>
        <a href="{{ route('admin.orders.index') }}">Quản lý đơn hàng</a>
        |
        <a href="{{ route('admin.ton-kho.index') }}">Quản lý kho hàng</a>
        |
        <a href="{{ route('admin.thong-ke.index') }}">Thống kê</a>
    </div>
</div>
@endsection