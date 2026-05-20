<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\PromoBanner;
use App\Models\SiteSetting;

class HomeController extends Controller
{
    public function index()
    {
        $banners = PromoBanner::where('is_active', true)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->orderBy('sort_order')
            ->get();

        $categories = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->take(6)
            ->get();

        $products = Product::where('is_active', true)
            ->latest()
            ->take(8)
            ->get();

        $settings = SiteSetting::pluck('value', 'key');

        return view('frontend.home', compact('banners', 'categories', 'products', 'settings'));
    }
}
