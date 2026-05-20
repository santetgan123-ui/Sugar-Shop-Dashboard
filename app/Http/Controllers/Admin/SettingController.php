<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ManagesUploads;
use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    use ManagesUploads;

    public function index()
    {
        $settings = SiteSetting::pluck('value', 'key');

        return view('admin.settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'brand_name' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:1024|dimensions:min_width=100,min_height=100',
            'phone_whatsapp' => 'nullable|string|max:50',
            'email' => 'nullable|email',
            'address' => 'nullable|string',
            'instagram' => 'nullable|string|max:100',
            'facebook' => 'nullable|string|max:100',
            'tiktok' => 'nullable|string|max:100',
            'store_latitude' => 'nullable|string|max:50',
            'store_longitude' => 'nullable|string|max:50',
            'gold_color' => 'nullable|string|max:20',
            'accent_color' => 'nullable|string|max:20',
            'hero_title' => 'nullable|string|max:255',
            'hero_subtitle' => 'nullable|string|max:255',
            'hero_cta_text' => 'nullable|string|max:100',
            'hero_cta_link' => 'nullable|string|max:255',
            'seo_meta_title' => 'nullable|string|max:255',
            'seo_meta_description' => 'nullable|string|max:500',
            'midtrans_server_key' => 'nullable|string|max:255',
            'midtrans_client_key' => 'nullable|string|max:255',
            'midtrans_environment' => 'nullable|in:sandbox,production',
            'flash_sale_enabled' => 'nullable|boolean',
            'flash_sale_end_time' => 'nullable|date',
            'flash_sale_countdown_text' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('logo')) {
            $oldLogo = SiteSetting::where('key', 'logo')->value('value');
            $this->deleteImage($oldLogo);
            $data['logo'] = $this->storeImage($request->file('logo'), 'settings');
        }

        $data['flash_sale_enabled'] = $request->boolean('flash_sale_enabled') ? '1' : '0';

        foreach ($data as $key => $value) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return back()->with('success', 'Pengaturan berhasil disimpan');
    }
}
