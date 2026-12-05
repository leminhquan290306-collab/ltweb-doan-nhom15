
@extends('layouts.app')

@section('title', 'Quản lý hộp quà mẫu')

@section('content')

@php
    $productData = $sanPhams->map(function ($sp) {
        return [
            'id' => $sp->id,
            'ten' => $sp->ten,
            'gia' => $sp->gia,
            'ton_kho' => $sp->ton_kho,
        ];
    })->values();
@endphp

<style>
    .sample-page {
        color: #263238;
    }

    .sample-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 20px;
    }

    .sample-heading h2 {
        margin: 0 0 6px;
        font-size: 25px;
        font-weight: 700;
        color: #263238;
    }

    .sample-heading p {
        margin: 0;
        color: #64748b;
        font-size: 14px;
    }

    .filter-box {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 20px;
        padding: 16px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
    }

    .filter-box input,
    .filter-box select {
        padding: 10px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        background: #fff;
        min-width: 180px;
        font-size: 14px;
        color: #334155;
        box-sizing: border-box;
        transition: border-color .2s, box-shadow .2s;
    }

    .filter-box input:focus,
    .filter-box select:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
    }

    .btn-search,
    .btn-reset,
    .btn-add {
        border: none;
        padding: 10px 17px;
        border-radius: 7px;
        cursor: pointer;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        white-space: nowrap;
        transition: background .2s, color .2s;
    }

    .btn-search,
    .btn-add {
        background: #2563eb;
        color: #fff;
    }

    .btn-search:hover,
    .btn-add:hover {
        background: #1d4ed8;
        color: #fff;
    }

    .btn-reset {
        background: #e2e8f0;
        color: #475569;
    }

    .btn-reset:hover {
        background: #cbd5e1;
        color: #334155;
    }

    .table-wrap {
        overflow-x: auto;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
    }

    .sample-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 950px;
    }

    .sample-table th {
        background: #f1f5f9;
        color: #334155;
        font-size: 14px;
        font-weight: 700;
        padding: 15px 12px;
        text-align: left;
        white-space: nowrap;
        border-bottom: 1px solid #e2e8f0;
    }

    .sample-table td {
        padding: 13px 12px;
        border-bottom: 1px solid #edf1f5;
        font-size: 14px;
        color: #475569;
        vertical-align: middle;
    }

    .sample-table tbody tr:last-child td {
        border-bottom: none;
    }

    .sample-table tr:hover td {
        background: #f8fafc;
    }

    .sample-image {
        width: 65px;
        height: 65px;
        object-fit: cover;
        border-radius: 7px;
        border: 1px solid #e2e8f0;
        background: #f1f5f9;
    }

    .no-image {
        width: 65px;
        height: 65px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 7px;
        background: #f1f5f9;
        color: #64748b;
        font-size: 11px;
        text-align: center;
    }

    .sample-name {
        color: #334155;
        font-weight: 600;
    }

    .sample-price {
        color: #2563eb;
        font-weight: 700;
        white-space: nowrap;
    }

    .sample-type {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        background: #eff6ff;
        color: #2563eb;
        font-weight: 600;
        font-size: 12px;
    }

    .sample-products {
        color: #64748b;
        font-size: 13px;
    }

    .status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-active {
        background: #dcfce7;
        color: #15803d;
    }

    .status-inactive {
        background: #f1f5f9;
        color: #64748b;
    }

    .action-group {
        display: flex;
        gap: 6px;
        align-items: center;
        flex-wrap: wrap;
    }

    .btn-edit,
    .btn-delete,
    .btn-detail {
        display: inline-block;
        padding: 7px 10px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        border: none;
        white-space: nowrap;
        transition: background .2s;
    }

    .btn-edit {
        background: #eff6ff;
        color: #2563eb;
    }

    .btn-edit:hover {
        background: #dbeafe;
    }

    .btn-delete {
        background: #fef2f2;
        color: #dc2626;
    }

    .btn-delete:hover {
        background: #fee2e2;
    }

    .btn-detail {
        background: #f1f5f9;
        color: #475569;
    }

    .btn-detail:hover {
        background: #e2e8f0;
    }

    .alert-success,
    .alert-error {
        padding: 12px 16px;
        margin-bottom: 15px;
        border-radius: 8px;
        font-size: 14px;
    }

    .alert-success {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .alert-error {
        background: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

    .pagination-custom {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 7px;
        margin-top: 25px;
        flex-wrap: wrap;
    }

    .pagination-custom a,
    .pagination-custom span {
        min-width: 35px;
        height: 35px;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        padding: 0 10px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        background: #f1f5f9;
        color: #475569;
        transition: background .2s, color .2s;
    }

    .pagination-custom a:hover {
        background: #dbeafe;
        color: #2563eb;
    }

    .pagination-custom .active {
        background: #2563eb;
        color: #fff;
    }

    .pagination-custom .disabled {
        opacity: .4;
    }

    /* Modal */
    .modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, .5);
        z-index: 9999;
        justify-content: center;
        align-items: center;
        padding: 15px;
    }

    .modal-overlay.show {
        display: flex;
    }

    .modal-box {
        width: 100%;
        max-width: 720px;
        max-height: 92vh;
        overflow-y: auto;
        background: #fff;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 12px 35px rgba(15, 23, 42, .2);
    }

    .modal-box.modal-small {
        max-width: 520px;
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 14px;
        border-bottom: 1px solid #e2e8f0;
    }

    .modal-header h3 {
        margin: 0;
        color: #263238;
        font-size: 20px;
        font-weight: 700;
    }

    .modal-close {
        border: none;
        background: transparent;
        font-size: 25px;
        color: #64748b;
        cursor: pointer;
    }

    .modal-close:hover {
        color: #334155;
    }

    .modal-box label {
        display: block;
        margin-bottom: 7px;
        color: #334155;
        font-weight: 600;
        font-size: 14px;
    }

    .form-group {
        margin-bottom: 16px;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    .modal-box input,
    .modal-box select,
    .modal-box textarea {
        width: 100%;
        box-sizing: border-box;
        padding: 11px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        font-size: 14px;
        color: #334155;
        background: #fff;
        transition: border-color .2s, box-shadow .2s;
    }

    .modal-box textarea {
        resize: vertical;
        min-height: 85px;
    }

    .modal-box input:focus,
    .modal-box select:focus,
    .modal-box textarea:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
    }

    .modal-box small {
        display: block;
        color: #64748b;
        margin-top: 5px;
        font-size: 12px;
    }

    .section-title {
        color: #334155;
        font-size: 15px;
        font-weight: 700;
        margin: 20px 0 10px;
        padding-bottom: 9px;
        border-bottom: 1px solid #e2e8f0;
    }

    /* Chọn sản phẩm */
    .product-picker {
        display: flex;
        gap: 9px;
        align-items: center;
        padding: 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        flex-wrap: wrap;
    }

    .product-picker select {
        flex: 1;
        min-width: 180px;
    }

    .product-picker button {
        border: none;
        border-radius: 7px;
        padding: 11px 15px;
        background: #2563eb;
        color: #fff;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
        transition: background .2s;
    }

    .product-picker button:hover {
        background: #1d4ed8;
    }

    .product-list {
        margin-top: 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        overflow: hidden;
        background: #fff;
    }

    .product-list-empty {
        text-align: center;
        padding: 22px 12px;
        color: #94a3b8;
        font-size: 13px;
    }

    .selected-product {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 95px 35px;
        align-items: center;
        gap: 10px;
        padding: 11px 12px;
        border-bottom: 1px solid #edf1f5;
    }

    .selected-product:last-child {
        border-bottom: none;
    }

    .selected-product-name {
        color: #334155;
        font-size: 13px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .selected-product-price {
        color: #64748b;
        font-size: 12px;
        margin-top: 3px;
    }

    .selected-product input {
        padding: 8px;
        text-align: center;
    }

    .btn-remove-product {
        width: 32px;
        height: 32px;
        border: none;
        border-radius: 6px;
        background: #fef2f2;
        color: #dc2626;
        cursor: pointer;
        font-size: 18px;
        transition: background .2s;
    }

    .btn-remove-product:hover {
        background: #fee2e2;
    }

    .product-count {
        margin-top: 8px;
        font-size: 12px;
        color: #64748b;
        text-align: right;
    }

    .image-preview {
        display: none;
        width: 110px;
        height: 110px;
        object-fit: cover;
        border-radius: 7px;
        margin-top: 10px;
        border: 1px solid #e2e8f0;
    }

    .current-image {
        width: 90px;
        height: 90px;
        object-fit: cover;
        border-radius: 7px;
        margin-top: 8px;
        border: 1px solid #e2e8f0;
        display: block;
    }

    .image-preview-wrap {
        position: relative;
        display: none;
        width: 110px;
        height: 110px;
        margin-top: 10px;
    }

    .image-preview-wrap .image-preview {
        display: block !important;
        width: 110px;
        height: 110px;
        object-fit: cover;
        margin: 0;
        visibility: visible;
        opacity: 1;
    }

    .image-preview-wrap .current-image {
        margin-top: 0;
    }

    .btn-remove-image {
        position: absolute;
        top: -9px;
        right: -9px;
        width: 25px;
        height: 25px;
        border: 2px solid #fff;
        border-radius: 50%;
        background: #dc2626;
        color: #fff;
        font-size: 18px;
        line-height: 19px;
        font-weight: 700;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        box-shadow: 0 1px 5px rgba(0,0,0,.2);
    }

    .btn-remove-image:hover {
        background: #b91c1c;
    }

    .modal-actions {
        display: flex;
        justify-content: flex-end;
        gap: 9px;
        margin-top: 22px;
        padding-top: 15px;
        border-top: 1px solid #e2e8f0;
    }

    .btn-cancel,
    .btn-save {
        border: none;
        border-radius: 7px;
        padding: 10px 17px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        transition: background .2s;
    }

    .btn-cancel {
        background: #e2e8f0;
        color: #475569;
    }

    .btn-cancel:hover {
        background: #cbd5e1;
    }

    .btn-save {
        background: #2563eb;
        color: #fff;
    }

    .btn-save:hover {
        background: #1d4ed8;
    }

    .detail-info {
        display: grid;
        grid-template-columns: 115px 1fr;
        gap: 15px;
        margin-bottom: 18px;
    }

    .detail-info img {
        width: 115px;
        height: 115px;
        object-fit: cover;
        border-radius: 8px;
        background: #f1f5f9;
    }

    .detail-info h4 {
        margin: 0 0 8px;
        color: #334155;
        font-size: 17px;
    }

    .detail-info p {
        margin: 5px 0;
        font-size: 13px;
        color: #64748b;
        overflow-wrap: anywhere;
    }

    .detail-product-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .detail-product-table th,
    .detail-product-table td {
        padding: 10px;
        text-align: left;
        border-bottom: 1px solid #edf1f5;
    }

    .detail-product-table th {
        background: #f1f5f9;
        color: #334155;
        font-weight: 700;
    }

    .detail-product-table td {
        color: #475569;
    }

    @media (max-width: 600px) {
        .filter-box input,
        .filter-box select {
            width: 100%;
            min-width: 100%;
        }

        .filter-box .btn-search,
        .filter-box .btn-reset,
        .filter-box .btn-add {
            flex: 1;
            text-align: center;
        }

        .form-row {
            grid-template-columns: 1fr;
        }

        .modal-box {
            padding: 18px;
        }

        .selected-product {
            grid-template-columns: minmax(0, 1fr) 75px 32px;
            gap: 6px;
        }

        .detail-info {
            grid-template-columns: 85px 1fr;
        }

        .detail-info img {
            width: 85px;
            height: 85px;
        }
    }
</style>

<div class="content sample-page">

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert-error">
            Vui lòng kiểm tra lại thông tin trong biểu mẫu.
            <ul style="margin:7px 0 0;padding-left:20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="sample-heading">
        <div>
            <h2>Quản lý hộp quà mẫu</h2>
            <p>Quản lý các mẫu quà được cửa hàng phối sẵn và sản phẩm bên trong.</p>
        </div>
    </div>

    {{-- Tìm kiếm và lọc --}}
    <form method="GET"
          action="{{ route('admin.hop-mau.index') }}"
          class="filter-box">

        <input type="text"
               name="keyword"
               value="{{ request('keyword') }}"
               placeholder="Nhập tên hộp quà mẫu...">

        <select name="trang_thai">
            <option value="">Tất cả trạng thái</option>
            <option value="1" {{ request('trang_thai') === '1' ? 'selected' : '' }}>
                Đang hoạt động
            </option>
            <option value="0" {{ request('trang_thai') === '0' ? 'selected' : '' }}>
                Đã ẩn
            </option>
        </select>

        <button type="submit" class="btn-search">Tìm kiếm</button>

        <a href="{{ route('admin.hop-mau.index') }}" class="btn-reset">
            Đặt lại
        </a>

        <button type="button" class="btn-add" onclick="openAddModal()">
            + Thêm hộp mẫu
        </button>
    </form>

    {{-- Bảng hộp mẫu --}}
    <div class="table-wrap">
        <table class="sample-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Ảnh</th>
                    <th>Tên hộp mẫu</th>
                    <th>Kiểu hộp</th>
                    <th>Giá bán</th>
                    <th>Sản phẩm</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($hopMaus as $hopMau)

                    @php
                        $detailProductsJson = $hopMau->sanPhams->map(function ($sp) {
                            return [
                                'ten' => $sp->ten,
                                'gia' => $sp->gia,
                                'so_luong' => $sp->pivot->so_luong,
                            ];
                        })->values()->toJson();

                        $editProductsJson = $hopMau->sanPhams->map(function ($sp) {
                            return [
                                'id' => $sp->id,
                                'ten' => $sp->ten,
                                'gia' => $sp->gia,
                                'so_luong' => $sp->pivot->so_luong,
                            ];
                        })->values()->toJson();
                    @endphp

                    <tr>
                        <td>{{ $hopMau->id }}</td>

                        <td>
                            @if ($hopMau->anh)
                                <img class="sample-image"
                                     src="{{ asset('storage/' . $hopMau->anh) }}"
                                     alt="{{ $hopMau->ten }}">
                            @else
                                <div class="no-image">Chưa có ảnh</div>
                            @endif
                        </td>

                        <td>
                            <span class="sample-name">{{ $hopMau->ten }}</span>
                        </td>

                        <td>
                            <span class="sample-type">
                                {{ $hopMau->kieuHop->ten ?? 'Không xác định' }}
                            </span>
                        </td>

                        <td>
                            <span class="sample-price">
                                {{ number_format($hopMau->gia, 0, ',', '.') }} đ
                            </span>
                        </td>

                        <td>
                            <span class="sample-products">
                                {{ $hopMau->sanPhams->count() }} loại sản phẩm
                            </span>
                        </td>

                        <td>
                            <span class="status {{ $hopMau->trang_thai ? 'status-active' : 'status-inactive' }}">
                                {{ $hopMau->trang_thai ? 'Đang hoạt động' : 'Đã ẩn' }}
                            </span>
                        </td>

                        <td>
                            <div class="action-group">

                                <button type="button"
                                        class="btn-detail"
                                        data-name="{{ $hopMau->ten }}"
                                        data-type="{{ $hopMau->kieuHop->ten ?? 'Không xác định' }}"
                                        data-price="{{ number_format($hopMau->gia, 0, ',', '.') }}"
                                        data-description="{{ $hopMau->mo_ta ?? '' }}"
                                        data-image="{{ $hopMau->anh ? asset('storage/' . $hopMau->anh) : '' }}"
                                        data-products="{{ $detailProductsJson }}"
                                        onclick="openDetailModal(this)">
                                    Xem
                                </button>

                                <button type="button"
                                        class="btn-edit"
                                        data-id="{{ $hopMau->id }}"
                                        data-name="{{ $hopMau->ten }}"
                                        data-type="{{ $hopMau->kieu_hop_id }}"
                                        data-price="{{ $hopMau->gia }}"
                                        data-description="{{ $hopMau->mo_ta ?? '' }}"
                                        data-status="{{ $hopMau->trang_thai }}"
                                        data-image="{{ $hopMau->anh ? asset('storage/' . $hopMau->anh) : '' }}"
                                        data-products="{{ $editProductsJson }}"
                                        onclick="openEditModal(this)">
                                    Sửa
                                </button>

                                <form action="{{ route('admin.hop-mau.destroy', $hopMau->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Bạn có chắc muốn xóa hộp quà mẫu này?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-delete">
                                        Xóa
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="8" style="text-align:center;padding:35px;color:#64748b;">
                            Chưa có hộp quà mẫu nào.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Phân trang --}}
    @if ($hopMaus->hasPages())
        <div class="pagination-custom">
            @if ($hopMaus->onFirstPage())
                <span class="disabled">‹</span>
            @else
                <a href="{{ $hopMaus->previousPageUrl() }}">‹</a>
            @endif

            @foreach ($hopMaus->getUrlRange(1, $hopMaus->lastPage()) as $page => $url)
                @if ($page == $hopMaus->currentPage())
                    <span class="active">{{ $page }}</span>
                @else
                    <a href="{{ $url }}">{{ $page }}</a>
                @endif
            @endforeach

            @if ($hopMaus->hasMorePages())
                <a href="{{ $hopMaus->nextPageUrl() }}">›</a>
            @else
                <span class="disabled">›</span>
            @endif
        </div>
    @endif

</div>

{{-- Dữ liệu sản phẩm cho JavaScript --}}
<script>
    const productData = @json($productData);
</script>

{{-- Modal thêm hộp mẫu --}}
<div class="modal-overlay" id="addSampleModal">
    <div class="modal-box">

        <div class="modal-header">
            <h3>Thêm hộp quà mẫu</h3>
            <button type="button" class="modal-close" onclick="closeModals()">×</button>
        </div>

        <form action="{{ route('admin.hop-mau.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <input type="hidden" name="modal_mode" value="sample_create">

            <div class="form-group">
                <label for="add_name">Tên hộp quà mẫu</label>
                <input type="text"
                       id="add_name"
                       name="ten"
                       value="{{ old('modal_mode') === 'sample_create' ? old('ten') : '' }}"
                       maxlength="200"
                       placeholder="Ví dụ: Hộp quà sinh nhật"
                       required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="add_type">Kiểu hộp</label>
                    <select name="kieu_hop_id" id="add_type" required>
                        <option value="">-- Chọn kiểu hộp --</option>
                        @foreach ($kieuHops as $kieuHop)
                            <option value="{{ $kieuHop->id }}"
                                {{ old('modal_mode') === 'sample_create' && old('kieu_hop_id') == $kieuHop->id ? 'selected' : '' }}>
                                {{ $kieuHop->ten }} - sức chứa {{ $kieuHop->suc_chua_toi_da }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="add_price">Giá bán (VNĐ)</label>
                    <input type="number"
                           name="gia"
                           id="add_price"
                           value="{{ old('modal_mode') === 'sample_create' ? old('gia', 0) : 0 }}"
                           min="0"
                           step="1"
                           required>
                </div>
            </div>

            <div class="form-group">
                <label for="add_image">Ảnh đại diện</label>
                <input type="file"
                       name="anh"
                       id="add_image"
                       accept="image/jpeg,image/png,image/webp"
                       onchange="previewImage(this, 'addPreview')">

                <small>Định dạng JPG, JPEG, PNG, WEBP. Tối đa 2MB.</small>

                <div class="image-preview-wrap" id="addPreviewWrap">
                    <img id="addPreview" class="image-preview" alt="Ảnh xem trước">
                    <button type="button"
                            class="btn-remove-image"
                            title="Gỡ ảnh đã chọn"
                            onclick="clearPreviewImage('add_image', 'addPreviewWrap')">×</button>
                </div>
            </div>

            <div class="form-group">
                <label for="add_description">Mô tả hộp quà</label>
                <textarea name="mo_ta"
                          id="add_description"
                          placeholder="Mô tả về hộp quà mẫu...">{{ old('modal_mode') === 'sample_create' ? old('mo_ta') : '' }}</textarea>
            </div>

            <div class="section-title">Sản phẩm bên trong hộp</div>

            <div class="product-picker">
                <select id="add_product_select">
                    <option value="">-- Chọn sản phẩm --</option>
                    @foreach ($sanPhams as $sp)
                        <option value="{{ $sp->id }}">
                            {{ $sp->ten }} - {{ number_format($sp->gia, 0, ',', '.') }} đ
                        </option>
                    @endforeach
                </select>

                <button type="button" onclick="addProduct('add')">
                    + Thêm sản phẩm
                </button>
            </div>

            <div class="product-list" id="add_product_list">
                <div class="product-list-empty">
                    Chưa có sản phẩm nào được chọn.
                </div>
            </div>

            <div class="product-count" id="add_product_count">
                0 sản phẩm
            </div>

            <div class="form-group" style="margin-top:17px;">
                <label for="add_status">Trạng thái</label>
                <select name="trang_thai" id="add_status">
                    <option value="1" {{ old('modal_mode') === 'sample_create' ? (old('trang_thai', '1') == '1' ? 'selected' : '') : 'selected' }}>
                        Đang hoạt động
                    </option>
                    <option value="0" {{ old('modal_mode') === 'sample_create' && old('trang_thai') == '0' ? 'selected' : '' }}>
                        Đã ẩn
                    </option>
                </select>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeModals()">
                    Hủy
                </button>

                <button type="submit" class="btn-save">
                    Lưu hộp mẫu
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal sửa hộp mẫu --}}
<div class="modal-overlay" id="editSampleModal">
    <div class="modal-box">

        <div class="modal-header">
            <h3>Sửa hộp quà mẫu</h3>
            <button type="button" class="modal-close" onclick="closeModals()">×</button>
        </div>

        <form id="editSampleForm"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <input type="hidden" name="modal_mode" value="sample_edit">
            <input type="hidden" name="sample_id" id="edit_sample_id">
            <input type="hidden" name="xoa_anh" id="edit_delete_image" value="0">

            <div class="form-group">
                <label for="edit_name">Tên hộp quà mẫu</label>
                <input type="text"
                       name="ten"
                       id="edit_name"
                       maxlength="200"
                       required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="edit_type">Kiểu hộp</label>
                    <select name="kieu_hop_id" id="edit_type" required>
                        <option value="">-- Chọn kiểu hộp --</option>
                        @foreach ($kieuHops as $kieuHop)
                            <option value="{{ $kieuHop->id }}">
                                {{ $kieuHop->ten }} - sức chứa {{ $kieuHop->suc_chua_toi_da }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="edit_price">Giá bán (VNĐ)</label>
                    <input type="number"
                           name="gia"
                           id="edit_price"
                           min="0"
                           step="1"
                           required>
                </div>
            </div>

            <div class="form-group">
                <label for="edit_image">Ảnh đại diện mới</label>
                <input type="file"
                       name="anh"
                       id="edit_image"
                       accept="image/jpeg,image/png,image/webp"
                       onchange="previewImage(this, 'editPreview')">

                <small>Để trống nếu muốn giữ ảnh hiện tại.</small>

                <div class="image-preview-wrap" id="editPreviewWrap">
                    <img id="editPreview" class="image-preview" alt="Ảnh xem trước">
                    <button type="button"
                            class="btn-remove-image"
                            title="Gỡ ảnh mới đã chọn"
                            onclick="clearPreviewImage('edit_image', 'editPreviewWrap')">×</button>
                </div>
                <div id="currentImageArea"></div>
            </div>

            <div class="form-group">
                <label for="edit_description">Mô tả hộp quà</label>
                <textarea name="mo_ta"
                          id="edit_description"
                          placeholder="Mô tả về hộp quà mẫu..."></textarea>
            </div>

            <div class="section-title">Sản phẩm bên trong hộp</div>

            <div class="product-picker">
                <select id="edit_product_select">
                    <option value="">-- Chọn sản phẩm --</option>
                    @foreach ($sanPhams as $sp)
                        <option value="{{ $sp->id }}">
                            {{ $sp->ten }} - {{ number_format($sp->gia, 0, ',', '.') }} đ
                        </option>
                    @endforeach
                </select>

                <button type="button" onclick="addProduct('edit')">
                    + Thêm sản phẩm
                </button>
            </div>

            <div class="product-list" id="edit_product_list">
                <div class="product-list-empty">
                    Chưa có sản phẩm nào được chọn.
                </div>
            </div>

            <div class="product-count" id="edit_product_count">
                0 sản phẩm
            </div>

            <div class="form-group" style="margin-top:17px;">
                <label for="edit_status">Trạng thái</label>
                <select name="trang_thai" id="edit_status">
                    <option value="1">Đang hoạt động</option>
                    <option value="0">Đã ẩn</option>
                </select>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeModals()">
                    Hủy
                </button>

                <button type="submit" class="btn-save">
                    Cập nhật hộp mẫu
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal xem chi tiết --}}
<div class="modal-overlay" id="detailSampleModal">
    <div class="modal-box modal-small">

        <div class="modal-header">
            <h3>Chi tiết hộp quà mẫu</h3>
            <button type="button" class="modal-close" onclick="closeModals()">×</button>
        </div>

        <div class="detail-info">
            <img id="detail_image" src="" alt="Ảnh hộp mẫu">

            <div>
                <h4 id="detail_name"></h4>
                <p id="detail_type"></p>
                <p id="detail_price"></p>
                <p id="detail_description"></p>
            </div>
        </div>

        <div class="section-title">Danh sách sản phẩm bên trong</div>

        <div class="table-wrap">
            <table class="detail-product-table">
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Đơn giá</th>
                        <th>Số lượng</th>
                    </tr>
                </thead>
                <tbody id="detail_product_body"></tbody>
            </table>
        </div>

        <div class="modal-actions">
            <button type="button" class="btn-cancel" onclick="closeModals()">
                Đóng
            </button>
        </div>
    </div>
</div>

<script>
    const productData = @json($productData);
</script>

<script>
    const addSampleModal = document.getElementById('addSampleModal');
    const editSampleModal = document.getElementById('editSampleModal');
    const detailSampleModal = document.getElementById('detailSampleModal');

    let selectedProducts = {
        add: [],
        edit: []
    };

    function closeModals() {
        addSampleModal.classList.remove('show');
        editSampleModal.classList.remove('show');
        detailSampleModal.classList.remove('show');
    }

    function openAddModal() {
        closeModals();
        addSampleModal.classList.add('show');
    }

    function previewImage(input, previewId) {
        const preview = document.getElementById(previewId);
        const isEdit = previewId === 'editPreview';
        const wrap = document.getElementById(isEdit ? 'editPreviewWrap' : 'addPreviewWrap');

        if (input.files && input.files[0]) {
            const file = input.files[0];

            // Dùng URL.createObjectURL để hiển thị ảnh ngay sau khi chọn.
            if (preview.dataset.objectUrl) {
                URL.revokeObjectURL(preview.dataset.objectUrl);
            }
            const objectUrl = URL.createObjectURL(file);
            preview.dataset.objectUrl = objectUrl;
            preview.src = objectUrl;
            preview.style.display = 'block';
            wrap.style.display = 'block';

            // Khi chọn ảnh mới để sửa, tạm ẩn ảnh cũ để chỉ xem ảnh mới.
            if (isEdit) {
                document.getElementById('currentImageArea').style.display = 'none';
            }
        } else {
            preview.removeAttribute('src');
            preview.style.display = 'none';
            wrap.style.display = 'none';
        }
    }

    // Gỡ ảnh vừa chọn, không ảnh hưởng ảnh đã lưu trong cơ sở dữ liệu.
    function clearPreviewImage(inputId, wrapId) {
        const input = document.getElementById(inputId);
        const wrap = document.getElementById(wrapId);
        const preview = wrap.querySelector('img');
        const isEdit = inputId === 'edit_image';

        input.value = '';
        if (preview.dataset.objectUrl) {
            URL.revokeObjectURL(preview.dataset.objectUrl);
            delete preview.dataset.objectUrl;
        }
        preview.removeAttribute('src');
        preview.style.display = 'none';
        wrap.style.display = 'none';

        // Nếu chưa đánh dấu xóa ảnh cũ thì hiện lại ảnh cũ sau khi gỡ ảnh mới.
        if (isEdit && document.getElementById('edit_delete_image').value !== '1') {
            document.getElementById('currentImageArea').style.display = 'block';
        }
    }

    // Đánh dấu xóa ảnh hiện tại; chỉ xóa thật khi nhấn Cập nhật.
    function removeCurrentImage() {
        document.getElementById('currentImageArea').innerHTML = '';
        document.getElementById('edit_delete_image').value = '1';
    }

    function findProduct(id) {
        return productData.find(
            product => String(product.id) === String(id)
        );
    }

    function addProduct(mode) {
        const select = document.getElementById(mode + '_product_select');
        const id = select.value;

        if (!id) {
            alert('Vui lòng chọn sản phẩm.');
            return;
        }

        const exists = selectedProducts[mode].some(
            product => String(product.id) === String(id)
        );

        if (exists) {
            alert('Sản phẩm này đã có trong hộp.');
            return;
        }

        const product = findProduct(id);

        if (!product) {
            alert('Không tìm thấy sản phẩm.');
            return;
        }

        selectedProducts[mode].push({
            id: product.id,
            ten: product.ten,
            gia: product.gia,
            so_luong: 1
        });

        select.value = '';
        renderProducts(mode);
    }

    function removeProduct(mode, id) {
        selectedProducts[mode] = selectedProducts[mode].filter(
            product => String(product.id) !== String(id)
        );

        renderProducts(mode);
    }

    function changeQuantity(mode, id, value) {
        const product = selectedProducts[mode].find(
            item => String(item.id) === String(id)
        );

        if (product) {
            product.so_luong = Math.max(1, parseInt(value) || 1);
        }
    }

    function renderProducts(mode) {
        const list = document.getElementById(mode + '_product_list');
        const count = document.getElementById(mode + '_product_count');

        list.innerHTML = '';

        if (selectedProducts[mode].length === 0) {
            list.innerHTML = `
                <div class="product-list-empty">
                    Chưa có sản phẩm nào được chọn.
                </div>
            `;

            count.textContent = '0 sản phẩm';
            return;
        }

        selectedProducts[mode].forEach(product => {
            const row = document.createElement('div');
            row.className = 'selected-product';

            const info = document.createElement('div');

            const name = document.createElement('div');
            name.className = 'selected-product-name';
            name.textContent = product.ten;

            const price = document.createElement('div');
            price.className = 'selected-product-price';
            price.textContent =
                Number(product.gia).toLocaleString('vi-VN') + ' đ';

            info.appendChild(name);
            info.appendChild(price);

            const quantity = document.createElement('input');
            quantity.type = 'number';
            quantity.min = '1';
            quantity.step = '1';
            quantity.value = product.so_luong;
            quantity.title = 'Số lượng sản phẩm';

            const hiddenId = document.createElement('input');
            hiddenId.type = 'hidden';
            hiddenId.name = 'san_pham_id[]';
            hiddenId.value = product.id;

            const hiddenQuantity = document.createElement('input');
            hiddenQuantity.type = 'hidden';
            hiddenQuantity.name = 'so_luong[]';
            hiddenQuantity.value = product.so_luong;

            quantity.addEventListener('input', function() {
                changeQuantity(mode, product.id, this.value);
                hiddenQuantity.value = Math.max(1, parseInt(this.value) || 1);
            });

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'btn-remove-product';
            remove.textContent = '×';
            remove.title = 'Xóa sản phẩm';

            remove.addEventListener('click', function() {
                removeProduct(mode, product.id);
            });

            row.appendChild(info);
            row.appendChild(quantity);
            row.appendChild(remove);
            row.appendChild(hiddenId);
            row.appendChild(hiddenQuantity);

            list.appendChild(row);
        });

        count.textContent =
            selectedProducts[mode].length + ' loại sản phẩm';
    }

    function openEditModal(button) {
        closeModals();

        const id = button.dataset.id;

        document.getElementById('edit_sample_id').value = id;
        document.getElementById('edit_name').value = button.dataset.name;
        document.getElementById('edit_type').value = button.dataset.type;
        document.getElementById('edit_price').value = button.dataset.price;
        document.getElementById('edit_description').value =
            button.dataset.description;
        document.getElementById('edit_status').value = button.dataset.status;

        const updateUrl = @json(route('admin.hop-mau.update', ['id' => '__ID__']));

        document.getElementById('editSampleForm').action =
            updateUrl.replace('__ID__', id);

        selectedProducts.edit = JSON.parse(
            button.dataset.products || '[]'
        );

        renderProducts('edit');

        const currentImageArea =
            document.getElementById('currentImageArea');

        const preview = document.getElementById('editPreview');
        const previewWrap = document.getElementById('editPreviewWrap');

        currentImageArea.innerHTML = '';
        currentImageArea.style.display = 'block';
        preview.style.display = 'none';
        preview.src = '';
        previewWrap.style.display = 'none';

        document.getElementById('edit_image').value = '';
        document.getElementById('edit_delete_image').value = '0';

        if (button.dataset.image) {
            const imageWrap = document.createElement('div');
            imageWrap.className = 'image-preview-wrap';
            imageWrap.style.display = 'block';

            const img = document.createElement('img');
            img.src = button.dataset.image;
            img.className = 'current-image';
            img.alt = 'Ảnh hiện tại';

            const removeButton = document.createElement('button');
            removeButton.type = 'button';
            removeButton.className = 'btn-remove-image';
            removeButton.title = 'Xóa ảnh hiện tại khi cập nhật';
            removeButton.textContent = '×';
            removeButton.addEventListener('click', removeCurrentImage);

            imageWrap.appendChild(img);
            imageWrap.appendChild(removeButton);
            currentImageArea.appendChild(imageWrap);
        }

        editSampleModal.classList.add('show');
    }

    function openDetailModal(button) {
        closeModals();

        document.getElementById('detail_name').textContent =
            button.dataset.name;

        document.getElementById('detail_type').textContent =
            'Kiểu hộp: ' + button.dataset.type;

        document.getElementById('detail_price').textContent =
            'Giá bán: ' + button.dataset.price + ' đ';

        document.getElementById('detail_description').textContent =
            button.dataset.description || 'Chưa có mô tả.';

        const image = document.getElementById('detail_image');

        if (button.dataset.image) {
            image.src = button.dataset.image;
            image.style.display = 'block';
        } else {
            image.removeAttribute('src');
            image.style.display = 'none';
        }

        const products = JSON.parse(
            button.dataset.products || '[]'
        );

        const tbody = document.getElementById('detail_product_body');
        tbody.innerHTML = '';

        if (products.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="3" style="text-align:center;color:#94a3b8;">
                        Chưa có sản phẩm.
                    </td>
                </tr>
            `;
        } else {
            products.forEach(product => {
                const tr = document.createElement('tr');

                const name = document.createElement('td');
                name.textContent = product.ten;

                const price = document.createElement('td');
                price.textContent =
                    Number(product.gia).toLocaleString('vi-VN') + ' đ';

                const quantity = document.createElement('td');
                quantity.textContent = product.so_luong;

                tr.appendChild(name);
                tr.appendChild(price);
                tr.appendChild(quantity);

                tbody.appendChild(tr);
            });
        }

        detailSampleModal.classList.add('show');
    }

    [addSampleModal, editSampleModal, detailSampleModal].forEach(function(modal) {
        modal.addEventListener('click', function(event) {
            if (event.target === modal) {
                closeModals();
            }
        });
    });

    // Khôi phục dữ liệu khi thêm bị lỗi validation
    @if ($errors->any() && old('modal_mode') === 'sample_create')
        (function() {
            const ids = @json(old('san_pham_id', []));
            const quantities = @json(old('so_luong', []));

            selectedProducts.add = [];

            ids.forEach(function(id, index) {
                const product = findProduct(id);

                if (product) {
                    selectedProducts.add.push({
                        id: product.id,
                        ten: product.ten,
                        gia: product.gia,
                        so_luong: Math.max(
                            1,
                            parseInt(quantities[index]) || 1
                        )
                    });
                }
            });

            renderProducts('add');
            addSampleModal.classList.add('show');
        })();
    @endif

    // Khôi phục dữ liệu khi sửa bị lỗi validation
    @if ($errors->any() && old('modal_mode') === 'sample_edit' && old('sample_id'))
        (function() {
            const id = @json(old('sample_id'));

            document.getElementById('edit_sample_id').value = id;

            const updateUrl = @json(route('admin.hop-mau.update', ['id' => '__ID__']));

            document.getElementById('editSampleForm').action =
                updateUrl.replace('__ID__', id);

            document.getElementById('edit_name').value = @json(old('ten'));
            document.getElementById('edit_type').value = @json(old('kieu_hop_id'));
            document.getElementById('edit_price').value = @json(old('gia'));
            document.getElementById('edit_description').value = @json(old('mo_ta'));
            document.getElementById('edit_status').value = @json(old('trang_thai', '1'));
            document.getElementById('edit_delete_image').value = @json(old('xoa_anh', '0'));

            const ids = @json(old('san_pham_id', []));
            const quantities = @json(old('so_luong', []));

            selectedProducts.edit = [];

            ids.forEach(function(productId, index) {
                const product = findProduct(productId);

                if (product) {
                    selectedProducts.edit.push({
                        id: product.id,
                        ten: product.ten,
                        gia: product.gia,
                        so_luong: Math.max(
                            1,
                            parseInt(quantities[index]) || 1
                        )
                    });
                }
            });

            renderProducts('edit');
            editSampleModal.classList.add('show');
        })();
    @endif
</script>

@endsection
