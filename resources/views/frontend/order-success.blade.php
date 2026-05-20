@extends('frontend.layouts.app')

@section('title', 'Order Berhasil - GulaEdan')

@section('content')
<section class="py-5 success-section">
    <div class="container">
        <div class="success-card text-center">
            <div class="success-icon">OK</div>
            <h1>Order Berhasil</h1>
            <p class="text-muted">Nomor order Anda:</p>
            <h4>{{ $order->order_number }}</h4>
            <div class="row g-4 text-start mt-4">
                <div class="col-lg-7">
                    <h5>Detail Item</h5>
                    @foreach ($order->orderItems as $item)
                        <div class="checkout-item">
                            <div>
                                <strong>{{ $item->product_name }}</strong>
                                <div class="small text-muted">{{ $item->size ?: '-' }} / {{ $item->color ?: '-' }} | {{ $item->quantity }} pcs</div>
                            </div>
                            <span>Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="col-lg-5">
                    <h5>Ringkasan</h5>
                    <div class="summary-line"><span>Subtotal</span><strong>Rp {{ number_format((float) $order->subtotal, 0, ',', '.') }}</strong></div>
                    <div class="summary-line"><span>Ongkir</span><strong>Rp {{ number_format((float) $order->shipping_cost, 0, ',', '.') }}</strong></div>
                    <div class="summary-line total"><span>Total</span><strong>Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}</strong></div>
                </div>
            </div>
            <div class="status-timeline mt-5">
                @foreach (['pending', 'paid', 'processing', 'shipped', 'completed'] as $status)
                    <div class="timeline-step {{ $order->order_status == $status ? 'active' : '' }}">
                        <span></span>
                        <small>{{ ucfirst($status) }}</small>
                    </div>
                @endforeach
            </div>
            <div class="d-flex gap-2 justify-content-center flex-wrap mt-4">
                <a href="{{ route('track-order') }}" class="btn btn-outline-dark">Lacak Pesanan</a>
                <a href="{{ route('products.index') }}" class="btn btn-dark">Belanja Lagi</a>
            </div>
        </div>
    </div>
</section>
@endsection
