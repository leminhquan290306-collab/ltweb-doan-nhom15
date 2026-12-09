
@extends('layouts.app')

@section('title', 'Chi tiết yêu cầu tư vấn')

@section('content')
<main class="container">
    <h1>Chi tiết yêu cầu tư vấn #{{ $lienHe->id }}</h1>

    @if (session('thongBao'))
        <div class="alert alert-success">
            {{ session('thongBao') }}
        </div>
    @endif

    <div>
        <p><strong>Họ tên:</strong> {{ $lienHe->ten }}</p>
        <p><strong>Email:</strong> {{ $lienHe->email }}</p>
        <p><strong>Ngày gửi:</strong> {{ $lienHe->ngay_tao }}</p>

        <p>
            <strong>Trạng thái:</strong>
            @if ($lienHe->trang_thai === 'da_tra_loi')
                Đã trả lời
            @else
                Chờ xử lý
            @endif
        </p>

        <hr>

        
<h2>Nội dung yêu cầu</h2>

@php
    preg_match('/\|\s*Ảnh:\s*(.+)$/u', $lienHe->noi_dung, $anhTuVan);

    $noiDungHienThi = preg_replace(
        '/\s*\|\s*Ảnh:\s*.+$/u',
        '',
        $lienHe->noi_dung
    );
@endphp

<p>{{ $noiDungHienThi }}</p>

@if (!empty($anhTuVan[1]))
    <h3>Ảnh khách hàng gửi</h3>

    <img
        src="{{ asset('storage/' . trim($anhTuVan[1])) }}"
        alt="Ảnh yêu cầu tư vấn"
        style="max-width: 350px; width: 100%; height: auto; border-radius: 10px;"
    >
@endif


        @if ($lienHe->cau_tra_loi)
            <hr>
            <h2>Câu trả lời đã gửi</h2>
            <p>{{ $lienHe->cau_tra_loi }}</p>
            <p><strong>Ngày trả lời:</strong> {{ $lienHe->ngay_tra_loi }}</p>
        @endif

        <hr>

        <h2>Trả lời khách hàng</h2>

        <form action="{{ route('admin.lien-he.reply', $lienHe->id) }}" method="POST">
            @csrf

            <div>
                <label for="cau_tra_loi">Nội dung tư vấn</label>
                <textarea
                    id="cau_tra_loi"
                    name="cau_tra_loi"
                    rows="6"
                    required
                >{{ old('cau_tra_loi', $lienHe->cau_tra_loi) }}</textarea>

                @error('cau_tra_loi')
                    <p>{{ $message }}</p>
                @enderror
            </div>

            <button type="submit">Gửi câu trả lời</button>
        </form>

        <p>
            <a href="{{ route('admin.lien-he.index') }}">
                Quay lại danh sách
            </a>
        </p>
    </div>
</main>
@endsection
