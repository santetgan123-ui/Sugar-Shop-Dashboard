<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ManagesUploads;
use App\Http\Controllers\Controller;
use App\Models\PageContent;
use Illuminate\Http\Request;

class PageContentController extends Controller
{
    use ManagesUploads;

    public function editAbout()
    {
        $page = PageContent::firstOrCreate(['page_key' => 'about_us'], ['is_active' => true]);

        return view('admin.pages.about', compact('page'));
    }

    public function updateAbout(Request $request)
    {
        $page = PageContent::firstOrCreate(['page_key' => 'about_us'], ['is_active' => true]);
        $this->updatePage($request, $page);

        return back()->with('success', 'Halaman About berhasil diperbarui');
    }

    public function editHowToShop()
    {
        $page = PageContent::firstOrCreate(['page_key' => 'how_to_shop'], ['is_active' => true]);

        return view('admin.pages.how-to-shop', compact('page'));
    }

    public function updateHowToShop(Request $request)
    {
        $page = PageContent::firstOrCreate(['page_key' => 'how_to_shop'], ['is_active' => true]);
        $this->updatePage($request, $page);

        return back()->with('success', 'Halaman Cara Belanja berhasil diperbarui');
    }

    private function updatePage(Request $request, PageContent $page): void
    {
        $data = $request->validate([
            'content' => 'nullable|string',
            'banner_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048|dimensions:min_width=400,min_height=200',
        ]);

        if ($request->hasFile('banner_image')) {
            $this->deleteImage($page->banner_image);
            $data['banner_image'] = $this->storeImage($request->file('banner_image'), 'pages');
        }

        $data['is_active'] = $request->boolean('is_active');
        $page->update($data);
    }
}
