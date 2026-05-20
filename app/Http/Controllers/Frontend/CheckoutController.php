<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentBank;
use App\Models\ShippingRate;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong');
        }

        $shippingRates = ShippingRate::where('is_active', true)->get();
        $paymentBanks = PaymentBank::where('is_active', true)->get();

        return view('frontend.checkout', compact('cart', 'shippingRates', 'paymentBanks'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'required|email',
            'address' => 'required|string',
            'city' => 'required|string',
            'postal_code' => 'nullable|string',
            'shipping_city_id' => 'required|exists:shipping_rates,id',
            'payment_method' => 'required|in:midtrans,bank_transfer',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong');
        }

        $shippingRate = ShippingRate::findOrFail($request->shipping_city_id);
        $subtotal = 0;
        $weightTotal = 0;

        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
            $weightTotal += $item['weight'] * $item['quantity'];
        }

        $weightKg = $weightTotal / 1000;
        if ($weightKg <= 1) {
            $shippingCost = $shippingRate->base_cost;
        } else {
            $additionalKg = ceil($weightKg - 1);
            $shippingCost = $shippingRate->base_cost + ($additionalKg * $shippingRate->cost_per_kg);
        }

        $totalAmount = $subtotal + $shippingCost;
        $orderNumber = 'INV-'.date('Ymd').'-'.strtoupper(Str::random(5));

        $order = DB::transaction(function () use ($request, $cart, $shippingCost, $shippingRate, $subtotal, $totalAmount, $weightTotal, $orderNumber) {
            $order = Order::create([
                'order_number' => $orderNumber,
                'customer_name' => $request->customer_name,
                'customer_phone' => $request->customer_phone,
                'customer_email' => $request->customer_email,
                'shipping_address' => [
                    'address' => $request->address,
                    'city' => $request->city,
                    'postal_code' => $request->postal_code,
                ],
                'shipping_city' => $shippingRate->city_name,
                'shipping_cost' => $shippingCost,
                'weight_total' => $weightTotal,
                'subtotal' => $subtotal,
                'total_amount' => $totalAmount,
                'payment_method' => $request->payment_method,
                'order_status' => 'pending',
                'status_timeline' => [
                    [
                        'status' => 'pending',
                        'timestamp' => now(),
                        'note' => 'Order dibuat',
                    ],
                ],
            ]);

            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'product_name' => $item['name'],
                    'product_image' => $item['image'],
                    'size' => $item['size'],
                    'color' => $item['color'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['price'] * $item['quantity'],
                ]);
            }

            return $order;
        });

        session()->forget('cart');

        if ($request->payment_method == 'midtrans') {
            return redirect()->route('checkout.midtrans', $order->id);
        }

        return redirect()->route('checkout.bank-transfer', $order->id);
    }

    public function midtrans($orderId)
    {
        $order = Order::with('orderItems')->findOrFail($orderId);

        return view('frontend.checkout-midtrans', compact('order'));
    }

    public function bankTransfer($orderId)
    {
        $order = Order::with('orderItems')->findOrFail($orderId);
        $banks = PaymentBank::where('is_active', true)->get();

        $waMessage = "Halo! Saya sudah order:\n\n";
        $waMessage .= "Order: {$order->order_number}\n";
        $waMessage .= 'Total: Rp '.number_format((float) $order->total_amount, 0, ',', '.')."\n\n";
        $waMessage .= "Mohon kirim bukti transfer ke rekening:\n";

        foreach ($banks as $bank) {
            $waMessage .= "{$bank->bank_name} - {$bank->account_number}\n";
            $waMessage .= "a.n. {$bank->account_name}\n\n";
        }

        $settings = SiteSetting::pluck('value', 'key');
        $waNumber = $settings['phone_whatsapp'] ?? '';
        $waLink = "https://wa.me/{$waNumber}?text=".urlencode($waMessage);

        return view('frontend.checkout-bank-transfer', compact('order', 'banks', 'waLink'));
    }

    public function success($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->with('orderItems')
            ->firstOrFail();

        return view('frontend.order-success', compact('order'));
    }
}
