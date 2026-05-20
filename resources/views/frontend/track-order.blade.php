@extends('frontend.layouts.app')

@section('title', 'Lacak Pesanan - GulaEdan')

@section('content')
<section class="page-header">
    <div class="container">
        <h1>Lacak Pesanan</h1>
        <p class="mb-0">Masukkan nomor WhatsApp yang digunakan saat checkout.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="track-panel mb-4">
            <form action="{{ route('track-order.search') }}" method="POST" class="row g-3 align-items-end">
                @csrf
                <div class="col-md-9">
                    <label class="form-label">Nomor WhatsApp</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="Contoh: 081234567890">
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <button class="btn btn-dark w-100" type="submit">Cari</button>
                </div>
            </form>
        </div>

        @isset($orders)
            @forelse ($orders as $order)
                <div class="order-track-card">
                    <div class="d-flex justify-content-between gap-3 flex-wrap">
                        <div>
                            <h5>{{ $order->order_number }}</h5>
                            <p class="mb-0 text-muted">{{ $order->created_at->format('d M Y H:i') }} | {{ $order->customer_name }}</p>
                        </div>
                        <div class="text-lg-end">
                            <span class="badge text-bg-dark">{{ ucfirst($order->order_status) }}</span>
                            <div class="fw-bold mt-2">Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}</div>
                        </div>
                    </div>
                    <div class="mt-3">
                        @foreach ($order->orderItems as $item)
                            <div class="small">{{ $item->quantity }}x {{ $item->product_name }}</div>
                        @endforeach
                    </div>
                    <div class="status-timeline mt-4">
                        @foreach (['pending', 'paid', 'processing', 'shipped', 'completed'] as $status)
                            <div class="timeline-step {{ $order->order_status == $status ? 'active' : '' }}">
                                <span></span>
                                <small>{{ ucfirst($status) }}</small>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="empty-state">Tidak ada pesanan untuk nomor tersebut.</div>
            @endforelse
        @endisset
    </div>
</section>
@endsection
