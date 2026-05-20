<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\PageContent;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        $page = PageContent::where('page_key', 'about_us')->first();
        $settings = SiteSetting::pluck('value', 'key');

        return view('frontend.about', compact('page', 'settings'));
    }

    public function howToShop()
    {
        $page = PageContent::where('page_key', 'how_to_shop')->first();

        return view('frontend.how-to-shop', compact('page'));
    }

    public function trackOrder()
    {
        return view('frontend.track-order');
    }

    public function searchOrder(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|max:20',
        ]);

        $orders = Order::where('customer_phone', $request->phone)
            ->with('orderItems')
            ->latest()
            ->get();

        return view('frontend.track-order', compact('orders'));
    }
}
