@extends('admin.layouts.app')

@section('title', $product->exists ? 'Edit Produk' : 'Tambah Produk')
@section('page_title', $product->exists ? 'Edit Produk' : 'Tambah Produk')

@section('content')
@php
    $sizesText = old('sizes_text', implode(', ', $product->sizes ?? []));
    $colorsJson = old('colors', json_encode($product->colors ?? []));
@endphp
<form action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if ($product->exists)
        @method('PUT')
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card"><div class="card-body">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label">Nama</label>
                        <input type="text" name="name" id="nameInput" value="{{ old('name', $product->name) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Slug</label>
                        <input type="text" name="slug" id="slugInput" value="{{ old('slug', $product->slug) }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kategori</label>
                        <select name="category_id" class="form-select" required>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Harga</label>
                        <input type="number" name="price" value="{{ old('price', $product->price) }}" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Harga Diskon</label>
                        <input type="number" name="discount_price" value="{{ old('discount_price', $product->discount_price) }}" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Berat (gram)</label>
                        <input type="number" name="weight" value="{{ old('weight', $product->weight) }}" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Deskripsi</label>
                        <input id="description" type="hidden" name="description" value="{{ old('description', $product->description) }}">
                        <trix-editor input="description"></trix-editor>
                    </div>
                </div>
            </div></div>

            <div class="card mt-4"><div class="card-body">
                <h5>Varian</h5>
                <label class="form-label">Ukuran</label>
                <input type="text" name="sizes_text" value="{{ $sizesText }}" class="form-control mb-3" placeholder="S, M, L, XL">

                <label class="form-label">Warna</label>
                <input type="hidden" name="colors" id="colorsInput" value="{{ $colorsJson }}">
                <div id="colorList" class="mb-3"></div>
                <button type="button" class="btn btn-outline-primary" onclick="openColorPickerModal()">Tambah Warna</button>
            </div></div>
        </div>
        <div class="col-lg-4">
            <div class="card"><div class="card-body">
                <h5>Gambar</h5>
                @if ($product->exists && $product->images)
                    <div class="existing-images mb-3">
                        @foreach ($product->images as $image)
                            <label class="existing-image">
                                <img src="{{ asset('storage/'.$image) }}" alt="Produk">
                                <input type="checkbox" name="existing_images[]" value="{{ $image }}" checked>
                                <small>pertahankan</small>
                            </label>
                        @endforeach
                    </div>
                @endif
                <input type="file" name="images[]" class="form-control image-preview-input" multiple accept="image/*" data-preview="#imagePreview">
                <small class="text-muted">Maksimal 5 gambar, JPG/PNG/WebP, 2MB, min 200x200.</small>
                <div id="imagePreview" class="preview-grid mt-3"></div>
            </div></div>

            <div class="card mt-4"><div class="card-body">
                <label class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true))>
                    <span class="form-check-label">Aktif</span>
                </label>
                <button class="btn btn-primary w-100 mt-3" type="submit">Simpan Produk</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary w-100 mt-2">Batal</a>
            </div></div>
        </div>
    </div>
</form>

<div class="modal fade" id="colorPickerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Warna</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <label class="form-label">Nama Warna</label>
                <input type="text" id="colorName" class="form-control mb-3">
                <label class="form-label">Hex</label>
                <div class="d-flex gap-3 align-items-center">
                    <input type="color" id="colorHex" class="form-control form-control-color" value="#FF0000">
                    <div id="colorPreview" class="color-preview"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="addColor()">Simpan Warna</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    selectedColors = JSON.parse(@json($colorsJson ?: '[]'));
    renderColorList();
</script>
@endpush
