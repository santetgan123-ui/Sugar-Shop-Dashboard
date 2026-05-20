@extends('admin.layouts.app')

@section('title', 'Tarif Ongkir')
@section('page_title', 'Tarif Ongkir')

@section('content')
<div class="d-flex justify-content-between mb-3"><h5>Tarif Ongkir</h5><a href="{{ route('admin.shipping.create') }}" class="btn btn-primary">Tambah</a></div>
<div class="card"><div class="card-body"><table class="table datatable">
    <thead><tr><th>Kota</th><th>Base</th><th>Per Kg</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>@foreach ($shippingRates as $shipping)<tr>
        <td>{{ $shipping->city_name }}</td><td>Rp {{ number_format((float) $shipping->base_cost, 0, ',', '.') }}</td><td>Rp {{ number_format((float) $shipping->cost_per_kg, 0, ',', '.') }}</td>
        <td><span class="badge {{ $shipping->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $shipping->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
        <td><a href="{{ route('admin.shipping.edit', $shipping) }}" class="btn btn-sm btn-warning">Edit</a>
            <form action="{{ route('admin.shipping.destroy', $shipping) }}" method="POST" class="d-inline" onsubmit="event.preventDefault(); confirmDelete(this);">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form></td>
    </tr>@endforeach</tbody>
</table></div></div>
@endsection
