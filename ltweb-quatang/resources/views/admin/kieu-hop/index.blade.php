
@extends('layouts.app')

@section('title', 'Quản lý kiểu hộp')

@section('content')

<style>
    .box-page {
        color: #263238;
    }

    .box-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 20px;
    }

    .box-heading h2 {
        margin: 0 0 6px;
        font-size: 25px;
        font-weight: 700;
        color: #263238;
    }

    .box-heading p {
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

    .box-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 750px;
    }

    .box-table th {
        background: #f1f5f9;
        color: #334155;
        font-size: 14px;
        font-weight: 700;
        padding: 15px 12px;
        text-align: left;
        white-space: nowrap;
        border-bottom: 1px solid #e2e8f0;
    }

    .box-table td {
        padding: 14px 12px;
        border-bottom: 1px solid #edf1f5;
        font-size: 14px;
        color: #475569;
        vertical-align: middle;
    }

    .box-table tbody tr:last-child td {
        border-bottom: none;
    }

    .box-table tr:hover td {
        background: #f8fafc;
    }

    .box-name {
        color: #334155;
        font-weight: 600;
    }

    .box-capacity {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        background: #eff6ff;
        color: #2563eb;
        font-weight: 600;
        font-size: 13px;
    }

    .box-price {
        color: #2563eb;
        font-weight: 700;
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
        gap: 7px;
        align-items: center;
    }

    .btn-edit,
    .btn-delete {
        display: inline-block;
        padding: 7px 11px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        border: none;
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
        max-width: 480px;
        max-height: 90vh;
        overflow-y: auto;
        background: #fff;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 12px 35px rgba(15, 23, 42, .2);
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
        font-size: 19px;
        font-weight: 700;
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

    .modal-box input,
    .modal-box select {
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

    .modal-box input:focus,
    .modal-box select:focus {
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

    .modal-error {
        color: #dc2626;
        font-size: 13px;
        margin-top: 6px;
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
        padding: 10px 16px;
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

        .modal-box {
            padding: 20px;
        }
    }
</style>

<div class="content box-page">

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert-error">
            Vui lòng kiểm tra lại thông tin trong biểu mẫu.
        </div>
    @endif

    <div class="box-heading">
        <div>
            <h2>Quản lý kiểu hộp</h2>
            <p>Quản lý loại hộp, sức chứa tối đa và giá hộp quà.</p>
        </div>
    </div>

    {{-- Tìm kiếm, lọc và thêm kiểu hộp --}}
    <form method="GET"
          action="{{ route('admin.kieu-hop.index') }}"
          class="filter-box">

        <input type="text"
               name="keyword"
               value="{{ request('keyword') }}"
               placeholder="Nhập tên kiểu hộp...">

        <select name="trang_thai">
            <option value="">Tất cả trạng thái</option>
            <option value="1" @selected(request('trang_thai') === '1')>
                Đang hoạt động
            </option>
            <option value="0" @selected(request('trang_thai') === '0')>
                Đã ẩn
            </option>
        </select>

        <button type="submit" class="btn-search">
            Tìm kiếm
        </button>

        <a href="{{ route('admin.kieu-hop.index') }}" class="btn-reset">
            Đặt lại
        </a>

        <button type="button"
                class="btn-add"
                onclick="openAddModal()">
            + Thêm kiểu hộp
        </button>
    </form>

    {{-- Bảng kiểu hộp --}}
    <div class="table-wrap">
        <table class="box-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên kiểu hộp</th>
                    <th>Sức chứa tối đa</th>
                    <th>Giá hộp</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($kieuHops as $kieuHop)
                    <tr>
                        <td>{{ $kieuHop->id }}</td>

                        <td>
                            <span class="box-name">{{ $kieuHop->ten }}</span>
                        </td>

                        <td>
                            <span class="box-capacity">
                                {{ $kieuHop->suc_chua_toi_da }} sản phẩm
                            </span>
                        </td>

                        <td>
                            <span class="box-price">
                                {{ number_format($kieuHop->gia, 0, ',', '.') }} đ
                            </span>
                        </td>

                        <td>
                            <span class="status {{ $kieuHop->trang_thai ? 'status-active' : 'status-inactive' }}">
                                {{ $kieuHop->trang_thai ? 'Đang hoạt động' : 'Đã ẩn' }}
                            </span>
                        </td>

                        <td>
                            <div class="action-group">
                                <button type="button"
                                        class="btn-edit"
                                        data-id="{{ $kieuHop->id }}"
                                        data-name="{{ $kieuHop->ten }}"
                                        data-capacity="{{ $kieuHop->suc_chua_toi_da }}"
                                        data-price="{{ $kieuHop->gia }}"
                                        data-status="{{ $kieuHop->trang_thai }}"
                                        onclick="openEditModal(this)">
                                    Sửa
                                </button>

                                <form action="{{ route('admin.kieu-hop.destroy', $kieuHop->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Bạn có chắc muốn xóa kiểu hộp này?')">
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
                        <td colspan="6" style="text-align:center;padding:30px;color:#64748b;">
                            Chưa có kiểu hộp nào.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Phân trang --}}
    @if ($kieuHops->hasPages())
        <div class="pagination-custom">
            @if ($kieuHops->onFirstPage())
                <span class="disabled">‹</span>
            @else
                <a href="{{ $kieuHops->previousPageUrl() }}">‹</a>
            @endif

            @foreach ($kieuHops->getUrlRange(1, $kieuHops->lastPage()) as $page => $url)
                @if ($page == $kieuHops->currentPage())
                    <span class="active">{{ $page }}</span>
                @else
                    <a href="{{ $url }}">{{ $page }}</a>
                @endif
            @endforeach

            @if ($kieuHops->hasMorePages())
                <a href="{{ $kieuHops->nextPageUrl() }}">›</a>
            @else
                <span class="disabled">›</span>
            @endif
        </div>
    @endif

</div>

{{-- Modal thêm kiểu hộp --}}
<div class="modal-overlay" id="addBoxModal">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Thêm kiểu hộp</h3>
        </div>

        <form action="{{ route('admin.kieu-hop.store') }}" method="POST">
            @csrf

            <input type="hidden" name="modal_mode" value="box_create">

            <div class="form-group">
                <label for="add_box_name">Tên kiểu hộp</label>
                <input type="text"
                       id="add_box_name"
                       name="ten"
                       value="{{ old('modal_mode') === 'box_create' ? old('ten') : '' }}"
                       maxlength="150"
                       placeholder="Ví dụ: Hộp vuông nhỏ"
                       required>

                @if ($errors->has('ten') && old('modal_mode') === 'box_create')
                    <div class="modal-error">{{ $errors->first('ten') }}</div>
                @endif
            </div>

            <div class="form-group">
                <label for="add_box_capacity">Sức chứa tối đa</label>
                <input type="number"
                       id="add_box_capacity"
                       name="suc_chua_toi_da"
                       value="{{ old('modal_mode') === 'box_create' ? old('suc_chua_toi_da') : '' }}"
                       min="1"
                       step="1"
                       placeholder="Ví dụ: 5"
                       required>

                <small>Số lượng sản phẩm tối đa có thể đặt trong hộp.</small>

                @if ($errors->has('suc_chua_toi_da') && old('modal_mode') === 'box_create')
                    <div class="modal-error">{{ $errors->first('suc_chua_toi_da') }}</div>
                @endif
            </div>

            <div class="form-group">
                <label for="add_box_price">Giá hộp (VNĐ)</label>
                <input type="number"
                       id="add_box_price"
                       name="gia"
                       value="{{ old('modal_mode') === 'box_create' ? old('gia', 0) : 0 }}"
                       min="0"
                       step="1"
                       placeholder="Ví dụ: 50000"
                       required>

                @if ($errors->has('gia') && old('modal_mode') === 'box_create')
                    <div class="modal-error">{{ $errors->first('gia') }}</div>
                @endif
            </div>

            <div class="form-group">
                <label for="add_box_status">Trạng thái</label>
                <select name="trang_thai" id="add_box_status">
                    <option value="1" @selected(old('modal_mode') === 'box_create' ? old('trang_thai', '1') == '1' : true)>
                        Đang hoạt động
                    </option>
                    <option value="0" @selected(old('modal_mode') === 'box_create' && old('trang_thai') == '0')>
                        Đã ẩn
                    </option>
                </select>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeModals()">
                    Hủy
                </button>

                <button type="submit" class="btn-save">
                    Lưu kiểu hộp
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal sửa kiểu hộp --}}
<div class="modal-overlay" id="editBoxModal">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Sửa kiểu hộp</h3>
        </div>

        <form id="editBoxForm" method="POST">
            @csrf
            @method('PUT')

            <input type="hidden" name="modal_mode" value="box_edit">
            <input type="hidden" name="box_id" id="edit_box_id">

            <div class="form-group">
                <label for="edit_box_name">Tên kiểu hộp</label>
                <input type="text"
                       id="edit_box_name"
                       name="ten"
                       value="{{ old('modal_mode') === 'box_edit' ? old('ten') : '' }}"
                       maxlength="150"
                       placeholder="Nhập tên kiểu hộp"
                       required>

                @if ($errors->has('ten') && old('modal_mode') === 'box_edit')
                    <div class="modal-error">{{ $errors->first('ten') }}</div>
                @endif
            </div>

            <div class="form-group">
                <label for="edit_box_capacity">Sức chứa tối đa</label>
                <input type="number"
                       id="edit_box_capacity"
                       name="suc_chua_toi_da"
                       value="{{ old('modal_mode') === 'box_edit' ? old('suc_chua_toi_da') : '' }}"
                       min="1"
                       step="1"
                       required>

                @if ($errors->has('suc_chua_toi_da') && old('modal_mode') === 'box_edit')
                    <div class="modal-error">{{ $errors->first('suc_chua_toi_da') }}</div>
                @endif
            </div>

            <div class="form-group">
                <label for="edit_box_price">Giá hộp (VNĐ)</label>
                <input type="number"
                       id="edit_box_price"
                       name="gia"
                       value="{{ old('modal_mode') === 'box_edit' ? old('gia') : '' }}"
                       min="0"
                       step="1"
                       required>

                @if ($errors->has('gia') && old('modal_mode') === 'box_edit')
                    <div class="modal-error">{{ $errors->first('gia') }}</div>
                @endif
            </div>

            <div class="form-group">
                <label for="edit_box_status">Trạng thái</label>
                <select name="trang_thai" id="edit_box_status">
                    <option value="1" @selected(old('modal_mode') === 'box_edit' ? old('trang_thai', '1') == '1' : true)>
                        Đang hoạt động
                    </option>
                    <option value="0" @selected(old('modal_mode') === 'box_edit' && old('trang_thai') == '0')>
                        Đã ẩn
                    </option>
                </select>

                @if ($errors->has('trang_thai') && old('modal_mode') === 'box_edit')
                    <div class="modal-error">{{ $errors->first('trang_thai') }}</div>
                @endif
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeModals()">
                    Hủy
                </button>

                <button type="submit" class="btn-save">
                    Cập nhật
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const addBoxModal = document.getElementById('addBoxModal');
    const editBoxModal = document.getElementById('editBoxModal');

    function openAddModal() {
        closeModals();
        addBoxModal.classList.add('show');
        document.getElementById('add_box_name').focus();
    }

    function openEditModal(button) {
        closeModals();

        const id = button.dataset.id;

        document.getElementById('edit_box_id').value = id;
        document.getElementById('edit_box_name').value = button.dataset.name;
        document.getElementById('edit_box_capacity').value = button.dataset.capacity;
        document.getElementById('edit_box_price').value = button.dataset.price;
        document.getElementById('edit_box_status').value = button.dataset.status;

        const updateUrl = @json(route('admin.kieu-hop.update', ['id' => '__ID__']));

        document.getElementById('editBoxForm').action =
            updateUrl.replace('__ID__', id);

        editBoxModal.classList.add('show');
        document.getElementById('edit_box_name').focus();
    }

    function closeModals() {
        addBoxModal.classList.remove('show');
        editBoxModal.classList.remove('show');
    }

    [addBoxModal, editBoxModal].forEach(function(modal) {
        modal.addEventListener('click', function(event) {
            if (event.target === modal) {
                closeModals();
            }
        });
    });

    // Mở lại modal thêm nếu dữ liệu không hợp lệ
    @if ($errors->any() && old('modal_mode') === 'box_create')
        addBoxModal.classList.add('show');
    @endif

    // Mở lại modal sửa nếu dữ liệu không hợp lệ
    @if ($errors->any() && old('modal_mode') === 'box_edit' && old('box_id'))
        (function() {
            const id = @json(old('box_id'));

            document.getElementById('edit_box_id').value = id;

            const updateUrl = @json(route('admin.kieu-hop.update', ['id' => '__ID__']));

            document.getElementById('editBoxForm').action =
                updateUrl.replace('__ID__', id);

            editBoxModal.classList.add('show');
        })();
    @endif
</script>

@endsection
