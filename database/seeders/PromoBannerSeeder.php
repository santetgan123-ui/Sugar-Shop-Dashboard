<?php

namespace Database\Seeders;

use App\Models\PromoBanner;
use Illuminate\Database\Seeder;

class PromoBannerSeeder extends Seeder
{
    public function run(): void
    {
        PromoBanner::create([
            'title' => 'Ritual Manis GulaEdan',
            'image' => 'banners/gula-indie-hero.svg',
            'link' => '/products',
            'sort_order' => 1,
            'is_active' => true,
            'start_date' => now(),
            'end_date' => now()->addDays(7),
        ]);
    }
}
