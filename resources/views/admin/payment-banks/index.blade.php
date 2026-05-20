@extends('admin.layouts.app')

@section('title', 'Payment Banks')
@section('page_title', 'Payment Banks')

@section('content')
<div class="d-flex justify-content-between mb-3"><h5>Rekening Bank</h5><a href="{{ route('admin.payment-banks.create') }}" class="btn btn-primary">Tambah</a></div>
<div class="card"><div class="card-body"><table class="table datatable align-middle">
    <thead><tr><th>Logo</th><th>Bank</th><th>Nomor</th><th>Nama Akun</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>@foreach ($banks as $bank)<tr>
        <td><div class="admin-thumb">@if($bank->logo)<img src="{{ asset('storage/'.$bank->logo) }}" alt="{{ $bank->bank_name }}">@else<span>{{ strtoupper(substr($bank->bank_name, 0, 1)) }}</span>@endif</div></td>
        <td>{{ $bank->bank_name }}</td><td>{{ $bank->account_number }}</td><td>{{ $bank->account_name }}</td>
        <td><span class="badge {{ $bank->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $bank->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
        <td><a href="{{ route('admin.payment-banks.edit', $bank) }}" class="btn btn-sm btn-warning">Edit</a>
            <form action="{{ route('admin.payment-banks.destroy', $bank) }}" method="POST" class="d-inline" onsubmit="event.preventDefault(); confirmDelete(this);">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form></td>
    </tr>@endforeach</tbody>
</table></div></div>
@endsection
