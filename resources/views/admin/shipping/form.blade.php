@extends('admin.layouts.app')

@section('title', $shipping->exists ? 'Edit Ongkir' : 'Tambah Ongkir')
@section('page_title', $shipping->exists ? 'Edit Ongkir' : 'Tambah Ongkir')

@section('content')
<form action="{{ $shipping->exists ? route('admin.shipping.update', $shipping) : route('admin.shipping.store') }}" method="POST" class="card">
    @csrf @if($shipping->exists) @method('PUT') @endif
    <div class="card-body row g-3">
        <div class="col-md-4"><label class="form-label">Kota</label><input name="city_name" value="{{ old('city_name', $shipping->city_name) }}" class="form-control" required></div>
        <div class="col-md-4"><label class="form-label">Biaya Dasar</label><input type="number" name="base_cost" value="{{ old('base_cost', $shipping->base_cost) }}" class="form-control" required></div>
        <div class="col-md-4"><label class="form-label">Biaya per Kg</label><input type="number" name="cost_per_kg" value="{{ old('cost_per_kg', $shipping->cost_per_kg) }}" class="form-control" required></div>
        <div class="col-12"><label class="form-check form-switch"><input class="form-check-input" type="checkbox" name="is_active" value="1" @checked(old('is_active', $shipping->is_active ?? true))><span class="form-check-label">Aktif</span></label></div>
    </div>
    <div class="card-footer bg-white"><button class="btn btn-primary">Simpan</button><a href="{{ route('admin.shipping.index') }}" class="btn btn-outline-secondary">Batal</a></div>
</form>
@endsection
