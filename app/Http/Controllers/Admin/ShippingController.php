<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShippingRate;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    public function index()
    {
        $shippingRates = ShippingRate::orderBy('city_name')->get();

        return view('admin.shipping.index', compact('shippingRates'));
    }

    public function create()
    {
        $shipping = new ShippingRate(['is_active' => true]);

        return view('admin.shipping.form', compact('shipping'));
    }

    public function store(Request $request)
    {
        $data = $this->validateShipping($request);
        $data['is_active'] = $request->boolean('is_active');
        ShippingRate::create($data);

        return redirect()->route('admin.shipping.index')->with('success', 'Tarif ongkir berhasil dibuat');
    }

    public function edit(ShippingRate $shipping)
    {
        return view('admin.shipping.form', compact('shipping'));
    }

    public function update(Request $request, ShippingRate $shipping)
    {
        $data = $this->validateShipping($request);
        $data['is_active'] = $request->boolean('is_active');
        $shipping->update($data);

        return redirect()->route('admin.shipping.index')->with('success', 'Tarif ongkir berhasil diperbarui');
    }

    public function destroy(ShippingRate $shipping)
    {
        $shipping->delete();

        return redirect()->route('admin.shipping.index')->with('success', 'Tarif ongkir berhasil dihapus');
    }

    private function validateShipping(Request $request): array
    {
        return $request->validate([
            'city_name' => 'required|string|max:255',
            'base_cost' => 'required|numeric|min:0',
            'cost_per_kg' => 'required|numeric|min:0',
        ]);
    }
}
