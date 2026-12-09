
@extends('layouts.app')

@section('title', 'Thông tin cá nhân')

@section('content')
<div style="max-width: 650px; margin: 40px auto; padding: 30px; background: #fff; border-radius: 12px; box-shadow: 0 3px 15px rgba(0,0,0,0.08);">
    <h2 style="text-align: center; color: #333; margin-bottom: 25px;">
        Thông tin cá nhân
    </h2>

    @if (session('success'))
        <div style="padding: 12px; margin-bottom: 20px; background: #d4edda; color: #155724; border-radius: 6px;">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div style="padding: 12px; margin-bottom: 20px; background: #f8d7da; color: #721c24; border-radius: 6px;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('thong-tin-ca-nhan.cap-nhat') }}" method="POST">
        @csrf

        <div style="margin-bottom: 18px;">
            <label for="ho_ten" style="display: block; margin-bottom: 7px; font-weight: bold;">
                Họ và tên *
            </label>
            <input
                type="text"
                id="ho_ten"
                name="ho_ten"
                value="{{ old('ho_ten', $nguoiDung->ho_ten) }}"
                required
                style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;"
            >
        </div>

        <div style="margin-bottom: 18px;">
            <label for="email" style="display: block; margin-bottom: 7px; font-weight: bold;">
                Email
            </label>
            <input
                type="email"
                id="email"
                value="{{ $nguoiDung->email }}"
                readonly
                style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; background: #f5f5f5; box-sizing: border-box;"
            >
            <small style="color: #777;">Email đăng nhập không thể chỉnh sửa tại đây.</small>
        </div>

        <div style="margin-bottom: 18px;">
            <label for="so_dien_thoai" style="display: block; margin-bottom: 7px; font-weight: bold;">
                Số điện thoại
            </label>
            <input
                type="tel"
                id="so_dien_thoai"
                name="so_dien_thoai"
                value="{{ old('so_dien_thoai', $nguoiDung->so_dien_thoai) }}"
                maxlength="20"
                placeholder="Nhập số điện thoại"
                style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;"
            >
        </div>

        <div style="margin-bottom: 25px;">
            <label for="dia_chi" style="display: block; margin-bottom: 7px; font-weight: bold;">
                Địa chỉ
            </label>
            <textarea
                id="dia_chi"
                name="dia_chi"
                rows="3"
                maxlength="1000"
                placeholder="Nhập địa chỉ nhận hàng"
                style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;"
            >{{ old('dia_chi', $nguoiDung->dia_chi) }}</textarea>
        </div>

        <button
            type="submit"
            style="width: 100%; padding: 13px; background: #5271ff; color: white; border: none; border-radius: 6px; font-weight: bold; cursor: pointer;"
        >
            Lưu thông tin
        </button>
    </form>
</div>
@endsection

