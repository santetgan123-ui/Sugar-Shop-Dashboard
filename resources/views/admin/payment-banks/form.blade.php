@extends('admin.layouts.app')

@section('title', $bank->exists ? 'Edit Bank' : 'Tambah Bank')
@section('page_title', $bank->exists ? 'Edit Bank' : 'Tambah Bank')

@section('content')
<form action="{{ $bank->exists ? route('admin.payment-banks.update', $bank) : route('admin.payment-banks.store') }}" method="POST" enctype="multipart/form-data" class="card">
    @csrf @if($bank->exists) @method('PUT') @endif
    <div class="card-body row g-3">
        <div class="col-md-4"><label class="form-label">Bank</label><input name="bank_name" value="{{ old('bank_name', $bank->bank_name) }}" class="form-control" required></div>
        <div class="col-md-4"><label class="form-label">Nomor Rekening</label><input name="account_number" value="{{ old('account_number', $bank->account_number) }}" class="form-control" required></div>
        <div class="col-md-4"><label class="form-label">Nama Akun</label><input name="account_name" value="{{ old('account_name', $bank->account_name) }}" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label">Logo</label><input type="file" name="logo" class="form-control image-preview-input" accept="image/*" data-preview="#bankPreview"><div id="bankPreview" class="preview-grid mt-3"></div></div>
        <div class="col-md-6 d-flex align-items-end"><label class="form-check form-switch"><input class="form-check-input" type="checkbox" name="is_active" value="1" @checked(old('is_active', $bank->is_active ?? true))><span class="form-check-label">Aktif</span></label></div>
    </div>
    <div class="card-footer bg-white"><button class="btn btn-primary">Simpan</button><a href="{{ route('admin.payment-banks.index') }}" class="btn btn-outline-secondary">Batal</a></div>
</form>
@endsection
