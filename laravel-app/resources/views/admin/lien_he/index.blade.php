
@extends('layouts.app')

@section('title', 'Quản lý liên hệ tư vấn')

@section('content')
<main class="container" style="display: block; width: 100%; max-width: 1200px; margin: 30px auto;">
    <h1>Quản lý liên hệ tư vấn</h1>

    @if (session('thongBao'))
        <div class="alert alert-success">
            {{ session('thongBao') }}
        </div>
    @endif

    @if ($danhSachLienHe->isEmpty())
        <p>Hiện chưa có yêu cầu tư vấn nào.</p>
    @else
       <div class="table-responsive" style="width: 100%; overflow-x: auto;">
    <table class="table" style="width: 100%; min-width: 900px; table-layout: auto; border-collapse: collapse;">
                
<thead>
    <tr>
        <th style="padding: 12px 15px; text-align: left; border: 1px solid #ddd; white-space: nowrap;">Mã</th>
        <th style="padding: 12px 15px; text-align: left; border: 1px solid #ddd; white-space: nowrap;">Họ tên</th>
        <th style="padding: 12px 15px; text-align: left; border: 1px solid #ddd; white-space: nowrap;">Email</th>
        <th style="padding: 12px 15px; text-align: left; border: 1px solid #ddd; white-space: nowrap;">Ngày gửi</th>
        <th style="padding: 12px 15px; text-align: left; border: 1px solid #ddd; white-space: nowrap;">Trạng thái</th>
        <th style="padding: 12px 15px; text-align: left; border: 1px solid #ddd; white-space: nowrap;">Thao tác</th>
    </tr>
</thead>

<tbody>
    @foreach ($danhSachLienHe as $item)
        <tr>
            <td style="padding: 12px 15px; border: 1px solid #ddd; white-space: nowrap;">{{ $item->id }}</td>
            <td style="padding: 12px 15px; border: 1px solid #ddd; white-space: nowrap;">{{ $item->ten }}</td>
            <td style="padding: 12px 15px; border: 1px solid #ddd; white-space: nowrap;">{{ $item->email }}</td>
            <td style="padding: 12px 15px; border: 1px solid #ddd; white-space: nowrap;">{{ $item->ngay_tao }}</td>
            <td style="padding: 12px 15px; border: 1px solid #ddd; white-space: nowrap;">
                @if ($item->trang_thai === 'da_tra_loi')
                    Đã trả lời
                @else
                    Chờ xử lý
                @endif
            </td>
            <td style="padding: 12px 15px; border: 1px solid #ddd; white-space: nowrap;">
                <a href="{{ route('admin.lien-he.show', $item->id) }}">
                    Xem và trả lời
                </a>
            </td>
        </tr>
    @endforeach
</tbody>

            </table>
        </div>

        {{ $danhSachLienHe->links() }}
    @endif
</main>
@endsection
