
@extends('layouts.app')

@section('title', 'Quản lý tồn kho')

@section('content')

<style>
    .inventory-page {
        color: #263238;
    }

    .inventory-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        margin-bottom: 22px;
    }

    .inventory-heading h2 {
        margin: 0 0 5px;
        font-size: 25px;
        font-weight: 700;
    }

    .inventory-heading p {
        margin: 0;
        color: #718096;
        font-size: 14px;
    }

    .inventory-actions {
        display: flex;
        gap: 9px;
        flex-wrap: wrap;
    }

    .inv-btn {
        border: none;
        border-radius: 8px;
        padding: 10px 15px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: .2s;
    }

    .inv-btn:hover {
        opacity: .88;
        transform: translateY(-1px);
    }

    .inv-btn-primary {
        background: #2563eb;
        color: white;
    }

    .inv-btn-success {
        background: #059669;
        color: white;
    }

    .inv-btn-warning {
        background: #f59e0b;
        color: white;
    }

    .inv-btn-light {
        background: #eef2f7;
        color: #475569;
    }

    .inventory-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 22px;
    }

    .inventory-stat {
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 12px;
        padding: 18px;
        box-shadow: 0 2px 8px rgba(0,0,0,.025);
    }

    .inventory-stat-label {
        color: #718096;
        font-size: 13px;
        margin-bottom: 10px;
    }

    .inventory-stat-value {
        font-size: 27px;
        font-weight: 750;
        line-height: 1.2;
    }

    .inventory-stat-note {
        color: #94a3b8;
        font-size: 12px;
        margin-top: 7px;
    }

    .stat-blue { color: #2563eb; }
    .stat-green { color: #059669; }
    .stat-orange { color: #d97706; }
    .stat-red { color: #dc2626; }

    .inventory-panel {
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 12px;
        overflow: hidden;
    }

    .inventory-panel-heading {
        padding: 18px 20px;
        border-bottom: 1px solid #edf0f4;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .inventory-panel-heading h3 {
        margin: 0;
        font-size: 17px;
        font-weight: 700;
    }

    .inventory-filter {
        padding: 16px 20px;
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        border-bottom: 1px solid #edf0f4;
    }

    .inventory-filter input,
    .inventory-filter select {
        height: 40px;
        border: 1px solid #dce3eb;
        border-radius: 7px;
        padding: 0 12px;
        outline: none;
        font-size: 13px;
        background: white;
    }

    .inventory-filter input {
        flex: 1;
        min-width: 200px;
    }

    .inventory-filter input:focus,
    .inventory-filter select:focus,
    .inv-form-control:focus {
        border-color: #60a5fa;
        box-shadow: 0 0 0 3px rgba(59,130,246,.1);
    }

    .inventory-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .inventory-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .inventory-table th {
        background: #f8fafc;
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
        text-align: left;
        padding: 13px 15px;
        white-space: nowrap;
    }

    .inventory-table td {
        padding: 14px 15px;
        border-top: 1px solid #edf0f4;
        font-size: 13px;
        vertical-align: middle;
    }

    .inventory-table tbody tr:hover {
        background: #fafcff;
    }

    .inventory-product {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 220px;
    }

    .inventory-product img,
    .inventory-no-image {
        width: 50px;
        height: 50px;
        border-radius: 8px;
        object-fit: cover;
        flex-shrink: 0;
        background: #f1f5f9;
    }

    .inventory-no-image {
        display: flex;
        align-items: center;
        justify-content: center;
        color: #94a3b8;
        font-size: 20px;
    }

    .inventory-product-name {
        font-weight: 650;
        color: #334155;
        max-width: 230px;
    }

    .inventory-product-id {
        color: #94a3b8;
        font-size: 11px;
        margin-top: 3px;
    }

    .inventory-quantity {
        font-size: 15px;
        font-weight: 750;
    }

    .inventory-status {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-good {
        background: #dcfce7;
        color: #15803d;
    }

    .status-low {
        background: #fef3c7;
        color: #b45309;
    }

    .status-out {
        background: #fee2e2;
        color: #b91c1c;
    }

    .inventory-row-actions {
        display: flex;
        gap: 6px;
        white-space: nowrap;
    }

    .inventory-mini-btn {
        border: none;
        border-radius: 6px;
        padding: 7px 9px;
        font-size: 11px;
        font-weight: 650;
        cursor: pointer;
    }

    .mini-add {
        background: #dcfce7;
        color: #15803d;
    }

    .mini-edit {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .inventory-empty {
        text-align: center;
        color: #94a3b8;
        padding: 45px 15px !important;
    }

    /* PHÂN TRANG */

    .inventory-pagination {
        padding: 18px 20px;
        border-top: 1px solid #edf0f4;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .inventory-pagination a,
    .inventory-pagination span {
        min-width: 34px;
        height: 34px;
        padding: 0 10px;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        box-sizing: border-box;
    }

    .inventory-pagination a {
        background: #f1f5f9;
        color: #475569;
        transition: .2s;
    }

    .inventory-pagination a:hover {
        background: #dbeafe;
        color: #2563eb;
    }

    .inventory-pagination .active {
        background: #2563eb;
        color: white;
    }

    .inventory-pagination .disabled {
        background: #f1f5f9;
        color: #cbd5e1;
        cursor: not-allowed;
    }

    .inventory-pagination .dots {
        background: transparent;
        color: #94a3b8;
    }

    .inventory-alert {
        padding: 12px 15px;
        border-radius: 8px;
        margin-bottom: 16px;
        font-size: 13px;
    }

    .inventory-alert-success {
        color: #166534;
        background: #dcfce7;
        border: 1px solid #bbf7d0;
    }

    .inventory-alert-error {
        color: #991b1b;
        background: #fee2e2;
        border: 1px solid #fecaca;
    }

    /* MODAL */

    .inventory-modal {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 9999;
        background: rgba(15,23,42,.55);
        align-items: center;
        justify-content: center;
        padding: 15px;
    }

    .inventory-modal.show {
        display: flex;
    }

    .inventory-modal-content {
        background: white;
        width: 100%;
        max-width: 470px;
        border-radius: 13px;
        box-shadow: 0 15px 50px rgba(0,0,0,.2);
        overflow: hidden;
        animation: inventoryModalIn .2s ease;
    }

    @keyframes inventoryModalIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .inventory-modal-header {
        padding: 17px 20px;
        border-bottom: 1px solid #edf0f4;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .inventory-modal-header h3 {
        font-size: 17px;
        font-weight: 700;
        margin: 0;
    }

    .inventory-modal-close {
        border: none;
        background: transparent;
        font-size: 24px;
        color: #94a3b8;
        cursor: pointer;
        line-height: 1;
    }

    .inventory-modal-body {
        padding: 20px;
    }

    .inv-form-group {
        margin-bottom: 15px;
    }

    .inv-form-group label {
        display: block;
        font-size: 13px;
        font-weight: 650;
        color: #475569;
        margin-bottom: 7px;
    }

    .inv-form-control {
        width: 100%;
        height: 42px;
        border: 1px solid #dce3eb;
        border-radius: 7px;
        padding: 0 12px;
        font-size: 13px;
        outline: none;
        background: white;
    }

    .inv-form-help {
        font-size: 11px;
        color: #94a3b8;
        margin-top: 5px;
    }

    .inventory-modal-footer {
        padding: 14px 20px;
        border-top: 1px solid #edf0f4;
        display: flex;
        justify-content: flex-end;
        gap: 8px;
    }

    .inventory-current-stock {
        background: #f1f5f9;
        border-radius: 7px;
        padding: 11px 13px;
        margin-bottom: 15px;
        font-size: 13px;
        color: #475569;
    }

    @media (max-width: 900px) {
        .inventory-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 550px) {
        .inventory-stats {
            grid-template-columns: 1fr 1fr;
            gap: 9px;
        }

        .inventory-stat {
            padding: 13px;
        }

        .inventory-stat-value {
            font-size: 22px;
        }

        .inventory-heading h2 {
            font-size: 21px;
        }
    }
</style>

<div class="inventory-page">

    <!-- TIÊU ĐỀ -->
    <div class="inventory-heading">
        <div>
            <h2>Quản lý tồn kho</h2>
            <p>Theo dõi số lượng sản phẩm, nhập hàng và điều chỉnh tồn kho.</p>
        </div>

        <div class="inventory-actions">
            <a href="{{ route('admin.ton-kho.lich-su') }}"
               class="inv-btn inv-btn-light">
                ↻ Lịch sử kho
            </a>

            <button type="button"
                    class="inv-btn inv-btn-success"
                    onclick="openInventoryModal('nhap')">
                + Nhập hàng
            </button>

            <button type="button"
                    class="inv-btn inv-btn-primary"
                    onclick="openInventoryModal('dieuchinh')">
                Điều chỉnh kho
            </button>
        </div>
    </div>

    <!-- THÔNG BÁO -->
    @if(session('success'))
        <div class="inventory-alert inventory-alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="inventory-alert inventory-alert-error">
            <strong>Không thể thực hiện thao tác:</strong>

            <ul style="margin:7px 0 0 18px;padding:0;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- THỐNG KÊ -->
    <div class="inventory-stats">

        <div class="inventory-stat">
            <div class="inventory-stat-label">Tổng sản phẩm</div>

            <div class="inventory-stat-value stat-blue">
                {{ number_format($tongSanPham) }}
            </div>

            <div class="inventory-stat-note">
                Số mặt hàng đang quản lý
            </div>
        </div>

        <div class="inventory-stat">
            <div class="inventory-stat-label">Tổng số lượng tồn</div>

            <div class="inventory-stat-value stat-green">
                {{ number_format($tongTonKho) }}
            </div>

            <div class="inventory-stat-note">
                Tổng đơn vị sản phẩm trong kho
            </div>
        </div>

        <div class="inventory-stat">
            <div class="inventory-stat-label">Sản phẩm sắp hết</div>

            <div class="inventory-stat-value stat-orange">
                {{ number_format($sanPhamSapHet) }}
            </div>

            <div class="inventory-stat-note">
                Còn từ 1 đến 10 sản phẩm
            </div>
        </div>

        <div class="inventory-stat">
            <div class="inventory-stat-label">Sản phẩm hết hàng</div>

            <div class="inventory-stat-value stat-red">
                {{ number_format($sanPhamHetHang) }}
            </div>

            <div class="inventory-stat-note">
                Tồn kho bằng 0
            </div>
        </div>

    </div>

    <!-- DANH SÁCH TỒN KHO -->
    <div class="inventory-panel">

        <div class="inventory-panel-heading">
            <h3>Danh sách tồn kho</h3>

            <span style="font-size:12px;color:#94a3b8;">
                {{ $sanPhams->total() }} sản phẩm
            </span>
        </div>

        <!-- BỘ LỌC -->
        <form method="GET"
              action="{{ route('admin.ton-kho.index') }}"
              class="inventory-filter">

            <input type="text"
                   name="keyword"
                   value="{{ request('keyword') }}"
                   placeholder="Tìm theo tên sản phẩm...">

            <select name="trang_thai">
                <option value="">Tất cả tình trạng</option>

                <option value="con_hang"
                    {{ request('trang_thai') === 'con_hang' ? 'selected' : '' }}>
                    Còn hàng
                </option>

                <option value="sap_het"
                    {{ request('trang_thai') === 'sap_het' ? 'selected' : '' }}>
                    Sắp hết hàng
                </option>

                <option value="het_hang"
                    {{ request('trang_thai') === 'het_hang' ? 'selected' : '' }}>
                    Hết hàng
                </option>
            </select>

            <button type="submit" class="inv-btn inv-btn-primary">
                Tìm kiếm
            </button>

            <a href="{{ route('admin.ton-kho.index') }}"
               class="inv-btn inv-btn-light">
                Đặt lại
            </a>

        </form>

        <!-- BẢNG SẢN PHẨM -->
        <div class="inventory-table-wrap">

            <table class="inventory-table">

                <thead>
                    <tr>
                        <th>SẢN PHẨM</th>
                        <th>DANH MỤC</th>
                        <th>GIÁ BÁN</th>
                        <th>TỒN KHO</th>
                        <th>TÌNH TRẠNG</th>
                        <th>THAO TÁC</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($sanPhams as $sanPham)

                        <tr>
                            <td>
                                <div class="inventory-product">

                                    @php
                                        $anhGoc = $sanPham->anh;
                                        $duongDanAnh = null;

                                        if ($anhGoc) {
                                            $anhGoc = trim($anhGoc);

                                            if (preg_match('/^https?:\/\//i', $anhGoc)) {
                                                $duongDanAnh = $anhGoc;
                                            } else {
                                                $anhGoc = ltrim($anhGoc, '/');

                                                $anhGoc = preg_replace(
                                                    '#^(public/|storage/)#',
                                                    '',
                                                    $anhGoc
                                                );

                                                if (str_starts_with($anhGoc, 'images/')) {
                                                    $duongDanAnh = asset($anhGoc);
                                                } else {
                                                    $duongDanAnh = asset('storage/' . $anhGoc);
                                                }
                                            }
                                        }
                                    @endphp

                                    @if($duongDanAnh)

                                        <img
                                            src="{{ $duongDanAnh }}"
                                            alt="{{ $sanPham->ten }}"
                                            onerror="
                                                this.style.display='none';
                                                this.nextElementSibling.style.display='flex';
                                            "
                                        >

                                        <div class="inventory-no-image"
                                             style="display:none;">
                                            ▧
                                        </div>

                                    @else

                                        <div class="inventory-no-image">
                                            ▧
                                        </div>

                                    @endif

                                    <div>
                                        <div class="inventory-product-name">
                                            {{ $sanPham->ten }}
                                        </div>

                                        <div class="inventory-product-id">
                                            Mã SP: #{{ $sanPham->id }}
                                        </div>
                                    </div>

                                </div>
                            </td>

                            <td>
                                {{ $sanPham->danhMuc->ten ?? 'Chưa phân loại' }}
                            </td>

                            <td>
                                {{ number_format($sanPham->gia, 0, ',', '.') }} đ
                            </td>

                            <td>
                                <span class="inventory-quantity">
                                    {{ number_format($sanPham->ton_kho) }}
                                </span>
                            </td>

                            <td>
                                @if($sanPham->ton_kho <= 0)

                                    <span class="inventory-status status-out">
                                        Hết hàng
                                    </span>

                                @elseif($sanPham->ton_kho <= 10)

                                    <span class="inventory-status status-low">
                                        Sắp hết hàng
                                    </span>

                                @else

                                    <span class="inventory-status status-good">
                                        Còn hàng
                                    </span>

                                @endif
                            </td>

                            <td>
                                <div class="inventory-row-actions">

                                    <button type="button"
                                            class="inventory-mini-btn mini-add"
                                            data-id="{{ $sanPham->id }}"
                                            onclick="openInventoryModal('nhap', this)">
                                        + Nhập
                                    </button>

                                    <button type="button"
                                            class="inventory-mini-btn mini-edit"
                                            data-id="{{ $sanPham->id }}"
                                            onclick="openInventoryModal('dieuchinh', this)">
                                        Điều chỉnh
                                    </button>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="inventory-empty">
                                Không tìm thấy sản phẩm phù hợp.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

        <!-- PHÂN TRANG DẠNG SỐ -->
        @if($sanPhams->hasPages())

            <div class="inventory-pagination">

                @if($sanPhams->onFirstPage())
                    <span class="disabled">‹</span>
                @else
                    <a href="{{ $sanPhams->previousPageUrl() }}">‹</a>
                @endif

                @foreach($sanPhams->getUrlRange(1, $sanPhams->lastPage()) as $page => $url)

                    @if($page == $sanPhams->currentPage())
                        <span class="active">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif

                @endforeach

                @if($sanPhams->hasMorePages())
                    <a href="{{ $sanPhams->nextPageUrl() }}">›</a>
                @else
                    <span class="disabled">›</span>
                @endif

            </div>

        @endif

    </div>
</div>


<!-- MODAL NHẬP HÀNG -->
<div class="inventory-modal" id="modalNhapHang">

    <div class="inventory-modal-content">

        <div class="inventory-modal-header">
            <h3>Nhập thêm hàng</h3>

            <button type="button"
                    class="inventory-modal-close"
                    onclick="closeInventoryModal('modalNhapHang')">
                ×
            </button>
        </div>

        <form method="POST"
              action="{{ route('admin.ton-kho.nhap-hang') }}">

            @csrf

            <div class="inventory-modal-body">

                <div class="inv-form-group">
                    <label>
                        Chọn sản phẩm <span style="color:red">*</span>
                    </label>

                    <select name="san_pham_id"
                            id="nhap_san_pham_id"
                            class="inv-form-control"
                            required>

                        <option value="">-- Chọn sản phẩm --</option>

                        @foreach($tatCaSanPhams as $sanPham)

                            <option value="{{ $sanPham->id }}"
                                    data-stock="{{ $sanPham->ton_kho }}">

                                {{ $sanPham->ten }}
                                (Tồn: {{ $sanPham->ton_kho }})

                            </option>

                        @endforeach

                    </select>

                    <div class="inv-form-help">
                        Chọn sản phẩm cần nhập thêm vào kho.
                    </div>
                </div>

                <div class="inventory-current-stock"
                     id="nhapTonHienTai">
                    Tồn kho hiện tại: Chưa chọn sản phẩm
                </div>

                <div class="inv-form-group">
                    <label>
                        Số lượng nhập <span style="color:red">*</span>
                    </label>

                    <input type="number"
                           name="so_luong"
                           class="inv-form-control"
                           min="1"
                           max="1000000"
                           placeholder="Nhập số lượng cần thêm"
                           required>
                </div>

                <div class="inv-form-group">
                    <label>Lý do nhập hàng</label>

                    <input type="text"
                           name="ly_do"
                           class="inv-form-control"
                           maxlength="255"
                           placeholder="Ví dụ: Nhập hàng từ nhà cung cấp">
                </div>

            </div>

            <div class="inventory-modal-footer">

                <button type="button"
                        class="inv-btn inv-btn-light"
                        onclick="closeInventoryModal('modalNhapHang')">
                    Hủy
                </button>

                <button type="submit"
                        class="inv-btn inv-btn-success">
                    Xác nhận nhập hàng
                </button>

            </div>

        </form>
    </div>
</div>


<!-- MODAL ĐIỀU CHỈNH -->
<div class="inventory-modal" id="modalDieuChinh">

    <div class="inventory-modal-content">

        <div class="inventory-modal-header">
            <h3>Điều chỉnh tồn kho</h3>

            <button type="button"
                    class="inventory-modal-close"
                    onclick="closeInventoryModal('modalDieuChinh')">
                ×
            </button>
        </div>

        <form method="POST"
              action="{{ route('admin.ton-kho.dieu-chinh') }}">

            @csrf

            <div class="inventory-modal-body">

                <div class="inv-form-group">
                    <label>
                        Chọn sản phẩm <span style="color:red">*</span>
                    </label>

                    <select name="san_pham_id"
                            id="dieu_chinh_san_pham_id"
                            class="inv-form-control"
                            required>

                        <option value="">-- Chọn sản phẩm --</option>

                        @foreach($tatCaSanPhams as $sanPham)

                            <option value="{{ $sanPham->id }}"
                                    data-stock="{{ $sanPham->ton_kho }}">

                                {{ $sanPham->ten }}
                                (Tồn: {{ $sanPham->ton_kho }})

                            </option>

                        @endforeach

                    </select>
                </div>

                <div class="inventory-current-stock"
                     id="dieuChinhTonHienTai">
                    Tồn kho hiện tại: Chưa chọn sản phẩm
                </div>

                <div class="inv-form-group">
                    <label>
                        Số lượng thực tế <span style="color:red">*</span>
                    </label>

                    <input type="number"
                           name="ton_kho_moi"
                           class="inv-form-control"
                           min="0"
                           max="1000000"
                           placeholder="Nhập số lượng thực tế đang có"
                           required>

                    <div class="inv-form-help">
                        Nhập tổng số lượng thực tế, không phải số lượng chênh lệch.
                    </div>
                </div>

                <div class="inv-form-group">
                    <label>
                        Lý do điều chỉnh <span style="color:red">*</span>
                    </label>

                    <input type="text"
                           name="ly_do"
                           class="inv-form-control"
                           maxlength="255"
                           placeholder="Ví dụ: Kiểm kê kho, hàng lỗi..."
                           required>
                </div>

            </div>

            <div class="inventory-modal-footer">

                <button type="button"
                        class="inv-btn inv-btn-light"
                        onclick="closeInventoryModal('modalDieuChinh')">
                    Hủy
                </button>

                <button type="submit"
                        class="inv-btn inv-btn-primary">
                    Xác nhận điều chỉnh
                </button>

            </div>

        </form>
    </div>
</div>


<script>
    function openInventoryModal(type, button = null) {

        const modalId = type === 'nhap'
            ? 'modalNhapHang'
            : 'modalDieuChinh';

        const modal = document.getElementById(modalId);

        const select = document.getElementById(
            type === 'nhap'
                ? 'nhap_san_pham_id'
                : 'dieu_chinh_san_pham_id'
        );

        if (button && button.dataset.id) {
            select.value = button.dataset.id;
        } else {
            select.value = '';
        }

        updateInventoryStock(type);

        modal.classList.add('show');
    }


    function closeInventoryModal(id) {
        document.getElementById(id).classList.remove('show');
    }


    function updateInventoryStock(type) {

        const isNhap = type === 'nhap';

        const select = document.getElementById(
            isNhap
                ? 'nhap_san_pham_id'
                : 'dieu_chinh_san_pham_id'
        );

        const display = document.getElementById(
            isNhap
                ? 'nhapTonHienTai'
                : 'dieuChinhTonHienTai'
        );

        const option = select.options[select.selectedIndex];

        if (!select.value || !option) {
            display.textContent =
                'Tồn kho hiện tại: Chưa chọn sản phẩm';

            return;
        }

        const stock = option.dataset.stock ?? 0;

        display.textContent =
            'Tồn kho hiện tại: ' + stock + ' sản phẩm';
    }


    document.getElementById('nhap_san_pham_id')
        .addEventListener('change', function () {
            updateInventoryStock('nhap');
        });


    document.getElementById('dieu_chinh_san_pham_id')
        .addEventListener('change', function () {
            updateInventoryStock('dieuchinh');
        });


    document.querySelectorAll('.inventory-modal')
        .forEach(function (modal) {

            modal.addEventListener('click', function (event) {

                if (event.target === modal) {
                    modal.classList.remove('show');
                }

            });

        });


    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {

            document.querySelectorAll('.inventory-modal.show')
                .forEach(function (modal) {
                    modal.classList.remove('show');
                });

        }

    });
</script>

@endsection
