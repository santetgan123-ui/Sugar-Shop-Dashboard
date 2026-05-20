@extends('admin.layouts.app')

@section('title', 'Settings')
@section('page_title', 'Settings')

@section('content')
<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="card">
    @csrf
    <div class="card-header bg-white">
        <ul class="nav nav-tabs card-header-tabs" role="tablist">
            <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#general" type="button">Umum</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#appearance" type="button">Tampilan</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#payment" type="button">Pembayaran</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#flash" type="button">Flash Sale</button></li>
        </ul>
    </div>
    <div class="card-body tab-content">
        <div class="tab-pane fade show active" id="general">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Brand</label><input name="brand_name" value="{{ $settings['brand_name'] ?? '' }}" class="form-control"></div>
                <div class="col-md-6"><label class="form-label">Logo</label><input type="file" name="logo" class="form-control image-preview-input" data-preview="#logoPreview"><div id="logoPreview" class="preview-grid mt-2"></div></div>
                <div class="col-md-4"><label class="form-label">WA</label><input name="phone_whatsapp" value="{{ $settings['phone_whatsapp'] ?? '' }}" class="form-control"></div>
                <div class="col-md-4"><label class="form-label">Email</label><input name="email" value="{{ $settings['email'] ?? '' }}" class="form-control"></div>
                <div class="col-md-4"><label class="form-label">Instagram</label><input name="instagram" value="{{ $settings['instagram'] ?? '' }}" class="form-control"></div>
                <div class="col-md-4"><label class="form-label">Facebook</label><input name="facebook" value="{{ $settings['facebook'] ?? '' }}" class="form-control"></div>
                <div class="col-md-4"><label class="form-label">TikTok</label><input name="tiktok" value="{{ $settings['tiktok'] ?? '' }}" class="form-control"></div>
                <div class="col-md-2"><label class="form-label">Latitude</label><input name="store_latitude" value="{{ $settings['store_latitude'] ?? '' }}" class="form-control"></div>
                <div class="col-md-2"><label class="form-label">Longitude</label><input name="store_longitude" value="{{ $settings['store_longitude'] ?? '' }}" class="form-control"></div>
                <div class="col-12"><label class="form-label">Alamat</label><textarea name="address" class="form-control">{{ $settings['address'] ?? '' }}</textarea></div>
            </div>
        </div>
        <div class="tab-pane fade" id="appearance">
            <div class="row g-3">
                <div class="col-md-3"><label class="form-label">Gold Color</label><input type="color" name="gold_color" value="{{ $settings['gold_color'] ?? '#D4AF37' }}" class="form-control form-control-color"></div>
                <div class="col-md-3"><label class="form-label">Accent Color</label><input type="color" name="accent_color" value="{{ $settings['accent_color'] ?? '#000000' }}" class="form-control form-control-color"></div>
                <div class="col-md-6"><label class="form-label">Hero Title</label><input name="hero_title" value="{{ $settings['hero_title'] ?? '' }}" class="form-control"></div>
                <div class="col-md-6"><label class="form-label">Hero Subtitle</label><input name="hero_subtitle" value="{{ $settings['hero_subtitle'] ?? '' }}" class="form-control"></div>
                <div class="col-md-3"><label class="form-label">CTA Text</label><input name="hero_cta_text" value="{{ $settings['hero_cta_text'] ?? '' }}" class="form-control"></div>
                <div class="col-md-3"><label class="form-label">CTA Link</label><input name="hero_cta_link" value="{{ $settings['hero_cta_link'] ?? '' }}" class="form-control"></div>
                <div class="col-md-6"><label class="form-label">SEO Title</label><input name="seo_meta_title" value="{{ $settings['seo_meta_title'] ?? '' }}" class="form-control"></div>
                <div class="col-12"><label class="form-label">SEO Description</label><textarea name="seo_meta_description" class="form-control">{{ $settings['seo_meta_description'] ?? '' }}</textarea></div>
            </div>
        </div>
        <div class="tab-pane fade" id="payment">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Midtrans Server Key</label><input name="midtrans_server_key" value="{{ $settings['midtrans_server_key'] ?? '' }}" class="form-control"></div>
                <div class="col-md-6"><label class="form-label">Midtrans Client Key</label><input name="midtrans_client_key" value="{{ $settings['midtrans_client_key'] ?? '' }}" class="form-control"></div>
                <div class="col-12">
                    <label class="form-check"><input class="form-check-input" type="radio" name="midtrans_environment" value="sandbox" @checked(($settings['midtrans_environment'] ?? 'sandbox') == 'sandbox')> Sandbox</label>
                    <label class="form-check"><input class="form-check-input" type="radio" name="midtrans_environment" value="production" @checked(($settings['midtrans_environment'] ?? '') == 'production')> Production</label>
                </div>
            </div>
        </div>
        <div class="tab-pane fade" id="flash">
            <label class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" name="flash_sale_enabled" value="1" @checked(($settings['flash_sale_enabled'] ?? '1') == '1')><span class="form-check-label">Enable Flash Sale</span></label>
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">End Time</label><input type="datetime-local" name="flash_sale_end_time" value="{{ isset($settings['flash_sale_end_time']) ? \Carbon\Carbon::parse($settings['flash_sale_end_time'])->format('Y-m-d\TH:i') : '' }}" class="form-control"></div>
                <div class="col-md-6"><label class="form-label">Countdown Text</label><input name="flash_sale_countdown_text" value="{{ $settings['flash_sale_countdown_text'] ?? '' }}" class="form-control"></div>
            </div>
        </div>
    </div>
    <div class="card-footer bg-white"><button class="btn btn-primary">Simpan Pengaturan</button></div>
</form>
@endsection
