@php
    $siteSettings = isset($settings) ? $settings : \App\Models\SiteSetting::pluck('value', 'key');
    $brandName = $siteSettings['brand_name'] ?? 'GulaEdan';
    $waNumber = $siteSettings['phone_whatsapp'] ?? '';
    $cartCount = count(session('cart', []));
    $isCheckout = request()->routeIs('checkout.*');
    $seoTitle = trim($__env->yieldContent('title', $brandName));
    $seoDescription = trim($__env->yieldContent('meta_description', $siteSettings['seo_meta_description'] ?? $siteSettings['hero_subtitle'] ?? 'Gula artisan bercita rasa indie, dipilih untuk dapur rumahan, kafe, dan hadiah manis.'));
    $seoImage = trim($__env->yieldContent('meta_image', asset('storage/'.($siteSettings['logo'] ?? 'logo.png'))));
    $canonicalUrl = url()->current();
    $socialLinks = array_values(array_filter([
        ! empty($siteSettings['instagram']) ? 'https://instagram.com/'.$siteSettings['instagram'] : null,
        ! empty($siteSettings['facebook']) ? 'https://facebook.com/'.$siteSettings['facebook'] : null,
        ! empty($siteSettings['tiktok']) ? 'https://www.tiktok.com/'.ltrim($siteSettings['tiktok'], '@') : null,
    ]));
    $searchActionUrl = route('products.index').'?search={search_term_string}';
    $globalSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Organization',
                'name' => $brandName,
                'url' => url('/'),
                'email' => $siteSettings['email'] ?? null,
                'telephone' => $waNumber,
                'sameAs' => $socialLinks,
            ],
            [
                '@type' => 'WebSite',
                'name' => $brandName,
                'url' => url('/'),
                'potentialAction' => [
                    '@type' => 'SearchAction',
                    'target' => $searchActionUrl,
                    'query-input' => 'required name=search_term_string',
                ],
            ],
        ],
    ];
@endphp
<!doctype html>
<html lang="id">
<head>
    <!-- [SEO_CORE] Meta dasar, canonical, Open Graph, dan Twitter Card untuk semua halaman frontend. -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $brandName }}">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $seoImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $seoImage }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/frontend.css') }}" rel="stylesheet">
    @stack('seo')
    <!-- [SEO_SCHEMA] Structured data global: Organization + WebSite search action. -->
    <script type="application/ld+json">
        @json($globalSchema)
    </script>
</head>
<body class="indie-sugar-theme {{ $isCheckout ? 'checkout-page' : '' }}">
    <!-- [LAYOUT_NAV] Navigasi utama toko. -->
    <nav class="navbar navbar-expand-lg indie-navbar border-bottom sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold brand-mark" href="{{ route('home') }}">{{ $brandName }}</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Produk</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('how-to-shop') }}">Cara Belanja</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('track-order') }}">Lacak Pesanan</a></li>
                </ul>
                <form class="d-flex nav-search me-lg-3" action="{{ route('products.index') }}" method="GET">
                    <input class="form-control" type="search" name="search" value="{{ request('search') }}" placeholder="Cari gula, hampers, atau paket">
                    <button class="btn btn-dark" type="submit">Cari</button>
                </form>
                <a class="btn btn-outline-dark position-relative" href="{{ route('cart.index') }}">
                    Keranjang
                    <span id="cart-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark">{{ $cartCount }}</span>
                </a>
            </div>
        </div>
    </nav>

    @if (session('error'))
        <div class="container mt-3">
            <div class="alert alert-danger">{{ session('error') }}</div>
        </div>
    @endif

    <!-- [LAYOUT_CONTENT] Konten halaman spesifik di-render di sini. -->
    <main>
        @yield('content')
    </main>

    <!-- [LAYOUT_FOOTER] Footer kontak dan sosial media. -->
    <footer class="site-footer mt-5">
        <div class="container py-5">
            <div class="row g-4">
                <div class="col-md-5">
                    <h5 class="fw-bold">{{ $brandName }}</h5>
                    <p class="text-muted mb-2">{{ $siteSettings['hero_subtitle'] ?? 'Gula artisan untuk rasa harian yang lebih hangat.' }}</p>
                    <p class="mb-0">{{ $siteSettings['address'] ?? '' }}</p>
                </div>
                <div class="col-md-3">
                    <h6 class="fw-semibold">Kontak</h6>
                    <p class="mb-1">WA: {{ $waNumber }}</p>
                    <p class="mb-0">Email: {{ $siteSettings['email'] ?? '' }}</p>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-semibold">Sosial Media</h6>
                    <div class="d-flex gap-2 flex-wrap">
                        <span class="social-pill">Instagram: {{ $siteSettings['instagram'] ?? '-' }}</span>
                        <span class="social-pill">Facebook: {{ $siteSettings['facebook'] ?? '-' }}</span>
                        <span class="social-pill">TikTok: {{ $siteSettings['tiktok'] ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- [FLOATING_WA] Tombol WhatsApp disembunyikan otomatis di halaman checkout. -->
    @if (!$isCheckout && $waNumber)
        <a class="floating-whatsapp text-white text-decoration-none fw-bold" href="https://wa.me/{{ $waNumber }}" target="_blank" aria-label="WhatsApp">WA</a>
    @endif

    <!-- [SCRIPT_VENDOR] Library UI dan interaksi frontend. -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/frontend.js') }}"></script>
    @stack('scripts')
</body>
</html>
