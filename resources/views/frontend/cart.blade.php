@extends('frontend.layouts.app')

@section('title', 'Keranjang - GulaEdan')

@section('content')
@php
    $subtotal = collect($cart)->sum(fn ($item) => $item['price'] * $item['quantity']);
    $weightTotal = collect($cart)->sum(fn ($item) => $item['weight'] * $item['quantity']);
@endphp
<section class="page-header">
    <div class="container">
        <h1>Keranjang</h1>
        <p class="mb-0">Cek produk dan estimasi ongkir sebelum checkout.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        @if (empty($cart))
            <div class="empty-state">
                <h4>Keranjang Anda kosong</h4>
                <p class="text-muted">Mulai pilih koleksi terbaru GulaEdan.</p>
                <a href="{{ route('products.index') }}" class="btn btn-dark">Belanja</a>
            </div>
        @else
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="table-responsive cart-table-wrap">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th>Qty</th>
                                    <th>Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($cart as $cartId => $item)
                                    @php $rowId = md5($cartId); @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex gap-3 align-items-center">
                                                <div class="cart-thumb">
                                                    @if ($item['image'])
                                                        <img src="{{ asset('storage/'.$item['image']) }}" alt="{{ $item['name'] }}" onerror="this.classList.add('d-none'); this.nextElementSibling.classList.remove('d-none');">
                                                    @endif
                                                    <span class="{{ $item['image'] ? 'd-none' : '' }}">{{ strtoupper(substr($item['name'], 0, 1)) }}</span>
                                                </div>
                                                <div>
                                                    <a class="fw-semibold text-dark text-decoration-none" href="{{ route('products.show', $item['slug']) }}">{{ $item['name'] }}</a>
                                                    <div class="small text-muted">{{ $item['size'] ?: '-' }} / {{ $item['color'] ?: '-' }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                                        <td>
                                            <div class="qty-control">
                                                <button type="button" onclick="changeCartQty('{{ $cartId }}', '{{ $rowId }}', -1)">-</button>
                                                <input id="qty-{{ $rowId }}" type="number" value="{{ $item['quantity'] }}" min="1" onchange="updateCartQty('{{ $cartId }}', this.value, '{{ $rowId }}')">
                                                <button type="button" onclick="changeCartQty('{{ $cartId }}', '{{ $rowId }}', 1)">+</button>
                                            </div>
                                        </td>
                                        <td id="subtotal-{{ $rowId }}">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</td>
                                        <td><button class="btn btn-sm btn-outline-danger" type="button" onclick="removeFromCart('{{ $cartId }}')">Hapus</button></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="summary-panel">
                        <h5>Ringkasan</h5>
                        <label class="form-label mt-3">Kota Pengiriman</label>
                        <select id="shippingRateSelect" class="form-select" onchange="calculateCartShipping()">
                            <option value="">Pilih kota</option>
                            @foreach ($shippingRates as $rate)
                                <option value="{{ $rate->id }}" data-base="{{ $rate->base_cost }}" data-per-kg="{{ $rate->cost_per_kg }}">{{ $rate->city_name }}</option>
                            @endforeach
                        </select>
                        <div class="summary-line mt-4"><span>Subtotal</span><strong id="cart-subtotal">Rp {{ number_format($subtotal, 0, ',', '.') }}</strong></div>
                        <div class="summary-line"><span>Ongkir</span><strong id="shipping-cost">Rp 0</strong></div>
                        <div class="summary-line total"><span>Total</span><strong id="cart-grand-total">Rp {{ number_format($subtotal, 0, ',', '.') }}</strong></div>
                        <a class="btn btn-dark w-100 mt-4" href="{{ route('checkout.index') }}">Checkout</a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script>
    window.cartSubtotal = {{ $subtotal }};
    window.cartWeightTotal = {{ $weightTotal }};
</script>
@endpush
