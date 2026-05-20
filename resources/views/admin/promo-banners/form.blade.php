@extends('admin.layouts.app')

@section('title', $banner->exists ? 'Edit Banner' : 'Tambah Banner')
@section('page_title', $banner->exists ? 'Edit Banner' : 'Tambah Banner')

@section('content')
<form action="{{ $banner->exists ? route('admin.promo-banners.update', $banner) : route('admin.promo-banners.store') }}" method="POST" enctype="multipart/form-data" class="card">
    @csrf @if($banner->exists) @method('PUT') @endif
    <div class="card-body row g-3">
        <div class="col-md-6"><label class="form-label">Title</label><input name="title" value="{{ old('title', $banner->title) }}" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label">Link</label><input name="link" value="{{ old('link', $banner->link) }}" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">Start Date</label><input type="date" name="start_date" value="{{ old('start_date', optional($banner->start_date)->format('Y-m-d')) }}" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">End Date</label><input type="date" name="end_date" value="{{ old('end_date', optional($banner->end_date)->format('Y-m-d')) }}" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">Sort Order</label><input type="number" name="sort_order" value="{{ old('sort_order', $banner->sort_order ?? 0) }}" class="form-control" required></div>
        <div class="col-md-8"><label class="form-label">Image</label><input type="file" name="image" class="form-control image-preview-input" accept="image/*" data-preview="#bannerPreview" @required(! $banner->exists)><small class="text-muted">JPG/PNG/WebP, 2MB, min 400x200.</small><div id="bannerPreview" class="preview-grid mt-3"></div></div>
        <div class="col-md-4 d-flex align-items-end"><label class="form-check form-switch"><input class="form-check-input" type="checkbox" name="is_active" value="1" @checked(old('is_active', $banner->is_active ?? true))><span class="form-check-label">Aktif</span></label></div>
    </div>
    <div class="card-footer bg-white"><button class="btn btn-primary">Simpan</button><a href="{{ route('admin.promo-banners.index') }}" class="btn btn-outline-secondary">Batal</a></div>
</form>
@endsection
