@extends('admin.layouts.app')

@section('title', 'Promo Banners')
@section('page_title', 'Promo Banners')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h5>Promo Banner</h5>
    <a href="{{ route('admin.promo-banners.create') }}" class="btn btn-primary">Tambah Banner</a>
</div>
<div class="card"><div class="card-body">
    <div id="bannerSortable" class="banner-list">
        @foreach ($banners as $banner)
            <div class="banner-row" data-id="{{ $banner->id }}">
                <div class="drag-handle">::</div>
                <div class="admin-thumb wide"><img src="{{ asset('storage/'.$banner->image) }}" alt="{{ $banner->title }}"></div>
                <div class="flex-grow-1">
                    <strong>{{ $banner->title }}</strong>
                    <div class="small text-muted">{{ $banner->link ?: '-' }} | {{ optional($banner->start_date)->format('d M Y') ?: '-' }} - {{ optional($banner->end_date)->format('d M Y') ?: '-' }}</div>
                </div>
                <span class="badge {{ $banner->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $banner->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                <a href="{{ route('admin.promo-banners.edit', $banner) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('admin.promo-banners.destroy', $banner) }}" method="POST" onsubmit="event.preventDefault(); confirmDelete(this);">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </div>
        @endforeach
    </div>
</div></div>
@endsection

@push('scripts')
<script>
    initBannerSortable(@json(route('admin.promo-banners.reorder')));
</script>
@endpush
