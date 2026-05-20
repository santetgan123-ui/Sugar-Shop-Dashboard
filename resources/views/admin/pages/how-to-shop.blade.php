@extends('admin.layouts.app')

@section('title', 'How To Shop')
@section('page_title', 'Edit Cara Belanja')

@section('content')
<form action="{{ route('admin.pages.how-to-shop.update') }}" method="POST" enctype="multipart/form-data" class="card">
    @csrf
    <div class="card-body">
        <label class="form-label">Banner Image</label>
        <input type="file" name="banner_image" class="form-control image-preview-input" accept="image/*" data-preview="#pagePreview">
        <div id="pagePreview" class="preview-grid mt-3"></div>
        <label class="form-label mt-4">Konten</label>
        <input id="content" type="hidden" name="content" value="{{ old('content', $page->content) }}">
        <trix-editor input="content"></trix-editor>
        <label class="form-check form-switch mt-3"><input class="form-check-input" type="checkbox" name="is_active" value="1" @checked($page->is_active)><span class="form-check-label">Aktif</span></label>
    </div>
    <div class="card-footer bg-white"><button class="btn btn-primary">Update</button></div>
</form>
@endsection
