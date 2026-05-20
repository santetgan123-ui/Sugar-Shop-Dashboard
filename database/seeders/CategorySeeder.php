<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::create(['name' => 'Gula Aren', 'slug' => 'gula-aren', 'image' => 'categories/gula-aren.svg', 'sort_order' => 1, 'is_active' => true]);
        Category::create(['name' => 'Gula Kelapa', 'slug' => 'gula-kelapa', 'image' => 'categories/gula-kelapa.svg', 'sort_order' => 2, 'is_active' => true]);
        Category::create(['name' => 'Gula Semut', 'slug' => 'gula-semut', 'image' => 'categories/gula-semut.svg', 'sort_order' => 3, 'is_active' => true]);
        Category::create(['name' => 'Paket Hampers', 'slug' => 'paket-hampers', 'image' => 'categories/paket-hampers.svg', 'sort_order' => 4, 'is_active' => true]);
    }
}
