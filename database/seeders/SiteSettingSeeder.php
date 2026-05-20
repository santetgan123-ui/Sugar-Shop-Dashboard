<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'brand_name' => 'GulaEdan',
            'logo' => 'logo.png',
            'phone_whatsapp' => '6281234567890',
            'email' => 'halo@gulaedan.com',
            'address' => 'Jl. Rasa Manis No. 17, Jakarta',
            'gold_color' => '#D6A84F',
            'accent_color' => '#3B2318',
            'instagram' => 'gulaedan',
            'facebook' => 'gulaedan',
            'tiktok' => '@gulaedan',
            'flash_sale_end_time' => now()->addDays(7)->format('Y-m-d H:i:s'),
            'store_latitude' => '-6.200000',
            'store_longitude' => '106.816666',
            'hero_title' => 'Gula Artisan untuk Ritual Manis Harian',
            'hero_subtitle' => 'Pilihan gula aren, kelapa, dan gula semut dengan karakter indie untuk kopi, kue, dan dapur rumah.',
            'hero_cta_text' => 'Belanja Sekarang',
            'hero_cta_link' => '/products',
            'seo_meta_title' => 'GulaEdan - Gula Artisan Nusantara',
            'seo_meta_description' => 'Belanja gula artisan bertema indie: gula aren, gula kelapa, gula semut, dan paket manis untuk rumah, kafe, serta hadiah.',
            'flash_sale_enabled' => '1',
            'flash_sale_countdown_text' => 'Flash sale gula artisan',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::create(['key' => $key, 'value' => $value]);
        }
    }
}
