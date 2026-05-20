@extends('frontend.layouts.app')

@section('title', 'Midtrans - GulaEdan')

@section('content')
<section class="page-header">
    <div class="container">
        <h1>Pembayaran Midtrans</h1>
        <p class="mb-0">Order {{ $order->order_number }} sudah dibuat.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="checkout-panel text-center">
            <h4>Integrasi Midtrans Snap disiapkan untuk tahap berikutnya.</h4>
            <p class="text-muted">Untuk saat ini Anda bisa lanjut melihat detail order.</p>
            <a href="{{ route('checkout.success', $order->order_number) }}" class="btn btn-dark">Lihat Order</a>
        </div>
    </div>
</section>
@endsection
