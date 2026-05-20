@php
    $images = $product->images ?? [];
    $image = $images[0] ?? null;
    $price = (float) $product->price;
    $finalPrice = (float) ($product->discount_price ?? $product->price);
    $hasDiscount = $product->discount_price && $product->discount_price < $product->price;
@endphp
<div class="product-card h-100 bg-white">
    <a href="{{ route('products.show', $product->slug) }}" class="product-image-link">
        @if ($image)
            <img src="{{ asset('storage/'.$image) }}" class="product-image" alt="{{ $product->name }}" onerror="this.classList.add('d-none'); this.nextElementSibling.classList.remove('d-none');">
        @endif
        <div class="product-image-fallback {{ $image ? 'd-none' : '' }}">
            <span>{{ strtoupper(substr($product->name, 0, 1)) }}</span>
        </div>
    </a>
    <div class="p-3">
        <div class="small text-muted mb-1">{{ $product->category->name ?? 'Produk' }}</div>
        <h6 class="product-title mb-2">
            <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none text-dark">{{ $product->name }}</a>
        </h6>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <strong>Rp {{ number_format($finalPrice, 0, ',', '.') }}</strong>
            @if ($hasDiscount)
                <span class="text-muted text-decoration-line-through small">Rp {{ number_format($price, 0, ',', '.') }}</span>
            @endif
        </div>
        <a href="{{ route('products.show', $product->slug) }}" class="btn btn-sm btn-outline-dark w-100 mt-3">Lihat Detail</a>
    </div>
</div>
