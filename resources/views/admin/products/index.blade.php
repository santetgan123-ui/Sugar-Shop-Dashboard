@extends('admin.layouts.app')

@section('title', 'Produk')
@section('page_title', 'Produk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Daftar Produk</h5>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">Tambah Produk</a>
</div>
<div class="card">
    <div class="card-body">
        <table class="table table-striped datatable align-middle">
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    @php $image = $product->images[0] ?? null; @endphp
                    <tr>
                        <td>
                            <div class="admin-thumb">
                                @if ($image)
                                    <img src="{{ asset('storage/'.$image) }}" alt="{{ $product->name }}">
                                @else
                                    <span>{{ strtoupper(substr($product->name, 0, 1)) }}</span>
                                @endif
                            </div>
                        </td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category->name ?? '-' }}</td>
                        <td>Rp {{ number_format((float) ($product->discount_price ?? $product->price), 0, ',', '.') }}</td>
                        <td>{{ $product->stock }}</td>
                        <td><span class="badge {{ $product->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $product->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td>
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="event.preventDefault(); confirmDelete(this);">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
