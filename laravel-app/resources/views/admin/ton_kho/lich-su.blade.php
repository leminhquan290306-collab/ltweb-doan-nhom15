
@extends('layouts.app')

@section('title', 'Lịch sử tồn kho')

@section('content')
<style>
    .history-page {
        color: #263238;
    }

    .history-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
    }

    .history-heading h2 {
        margin: 0 0 5px;
        font-size: 24px;
        font-weight: 700;
    }

    .history-heading p {
        margin: 0;
        font-size: 13px;
        color: #718096;
    }

    .history-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 15px;
        border-radius: 8px;
        background: #eef2f7;
        color: #475569;
        font-size: 13px;
        font-weight: 650;
        text-decoration: none;
    }

    .history-panel {
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 12px;
        overflow: hidden;
    }

    .history-filter {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        padding: 17px 20px;
        border-bottom: 1px solid #edf0f4;
    }

    .history-filter input,
    .history-filter select {
        height: 40px;
        border: 1px solid #dce3eb;
        border-radius: 7px;
        padding: 0 12px;
        font-size: 13px;
        outline: none;
        background: white;
    }

    .history-filter input {
        flex: 1;
        min-width: 200px;
    }

    .history-filter button {
        border: none;
        background: #2563eb;
        color: white;
        border-radius: 7px;
        padding: 0 16px;
        font-size: 13px;
        font-weight: 650;
        cursor: pointer;
    }

    .history-filter a {
        display: inline-flex;
        align-items: center;
        padding: 0 14px;
        border-radius: 7px;
        background: #eef2f7;
        color: #475569;
        text-decoration: none;
        font-size: 13px;
    }

    .history-table-wrap {
        overflow-x: auto;
    }

    .history-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .history-table th {
        padding: 13px 15px;
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        text-align: left;
        white-space: nowrap;
    }

    .history-table td {
        padding: 14px 15px;
        border-top: 1px solid #edf0f4;
        font-size: 13px;
        vertical-align: middle;
    }

    .history-product {
        font-weight: 650;
        color: #334155;
    }

    .history-id {
        color: #94a3b8;
        font-size: 11px;
        margin-top: 3px;
    }

    .history-type {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .history-type-add {
        color: #15803d;
        background: #dcfce7;
    }

    .history-type-adjust {
        color: #1d4ed8;
        background: #dbeafe;
    }

    .history-increase {
        color: #059669;
        font-weight: 750;
    }

    .history-decrease {
        color: #dc2626;
        font-weight: 750;
    }

    .history-empty {
        text-align: center;
        padding: 45px 15px !important;
        color: #94a3b8;
    }

    .history-pagination {
        padding: 15px 20px;
        border-top: 1px solid #edf0f4;
    }

    @media(max-width: 600px) {
        .history-heading h2 {
            font-size: 21px;
        }
    }
</style>

<div class="history-page">
    <div class="history-heading">
        <div>
            <h2>Lịch sử tồn kho</h2>
            <p>Theo dõi toàn bộ hoạt động nhập hàng và điều chỉnh số lượng.</p>
        </div>

        <a href="{{ route('admin.ton-kho.index') }}" class="history-btn">
            ← Quay lại quản lý kho
        </a>
    </div>

    <div class="history-panel">
        <form method="GET"
              action="{{ route('admin.ton-kho.lich-su') }}"
              class="history-filter">

            <input type="text"
                   name="keyword"
                   value="{{ request('keyword') }}"
                   placeholder="Tìm theo tên sản phẩm...">

            <select name="loai">
                <option value="">Tất cả hoạt động</option>
                <option value="nhap_hang" {{ request('loai') === 'nhap_hang' ? 'selected' : '' }}>
                    Nhập hàng
                </option>
                <option value="dieu_chinh" {{ request('loai') === 'dieu_chinh' ? 'selected' : '' }}>
                    Điều chỉnh
                </option>
            </select>

            <button type="submit">Lọc dữ liệu</button>

            <a href="{{ route('admin.ton-kho.lich-su') }}">Đặt lại</a>
        </form>

        <div class="history-table-wrap">
            <table class="history-table">
                <thead>
                    <tr>
                        <th>THỜI GIAN</th>
                        <th>SẢN PHẨM</th>
                        <th>HOẠT ĐỘNG</th>
                        <th>THAY ĐỔI</th>
                        <th>TỒN TRƯỚC</th>
                        <th>TỒN SAU</th>
                        <th>LÝ DO</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($lichSu as $item)
                        <tr>
                            <td>
                                {{ $item->created_at ? $item->created_at->format('d/m/Y H:i') : '—' }}
                            </td>

                            <td>
                                <div class="history-product">
                                    {{ $item->ten_san_pham }}
                                </div>
                                <div class="history-id">
                                    {{ $item->san_pham_id ? 'Mã SP: #' . $item->san_pham_id : 'Sản phẩm đã xóa' }}
                                </div>
                            </td>

                            <td>
                                @if($item->loai === 'nhap_hang')
                                    <span class="history-type history-type-add">
                                        Nhập hàng
                                    </span>
                                @else
                                    <span class="history-type history-type-adjust">
                                        Điều chỉnh
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($item->so_luong_thay_doi > 0)
                                    <span class="history-increase">
                                        +{{ number_format($item->so_luong_thay_doi) }}
                                    </span>
                                @elseif($item->so_luong_thay_doi < 0)
                                    <span class="history-decrease">
                                        {{ number_format($item->so_luong_thay_doi) }}
                                    </span>
                                @else
                                    0
                                @endif
                            </td>

                            <td>{{ number_format($item->ton_kho_truoc) }}</td>

                            <td>
                                <strong>{{ number_format($item->ton_kho_sau) }}</strong>
                            </td>

                            <td>{{ $item->ly_do ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="history-empty">
                                Chưa có lịch sử nhập hàng hoặc điều chỉnh tồn kho.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="history-pagination">
            {{ $lichSu->links() }}
        </div>
    </div>
</div>
@endsection
