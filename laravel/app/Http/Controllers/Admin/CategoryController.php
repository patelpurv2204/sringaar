<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => Category::withCount('products')->orderBy('item_no')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.form', [
            'category'   => null,
            'parents'    => $this->parents(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validate($request);
        Category::create($this->withImage($request, $data));

        return redirect()->route('admin.categories.index')
            ->with('admin_ok', 'Category created.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.form', [
            'category' => $category,
            'parents'  => $this->parents($category->id),
        ]);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $this->validate($request, $category);
        $category->update($this->withImage($request, $data, $category));

        return redirect()->route('admin.categories.index')
            ->with('admin_ok', 'Category updated.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        foreach ($category->products as $product) {
            foreach ([$product->image, $product->img2, $product->large] as $path) {
                ImageUploader::delete($path);
            }
        }
        ImageUploader::delete($category->image);

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('admin_ok', 'Category deleted.');
    }

    /* ------------------------------------------------------------------ */

    private function parents(?int $except = null): iterable
    {
        return Category::when($except, fn ($q) => $q->where('id', '!=', $except))
            ->orderBy('item_no')->orderBy('id')->get();
    }

    private function validate(Request $request, ?Category $category = null): array
    {
        return $request->validate([
            'name'            => 'required|string|max:190',
            'slug'            => 'nullable|string|max:190|unique:categories,slug' . ($category ? ',' . $category->id : ''),
            'heading'         => 'nullable|string|max:190',
            'page_title'      => 'nullable|string|max:190',
            'parent_id'       => 'nullable|exists:categories,id',
            'item_no'         => 'nullable|integer|min:0',
            'status'          => 'nullable|boolean',
            'description'     => 'nullable|string',
            'full_description' => 'nullable|string',
            'image'           => 'nullable|string|max:500',
            'image_title'     => 'nullable|string|max:190',
            'image_file'      => 'nullable|image|max:4096',
        ]);
    }

    private function withImage(Request $request, array $data, ?Category $category = null): array
    {
        $data['status'] = $request->boolean('status') ? 1 : 0;

        $file = $request->file('image_file');
        if ($file && $file->isValid()) {
            ImageUploader::delete($category->image ?? null);
            $data['image'] = ImageUploader::upload($file, 'categories');
        } elseif (isset($data['image']) && $data['image'] === '') {
            $data['image'] = null;
        }

        return $data;
    }
}
