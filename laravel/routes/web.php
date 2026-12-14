<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CollectionBandController as AdminCollectionBandController;
use App\Http\Controllers\Admin\ContentController as AdminContentController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\HeroSlideController as AdminHeroSlideController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BillController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;

// JSON API for the frontend catalog bridge (public/js/catalog.js)
Route::get('/api/products', function (): JsonResponse {
    return response()->json(Product::with('category')->where('status', 1)->orderBy('id')->get()->map->toCatalog());
})->name('api.products');

Route::get('/api/uplift', function (): JsonResponse {
    return response()->json([
        'pct'  => (float) Setting::upliftPct(),
        'ship' => (float) Setting::upliftShip(),
    ]);
})->name('api.uplift');

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/sarees', [PageController::class, 'sarees'])->name('sarees');
Route::get('/collections', [PageController::class, 'collections'])->name('collections');
Route::get('/category/{slug}', [PageController::class, 'category'])->name('category');
Route::get('/category', [PageController::class, 'categories'])->name('categories.list');
Route::get('/product/{sku}', [PageController::class, 'show'])->name('product.show');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');
Route::get('/checkout', [PageController::class, 'checkout'])->name('checkout');

/*
 * Legacy .html URLs from the pre-Laravel static prototype (kept in public/html/
 * for reference). Those pages hard-code asset paths that no longer exist at the
 * document root, so instead of serving half-broken markup we permanently redirect
 * them to the equivalent Blade page.
 */
Route::get('/{page}', function (string $page) {
    if ($page === 'product.html') {
        $sku = request()->query('id');

        return redirect()->to($sku ? '/product/' . $sku : '/sarees', 301);
    }

    $targets = [
        'index.html'       => '/',
        'sarees.html'      => '/sarees',
        'collections.html' => '/collections',
        'about.html'       => '/about',
        'contact.html'     => '/contact',
        'checkout.html'    => '/checkout',
    ];

    return redirect()->to($targets[$page], 301);
})->where('page', '(index|sarees|collections|about|contact|checkout|product)\.html');

/*
 * robots.txt — served from a route (not a static file) so the Sitemap line can
 * carry the real domain from APP_URL.
 *
 * Note: transactional pages (/checkout, /account, /login, /register) are NOT
 * disallowed here. They carry a noindex meta tag instead, and Google can only
 * read that tag if it is allowed to crawl the page.
 */
Route::get('/robots.txt', function (): Response {
    $base = rtrim(config('app.url'), '/');

    $lines = [
        'User-agent: *',
        'Allow: /',
        'Disallow: /admin/',
        '',
        'Sitemap: ' . $base . '/sitemap.xml',
    ];

    return response(implode(PHP_EOL, $lines) . PHP_EOL, 200, [
        'Content-Type' => 'text/plain; charset=utf-8',
        'Cache-Control' => 'public, max-age=3600',
    ]);
})->name('robots');

/*
 * sitemap.xml — includes <lastmod> (which Google uses) and product images.
 * changefreq/priority are deliberately omitted: Google ignores both.
 */
Route::get('/sitemap.xml', function (): Response {
    $base = rtrim(config('app.url'), '/');

    $urls = [
        ['loc' => $base . '/',           'lastmod' => null],
        ['loc' => $base . '/sarees',     'lastmod' => null],
        ['loc' => $base . '/collections', 'lastmod' => null],
        ['loc' => $base . '/category',   'lastmod' => null],
        ['loc' => $base . '/about',      'lastmod' => null],
        ['loc' => $base . '/contact',    'lastmod' => null],
    ];

    // Every category is an indexable landing page at /sarees?cat=<slug>.
    foreach (App\Models\Category::ordered()->get() as $cat) {
        $urls[] = [
            'loc'     => $base . '/sarees?cat=' . urlencode($cat->slug),
            'lastmod' => $cat->updated_at?->toAtomString(),
        ];
    }

    foreach (App\Models\Product::with('images')->where('status', 1)->orderBy('updated_at', 'desc')->get() as $p) {
        $images = collect([$p->image, $p->img2])
            ->merge($p->images->pluck('image'))
            ->filter()
            ->unique()
            ->values()
            ->all();

        $urls[] = [
            'loc'     => $base . '/product/' . urlencode($p->sku),
            'lastmod' => $p->updated_at?->toAtomString(),
            'images'  => $images,
        ];
    }

    $esc = fn (string $v): string => htmlspecialchars($v, ENT_XML1 | ENT_QUOTES, 'UTF-8');

    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL
        . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"'
        . ' xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . PHP_EOL;

    foreach ($urls as $u) {
        $xml .= '  <url>' . PHP_EOL
            . '    <loc>' . $esc($u['loc']) . '</loc>' . PHP_EOL;

        if (!empty($u['lastmod'])) {
            $xml .= '    <lastmod>' . $esc($u['lastmod']) . '</lastmod>' . PHP_EOL;
        }

        foreach ($u['images'] ?? [] as $img) {
            $xml .= '    <image:image>' . PHP_EOL
                . '      <image:loc>' . $esc($img) . '</image:loc>' . PHP_EOL
                . '    </image:image>' . PHP_EOL;
        }

        $xml .= '  </url>' . PHP_EOL;
    }

    $xml .= '</urlset>' . PHP_EOL;

    return response($xml, 200, [
        'Content-Type' => 'application/xml; charset=utf-8',
        'Cache-Control' => 'public, max-age=3600',
    ]);
})->name('sitemap');

/* ---------- razorpay ---------- */
Route::post('/api/razorpay/create-order', [CheckoutController::class, 'createOrder'])->name('api.razorpay.create-order');
Route::post('/api/razorpay/capture', [CheckoutController::class, 'capture'])->name('api.razorpay.capture');

// COD / UPI / Card orders: recorded server-side, owner + shopper get emailed.
Route::post('/api/orders', [CheckoutController::class, 'store'])->name('api.orders.store');

/* ---------- printable bill ---------- */
// Only reachable through a signed URL (generated by the order emails and the
// checkout confirmation), so order details are never on a guessable address.
Route::get('/bill/{order}', BillController::class)->name('bill')->middleware('signed');

/* ---------- auth ---------- */
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

/* ---------- account (GET is public; POST actions require sign-in) ---------- */
Route::get('/account', [AccountController::class, 'index'])->name('account');

Route::middleware('auth')->group(function (): void {
    Route::post('/account/profile', [AccountController::class, 'updateProfile'])->name('account.profile');
    Route::post('/account/password', [AccountController::class, 'updatePassword'])->name('account.password');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

/* ---------- admin dashboard ---------- */
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Preview the storefront product page for unsaved form data (admin “Preview” button).
    // Registered before the resource; accepts PUT because the edit form spoofs it via _method.
    Route::match(['post', 'put', 'patch'], '/products/preview', [AdminProductController::class, 'preview'])
        ->name('products.preview');
    Route::match(['post', 'put', 'patch'], '/products/{product}/preview', [AdminProductController::class, 'preview'])
        ->name('products.preview.for');

    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');

    Route::resource('products', AdminProductController::class)->except('show');
    Route::delete('products/{product}/images/{image}', [AdminProductController::class, 'destroyImage'])
        ->name('products.images.destroy');

    Route::resource('categories', AdminCategoryController::class)->except('show');
    Route::resource('hero-slides', AdminHeroSlideController::class)
        ->parameters(['hero-slides' => 'slide'])->except('show');
    Route::resource('collection-bands', AdminCollectionBandController::class)
        ->parameters(['collection-bands' => 'band'])->except('show');

    Route::get('/content', [AdminContentController::class, 'index'])->name('content.index');
    Route::get('/content/{section}', [AdminContentController::class, 'edit'])->name('content.edit');
    Route::post('/content/{section}', [AdminContentController::class, 'update'])->name('content.update');

    Route::get('/uplift', [AdminContentController::class, 'uplift'])->name('uplift');
    Route::post('/uplift', [AdminContentController::class, 'upliftUpdate'])->name('uplift.update');

    Route::get('/razorpay', [AdminContentController::class, 'razorpay'])->name('razorpay');
    Route::post('/razorpay', [AdminContentController::class, 'razorpayUpdate'])->name('razorpay.update');

    // Where order alerts go + the details printed on customer bills.
    Route::get('/notifications', [AdminContentController::class, 'notifications'])->name('notifications');
    Route::post('/notifications', [AdminContentController::class, 'notificationsUpdate'])->name('notifications.update');
    Route::post('/notifications/test', [AdminContentController::class, 'notificationsTest'])->name('notifications.test');
    Route::post('/notifications', [AdminContentController::class, 'notificationsUpdate'])->name('notifications.update');
    Route::post('/notifications/test', [AdminContentController::class, 'notificationsTest'])->name('notifications.test');
});
