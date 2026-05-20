@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card"><div class="card-body"><span>Total Orders</span><h3>{{ $totalOrders }}</h3></div></div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card"><div class="card-body"><span>Order Hari Ini</span><h3>{{ $todayOrders }}</h3></div></div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card"><div class="card-body"><span>Revenue Bulan Ini</span><h3>Rp {{ number_format((float) $monthRevenue, 0, ',', '.') }}</h3></div></div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card"><div class="card-body"><span>Pending / Produk Aktif</span><h3>{{ $pendingOrders }} / {{ $activeProducts }}</h3></div></div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white fw-semibold">Revenue 7 Hari</div>
            <div class="card-body"><canvas id="revenueChart" height="120"></canvas></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-white fw-semibold">Recent Orders</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <tbody>
                        @forelse ($recentOrders as $order)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.orders.show', $order) }}" class="fw-semibold text-decoration-none">{{ $order->order_number }}</a>
                                    <div class="small text-muted">{{ $order->customer_name }}</div>
                                </td>
                                <td class="text-end">Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td class="text-muted">Belum ada order.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const revenueCtx = document.getElementById('revenueChart');
    new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: @json($chartData['labels']),
            datasets: [{
                label: 'Revenue',
                data: @json($chartData['data']),
                borderColor: '#3498db',
                backgroundColor: 'rgba(52, 152, 219, .12)',
                fill: true,
                tension: .35
            }]
        }
    });
</script>
@endpush
