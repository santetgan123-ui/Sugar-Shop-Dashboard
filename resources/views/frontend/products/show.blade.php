@extends('frontend.layouts.app')

@php
    $images = $product->images ?? [];
    $sizes = $product->sizes ?? [];
    $colors = $product->colors ?? [];
    $price = (float) $product->price;
    $finalPrice = (float) ($product->discount_price ?? $product->price);
    $hasDiscount = $product->discount_price && $product->discount_price < $product->price;
    $discountPercent = $hasDiscount ? round((($price - $finalPrice) / $price) * 100) : 0;
    $schemaImage = count($images) ? asset('storage/'.$images[0]) : null;
    $productSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $product->name,
        'description' => strip_tags($product->description ?: 'Produk gula artisan GulaEdan.'),
        'image' => $schemaImage,
        'sku' => 'GI-'.$product->id,
        'brand' => [
            '@type' => 'Brand',
            'name' => 'GulaEdan',
        ],
        'offers' => [
            '@type' => 'Offer',
            'url' => route('products.show', $product->slug),
            'priceCurrency' => 'IDR',
            'price' => $finalPrice,
            'availability' => $product->stock > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
        ],
    ];
@endphp

@section('title', $product->name.' - GulaEdan')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($product->description ?: 'Produk gula artisan GulaEdan dengan rasa hangat dan karakter alami.'), 155))

@push('seo')
<!-- [SEO_PRODUCT] Schema Product untuk detail produk. -->
<script type="application/ld+json">
    @json($productSchema)
</script>
@endpush

@section('content')
<!-- [PRODUCT_SHOW] Detail produk, gallery, varian, dan add to cart. -->
<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <div class="product-gallery">
                    <div class="gallery-main">
                        @if (count($images))
                            <img id="mainProductImage" src="{{ asset('storage/'.$images[0]) }}" alt="{{ $product->name }}" onerror="this.classList.add('d-none'); this.nextElementSibling.classList.remove('d-none');">
                        @endif
                        <div class="product-image-fallback gallery-fallback {{ count($images) ? 'd-none' : '' }}">
                            <span>{{ strtoupper(substr($product->name, 0, 1)) }}</span>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-3 flex-wrap">
                        @foreach ($images as $image)
                            <button class="thumb-btn" type="button" onclick="changeMainImage('{{ asset('storage/'.$image) }}')">
                                <img src="{{ asset('storage/'.$image) }}" alt="{{ $product->name }}" onerror="this.parentElement.classList.add('d-none');">
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="mb-2 text-muted">{{ $product->category->name ?? 'Produk' }}</div>
                <h1 class="product-detail-title">{{ $product->name }}</h1>
                <div class="d-flex align-items-center gap-3 my-3 flex-wrap">
                    <div class="product-detail-price">Rp {{ number_format($finalPrice, 0, ',', '.') }}</div>
                    @if ($hasDiscount)
                        <div class="text-muted text-decoration-line-through">Rp {{ number_format($price, 0, ',', '.') }}</div>
                        <span class="badge text-bg-warning">Diskon {{ $discountPercent }}%</span>
                    @endif
                </div>
                <div class="text-muted mb-4">Stok: {{ $product->stock }} pcs | Berat: {{ $product->weight }} gram</div>
                <div class="mb-4 product-description">{!! nl2br(e($product->description)) !!}</div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Ukuran</label>
                    <div id="sizeOptions">
                        @forelse ($sizes as $size)
                            <button class="size-option" type="button" data-size="{{ $size }}">{{ $size }}</button>
                        @empty
                            <span class="text-muted">Tidak ada pilihan ukuran</span>
                        @endforelse
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Warna</label>
                    <div id="colorOptions">
                        @forelse ($colors as $color)
                            <button class="color-option" type="button" style="background: {{ $color['hex'] ?? '#ddd' }}" data-color="{{ $color['name'] ?? '' }}" title="{{ $color['name'] ?? '' }}"></button>
                        @empty
                            <span class="text-muted">Tidak ada pilihan warna</span>
                        @endforelse
                    </div>
                    <div class="small text-muted mt-2" id="selectedColorLabel"></div>
                </div>

                <div class="d-flex gap-3 align-items-center mb-4">
                    <label class="form-label mb-0 fw-semibold">Qty</label>
                    <input id="quantityInput" type="number" class="form-control qty-input" value="1" min="1" max="{{ $product->stock }}">
                </div>

                <button class="btn btn-dark btn-lg w-100" type="button" onclick="handleProductAddToCart({{ $product->id }})">Tambah ke Keranjang</button>
            </div>
        </div>
    </div>
</section>

<section class="py-5 category-band">
    <div class="container">
        <h2 class="section-title mb-4">Produk Terkait</h2>
        <div class="row g-4">
            @forelse ($relatedProducts as $related)
                <div class="col-6 col-lg-3">
                    @include('frontend.partials-product-card', ['product' => $related])
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state">Belum ada produk terkait.</div>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    window.productHasSizes = @json(count($sizes) > 0);
    window.productHasColors = @json(count($colors) > 0);
</script>
@endpush
