@extends('admin.layouts.app')

@section('title', 'Orders')
@section('page_title', 'Orders')

@section('content')
<form class="card mb-3"><div class="card-body row g-3 align-items-end">
    <div class="col-md-2">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
            <option value="">Semua</option>
            @foreach (['pending', 'paid', 'processing', 'shipped', 'completed', 'cancelled'] as $status)
                <option value="{{ $status }}" @selected(request('status') == $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <label class="form-label">Payment</label>
        <select name="payment_method" class="form-select">
            <option value="">Semua</option>
            <option value="midtrans" @selected(request('payment_method') == 'midtrans')>Midtrans</option>
            <option value="bank_transfer" @selected(request('payment_method') == 'bank_transfer')>Bank Transfer</option>
        </select>
    </div>
    <div class="col-md-3"><label class="form-label">Dari</label><input type="date" name="date_start" value="{{ request('date_start') }}" class="form-control"></div>
    <div class="col-md-3"><label class="form-label">Sampai</label><input type="date" name="date_end" value="{{ request('date_end') }}" class="form-control"></div>
    <div class="col-md-2"><button class="btn btn-primary w-100">Filter</button></div>
</div></form>

<div class="card"><div class="card-body">
    <table class="table table-striped datatable align-middle">
        <thead><tr><th>Nomor</th><th>Tanggal</th><th>Customer</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
            @foreach ($orders as $order)
                <tr>
                    <td>{{ $order->order_number }}</td>
                    <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                    <td>{{ $order->customer_name }}<div class="small text-muted">{{ $order->customer_phone }}</div></td>
                    <td>Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}</td>
                    <td><span class="badge badge-{{ $order->order_status }}">{{ ucfirst($order->order_status) }}</span></td>
                    <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-primary">Detail</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div></div>
@endsection
