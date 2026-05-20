<?php

namespace Database\Seeders;

use App\Models\PageContent;
use Illuminate\Database\Seeder;

class PageContentSeeder extends Seeder
{
    public function run(): void
    {
        PageContent::create([
            'page_key' => 'about_us',
            'banner_image' => 'pages/about-banner.jpg',
            'content' => '<h2>Tentang GulaEdan</h2><p>Kami adalah toko gula artisan online dengan rasa berani, hangat, dan karakter indie.</p>',
            'is_active' => true,
        ]);

        PageContent::create([
            'page_key' => 'how_to_shop',
            'banner_image' => 'pages/howto-banner.jpg',
            'content' => '<h2>Cara Belanja di GulaEdan</h2><ol><li>Pilih produk gula yang Anda inginkan</li><li>Masukkan ke keranjang...</li></ol>',
            'is_active' => true,
        ]);
    }
}
