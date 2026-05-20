@extends('admin.layouts.app')

@section('title', $category->exists ? 'Edit Kategori' : 'Tambah Kategori')
@section('page_title', $category->exists ? 'Edit Kategori' : 'Tambah Kategori')

@section('content')
<form action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="card">
    @csrf
    @if ($category->exists) @method('PUT') @endif
    <div class="card-body row g-3">
        <div class="col-md-6">
            <label class="form-label">Nama</label>
            <input type="text" name="name" id="nameInput" value="{{ old('name', $category->name) }}" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Slug</label>
            <input type="text" name="slug" id="slugInput" value="{{ old('slug', $category->slug) }}" class="form-control">
        </div>
        <div class="col-md-6">
            <label class="form-label">Gambar</label>
            <input type="file" name="image" class="form-control image-preview-input" accept="image/*" data-preview="#categoryPreview">
            <div id="categoryPreview" class="preview-grid mt-3"></div>
        </div>
        <div class="col-md-3">
            <label class="form-label">Urutan</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order ?? 0) }}" class="form-control" required>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <label class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active ?? true))>
                <span class="form-check-label">Aktif</span>
            </label>
        </div>
    </div>
    <div class="card-footer bg-white">
        <button class="btn btn-primary" type="submit">Simpan</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
@endsection
