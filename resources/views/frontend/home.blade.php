@extends('frontend.layouts.app')

@section('title', ($settings['brand_name'] ?? 'GulaEdan').' - Gula Artisan Nusantara')
@section('meta_description', 'Belanja gula artisan bertema indie: gula aren, gula kelapa, gula semut, dan paket manis untuk rumah, kafe, serta hadiah.')

@section('content')
@php
    $heroImage = $banners->first()->image ?? 'banners/flash-sale.jpg';
@endphp
<!-- [HOME_HERO_PARALLAX] Hero utama dengan parallax 3D bertema gula indie. -->
<section class="hero-section indie-hero" data-parallax-scene>
    <div class="hero-grain" aria-hidden="true"></div>
    <div class="container hero-content position-relative">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <p class="hero-kicker mb-3">Batch kecil, rasa hangat, dipilih pelan-pelan</p>
                <h1>{{ $settings['hero_title'] ?? 'Gula Artisan untuk Ritual Manis Harian' }}</h1>
                <p class="lead">{{ $settings['hero_subtitle'] ?? 'Pilihan gula aren, kelapa, dan gula semut dengan karakter indie yang cocok untuk kopi, kue, dan dapur rumah.' }}</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ $settings['hero_cta_link'] ?? route('products.index') }}" class="btn btn-warning btn-lg fw-semibold">{{ $settings['hero_cta_text'] ?? 'Belanja Sekarang' }}</a>
                    <a href="{{ route('how-to-shop') }}" class="btn btn-outline-light btn-lg">Cara Belanja</a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="sugar-stage" aria-label="Visual parallax gula artisan">
                    <div class="sugar-layer sugar-layer-back" data-depth="0.08"></div>
                    <div class="sugar-pack sugar-layer" data-depth="0.16">
                        <span class="pack-label">GulaEdan</span>
                        <strong>Aren No. 01</strong>
                        <small>small batch</small>
                    </div>
                    <div class="sugar-cube cube-one sugar-layer" data-depth="0.28"></div>
                    <div class="sugar-cube cube-two sugar-layer" data-depth="0.2"></div>
                    <div class="sugar-spoon sugar-layer" data-depth="0.12"></div>
                    <div class="sugar-shadow"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- [HOME_PROMO] Promo aktif dan countdown flash sale. -->
<section class="py-5">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between gap-3 mb-4">
            <div>
                <h2 class="section-title mb-1">Promo Racikan Manis</h2>
                <p class="text-muted mb-0">Paket gula pilihan untuk stok rumah dan kafe.</p>
            </div>
            <div class="flash-countdown">
                Flash sale: <span id="flash-sale-countdown">Memuat</span>
            </div>
        </div>

        <div id="promoCarousel" class="carousel slide promo-carousel" data-bs-ride="carousel">
            <div class="carousel-inner">
                @forelse ($banners as $banner)
                    <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                        <div class="promo-slide">
                            <img src="{{ asset('storage/'.$banner->image) }}" alt="{{ $banner->title }}" onerror="this.classList.add('d-none');">
                            <div class="promo-slide-copy">
                                <h3>{{ $banner->title }}</h3>
                                @if ($banner->link)
                                    <a class="btn btn-light" href="{{ $banner->link }}">Lihat Promo</a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="carousel-item active">
                        <div class="promo-slide">
                            <div class="promo-slide-copy">
                                <h3>Flash Sale GulaEdan</h3>
                                <a class="btn btn-light" href="{{ route('products.index') }}">Lihat Produk</a>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#promoCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#promoCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
</section>

<!-- [HOME_CATEGORIES] Kategori populer. -->
<section class="py-5 category-band">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="section-title mb-1">Kategori Populer</h2>
                <p class="text-muted mb-0">Pilih jenis gula sesuai kebutuhan rasa.</p>
            </div>
            <a href="{{ route('products.index') }}" class="btn btn-outline-dark">Semua Produk</a>
        </div>
        <div class="row g-4">
            @foreach ($categories as $category)
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('products.index', ['category' => $category->id]) }}" class="category-card text-decoration-none">
                        <div class="category-visual">
                            @if ($category->image)
                                <img src="{{ asset('storage/'.$category->image) }}" alt="{{ $category->name }}">
                            @else
                                {{ strtoupper(substr($category->name, 0, 1)) }}
                            @endif
                        </div>
                        <strong>{{ $category->name }}</strong>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- [HOME_PRODUCTS] Grid produk unggulan. -->
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="section-title mb-1">Produk Unggulan</h2>
                <p class="text-muted mb-0">Pilihan terbaru dari katalog gula artisan.</p>
            </div>
            <a href="{{ route('products.index') }}" class="btn btn-dark">Belanja</a>
        </div>
        <div class="row g-4">
            @foreach ($products as $product)
                <div class="col-6 col-lg-3">
                    @include('frontend.partials-product-card', ['product' => $product])
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection

@push('scripts')
<!-- [SCRIPT_HOME] Inisialisasi countdown dan parallax hero. -->
<script>
    startFlashSaleCountdown(@json($settings['flash_sale_end_time'] ?? now()->addDays(7)->format('Y-m-d H:i:s')));
    initIndieSugarParallax();
</script>
@endpush
