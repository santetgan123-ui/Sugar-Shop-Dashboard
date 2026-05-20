@extends('frontend.layouts.app')

@section('title', 'Checkout - GulaEdan')

@section('content')
@php
    $subtotal = collect($cart)->sum(fn ($item) => $item['price'] * $item['quantity']);
    $weightTotal = collect($cart)->sum(fn ($item) => $item['weight'] * $item['quantity']);
@endphp
<section class="page-header">
    <div class="container">
        <h1>Checkout</h1>
        <p class="mb-0">Lengkapi data pembeli dan pilih metode pembayaran.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <form action="{{ route('checkout.process') }}" method="POST" class="row g-4">
            @csrf
            <div class="col-lg-8">
                <div class="checkout-panel">
                    <div class="checkout-step">1</div>
                    <h5>Data Pembeli</h5>
                    <div class="row g-3 mt-1">
                        <div class="col-md-6">
                            <label class="form-label">Nama</label>
                            <input type="text" name="customer_name" value="{{ old('customer_name') }}" class="form-control @error('customer_name') is-invalid @enderror" required>
                            @error('customer_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nomor WhatsApp</label>
                            <input type="text" name="customer_phone" value="{{ old('customer_phone') }}" class="form-control @error('customer_phone') is-invalid @enderror" required>
                            @error('customer_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="customer_email" value="{{ old('customer_email') }}" class="form-control @error('customer_email') is-invalid @enderror" required>
                            @error('customer_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kota Alamat</label>
                            <input type="text" name="city" value="{{ old('city') }}" class="form-control @error('city') is-invalid @enderror" required>
                            @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Alamat Lengkap</label>
                            <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="3" required>{{ old('address') }}</textarea>
                            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kode Pos</label>
                            <input type="text" name="postal_code" value="{{ old('postal_code') }}" class="form-control">
                        </div>
                    </div>
                </div>

                <div class="checkout-panel mt-4">
                    <div class="checkout-step">2</div>
                    <h5>Pengiriman</h5>
                    <label class="form-label mt-3">Kota Pengiriman</label>
                    <select name="shipping_city_id" id="checkoutShippingSelect" class="form-select @error('shipping_city_id') is-invalid @enderror" onchange="calculateCheckoutShipping()" required>
                        <option value="">Pilih kota</option>
                        @foreach ($shippingRates as $rate)
                            <option value="{{ $rate->id }}" data-city="{{ $rate->city_name }}" data-base="{{ $rate->base_cost }}" data-per-kg="{{ $rate->cost_per_kg }}" @selected(old('shipping_city_id') == $rate->id)>{{ $rate->city_name }}</option>
                        @endforeach
                    </select>
                    @error('shipping_city_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="checkout-panel mt-4">
                    <div class="checkout-step">3</div>
                    <h5>Pembayaran</h5>
                    <div class="payment-options mt-3">
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="bank_transfer" @checked(old('payment_method', 'bank_transfer') == 'bank_transfer')>
                            <span>
                                <strong>Bank Transfer</strong>
                                <small>Transfer manual ke rekening toko.</small>
                            </span>
                        </label>
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="midtrans" @checked(old('payment_method') == 'midtrans')>
                            <span>
                                <strong>Midtrans</strong>
                                <small>Placeholder integrasi Snap untuk tahap berikutnya.</small>
                            </span>
                        </label>
                    </div>
                    @error('payment_method')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="col-lg-4">
                <div class="summary-panel sticky-lg-top checkout-summary">
                    <div class="checkout-step">4</div>
                    <h5>Review Order</h5>
                    <div class="checkout-items">
                        @foreach ($cart as $item)
                            <div class="checkout-item">
                                <div>
                                    <strong>{{ $item['name'] }}</strong>
                                    <div class="small text-muted">{{ $item['quantity'] }} x Rp {{ number_format($item['price'], 0, ',', '.') }}</div>
                                </div>
                                <span>Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="summary-line mt-3"><span>Subtotal</span><strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong></div>
                    <div class="summary-line"><span>Ongkir</span><strong id="checkout-shipping-cost">Rp 0</strong></div>
                    <div class="summary-line total"><span>Total</span><strong id="checkout-grand-total">Rp {{ number_format($subtotal, 0, ',', '.') }}</strong></div>
                    <button class="btn btn-warning w-100 mt-4 fw-semibold" type="submit">Bayar Sekarang</button>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script>
    window.checkoutSubtotal = {{ $subtotal }};
    window.checkoutWeightTotal = {{ $weightTotal }};
    calculateCheckoutShipping();
</script>
@endpush
