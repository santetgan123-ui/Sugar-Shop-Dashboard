<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::query()
            ->when($request->status, fn ($query) => $query->where('order_status', $request->status))
            ->when($request->payment_method, fn ($query) => $query->where('payment_method', $request->payment_method))
            ->when($request->date_start, fn ($query) => $query->whereDate('created_at', '>=', $request->date_start))
            ->when($request->date_end, fn ($query) => $query->whereDate('created_at', '<=', $request->date_end))
            ->latest()
            ->get();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('orderItems.product');

        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'order_status' => 'required|in:pending,paid,processing,shipped,completed,cancelled',
            'admin_notes' => 'nullable|string',
        ]);

        $timeline = $order->status_timeline ?? [];
        $timeline[] = [
            'status' => $data['order_status'],
            'timestamp' => now(),
            'note' => $data['admin_notes'] ?: 'Status diperbarui admin',
        ];

        $order->update([
            'order_status' => $data['order_status'],
            'admin_notes' => $data['admin_notes'],
            'status_timeline' => $timeline,
        ]);

        return back()->with('success', 'Status order berhasil diperbarui');
    }

    public function confirmPayment(Order $order)
    {
        $timeline = $order->status_timeline ?? [];
        $timeline[] = [
            'status' => 'paid',
            'timestamp' => now(),
            'note' => 'Pembayaran dikonfirmasi admin',
        ];

        $order->update([
            'payment_status' => 'paid',
            'order_status' => 'paid',
            'status_timeline' => $timeline,
        ]);

        return back()->with('success', 'Pembayaran berhasil dikonfirmasi');
    }
}
