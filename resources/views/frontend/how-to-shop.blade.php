@extends('frontend.layouts.app')

@section('title', 'Cara Belanja - GulaEdan')

@section('content')
<section class="content-banner" style="background-image: linear-gradient(90deg, rgba(0,0,0,.62), rgba(0,0,0,.18)), url('{{ asset('storage/'.($page->banner_image ?? 'pages/howto-banner.jpg')) }}');">
    <div class="container">
        <h1>Cara Belanja</h1>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="content-body">
            {!! $page->content ?? '<h2>Cara Belanja di GulaEdan</h2><ol><li>Pilih produk gula yang Anda inginkan</li><li>Masukkan ke keranjang</li><li>Checkout dan selesaikan pembayaran</li></ol>' !!}
        </div>
    </div>
</section>
@endsection
