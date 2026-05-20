<?php

namespace Database\Seeders;

use App\Models\ShippingRate;
use Illuminate\Database\Seeder;

class ShippingRateSeeder extends Seeder
{
    public function run(): void
    {
        ShippingRate::create(['city_name' => 'Jakarta', 'base_cost' => 15000, 'cost_per_kg' => 5000, 'is_active' => true]);
        ShippingRate::create(['city_name' => 'Bandung', 'base_cost' => 20000, 'cost_per_kg' => 7000, 'is_active' => true]);
        ShippingRate::create(['city_name' => 'Surabaya', 'base_cost' => 25000, 'cost_per_kg' => 8000, 'is_active' => true]);
    }
}
