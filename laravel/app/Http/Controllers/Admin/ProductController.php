<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\View\View;

class ProductController extends Controller
{
    /** Listing with search + category filter. */
    public function index(Request $request): View
    {
        $query = Product::with('category')->orderBy('item_no')->orderBy('id');

        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        return view('admin.products.index', [
            'products'   => $query->paginate(15)->withQueryString(),
            'categories' => Category::orderBy('item_no')->orderBy('id')->get(),
            'q'          => $search,
            'categoryId' => $request->query('category_id'),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product'     => null,
            'categories'  => Category::orderBy('item_no')->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validate($request);

        $product = Product::create($this->prepare($request, $data));
        $this->syncGallery($request, $product);

        return redirect()->route('admin.products.edit', $product)
            ->with('admin_ok', 'Product created.');
    }

    public function edit(Product $product): View
    {
        $product->load('images');

        return view('admin.products.form', [
            'product'    => $product,
            'categories' => Category::orderBy('item_no')->orderBy('id')->get(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validate($request, $product);
        $product->update($this->prepare($request, $data, $product));
        $this->syncGallery($request, $product);

        return redirect()->route('admin.products.edit', $product)
            ->with('admin_ok', 'Product updated.');
    }

    /**
     * Render the real storefront product page for the submitted form data
     * WITHOUT saving anything — powers the admin “Preview” button.
     *
     * Accepts POST/PUT because the edit form spoofs PUT via _method.
     */
    public function preview(Request $request, ?Product $product = null): View
    {
        $product?->load('images');

        $in = fn (string $key, $default = '') => $request->input($key) === null ? $default : $request->input($key);

        $image = $this->previewField($request, 'image', $product?->image);
        $img2  = $this->previewField($request, 'img2', $product?->img2);
        $large = $this->previewField($request, 'large', $product?->large) ?: $image;

        $gallery = $product?->images->pluck('image')->filter()->values()->all() ?? [];
        foreach ($request->file('gallery_files') ?: [] as $file) {
            if ($src = $this->fileDataUri($file)) {
                $gallery[] = $src;
            }
        }

        $categoryId = $request->input('category_id', $product?->category_id);
        $category   = $categoryId ? Category::find($categoryId) : null;

        $sku = (string) $in('sku', $product?->sku ?? '');

        // Same shape as Product::toCatalog() so script.js renders it unchanged.
        $entry = [
            'id'      => $sku !== '' ? $sku : '__preview__',
            'name'    => (string) $in('name', $product?->name ?? ''),
            'price'   => (int) (float) $in('price', $product?->price ?? 0),
            'cat'     => (string) ($category?->slug ?? ''),
            'rating'  => max(0, min(5, (int) $in('rating', $product?->rating ?? 5))),
            'reviews' => max(0, (int) $in('reviews', $product?->reviews ?? 0)),
            'badge'   => (string) $in('badge', $product?->badge ?? ''),
            'img'     => $image,
            'img2'    => $img2,
            'large'   => $large,
            'desc'    => (string) $in('description', $product?->description ?? ''),
            'blurb'   => (string) $in('blurb', $product?->blurb ?? ''),
            'fabric'  => (string) $in('fabric', $product?->fabric ?? ''),
            'length'  => (string) $in('length', $product?->length ?? ''),
            'weave'   => (string) $in('weave', $product?->weave ?? ''),
            'care'    => (string) $in('care', $product?->care ?? ''),
            'gallery' => $gallery,
        ];

        return view('product', [
            'product' => (new Product())->forceFill([
                'name'  => $entry['name'],
                'sku'   => $entry['id'],
                'blurb' => $entry['blurb'],
            ]),
            'related' => collect(),
            'preview' => [
                'entry' => $entry,
                'back'  => $request->headers->get('referer') ?: route('admin.products.index'),
            ],
        ]);
    }

    public function destroy(Product $product): RedirectResponse
    {
        foreach ([$product->image, $product->img2, $product->large] as $path) {
            ImageUploader::delete($path);
        }
        foreach ($product->images as $image) {
            ImageUploader::delete($image->image);
        }

        $product->delete(); // cascades product_images

        return redirect()->route('admin.products.index')
            ->with('admin_ok', 'Product deleted.');
    }

    /** Remove one gallery image. */
    public function destroyImage(Product $product, ProductImage $image): RedirectResponse
    {
        abort_unless($image->product_id === $product->id, 404);

        ImageUploader::delete($image->image);
        $image->delete();

        return redirect()->route('admin.products.edit', $product)
            ->with('admin_ok', 'Gallery image removed.');
    }

    /* ------------------------------------------------------------------ */

    private function validate(Request $request, ?Product $product = null): array
    {
        return $request->validate([
            'name'             => 'required|string|max:190',
            'sku'              => 'required|string|max:60|unique:products,sku' . ($product ? ',' . $product->id : ''),
            'category_id'      => 'nullable|exists:categories,id',
            'slug'             => 'nullable|string|max:190',
            'page_title'       => 'nullable|string|max:190',
            'price'            => 'required|numeric|min:0',
            'discounted_price' => 'nullable|numeric|min:0',
            'quantity'         => 'nullable|integer|min:0',
            'item_no'          => 'nullable|integer|min:0',
            'status'           => 'nullable|boolean',
            'is_featured'      => 'nullable|boolean',
            'is_new'           => 'nullable|boolean',
            'rating'           => 'nullable|integer|min:0|max:5',
            'reviews'          => 'nullable|integer|min:0',
            'badge'            => 'nullable|string|max:60',
            'blurb'            => 'nullable|string|max:255',
            'description'      => 'nullable|string',
            'fabric'           => 'nullable|string|max:190',
            'length'           => 'nullable|string|max:190',
            'weave'            => 'nullable|string|max:190',
            'care'             => 'nullable|string|max:190',
            'image'            => 'nullable|string|max:500',
            'img2'             => 'nullable|string|max:500',
            'large'            => 'nullable|string|max:500',
            'image_file'       => 'nullable|image|max:4096',
            'img2_file'        => 'nullable|image|max:4096',
            'large_file'       => 'nullable|image|max:4096',
            'gallery_files'    => 'nullable|array',
            'gallery_files.*'  => 'image|max:4096',
        ]);
    }

    /** Merge booleans, defaults and uploaded files into stored attributes. */
    private function prepare(Request $request, array $data, ?Product $product = null): array
    {
        $data['status']      = $request->boolean('status') ? 1 : 0;
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_new']      = $request->boolean('is_new');
        $data['rating']      = (int) ($data['rating'] ?? 0);
        $data['reviews']     = (int) ($data['reviews'] ?? 0);
        $data['quantity']    = (int) ($data['quantity'] ?? 0);

        foreach (['image', 'img2', 'large'] as $field) {
            $file = $request->file($field . '_file');

            if ($file && $file->isValid()) {
                ImageUploader::delete($product?->{$field});
                $data[$field] = ImageUploader::upload($file, 'products');
            } elseif (isset($data[$field]) && $data[$field] === '') {
                $data[$field] = null;
            }
        }

        return $data;
    }

    /**
     * Resolve one image field for preview: a freshly picked file (embedded
     * as a data URI, since nothing is stored) wins over the typed URL.
     */
    private function previewField(Request $request, string $field, ?string $current = null): string
    {
        $file = $request->file($field . '_file');

        if ($file && $file->isValid()) {
            return $this->fileDataUri($file) ?? (string) ($request->input($field) ?: $current);
        }

        $value = $request->input($field);

        return $value === null ? (string) $current : (string) $value;
    }

    /** Embed an uploaded image straight into the preview page (nothing written to disk). */
    private function fileDataUri(UploadedFile $file): ?string
    {
        if ($file->getSize() > 5 * 1024 * 1024) {
            return null;
        }

        $bytes = @file_get_contents($file->getRealPath());

        if ($bytes === false) {
            return null;
        }

        $mime = $file->getMimeType() ?: $file->getClientMimeType() ?: 'image/jpeg';

        return 'data:' . $mime . ';base64,' . base64_encode($bytes);
    }

    private function syncGallery(Request $request, Product $product): void
    {
        $files = $request->file('gallery_files') ?: [];

        foreach ($files as $file) {
            $path = ImageUploader::upload($file, 'products');

            if ($path) {
                ProductImage::create([
                    'product_id'  => $product->id,
                    'image'       => $path,
                    'image_title' => $product->name,
                ]);
            }
        }
    }
}
