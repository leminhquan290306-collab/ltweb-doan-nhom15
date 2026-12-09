
@extends('layouts.app')

@section('title', 'Thống kê kinh doanh')

@section('content')

@php
    $maxDoanhThuDip = $doanhThuTheoDip->max('tong_doanh_thu') ?? 0;
    $sanPhamDauBang = $topSanPhams->first();
@endphp

<style>
    .statistics-page {
        color: #263238;
    }

    .statistics-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        margin-bottom: 22px;
    }

    .statistics-heading h2 {
        margin: 0 0 5px;
        font-size: 25px;
        font-weight: 700;
    }

    .statistics-heading p {
        margin: 0;
        color: #718096;
        font-size: 14px;
    }

    .statistics-panel {
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 12px;
        margin-bottom: 20px;
        overflow: hidden;
    }

    .statistics-panel-heading {
        padding: 18px 20px;
        border-bottom: 1px solid #edf0f4;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }

    .statistics-panel-heading h3 {
        margin: 0;
        font-size: 17px;
        font-weight: 700;
    }

    .statistics-panel-body {
        padding: 20px;
    }

    .statistics-filter {
        display: flex;
        align-items: end;
        gap: 12px;
        flex-wrap: wrap;
    }

    .statistics-filter-group {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .statistics-filter-group label {
        font-size: 13px;
        font-weight: 650;
        color: #475569;
    }

    .statistics-filter input {
        height: 40px;
        border: 1px solid #dce3eb;
        border-radius: 7px;
        padding: 0 11px;
        outline: none;
        font-size: 13px;
        color: #334155;
        background: #fff;
    }

    .statistics-filter input:focus {
        border-color: #60a5fa;
        box-shadow: 0 0 0 3px rgba(59,130,246,.1);
    }

    .statistics-btn {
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
        transition: .2s;
    }

    .statistics-btn:hover {
        opacity: .88;
        transform: translateY(-1px);
    }

    .statistics-btn-primary {
        background: #2563eb;
        color: white;
    }

    .statistics-btn-light {
        background: #eef2f7;
        color: #475569;
    }

    .statistics-summary {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 20px;
    }

    .statistics-summary-card {
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 12px;
        padding: 19px;
        box-shadow: 0 2px 8px rgba(0,0,0,.025);
    }

    .statistics-summary-label {
        color: #718096;
        font-size: 13px;
        margin-bottom: 10px;
    }

    .statistics-summary-value {
        font-size: 25px;
        font-weight: 750;
        color: #2563eb;
        overflow-wrap: anywhere;
    }

    .statistics-summary-note {
        color: #94a3b8;
        font-size: 12px;
        margin-top: 7px;
    }

    .statistics-empty {
        padding: 42px 20px;
        text-align: center;
        color: #94a3b8;
    }

    .statistics-empty-icon {
        width: 55px;
        height: 55px;
        border-radius: 50%;
        background: #f1f5f9;
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 0 auto 13px;
        font-size: 24px;
    }

    .statistics-empty h4 {
        color: #475569;
        font-size: 15px;
        margin: 0 0 7px;
        font-weight: 700;
    }

    .statistics-empty p {
        font-size: 13px;
        margin: 0;
        line-height: 1.6;
    }

    .statistics-chart-list {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .statistics-chart-item {
        display: flex;
        flex-direction: column;
        gap: 9px;
    }

    .statistics-chart-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        font-size: 13px;
    }

    .statistics-chart-name {
        font-weight: 650;
        color: #334155;
    }

    .statistics-chart-value {
        color: #2563eb;
        font-weight: 700;
    }

    .statistics-chart-track {
        width: 100%;
        height: 13px;
        background: #edf2f7;
        border-radius: 20px;
        overflow: hidden;
    }

    .statistics-chart-bar {
        height: 100%;
        background: #3b82f6;
        border-radius: 20px;
        min-width: 3px;
        transition: width .3s ease;
    }

    .statistics-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .statistics-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 600px;
    }

    .statistics-table th {
        background: #f8fafc;
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
        text-align: left;
        padding: 13px 15px;
        white-space: nowrap;
    }

    .statistics-table td {
        padding: 14px 15px;
        border-top: 1px solid #edf0f4;
        font-size: 13px;
        vertical-align: middle;
    }

    .statistics-table tbody tr:hover {
        background: #fafcff;
    }

    .statistics-rank {
        width: 28px;
        height: 28px;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        border-radius: 7px;
        background: #eff6ff;
        color: #2563eb;
        font-weight: 700;
    }

    .statistics-alert {
        padding: 12px 15px;
        border-radius: 8px;
        margin-bottom: 16px;
        font-size: 13px;
        color: #92400e;
        background: #fffbeb;
        border: 1px solid #fde68a;
    }

    @media (max-width: 600px) {
        .statistics-heading h2 {
            font-size: 21px;
        }

        .statistics-summary {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .statistics-summary-card {
            padding: 15px;
        }

        .statistics-filter {
            align-items: stretch;
        }

        .statistics-filter-group {
            width: 100%;
        }

        .statistics-filter input {
            width: 100%;
            box-sizing: border-box;
        }
    }
</style>

<div class="statistics-page">

    <!-- TIÊU ĐỀ -->
    <div class="statistics-heading">
        <div>
            <h2>Thống kê kinh doanh</h2>
            <p>Theo dõi doanh thu và các sản phẩm được khách hàng lựa chọn nhiều.</p>
        </div>
    </div>

    <!-- THÔNG BÁO -->
    @if($errors->any())
        <div class="statistics-alert">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <!-- BỘ LỌC -->
    <div class="statistics-panel">
        <div class="statistics-panel-heading">
            <h3>Bộ lọc thống kê</h3>
        </div>

        <div class="statistics-panel-body">
            <form method="GET"
                  action="{{ route('admin.thong-ke.index') }}"
                  class="statistics-filter">

                <div class="statistics-filter-group">
                    <label for="tu_ngay">Từ ngày</label>
                    <input type="date"
                           id="tu_ngay"
                           name="tu_ngay"
                           value="{{ $tuNgay }}"
                           required>
                </div>

                <div class="statistics-filter-group">
                    <label for="den_ngay">Đến ngày</label>
                    <input type="date"
                           id="den_ngay"
                           name="den_ngay"
                           value="{{ $denNgay }}"
                           min="{{ $tuNgay }}"
                           required>
                </div>

                <button type="submit"
                        class="statistics-btn statistics-btn-primary">
                    Lọc dữ liệu
                </button>

                <a href="{{ route('admin.thong-ke.index') }}"
                   class="statistics-btn statistics-btn-light">
                    Đặt lại
                </a>
            </form>
        </div>
    </div>

    <!-- TỔNG QUAN -->
    <div class="statistics-summary">

        <div class="statistics-summary-card">
            <div class="statistics-summary-label">
                Tổng doanh thu
            </div>

            <div class="statistics-summary-value">
                {{ number_format($tongDoanhThu, 0, ',', '.') }} đ
            </div>

            <div class="statistics-summary-note">
                Tổng tiền các đơn hàng có trạng thái mới trong khoảng thời gian đã chọn
            </div>
        </div>

        <div class="statistics-summary-card">
            <div class="statistics-summary-label">
                Sản phẩm được chọn nhiều nhất
            </div>

            <div class="statistics-summary-value"
                 style="font-size:20px;">
                {{ $sanPhamDauBang->ten ?? 'Chưa có dữ liệu' }}
            </div>

            <div class="statistics-summary-note">
                @if($sanPhamDauBang)
                    {{ number_format($sanPhamDauBang->so_luot_chon) }} sản phẩm được đặt
                @else
                    Chưa có sản phẩm trong đơn hàng
                @endif
            </div>
        </div>

    </div>

    <!-- DOANH THU THEO DỊP TẶNG -->
    <div class="statistics-panel">

        <div class="statistics-panel-heading">
            <h3>Doanh thu theo dịp tặng</h3>

            <span style="font-size:12px;color:#94a3b8;">
                {{ \Carbon\Carbon::parse($tuNgay)->format('d/m/Y') }}
                -
                {{ \Carbon\Carbon::parse($denNgay)->format('d/m/Y') }}
            </span>
        </div>

        <div class="statistics-panel-body">

            @if($doanhThuTheoDip->isEmpty())

                <div class="statistics-empty">
                    <div class="statistics-empty-icon">▥</div>

                    <h4>Chưa có dữ liệu doanh thu</h4>

                    <p>
                        Chưa có sản phẩm thuộc dịp tặng được ghi nhận
                        trong các đơn hàng ở khoảng thời gian này.
                    </p>
                </div>

            @else

                <div class="statistics-chart-list">

                    @foreach($doanhThuTheoDip as $dip)

                        @php
                            $phanTram = $maxDoanhThuDip > 0
                                ? ($dip->tong_doanh_thu / $maxDoanhThuDip) * 100
                                : 0;
                        @endphp

                        <div class="statistics-chart-item">

                            <div class="statistics-chart-info">
                                <span class="statistics-chart-name">
                                    {{ $dip->ten }}
                                </span>

                                <span class="statistics-chart-value">
                                    {{ number_format($dip->tong_doanh_thu, 0, ',', '.') }} đ
                                </span>
                            </div>

                            <div class="statistics-chart-track">
                                <div class="statistics-chart-bar"
                                     style="width: {{ $phanTram }}%;">
                                </div>
                            </div>

                        </div>

                    @endforeach

                </div>

            @endif

        </div>
    </div>

    <!-- TOP SẢN PHẨM -->
    <div class="statistics-panel">

        <div class="statistics-panel-heading">
            <h3>Sản phẩm được khách hàng chọn nhiều nhất</h3>
        </div>

        <div class="statistics-table-wrap">

            <table class="statistics-table">

                <thead>
                    <tr>
                        <th>THỨ HẠNG</th>
                        <th>SẢN PHẨM</th>
                        <th>SỐ LƯỢNG ĐƯỢC ĐẶT</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($topSanPhams as $index => $sanPham)

                        <tr>
                            <td>
                                <span class="statistics-rank">
                                    {{ $index + 1 }}
                                </span>
                            </td>

                            <td>
                                {{ $sanPham->ten }}
                            </td>

                            <td>
                                {{ number_format($sanPham->so_luot_chon) }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="3">
                                <div class="statistics-empty">
                                    <div class="statistics-empty-icon">▤</div>

                                    <h4>Chưa có dữ liệu sản phẩm</h4>

                                    <p>
                                        Bảng xếp hạng sẽ được cập nhật
                                        khi có sản phẩm trong đơn hàng.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

</div>

<script>
    const tuNgayInput = document.getElementById('tu_ngay');
    const denNgayInput = document.getElementById('den_ngay');

    tuNgayInput.addEventListener('change', function () {
        denNgayInput.min = this.value;

        if (denNgayInput.value && denNgayInput.value < this.value) {
            denNgayInput.value = this.value;
        }
    });
</script>

@endsection
