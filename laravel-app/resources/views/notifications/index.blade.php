@extends('layouts.app')

@section('title', 'Thông báo của tôi - Quà Tặng Thông Minh')

@section('content')
<main>
    <section class="card">
        <h2>🔔 Thông báo của tôi</h2>

        <p>
            Bạn có <strong>{{ $soChuaDoc }}</strong> thông báo chưa đọc.
        </p>

        @forelse ($thongBaos as $thongBao)
            <div class="card" style="margin-bottom: 15px; padding: 15px;
                border-left: 4px solid {{ $thongBao->read_at ? '#ccc' : '#2196f3' }};">

                <p>
                    {{ $thongBao->data['noi_dung'] ?? 'Bạn có thông báo mới.' }}
                </p>

                <small>
                    {{ $thongBao->created_at->format('d/m/Y H:i') }}
                </small>

                @if ($thongBao->read_at)
                    <p><small>✓ Đã đọc</small></p>
                @else
                    <p><small>● Chưa đọc</small></p>
                @endif

                <form method="POST"
                    action="{{ route('notifications.read', $thongBao->id) }}">
                    @csrf

                    <button type="submit">
                        {{ $thongBao->read_at ? 'Xem đơn hàng' : 'Đọc thông báo và xem đơn hàng' }}
                    </button>
                </form>
            </div>
        @empty
            <p>Bạn chưa có thông báo nào.</p>
        @endforelse

        {{ $thongBaos->links() }}

        @if (auth()->user()->vai_tro === 'quan_tri')
    <a href="{{ route('admin.orders.index') }}">← Quay lại quản lý đơn hàng</a>
@else
    <a href="{{ route('orders.index') }}">← Quay lại đơn hàng của tôi</a>
@endif
    </section>
</main>
@endsection
