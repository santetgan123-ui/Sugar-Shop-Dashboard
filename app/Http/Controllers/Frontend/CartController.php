<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ShippingRate;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $shippingRates = ShippingRate::where('is_active', true)->get();

        return view('frontend.cart', compact('cart', 'shippingRates'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'size' => 'nullable|string|max:10',
            'color' => 'nullable|string|max:50',
        ]);

        $product = Product::findOrFail($request->product_id);
        $cart = session()->get('cart', []);
        $cartId = $request->product_id.'-'.$request->size.'-'.$request->color;

        if (isset($cart[$cartId])) {
            $cart[$cartId]['quantity'] += $request->quantity;
        } else {
            $cart[$cartId] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'image' => $product->images[0] ?? null,
                'price' => $product->discount_price ?? $product->price,
                'size' => $request->size,
                'color' => $request->color,
                'quantity' => $request->quantity,
                'weight' => $product->weight,
            ];
        }

        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan ke keranjang',
            'cart_count' => count($cart),
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'cart_id' => 'required|string',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$request->cart_id])) {
            $cart[$request->cart_id]['quantity'] = $request->quantity;
            session()->put('cart', $cart);

            $subtotal = $cart[$request->cart_id]['price'] * $request->quantity;

            return response()->json([
                'success' => true,
                'subtotal' => number_format($subtotal, 0, ',', '.'),
                'cart_total' => number_format($this->getCartTotal(), 0, ',', '.'),
            ]);
        }

        return response()->json(['success' => false]);
    }

    public function remove(Request $request)
    {
        $request->validate([
            'cart_id' => 'required|string',
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$request->cart_id])) {
            unset($cart[$request->cart_id]);
            session()->put('cart', $cart);

            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil dihapus',
                'cart_count' => count($cart),
            ]);
        }

        return response()->json(['success' => false]);
    }

    public function count()
    {
        $cart = session()->get('cart', []);

        return response()->json(['count' => count($cart)]);
    }

    private function getCartTotal()
    {
        $cart = session()->get('cart', []);
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return $total;
    }
}
