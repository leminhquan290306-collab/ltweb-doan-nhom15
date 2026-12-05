
@extends('layouts.app')

@section('title', 'Quản lý sản phẩm')

@section('content')

<style>
    .product-page {
        color: #263238;
    }

    .product-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 22px;
    }

    .product-heading h2 {
        margin: 0 0 6px;
        font-size: 25px;
        font-weight: 700;
        color: #263238;
    }

    .product-heading p {
        margin: 0;
        color: #718096;
        font-size: 14px;
    }

    .btn-add,
    .btn-category-add {
        background: #2563eb;
        color: white;
        padding: 10px 17px;
        border-radius: 7px;
        text-decoration: none;
        font-weight: 600;
        border: none;
        cursor: pointer;
        font-size: 14px;
        white-space: nowrap;
        transition: .2s;
    }

    .btn-add:hover,
    .btn-category-add:hover {
        background: #1d4ed8;
        color: white;
    }

    .category-section {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .03);
    }

    .category-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 16px;
    }

    .category-heading h3 {
        margin: 0 0 5px;
        color: #263238;
        font-size: 17px;
        font-weight: 700;
    }

    .category-heading p {
        margin: 0;
        color: #718096;
        font-size: 13px;
    }

    .category-list {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .category-item {
        display: flex;
        align-items: center;
        gap: 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 10px 12px;
        transition: .2s;
    }

    .category-item:hover {
        border-color: #bfdbfe;
        background: #f8fbff;
    }

    .category-info {
        min-width: 100px;
    }

    .category-name {
        display: block;
        color: #334155;
        font-weight: 600;
        font-size: 13px;
    }

    .category-count {
        display: block;
        color: #94a3b8;
        font-size: 11px;
        margin-top: 3px;
    }

    .category-actions {
        display: flex;
        gap: 5px;
    }

    .btn-category-edit,
    .btn-category-delete {
        border: none;
        padding: 6px 9px;
        border-radius: 5px;
        font-size: 12px;
        cursor: pointer;
        transition: .2s;
    }

    .btn-category-edit {
        background: #eff6ff;
        color: #2563eb;
    }

    .btn-category-edit:hover {
        background: #dbeafe;
    }

    .btn-category-delete {
        background: #fef2f2;
        color: #dc2626;
    }

    .btn-category-delete:hover {
        background: #fee2e2;
    }

    .category-empty {
        color: #94a3b8;
        font-size: 13px;
        padding: 10px 0;
    }

    /* Trạng thái dịp tặng */
    .occasion-status {
        display: inline-block;
        padding: 4px 9px;
        border-radius: 20px;
        font-size: 11px;
        margin-top: 5px;
        font-weight: 600;
    }

    .occasion-active {
        background: #dcfce7;
        color: #15803d;
    }

    .occasion-inactive {
        background: #f1f5f9;
        color: #64748b;
    }

    /* Nút hiển thị số lượng dịp tặng */
    .occasion-count-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 8px 12px;
        background: #eff6ff;
        color: #2563eb;
        border: 1px solid #dbeafe;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
        transition: .2s;
    }

    .occasion-count-btn:hover {
        background: #dbeafe;
        border-color: #bfdbfe;
    }

    .occasion-count-btn svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    .occasion-count-empty {
        color: #94a3b8;
        font-size: 13px;
    }

    /* Popup danh sách dịp tặng */
    .occasion-detail-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, .45);
        z-index: 10000;
        justify-content: center;
        align-items: center;
        padding: 15px;
    }

    .occasion-detail-overlay.show {
        display: flex;
    }

    .occasion-detail-box {
        width: 100%;
        max-width: 340px;
        background: white;
        border-radius: 11px;
        padding: 22px;
        box-shadow: 0 12px 35px rgba(15, 23, 42, .18);
    }

    .occasion-detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }

    .occasion-detail-header h3 {
        margin: 0;
        color: #263238;
        font-size: 17px;
        font-weight: 700;
    }

    .occasion-detail-close {
        width: 30px;
        height: 30px;
        border: none;
        border-radius: 6px;
        background: #f1f5f9;
        color: #475569;
        font-size: 20px;
        cursor: pointer;
    }

    .occasion-detail-close:hover {
        background: #e2e8f0;
    }

    .occasion-detail-list {
        display: flex;
        flex-direction: column;
        gap: 9px;
        max-height: 280px;
        overflow-y: auto;
    }

    .occasion-detail-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        color: #475569;
        font-size: 13px;
    }

    .occasion-detail-item span:first-child {
        color: #2563eb;
    }

    /* Thanh tìm kiếm và lọc */
    .filter-box {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 20px;
        padding: 16px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .03);
    }

    .filter-box input,
    .filter-box select {
        padding: 10px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        background: white;
        min-width: 180px;
        font-size: 14px;
        color: #334155;
        box-sizing: border-box;
        outline: none;
        transition: .2s;
    }

    .filter-box input:focus,
    .filter-box select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, .1);
    }

    .btn-search,
    .btn-reset {
        border: none;
        padding: 10px 17px;
        border-radius: 7px;
        cursor: pointer;
        text-decoration: none;
        font-size: 14px;
        white-space: nowrap;
        transition: .2s;
    }

    .btn-search {
        background: #2563eb;
        color: white;
    }

    .btn-search:hover {
        background: #1d4ed8;
    }

    .btn-reset {
        background: #f1f5f9;
        color: #475569;
    }

    .btn-reset:hover {
        background: #e2e8f0;
    }

    .filter-box .btn-add {
        padding: 10px 17px;
    }

    /* Bảng sản phẩm */
    .table-wrap {
        overflow-x: auto;
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .03);
    }

    .product-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 950px;
    }

    .product-table th {
        background: #f1f5f9;
        color: #475569;
        font-size: 13px;
        font-weight: 700;
        padding: 15px 12px;
        text-align: left;
        white-space: nowrap;
        border-bottom: 1px solid #e2e8f0;
    }

    .product-table td {
        padding: 14px 12px;
        border-bottom: 1px solid #edf2f7;
        font-size: 13px;
        color: #475569;
        vertical-align: middle;
    }

    .product-table tbody tr:last-child td {
        border-bottom: none;
    }

    .product-table tr:hover td {
        background: #f8fbff;
    }

    .product-table td strong {
        color: #334155;
        font-weight: 600;
    }

    .product-image {
        width: 58px;
        height: 58px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
    }

    .no-image {
        width: 58px;
        height: 58px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f1f5f9;
        color: #94a3b8;
        border-radius: 8px;
        font-size: 11px;
        text-align: center;
    }

    .stock {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        background: #dcfce7;
        color: #15803d;
        font-size: 12px;
        font-weight: 700;
    }

    .stock-low {
        background: #fef3c7;
        color: #b45309;
    }

    .action-group {
        display: flex;
        gap: 7px;
        align-items: center;
    }

    .btn-edit,
    .btn-delete {
        display: inline-block;
        padding: 7px 11px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .btn-edit {
        background: #eff6ff;
        color: #2563eb;
        border: none;
    }

    .btn-edit:hover {
        background: #dbeafe;
    }

    .btn-delete {
        background: #fef2f2;
        color: #dc2626;
        border: none;
    }

    .btn-delete:hover {
        background: #fee2e2;
    }

    /* Thông báo */
    .alert-success,
    .alert-error {
        padding: 12px 16px;
        margin-bottom: 15px;
        border-radius: 7px;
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

    /* Phân trang */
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
        font-size: 13px;
        font-weight: 600;
        background: #f1f5f9;
        color: #475569;
        transition: .2s;
    }

    .pagination-custom a:hover {
        background: #dbeafe;
        color: #2563eb;
    }

    .pagination-custom .active {
        background: #2563eb;
        color: white;
    }

    .pagination-custom .disabled {
        opacity: .4;
    }

    /* Modal chung */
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
        max-width: 430px;
        max-height: 90vh;
        overflow-y: auto;
        background: white;
        border-radius: 11px;
        padding: 23px;
        box-shadow: 0 12px 35px rgba(15, 23, 42, .2);
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
    }

    .modal-header h3 {
        margin: 0;
        color: #263238;
        font-size: 19px;
        font-weight: 700;
    }

    .modal-box label {
        display: block;
        margin-bottom: 7px;
        color: #334155;
        font-weight: 600;
        font-size: 13px;
    }

    .modal-box input,
    .modal-box textarea,
    .modal-box select {
        width: 100%;
        box-sizing: border-box;
        padding: 11px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        font-size: 14px;
        margin-bottom: 7px;
        color: #334155;
        outline: none;
    }

    .modal-box input:focus,
    .modal-box textarea:focus,
    .modal-box select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, .1);
    }

    .modal-error {
        color: #dc2626;
        font-size: 13px;
        margin-bottom: 12px;
    }

    .modal-actions {
        display: flex;
        justify-content: flex-end;
        gap: 9px;
        margin-top: 18px;
    }

    .btn-cancel {
        background: #f1f5f9;
        color: #475569;
        border: none;
        border-radius: 7px;
        padding: 10px 15px;
        cursor: pointer;
        font-weight: 600;
    }

    .btn-cancel:hover {
        background: #e2e8f0;
    }

    .btn-save {
        background: #2563eb;
        color: white;
        border: none;
        border-radius: 7px;
        padding: 10px 17px;
        cursor: pointer;
        font-weight: 600;
    }

    .btn-save:hover {
        background: #1d4ed8;
    }

    /* Modal sản phẩm */
    .product-modal-box {
        width: 100%;
        max-width: 680px;
        max-height: 90vh;
        overflow-y: auto;
        background: white;
        border-radius: 11px;
        padding: 25px;
        box-shadow: 0 12px 35px rgba(15, 23, 42, .2);
    }

    .product-form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    .product-form-group {
        margin-bottom: 14px;
    }

    .product-form-group.full {
        grid-column: 1 / -1;
    }

    .product-modal-box label {
        display: block;
        margin-bottom: 7px;
        color: #334155;
        font-weight: 600;
        font-size: 13px;
    }

    .product-modal-box input,
    .product-modal-box select,
    .product-modal-box textarea {
        width: 100%;
        box-sizing: border-box;
        padding: 11px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        font-size: 14px;
        background: white;
        color: #334155;
        outline: none;
        transition: .2s;
    }

    .product-modal-box input:focus,
    .product-modal-box select:focus,
    .product-modal-box textarea:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, .1);
    }

    .product-modal-box textarea {
        min-height: 100px;
        resize: vertical;
    }

    .product-modal-box input[type="file"] {
        padding: 8px;
        background: #f8fafc;
    }

    .product-modal-box small {
        display: block;
        color: #94a3b8;
        margin-top: 5px;
        font-size: 12px;
    }

    /* Chọn dịp tặng */
    .occasion-checkbox-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 9px;
        padding: 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
    }

    .occasion-checkbox-item {
        display: flex !important;
        align-items: center;
        gap: 8px;
        margin: 0 !important;
        padding: 9px;
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        cursor: pointer;
        font-weight: normal !important;
        transition: .2s;
    }

    .occasion-checkbox-item:hover {
        border-color: #93c5fd;
        background: #f8fbff;
    }

    .occasion-checkbox-item input {
        width: auto !important;
        margin: 0;
        accent-color: #2563eb;
    }

    .occasion-checkbox-item span {
        color: #475569;
        font-size: 13px;
    }

    .occasion-empty {
        color: #94a3b8;
        font-size: 13px;
        padding: 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
    }

    /* Xem trước ảnh */
    .product-image-preview {
        position: relative;
        margin-top: 10px;
        padding: 12px;
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 8px;
        min-height: 40px;
    }

    .preview-image-wrap {
        position: relative;
        width: 130px;
        height: 130px;
    }

    .product-image-preview img {
        display: block;
        width: 130px;
        height: 130px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }

    .product-image-preview p {
        margin: 0;
        color: #94a3b8;
        font-size: 12px;
    }

    .btn-remove-preview {
        display: none;
        position: absolute;
        top: -9px;
        right: -9px;
        width: 26px;
        height: 26px;
        border: 2px solid white;
        border-radius: 50%;
        background: #dc2626;
        color: white;
        font-size: 19px;
        line-height: 1;
        cursor: pointer;
        align-items: center;
        justify-content: center;
        padding: 0;
        z-index: 5;
    }

    .btn-remove-preview:hover {
        background: #b91c1c;
    }

    @media (max-width: 600px) {
        .category-item {
            width: 100%;
            justify-content: space-between;
        }

        .product-form-grid {
            grid-template-columns: 1fr;
        }

        .product-form-group.full {
            grid-column: auto;
        }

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

        .occasion-checkbox-list {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="content product-page">

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    <div class="product-heading">
        <div>
            <h2>Quản lý sản phẩm</h2>
            <p>Quản lý thông tin và số lượng sản phẩm trong cửa hàng.</p>
        </div>
    </div>

    {{-- Quản lý danh mục --}}
    <div class="category-section">
        <div class="category-heading">
            <div>
                <h3>Danh mục sản phẩm</h3>
                <p>Thêm, sửa hoặc xóa các nhóm sản phẩm.</p>
            </div>

            <button type="button" class="btn-category-add" onclick="openAddModal()">
                + Thêm danh mục
            </button>
        </div>

        @if ($danhMucs->count())
            <div class="category-list">
                @foreach ($danhMucs as $danhMuc)
                    <div class="category-item">
                        <div class="category-info">
                            <span class="category-name">{{ $danhMuc->ten }}</span>
                            <span class="category-count">
                                {{ $danhMuc->san_phams_count ?? 0 }} sản phẩm
                            </span>
                        </div>

                        <div class="category-actions">
                            <button type="button"
                                    class="btn-category-edit"
                                    data-id="{{ $danhMuc->id }}"
                                    data-name="{{ $danhMuc->ten }}"
                                    onclick="openEditModal(this)">
                                Sửa
                            </button>

                            <form action="{{ route('admin.danh-muc.destroy', $danhMuc->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Bạn có chắc muốn xóa danh mục này?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn-category-delete">
                                    Xóa
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="category-empty">Chưa có danh mục nào.</div>
        @endif
    </div>

    {{-- Quản lý dịp tặng --}}
    <div class="category-section">
        <div class="category-heading">
            <div>
                <h3>Dịp tặng</h3>
                <p>Quản lý các dịp có thể áp dụng cho nhiều sản phẩm.</p>
            </div>

            <button type="button" class="btn-category-add" onclick="openAddOccasionModal()">
                + Thêm dịp tặng
            </button>
        </div>

        @if ($dipTangs->count())
            <div class="category-list">
                @foreach ($dipTangs as $dipTang)
                    <div class="category-item">
                        <div class="category-info">
                            <span class="category-name">{{ $dipTang->ten }}</span>

                            <span class="occasion-status {{ $dipTang->trang_thai ? 'occasion-active' : 'occasion-inactive' }}">
                                {{ $dipTang->trang_thai ? 'Đang hoạt động' : 'Đã ẩn' }}
                            </span>
                        </div>

                        <div class="category-actions">
                            <button type="button"
                                    class="btn-category-edit"
                                    data-id="{{ $dipTang->id }}"
                                    data-name="{{ $dipTang->ten }}"
                                    data-description="{{ $dipTang->mo_ta }}"
                                    data-status="{{ $dipTang->trang_thai }}"
                                    onclick="openEditOccasionModal(this)">
                                Sửa
                            </button>

                            <form action="{{ route('admin.dip-tang.destroy', $dipTang->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Bạn có chắc muốn xóa dịp tặng này? Các liên kết với sản phẩm cũng sẽ bị xóa.')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn-category-delete">
                                    Xóa
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="category-empty">Chưa có dịp tặng nào.</div>
        @endif
    </div>

    {{-- Tìm kiếm, lọc và thêm sản phẩm --}}
    <form method="GET"
          action="{{ route('admin.san-pham.index') }}"
          class="filter-box">

        <input type="text"
               name="keyword"
               value="{{ request('keyword') }}"
               placeholder="Nhập tên sản phẩm...">

        <select name="danh_muc_id">
            <option value="">Tất cả danh mục</option>

            @foreach ($danhMucs as $danhMuc)
                <option value="{{ $danhMuc->id }}"
                    @selected(request('danh_muc_id') == $danhMuc->id)>
                    {{ $danhMuc->ten }}
                </option>
            @endforeach
        </select>

        <select name="dip_tang_id">
            <option value="">Tất cả dịp tặng</option>

            @foreach ($dipTangs as $dipTang)
                <option value="{{ $dipTang->id }}"
                    @selected(request('dip_tang_id') == $dipTang->id)>
                    {{ $dipTang->ten }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="btn-search">Tìm kiếm</button>

        <a href="{{ route('admin.san-pham.index') }}" class="btn-reset">
            Đặt lại
        </a>

        <button type="button"
                class="btn-add"
                onclick="openProductAddModal()">
            + Thêm sản phẩm
        </button>
    </form>

    {{-- Bảng sản phẩm --}}
    <div class="table-wrap">
        <table class="product-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th>Danh mục</th>
                    <th>Dịp tặng</th>
                    <th>Giá bán</th>
                    <th>Tồn kho</th>
                    <th>Thao tác</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($sanPhams as $sanPham)
                    <tr>
                        <td>{{ $sanPham->id }}</td>

                        <td>
                            @if ($sanPham->anh)
                                <img
                                    src="{{ str_starts_with($sanPham->anh, 'images/') ? asset($sanPham->anh) : asset('storage/' . $sanPham->anh) }}"
                                    alt="{{ $sanPham->ten }}"
                                    class="product-image"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                                <div class="no-image" style="display:none;">
                                    Không có ảnh
                                </div>
                            @else
                                <div class="no-image">Không có ảnh</div>
                            @endif
                        </td>

                        <td><strong>{{ $sanPham->ten }}</strong></td>

                        <td>{{ $sanPham->danhMuc?->ten ?? 'Chưa phân loại' }}</td>

                        {{-- Hiển thị số lượng dịp tặng --}}
                        <td>
                            @if ($sanPham->dipTangs->count())
                                <button type="button"
                                        class="occasion-count-btn"
                                        onclick="openOccasionDetail(this)"
                                        data-occasions="{{ $sanPham->dipTangs->pluck('ten')->toJson() }}"
                                        aria-label="Xem danh sách dịp tặng">
                                    <svg viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="1.8"
                                         stroke-linecap="round"
                                         stroke-linejoin="round">
                                        <path d="M20.59 13.41 11 3.83A2 2 0 0 0 9.59 3H4a1 1 0 0 0-1 1v5.59A2 2 0 0 0 3.59 11l9.58 9.59a2 2 0 0 0 2.83 0l4.59-4.59a2 2 0 0 0 0-2.59Z"/>
                                        <circle cx="7.5" cy="7.5" r=".8" fill="currentColor"/>
                                    </svg>

                                    {{ $sanPham->dipTangs->count() }} dịp
                                </button>
                            @else
                                <span class="occasion-count-empty">0 dịp</span>
                            @endif
                        </td>

                        <td>{{ number_format($sanPham->gia, 0, ',', '.') }} đ</td>

                        <td>
                            <span class="stock {{ $sanPham->ton_kho < 5 ? 'stock-low' : '' }}">
                                {{ $sanPham->ton_kho }}
                            </span>
                        </td>

                        <td>
                            <div class="action-group">
                                <button type="button"
                                        class="btn-edit"
                                        data-id="{{ $sanPham->id }}"
                                        data-name="{{ $sanPham->ten }}"
                                        data-category="{{ $sanPham->danh_muc_id }}"
                                        data-price="{{ $sanPham->gia }}"
                                        data-stock="{{ $sanPham->ton_kho }}"
                                        data-description="{{ $sanPham->mo_ta }}"
                                        data-image="{{ $sanPham->anh ? (str_starts_with($sanPham->anh, 'images/') ? asset($sanPham->anh) : asset('storage/' . $sanPham->anh)) : '' }}"
                                        data-occasions="{{ $sanPham->dipTangs->pluck('id')->implode(',') }}"
                                        onclick="openProductEditModal(this)">
                                    Sửa
                                </button>

                                <form action="{{ route('admin.san-pham.destroy', $sanPham->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-delete">Xóa</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align:center;padding:30px;color:#94a3b8;">
                            Không tìm thấy sản phẩm nào.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Phân trang --}}
    @if ($sanPhams->hasPages())
        <div class="pagination-custom">
            @if ($sanPhams->onFirstPage())
                <span class="disabled">‹</span>
            @else
                <a href="{{ $sanPhams->previousPageUrl() }}">‹</a>
            @endif

            @foreach ($sanPhams->getUrlRange(1, $sanPhams->lastPage()) as $page => $url)
                @if ($page == $sanPhams->currentPage())
                    <span class="active">{{ $page }}</span>
                @else
                    <a href="{{ $url }}">{{ $page }}</a>
                @endif
            @endforeach

            @if ($sanPhams->hasMorePages())
                <a href="{{ $sanPhams->nextPageUrl() }}">›</a>
            @else
                <span class="disabled">›</span>
            @endif
        </div>
    @endif

</div>

{{-- Popup xem danh sách dịp tặng --}}
<div class="occasion-detail-overlay" id="occasionDetailModal">
    <div class="occasion-detail-box">
        <div class="occasion-detail-header">
            <h3>Các dịp tặng áp dụng</h3>

            <button type="button"
                    class="occasion-detail-close"
                    onclick="closeOccasionDetail()"
                    aria-label="Đóng">
                ×
            </button>
        </div>

        <div class="occasion-detail-list" id="occasionDetailList"></div>
    </div>
</div>

{{-- Popup thêm / sửa sản phẩm --}}
<div class="modal-overlay" id="productModal">
    <div class="product-modal-box">
        <div class="modal-header">
            <h3 id="productModalTitle">Thêm sản phẩm</h3>
        </div>

        <form id="productForm"
              action="{{ route('admin.san-pham.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <input type="hidden" name="product_form" id="product_form" value="product_create">
            <input type="hidden" name="product_id" id="product_id">
            <input type="hidden" name="remove_anh" id="remove_anh" value="0">

            <input type="hidden"
                   name="_method"
                   id="product_method"
                   value="PUT"
                   disabled>

            <div class="product-form-grid">

                <div class="product-form-group full">
                    <label for="product_name">Tên sản phẩm</label>

                    <input type="text"
                           id="product_name"
                           name="ten"
                           value="{{ old('product_form') ? old('ten') : '' }}"
                           placeholder="Nhập tên sản phẩm"
                           maxlength="200"
                           required>

                    @if ($errors->has('ten') && str_starts_with(old('product_form', ''), 'product_'))
                        <div class="modal-error">{{ $errors->first('ten') }}</div>
                    @endif
                </div>

                <div class="product-form-group">
                    <label for="product_category">Danh mục</label>

                    <select name="danh_muc_id" id="product_category" required>
                        <option value="">-- Chọn danh mục --</option>

                        @foreach ($danhMucs as $danhMuc)
                            <option value="{{ $danhMuc->id }}"
                                @selected(old('danh_muc_id') == $danhMuc->id)>
                                {{ $danhMuc->ten }}
                            </option>
                        @endforeach
                    </select>

                    @if ($errors->has('danh_muc_id') && str_starts_with(old('product_form', ''), 'product_'))
                        <div class="modal-error">{{ $errors->first('danh_muc_id') }}</div>
                    @endif
                </div>

                <div class="product-form-group">
                    <label for="product_price">Giá bán (VNĐ)</label>

                    <input type="number"
                           id="product_price"
                           name="gia"
                           value="{{ old('gia') }}"
                           min="1000"
                           step="1"
                           placeholder="Ví dụ: 150000"
                           required>

                    @if ($errors->has('gia') && str_starts_with(old('product_form', ''), 'product_'))
                        <div class="modal-error">{{ $errors->first('gia') }}</div>
                    @endif
                </div>

                <div class="product-form-group">
                    <label for="product_stock">Số lượng tồn kho</label>

                    <input type="number"
                           id="product_stock"
                           name="ton_kho"
                           value="{{ old('ton_kho', 0) }}"
                           min="0"
                           step="1"
                           required>

                    @if ($errors->has('ton_kho') && str_starts_with(old('product_form', ''), 'product_'))
                        <div class="modal-error">{{ $errors->first('ton_kho') }}</div>
                    @endif
                </div>

                {{-- Chọn nhiều dịp tặng --}}
                <div class="product-form-group full">
                    <label>Dịp tặng áp dụng</label>

                    @if ($dipTangs->where('trang_thai', 1)->count())
                        <div class="occasion-checkbox-list">
                            @foreach ($dipTangs->where('trang_thai', 1) as $dipTang)
                                <label class="occasion-checkbox-item">
                                    <input type="checkbox"
                                           name="dip_tang_ids[]"
                                           value="{{ $dipTang->id }}"
                                           @checked(in_array($dipTang->id, old('dip_tang_ids', [])))>

                                    <span>{{ $dipTang->ten }}</span>
                                </label>
                            @endforeach
                        </div>
                    @else
                        <div class="occasion-empty">
                            Chưa có dịp tặng đang hoạt động. Bạn có thể thêm dịp tặng ở khu vực quản lý phía trên.
                        </div>
                    @endif

                    <small>Có thể chọn nhiều dịp tặng cho cùng một sản phẩm.</small>

                    @if ($errors->has('dip_tang_ids'))
                        <div class="modal-error">{{ $errors->first('dip_tang_ids') }}</div>
                    @endif

                    @if ($errors->has('dip_tang_ids.*'))
                        <div class="modal-error">{{ $errors->first('dip_tang_ids.*') }}</div>
                    @endif
                </div>

                <div class="product-form-group">
                    <label for="product_image">Ảnh sản phẩm</label>

                    <input type="file"
                           id="product_image"
                           name="anh"
                           accept=".jpg,.jpeg,.png,.webp">

                    <small>Chấp nhận JPG, PNG, WEBP. Tối đa 2MB.</small>

                    <div class="product-image-preview">
                        <div class="preview-image-wrap" id="previewImageWrap" style="display:none;">
                            <img id="productImagePreview" src="" alt="Ảnh xem trước">

                            <button type="button"
                                    class="btn-remove-preview"
                                    id="removeProductImage"
                                    aria-label="Xóa ảnh">
                                ×
                            </button>
                        </div>

                        <p id="productImageMessage">Chưa có ảnh được chọn.</p>
                    </div>

                    @if ($errors->has('anh') && str_starts_with(old('product_form', ''), 'product_'))
                        <div class="modal-error">{{ $errors->first('anh') }}</div>
                    @endif
                </div>

                <div class="product-form-group full">
                    <label for="product_description">Mô tả sản phẩm</label>

                    <textarea id="product_description"
                              name="mo_ta"
                              placeholder="Nhập mô tả sản phẩm...">{{ old('mo_ta') }}</textarea>

                    @if ($errors->has('mo_ta') && str_starts_with(old('product_form', ''), 'product_'))
                        <div class="modal-error">{{ $errors->first('mo_ta') }}</div>
                    @endif
                </div>

            </div>

            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeProductModal()">
                    Hủy
                </button>

                <button type="submit" class="btn-save" id="productSubmitButton">
                    Lưu sản phẩm
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal thêm danh mục --}}
<div class="modal-overlay" id="addCategoryModal">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Thêm danh mục</h3>
        </div>

        <form action="{{ route('admin.danh-muc.store') }}" method="POST">
            @csrf

            <input type="hidden" name="modal_mode" value="create">

            <label for="new_category_name">Tên danh mục</label>

            <input type="text"
                   id="new_category_name"
                   name="ten"
                   value="{{ old('modal_mode') === 'create' ? old('ten') : '' }}"
                   placeholder="Ví dụ: Quà sinh nhật"
                   maxlength="100"
                   required>

            @if ($errors->has('ten') && old('modal_mode') === 'create')
                <div class="modal-error">{{ $errors->first('ten') }}</div>
            @endif

            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeModals()">Hủy</button>
                <button type="submit" class="btn-save">Lưu danh mục</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal sửa danh mục --}}
<div class="modal-overlay" id="editCategoryModal">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Sửa danh mục</h3>
        </div>

        <form id="editCategoryForm" method="POST">
            @csrf
            @method('PUT')

            <input type="hidden" name="modal_mode" value="edit">
            <input type="hidden" name="edit_id" id="edit_category_id">

            <label for="edit_category_name">Tên danh mục</label>

            <input type="text"
                   id="edit_category_name"
                   name="ten"
                   value="{{ old('modal_mode') === 'edit' ? old('ten') : '' }}"
                   placeholder="Nhập tên danh mục"
                   maxlength="100"
                   required>

            @if ($errors->has('ten') && old('modal_mode') === 'edit')
                <div class="modal-error">{{ $errors->first('ten') }}</div>
            @endif

            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeModals()">Hủy</button>
                <button type="submit" class="btn-save">Cập nhật</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal thêm dịp tặng --}}
<div class="modal-overlay" id="addOccasionModal">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Thêm dịp tặng</h3>
        </div>

        <form action="{{ route('admin.dip-tang.store') }}" method="POST">
            @csrf

            <input type="hidden" name="modal_mode" value="dip_tang_create">

            <label for="new_occasion_name">Tên dịp tặng</label>

            <input type="text"
                   id="new_occasion_name"
                   name="ten"
                   value="{{ old('modal_mode') === 'dip_tang_create' ? old('ten') : '' }}"
                   placeholder="Ví dụ: Sinh nhật"
                   maxlength="100"
                   required>

            @if ($errors->has('ten') && old('modal_mode') === 'dip_tang_create')
                <div class="modal-error">{{ $errors->first('ten') }}</div>
            @endif

            <label for="new_occasion_description">Mô tả</label>

            <textarea id="new_occasion_description"
                      name="mo_ta"
                      placeholder="Mô tả dịp tặng...">{{ old('modal_mode') === 'dip_tang_create' ? old('mo_ta') : '' }}</textarea>

            @if ($errors->has('mo_ta') && old('modal_mode') === 'dip_tang_create')
                <div class="modal-error">{{ $errors->first('mo_ta') }}</div>
            @endif

            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeModals()">Hủy</button>
                <button type="submit" class="btn-save">Lưu dịp tặng</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal sửa dịp tặng --}}
<div class="modal-overlay" id="editOccasionModal">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Sửa dịp tặng</h3>
        </div>

        <form id="editOccasionForm" method="POST">
            @csrf
            @method('PUT')

            <input type="hidden" name="modal_mode" value="dip_tang_edit">
            <input type="hidden" name="occasion_id" id="edit_occasion_id">

            <label for="edit_occasion_name">Tên dịp tặng</label>

            <input type="text"
                   id="edit_occasion_name"
                   name="ten"
                   value="{{ old('modal_mode') === 'dip_tang_edit' ? old('ten') : '' }}"
                   placeholder="Nhập tên dịp tặng"
                   maxlength="100"
                   required>

            @if ($errors->has('ten') && old('modal_mode') === 'dip_tang_edit')
                <div class="modal-error">{{ $errors->first('ten') }}</div>
            @endif

            <label for="edit_occasion_description">Mô tả</label>

            <textarea id="edit_occasion_description"
                      name="mo_ta"
                      placeholder="Mô tả dịp tặng...">{{ old('modal_mode') === 'dip_tang_edit' ? old('mo_ta') : '' }}</textarea>

            @if ($errors->has('mo_ta') && old('modal_mode') === 'dip_tang_edit')
                <div class="modal-error">{{ $errors->first('mo_ta') }}</div>
            @endif

            <label for="edit_occasion_status">Trạng thái</label>

            <select name="trang_thai" id="edit_occasion_status" required>
                <option value="1" @selected(old('trang_thai', '1') == '1')>Đang hoạt động</option>
                <option value="0" @selected(old('trang_thai') == '0')>Đã ẩn</option>
            </select>

            @if ($errors->has('trang_thai') && old('modal_mode') === 'dip_tang_edit')
                <div class="modal-error">{{ $errors->first('trang_thai') }}</div>
            @endif

            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeModals()">Hủy</button>
                <button type="submit" class="btn-save">Cập nhật</button>
            </div>
        </form>
    </div>
</div>

<script>
    // Popup xem danh sách dịp tặng
    const occasionDetailModal = document.getElementById('occasionDetailModal');
    const occasionDetailList = document.getElementById('occasionDetailList');

    function openOccasionDetail(button) {
        let occasions = [];

        try {
            occasions = JSON.parse(button.dataset.occasions || '[]');
        } catch (error) {
            occasions = [];
        }

        occasionDetailList.innerHTML = '';

        occasions.forEach(function(name) {
            const item = document.createElement('div');
            item.className = 'occasion-detail-item';

            const icon = document.createElement('span');
            icon.textContent = '◆';

            const text = document.createElement('span');
            text.textContent = name;

            item.appendChild(icon);
            item.appendChild(text);

            occasionDetailList.appendChild(item);
        });

        occasionDetailModal.classList.add('show');
    }

    function closeOccasionDetail() {
        occasionDetailModal.classList.remove('show');
    }

    occasionDetailModal.addEventListener('click', function(event) {
        if (event.target === occasionDetailModal) {
            closeOccasionDetail();
        }
    });

    // Modal danh mục
    const addModal = document.getElementById('addCategoryModal');
    const editModal = document.getElementById('editCategoryModal');

    // Modal dịp tặng
    const addOccasionModal = document.getElementById('addOccasionModal');
    const editOccasionModal = document.getElementById('editOccasionModal');

    function openAddModal() {
        closeModals();
        addModal.classList.add('show');
        document.getElementById('new_category_name').focus();
    }

    function openEditModal(button) {
        closeModals();

        const id = button.dataset.id;
        const name = button.dataset.name;

        document.getElementById('edit_category_id').value = id;
        document.getElementById('edit_category_name').value = name;

        const updateUrl = @json(route('admin.danh-muc.update', ['danh_muc' => '__ID__']));

        document.getElementById('editCategoryForm').action =
            updateUrl.replace('__ID__', id);

        editModal.classList.add('show');
        document.getElementById('edit_category_name').focus();
    }

    function openAddOccasionModal() {
        closeModals();
        addOccasionModal.classList.add('show');
        document.getElementById('new_occasion_name').focus();
    }

    function openEditOccasionModal(button) {
        closeModals();

        const id = button.dataset.id;

        document.getElementById('edit_occasion_id').value = id;
        document.getElementById('edit_occasion_name').value = button.dataset.name;
        document.getElementById('edit_occasion_description').value =
            button.dataset.description || '';
        document.getElementById('edit_occasion_status').value =
            button.dataset.status;

        const updateUrl = @json(route('admin.dip-tang.update', ['dip_tang' => '__ID__']));

        document.getElementById('editOccasionForm').action =
            updateUrl.replace('__ID__', id);

        editOccasionModal.classList.add('show');
        document.getElementById('edit_occasion_name').focus();
    }

    function closeModals() {
        addModal.classList.remove('show');
        editModal.classList.remove('show');
        addOccasionModal.classList.remove('show');
        editOccasionModal.classList.remove('show');
    }

    [addModal, editModal, addOccasionModal, editOccasionModal].forEach(function(modal) {
        modal.addEventListener('click', function(event) {
            if (event.target === modal) {
                closeModals();
            }
        });
    });

    // Modal sản phẩm
    const productModal = document.getElementById('productModal');
    const productForm = document.getElementById('productForm');

    const productImageInput = document.getElementById('product_image');
    const productImagePreview = document.getElementById('productImagePreview');
    const productImageMessage = document.getElementById('productImageMessage');
    const previewImageWrap = document.getElementById('previewImageWrap');
    const removeProductImageButton = document.getElementById('removeProductImage');
    const removeAnhInput = document.getElementById('remove_anh');

    let previewObjectUrl = null;

    function clearPreviewObjectUrl() {
        if (previewObjectUrl) {
            URL.revokeObjectURL(previewObjectUrl);
            previewObjectUrl = null;
        }
    }

    function showProductImage(imageUrl) {
        if (imageUrl) {
            productImagePreview.src = imageUrl;
            previewImageWrap.style.display = 'block';
            productImageMessage.style.display = 'none';
            removeProductImageButton.style.display = 'flex';
        } else {
            productImagePreview.src = '';
            previewImageWrap.style.display = 'none';
            productImageMessage.style.display = 'block';
            removeProductImageButton.style.display = 'none';
        }
    }

    // Xóa ảnh tại góc ảnh xem trước
    removeProductImageButton.addEventListener('click', function() {
        clearPreviewObjectUrl();

        productImageInput.value = '';
        removeAnhInput.value = '1';

        showProductImage('');
        productImageMessage.textContent = 'Ảnh sẽ bị xóa khi bạn cập nhật sản phẩm.';
    });

    // Chọn ảnh mới
    productImageInput.addEventListener('change', function() {
        clearPreviewObjectUrl();

        const file = this.files[0];

        if (file) {
            removeAnhInput.value = '0';

            previewObjectUrl = URL.createObjectURL(file);
            showProductImage(previewObjectUrl);
        } else {
            showProductImage('');
        }
    });

    // Chọn checkbox dịp tặng
    function clearOccasionCheckboxes() {
        document.querySelectorAll('input[name="dip_tang_ids[]"]').forEach(function(checkbox) {
            checkbox.checked = false;
        });
    }

    function selectOccasionCheckboxes(ids) {
        clearOccasionCheckboxes();

        ids.forEach(function(id) {
            const checkbox = document.querySelector(
                'input[name="dip_tang_ids[]"][value="' + id + '"]'
            );

            if (checkbox) {
                checkbox.checked = true;
            }
        });
    }

    // Mở popup thêm sản phẩm
    function openProductAddModal() {
        productForm.reset();

        clearPreviewObjectUrl();
        showProductImage('');
        clearOccasionCheckboxes();

        removeAnhInput.value = '0';
        productImageMessage.textContent = 'Chưa có ảnh được chọn.';

        productForm.action = @json(route('admin.san-pham.store'));

        document.getElementById('productModalTitle').textContent = 'Thêm sản phẩm';
        document.getElementById('productSubmitButton').textContent = 'Lưu sản phẩm';

        document.getElementById('product_form').value = 'product_create';
        document.getElementById('product_id').value = '';

        document.getElementById('product_method').disabled = true;
        document.getElementById('product_stock').value = 0;

        productModal.classList.add('show');
        document.getElementById('product_name').focus();
    }

    // Mở popup sửa sản phẩm
    function openProductEditModal(button) {
        productForm.reset();

        clearPreviewObjectUrl();
        clearOccasionCheckboxes();

        const id = button.dataset.id;

        const updateUrl = @json(route('admin.san-pham.update', ['san_pham' => '__ID__']));

        productForm.action = updateUrl.replace('__ID__', id);

        document.getElementById('productModalTitle').textContent = 'Sửa sản phẩm';
        document.getElementById('productSubmitButton').textContent = 'Cập nhật sản phẩm';

        document.getElementById('product_form').value = 'product_edit';
        document.getElementById('product_id').value = id;

        document.getElementById('product_name').value = button.dataset.name;
        document.getElementById('product_category').value = button.dataset.category;
        document.getElementById('product_price').value = button.dataset.price;
        document.getElementById('product_stock').value = button.dataset.stock;

        document.getElementById('product_description').value =
            button.dataset.description || '';

        document.getElementById('product_method').disabled = false;

        removeAnhInput.value = '0';

        showProductImage(button.dataset.image || '');

        if (!button.dataset.image) {
            productImageMessage.textContent = 'Sản phẩm hiện chưa có ảnh.';
        }

        const occasionIds = button.dataset.occasions
            ? button.dataset.occasions.split(',')
            : [];

        selectOccasionCheckboxes(occasionIds);

        productModal.classList.add('show');
        document.getElementById('product_name').focus();
    }

    function closeProductModal() {
        productModal.classList.remove('show');
    }

    productModal.addEventListener('click', function(event) {
        if (event.target === productModal) {
            closeProductModal();
        }
    });

    // Mở lại popup danh mục nếu xác thực bị lỗi
    @if ($errors->has('ten') && old('modal_mode') === 'create')
        openAddModal();
    @elseif ($errors->has('ten') && old('modal_mode') === 'edit' && old('edit_id'))
        (function() {
            const id = @json(old('edit_id'));
            const updateUrl = @json(route('admin.danh-muc.update', ['danh_muc' => '__ID__']));

            document.getElementById('edit_category_id').value = id;
            document.getElementById('editCategoryForm').action =
                updateUrl.replace('__ID__', id);

            editModal.classList.add('show');
        })();
    @endif

    // Mở lại popup dịp tặng nếu xác thực bị lỗi
    @if (old('modal_mode') === 'dip_tang_create' && $errors->any())
        openAddOccasionModal();
    @elseif (old('modal_mode') === 'dip_tang_edit' && $errors->any())
        (function() {
            const id = @json(old('occasion_id'));
            const updateUrl = @json(route('admin.dip-tang.update', ['dip_tang' => '__ID__']));

            document.getElementById('edit_occasion_id').value = id;
            document.getElementById('editOccasionForm').action =
                updateUrl.replace('__ID__', id);

            editOccasionModal.classList.add('show');
        })();
    @endif

    // Mở lại popup sản phẩm nếu xác thực bị lỗi
    @if ($errors->any() && str_starts_with(old('product_form', ''), 'product_'))
        (function() {
            const formType = @json(old('product_form'));
            const id = @json(old('product_id'));

            const isEdit = formType === 'product_edit';

            if (isEdit) {
                const updateUrl = @json(route('admin.san-pham.update', ['san_pham' => '__ID__']));
                productForm.action = updateUrl.replace('__ID__', id);
            } else {
                productForm.action = @json(route('admin.san-pham.store'));
            }

            document.getElementById('productModalTitle').textContent =
                isEdit ? 'Sửa sản phẩm' : 'Thêm sản phẩm';

            document.getElementById('productSubmitButton').textContent =
                isEdit ? 'Cập nhật sản phẩm' : 'Lưu sản phẩm';

            document.getElementById('product_form').value = formType;
            document.getElementById('product_id').value = id || '';
            document.getElementById('product_method').disabled = !isEdit;

            removeAnhInput.value = '0';

            productModal.classList.add('show');
        })();
    @endif
</script>

@endsection
