<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PageContentController;
use App\Http\Controllers\Admin\PaymentBankController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\PromoBannerController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ShippingController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\ProductController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('products.show');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
Route::get('/checkout/midtrans/{order}', [CheckoutController::class, 'midtrans'])->name('checkout.midtrans');
Route::get('/checkout/bank-transfer/{order}', [CheckoutController::class, 'bankTransfer'])->name('checkout.bank-transfer');
Route::get('/order-success/{orderNumber}', [CheckoutController::class, 'success'])->name('checkout.success');

Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/how-to-shop', [PageController::class, 'howToShop'])->name('how-to-shop');
Route::get('/track-order', [PageController::class, 'trackOrder'])->name('track-order');
Route::post('/track-order/search', [PageController::class, 'searchOrder'])->name('track-order.search');

Route::get('/sitemap.xml', function () {
    $staticUrls = [
        route('home'),
        route('products.index'),
        route('about'),
        route('how-to-shop'),
        route('track-order'),
    ];

    $productUrls = Product::where('is_active', true)
        ->latest('updated_at')
        ->get()
        ->map(fn (Product $product) => [
            'loc' => route('products.show', $product->slug),
            'lastmod' => $product->updated_at?->toAtomString(),
        ]);

    return response()
        ->view('frontend.sitemap', compact('staticUrls', 'productUrls'))
        ->header('Content-Type', 'application/xml');
})->name('sitemap');

Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.post');

Route::prefix('admin')->middleware('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::resource('products', AdminProductController::class)->except(['show']);
    Route::resource('categories', AdminCategoryController::class)->except(['show']);
    Route::resource('orders', OrderController::class)->only(['index', 'show', 'update']);
    Route::post('orders/{order}/confirm-payment', [OrderController::class, 'confirmPayment'])->name('orders.confirm-payment');
    Route::resource('shipping', ShippingController::class)->except(['show']);
    Route::resource('payment-banks', PaymentBankController::class)->except(['show']);

    Route::get('pages/about', [PageContentController::class, 'editAbout'])->name('pages.about');
    Route::post('pages/about', [PageContentController::class, 'updateAbout'])->name('pages.about.update');
    Route::get('pages/how-to-shop', [PageContentController::class, 'editHowToShop'])->name('pages.how-to-shop');
    Route::post('pages/how-to-shop', [PageContentController::class, 'updateHowToShop'])->name('pages.how-to-shop.update');

    Route::get('settings', [SettingController::class, 'index'])->name('settings');
    Route::post('settings', [SettingController::class, 'update'])->name('settings.update');

    Route::resource('promo-banners', PromoBannerController::class)->except(['show']);
    Route::post('promo-banners/reorder', [PromoBannerController::class, 'reorder'])->name('promo-banners.reorder');
});
