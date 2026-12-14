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
        $featured  = $this->inOrder(Product::whereIn('sku', ['p1', 'p2', 'p3', 'p4'])->get(), ['p1', 'p2', 'p3', 'p4']);
        $slides    = HeroSlide::ordered()->get();
        $categories = Category::ordered()->get();

        return view('home', compact('featured', 'slides', 'categories'));
    }

    public function sarees()
    {
        $products   = Product::orderBy('id')->get();
        $categories = Category::ordered()->get();

        return view('sarees', compact('products', 'categories'));
    }

    public function collections()
    {
        $newArrivals = $this->inOrder(Product::whereIn('sku', ['p5', 'p6', 'p7', 'p9'])->get(), ['p5', 'p6', 'p7', 'p9']);
        $bands       = CollectionBand::ordered()->get();

        return view('collections', compact('newArrivals', 'bands'));
    }

    public function show(string $sku)
    {
        $product = Product::where('sku', $sku)->firstOrFail();

        $related = Product::where('sku', '!=', $sku)
            ->where('cat', $product->cat)
            ->get();

        if ($related->count() < 4) {
            $extra = Product::where('sku', '!=', $sku)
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
