@extends('frontend.layouts.app')

@section('title', 'Tentang Kami - GulaEdan')

@section('content')
<section class="content-banner" style="background-image: linear-gradient(90deg, rgba(0,0,0,.62), rgba(0,0,0,.18)), url('{{ asset('storage/'.($page->banner_image ?? 'pages/about-banner.jpg')) }}');">
    <div class="container">
        <h1>Tentang GulaEdan</h1>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-7">
                <div class="content-body">
                    {!! $page->content ?? '<h2>Tentang GulaEdan</h2><p>Kami adalah toko gula artisan online dengan rasa berani, hangat, dan karakter indie.</p>' !!}
                </div>
            </div>
            <div class="col-lg-5">
                <div class="summary-panel">
                    <h5>Info Kontak</h5>
                    <p class="mb-1">WhatsApp: {{ $settings['phone_whatsapp'] ?? '-' }}</p>
                    <p class="mb-1">Email: {{ $settings['email'] ?? '-' }}</p>
                    <p class="mb-3">{{ $settings['address'] ?? '-' }}</p>
                    <div class="map-frame">
                        <iframe
                            src="https://maps.google.com/maps?q={{ $settings['store_latitude'] ?? '-6.200000' }},{{ $settings['store_longitude'] ?? '106.816666' }}&z=14&output=embed"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
