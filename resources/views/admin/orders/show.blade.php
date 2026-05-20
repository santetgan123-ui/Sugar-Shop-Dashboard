@extends('admin.layouts.app')

@section('title', 'Detail Order')
@section('page_title', $order->order_number)

@section('content')
@php
    $settings = \App\Models\SiteSetting::pluck('value', 'key');
    $waLink = 'https://wa.me/'.$order->customer_phone.'?text='.urlencode('Halo '.$order->customer_name.', kami dari GulaEdan terkait order '.$order->order_number);
@endphp
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card mb-4"><div class="card-body">
            <h5>Customer</h5>
            <p class="mb-1">{{ $order->customer_name }} | {{ $order->customer_phone }} | {{ $order->customer_email }}</p>
            <p class="mb-0 text-muted">{{ $order->shipping_address['address'] ?? '' }}, {{ $order->shipping_address['city'] ?? '' }} {{ $order->shipping_address['postal_code'] ?? '' }}</p>
            <a href="{{ $waLink }}" target="_blank" class="btn btn-success btn-sm mt-3">Hubungi Customer</a>
        </div></div>

        <div class="card mb-4"><div class="card-body">
            <h5>Items</h5>
            <table class="table align-middle">
                <thead><tr><th>Produk</th><th>Varian</th><th>Qty</th><th>Harga</th><th>Subtotal</th></tr></thead>
                <tbody>
                    @foreach ($order->orderItems as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td>{{ $item->size ?: '-' }} / {{ $item->color ?: '-' }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>Rp {{ number_format((float) $item->price, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="summary-line"><span>Subtotal</span><strong>Rp {{ number_format((float) $order->subtotal, 0, ',', '.') }}</strong></div>
            <div class="summary-line"><span>Ongkir</span><strong>Rp {{ number_format((float) $order->shipping_cost, 0, ',', '.') }}</strong></div>
            <div class="summary-line total"><span>Total</span><strong>Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}</strong></div>
        </div></div>

        <div class="card"><div class="card-body">
            <h5>Timeline</h5>
            <div class="timeline mt-3">
                @foreach ($order->status_timeline ?? [] as $item)
                    <div class="timeline-item">
                        <strong>{{ ucfirst($item['status'] ?? '-') }}</strong>
                        <div class="small text-muted">{{ isset($item['timestamp']) ? \Carbon\Carbon::parse($item['timestamp'])->format('d M Y H:i') : '-' }}</div>
                        <p class="mb-0">{{ $item['note'] ?? '' }}</p>
                    </div>
                @endforeach
            </div>
        </div></div>
    </div>
    <div class="col-lg-4">
        <div class="card mb-4"><div class="card-body">
            <h5>Payment</h5>
            <p class="mb-1">Metode: {{ str_replace('_', ' ', $order->payment_method) }}</p>
            <p class="mb-1">Status: {{ ucfirst($order->payment_status) }}</p>
            @if ($order->payment_proof)
                <a href="{{ asset('storage/'.$order->payment_proof) }}" target="_blank">Lihat bukti transfer</a>
            @endif
            @if ($order->payment_status === 'pending')
                <form action="{{ route('admin.orders.confirm-payment', $order) }}" method="POST" class="mt-3">
                    @csrf
                    <button class="btn btn-success w-100" type="submit">Konfirmasi Pembayaran</button>
                </form>
            @endif
        </div></div>
        <div class="card"><div class="card-body">
            <h5>Update Status</h5>
            <form action="{{ route('admin.orders.update', $order) }}" method="POST">
                @csrf @method('PUT')
                <label class="form-label">Status</label>
                <select name="order_status" class="form-select mb-3">
                    @foreach (['pending', 'paid', 'processing', 'shipped', 'completed', 'cancelled'] as $status)
                        <option value="{{ $status }}" @selected($order->order_status == $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
                <label class="form-label">Catatan</label>
                <textarea name="admin_notes" rows="4" class="form-control mb-3">{{ $order->admin_notes }}</textarea>
                <button class="btn btn-primary w-100">Update</button>
            </form>
        </div></div>
    </div>
</div>
@endsection
