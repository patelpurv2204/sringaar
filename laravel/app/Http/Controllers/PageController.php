<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CollectionBand;
use App\Models\HeroSlide;
use App\Models\Product;

class PageController extends Controller
{
    public function home()
    {
        $featured = Product::with('category')
            ->where('status', 1)
            ->where('is_featured', true)
            ->orderBy('item_no')->orderBy('id')
            ->limit(4)->get();

        // Fallback for stores seeded before the featured flag existed.
        if ($featured->isEmpty()) {
            $featured = $this->inOrder(Product::with('category')->where('status', 1)->whereIn('sku', ['p1', 'p2', 'p3', 'p4'])->get(), ['p1', 'p2', 'p3', 'p4']);
        }

        $slides     = HeroSlide::ordered()->get();
        $categories = Category::ordered()->get();

        return view('home', compact('featured', 'slides', 'categories'));
    }

    public function sarees()
    {
        $categories = Category::ordered()->get();
        $activeCat  = request('cat');

        // An unknown slug falls back to "All" so the chip row and the grid
        // never disagree about which category is showing.
        $cat = $activeCat ? $categories->firstWhere('slug', $activeCat) : null;
        if (! $cat) {
            $activeCat = null;
        }

        $query = Product::with('category')->where('status', 1);
        if ($cat) {
            $query->where('category_id', $cat->id);
        }

        $products = $query->orderBy('item_no')->orderBy('id')->get();

        return view('sarees', compact('products', 'categories', 'activeCat'));
    }

    public function collections()
    {
        $newArrivals = Product::with('category')
            ->where('status', 1)
            ->where('is_new', true)
            ->orderBy('item_no')->orderBy('id')
            ->limit(4)->get();

        // Fallback for stores seeded before the new-arrival flag existed.
        if ($newArrivals->isEmpty()) {
            $newArrivals = $this->inOrder(Product::with('category')->where('status', 1)->whereIn('sku', ['p5', 'p6', 'p7', 'p9'])->get(), ['p5', 'p6', 'p7', 'p9']);
        }

        $bands = CollectionBand::ordered()->get();

        return view('collections', compact('newArrivals', 'bands'));
    }

    public function show(string $sku)
    {
        $product = Product::with('category', 'images')->where('sku', $sku)->where('status', 1)->firstOrFail();

        $related = Product::with('category')->where('sku', '!=', $sku)
            ->where('status', 1)
            ->where('category_id', $product->category_id)
            ->get();

        if ($related->count() < 4) {
            $extra = Product::with('category')->where('sku', '!=', $sku)
                ->where('status', 1)
                ->whereNotIn('sku', $related->pluck('sku'))
                ->inRandomOrder()
                ->limit(4 - $related->count())
                ->get();
            $related = $related->concat($extra);
        }

        return view('product', [
            'product' => $product,
            'related' => $related->take(4),
        ]);
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function categories()
    {
        $categories = Category::ordered()->get();

        return view('categories-list', compact('categories'));
    }

    /**
     * Category browsing lives on the shop. Any link to a category (header,
     * home tiles, footer, old bookmarks) lands on the filtered shop so the
     * active category is visible in the URL as /sarees?cat=<slug>.
     */
    public function category(string $slug)
    {
        $category = Category::where('slug', $slug)->where('status', 1)->firstOrFail();

        return redirect()->route('sarees', ['cat' => $category->slug], 301);
    }

    public function checkout()
    {
        return view('checkout');
    }
    /**
     * Sort a collection by an explicit sku order (DB-agnostic).
     */
    private function inOrder($collection, array $skus)
    {
        return $skus
            ? $collection->sortBy(fn ($p) => array_search($p->sku, $skus))->values()
            : $collection->values();
    }
}
