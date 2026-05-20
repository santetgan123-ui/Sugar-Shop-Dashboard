@extends('frontend.layouts.app')

@section('title', 'Katalog Gula Artisan - GulaEdan')
@section('meta_description', 'Jelajahi katalog gula artisan GulaEdan dengan filter kategori, harga, dan pencarian cepat.')

@php
    $itemListSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'ItemList',
        'itemListElement' => $products->values()->map(fn ($product, $index) => [
            '@type' => 'ListItem',
            'position' => $index + 1,
            'url' => route('products.show', $product->slug),
            'name' => $product->name,
        ])->all(),
    ];
@endphp

@push('seo')
<!-- [SEO_ITEMLIST] Schema daftar produk untuk halaman katalog. -->
<script type="application/ld+json">
    @json($itemListSchema)
</script>
@endpush

@section('content')
<!-- [PRODUCT_INDEX_HEADER] Header katalog dan copy tema gula. -->
<section class="page-header">
    <div class="container">
        <h1>Katalog Gula</h1>
        <p class="mb-0">Pilih gula artisan favorit dengan filter yang cepat.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <form action="{{ route('products.index') }}" method="GET" class="row g-4">
            <aside class="col-lg-3">
                <div class="filter-panel">
                    <h5 class="mb-3">Filter</h5>
                    <div class="mb-4">
                        <label class="form-label">Cari</label>
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Nama gula atau paket">
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Kategori</label>
                        @foreach ($categories as $category)
                            <label class="form-check">
                                <input class="form-check-input" type="radio" name="category" value="{{ $category->id }}" @checked(request('category') == $category->id)>
                                <span class="form-check-label">{{ $category->name }}</span>
                            </label>
                        @endforeach
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Harga</label>
                        <input type="number" name="min_price" value="{{ request('min_price') }}" class="form-control mb-2" placeholder="Minimal">
                        <input type="number" name="max_price" value="{{ request('max_price') }}" class="form-control" placeholder="Maksimal">
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Urutkan</label>
                        <select name="sort" class="form-select">
                            <option value="">Terbaru</option>
                            <option value="price_asc" @selected(request('sort') == 'price_asc')>Harga termurah</option>
                            <option value="price_desc" @selected(request('sort') == 'price_desc')>Harga tertinggi</option>
                        </select>
                    </div>
                    <div class="d-grid gap-2">
                        <button class="btn btn-dark" type="submit">Terapkan</button>
                        <a class="btn btn-outline-secondary" href="{{ route('products.index') }}">Reset</a>
                    </div>
                </div>
            </aside>
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <p class="mb-0 text-muted">{{ $products->total() }} produk ditemukan</p>
                </div>
                <div class="row g-4">
                    @forelse ($products as $product)
                        <div class="col-6 col-xl-3">
                            @include('frontend.partials-product-card', ['product' => $product])
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="empty-state">Produk tidak ditemukan.</div>
                        </div>
                    @endforelse
                </div>
                <div class="mt-4">
                    {{ $products->links() }}
                </div>
            </div>
        </form>
    </div>
</section>
@endsection
