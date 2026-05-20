<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOrders = Order::count();
        $todayOrders = Order::whereDate('created_at', today())->count();
        $monthRevenue = Order::whereMonth('created_at', now()->month)->sum('total_amount');
        $activeProducts = Product::where('is_active', true)->count();
        $pendingOrders = Order::where('order_status', 'pending')->count();

        $recentOrders = Order::with('orderItems')
            ->latest()
            ->take(5)
            ->get();

        $chartData = [
            'labels' => [],
            'data' => [],
        ];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $chartData['labels'][] = $date->format('d M');
            $chartData['data'][] = Order::whereDate('created_at', $date)->sum('total_amount');
        }

        return view('admin.dashboard', compact(
            'totalOrders',
            'todayOrders',
            'monthRevenue',
            'activeProducts',
            'pendingOrders',
            'recentOrders',
            'chartData'
        ));
    }
}
