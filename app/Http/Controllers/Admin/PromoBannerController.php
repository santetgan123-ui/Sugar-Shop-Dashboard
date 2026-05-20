<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ManagesUploads;
use App\Http\Controllers\Controller;
use App\Models\PromoBanner;
use Illuminate\Http\Request;

class PromoBannerController extends Controller
{
    use ManagesUploads;

    public function index()
    {
        $banners = PromoBanner::orderBy('sort_order')->get();

        return view('admin.promo-banners.index', compact('banners'));
    }

    public function create()
    {
        $banner = new PromoBanner(['is_active' => true, 'sort_order' => 0]);

        return view('admin.promo-banners.form', compact('banner'));
    }

    public function store(Request $request)
    {
        $data = $this->validateBanner($request);
        $data['is_active'] = $request->boolean('is_active');
        $data['image'] = $this->storeImage($request->file('image'), 'banners');
        PromoBanner::create($data);

        return redirect()->route('admin.promo-banners.index')->with('success', 'Banner berhasil dibuat');
    }

    public function edit(PromoBanner $promoBanner)
    {
        return view('admin.promo-banners.form', ['banner' => $promoBanner]);
    }

    public function update(Request $request, PromoBanner $promoBanner)
    {
        $data = $this->validateBanner($request, true);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $this->deleteImage($promoBanner->image);
            $data['image'] = $this->storeImage($request->file('image'), 'banners');
        }

        $promoBanner->update($data);

        return redirect()->route('admin.promo-banners.index')->with('success', 'Banner berhasil diperbarui');
    }

    public function destroy(PromoBanner $promoBanner)
    {
        $this->deleteImage($promoBanner->image);
        $promoBanner->delete();

        return redirect()->route('admin.promo-banners.index')->with('success', 'Banner berhasil dihapus');
    }

    public function reorder(Request $request)
    {
        $data = $request->validate([
            'orders' => 'required|array',
            'orders.*.id' => 'required|exists:promo_banners,id',
            'orders.*.sort_order' => 'required|integer|min:0',
        ]);

        foreach ($data['orders'] as $order) {
            PromoBanner::whereKey($order['id'])->update(['sort_order' => $order['sort_order']]);
        }

        return response()->json(['success' => true]);
    }

    private function validateBanner(Request $request, bool $isUpdate = false): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'image' => ($isUpdate ? 'nullable' : 'required').'|image|mimes:jpg,jpeg,png,webp|max:2048|dimensions:min_width=400,min_height=200',
            'link' => 'nullable|string|max:255',
            'sort_order' => 'required|integer|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);
    }
}
