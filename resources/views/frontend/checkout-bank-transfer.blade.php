@extends('frontend.layouts.app')

@section('title', 'Bank Transfer - GulaEdan')

@section('content')
<section class="page-header">
    <div class="container">
        <h1>Pembayaran Bank Transfer</h1>
        <p class="mb-0">Order {{ $order->order_number }} berhasil dibuat.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="checkout-panel">
                    <h5>Info Order</h5>
                    <div class="summary-line mt-3"><span>Nomor Order</span><strong>{{ $order->order_number }}</strong></div>
                    <div class="summary-line"><span>Total</span><strong>Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}</strong></div>
                    <div class="summary-line"><span>Status</span><strong>{{ ucfirst($order->order_status) }}</strong></div>
                </div>
                <div class="checkout-panel mt-4">
                    <h5>Rekening Tujuan</h5>
                    <div class="row g-3 mt-1">
                        @foreach ($banks as $bank)
                            <div class="col-md-6">
                                <div class="bank-card">
                                    <div class="bank-logo">{{ strtoupper(substr($bank->bank_name, 0, 1)) }}</div>
                                    <div>
                                        <strong>{{ $bank->bank_name }}</strong>
                                        <div>{{ $bank->account_number }}</div>
                                        <small>a.n. {{ $bank->account_name }}</small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <a href="{{ $waLink }}" target="_blank" class="btn btn-success mt-4">Hubungi via WhatsApp</a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="summary-panel">
                    <h5>Item Pesanan</h5>
                    @foreach ($order->orderItems as $item)
                        <div class="checkout-item">
                            <div>
                                <strong>{{ $item->product_name }}</strong>
                                <div class="small text-muted">{{ $item->quantity }} x Rp {{ number_format((float) $item->price, 0, ',', '.') }}</div>
                            </div>
                            <span>Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    setTimeout(function () {
        window.location.href = @json(route('checkout.success', $order->order_number));
    }, 3000);
</script>
@endpush
