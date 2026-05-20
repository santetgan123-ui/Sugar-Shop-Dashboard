<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ManagesUploads;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    use ManagesUploads;

    public function index()
    {
        $products = Product::with('category')->latest()->get();

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $product = new Product(['is_active' => true]);
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('admin.products.form', compact('product', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validateProduct($request);
        $data['slug'] = $data['slug'] ?: Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active');
        $data['sizes'] = $this->parseCsv($request->input('sizes_text'));
        $data['colors'] = $this->parseJsonArray($request->input('colors'));
        $data['images'] = $this->storeProductImages($request);

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dibuat');
    }

    public function edit(Product $product)
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('admin.products.form', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validateProduct($request, $product);
        $data['slug'] = $data['slug'] ?: Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active');
        $data['sizes'] = $this->parseCsv($request->input('sizes_text'));
        $data['colors'] = $this->parseJsonArray($request->input('colors'));

        $existingImages = array_values($request->input('existing_images', []));
        $removedImages = array_diff($product->images ?? [], $existingImages);
        $this->deleteImages($removedImages);

        $newImages = $this->storeProductImages($request, 5 - count($existingImages));
        $data['images'] = array_values(array_merge($existingImages, $newImages));

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus');
    }

    private function validateProduct(Request $request, ?Product $product = null): array
    {
        $productId = $product?->id;

        return $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:products,slug,'.$productId,
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'stock' => 'required|integer|min:0',
            'weight' => 'required|integer|min:1',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048|dimensions:min_width=200,min_height=200',
        ]);
    }

    private function storeProductImages(Request $request, int $limit = 5): array
    {
        $paths = [];

        foreach (array_slice($request->file('images', []), 0, max(0, $limit)) as $image) {
            $paths[] = $this->storeImage($image, 'products');
        }

        return $paths;
    }

    private function parseCsv(?string $value): array
    {
        return collect(explode(',', $value ?? ''))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values()
            ->all();
    }

    private function parseJsonArray(?string $value): array
    {
        $decoded = json_decode($value ?: '[]', true);

        return is_array($decoded) ? $decoded : [];
    }
}
