<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HeroSlideController extends Controller
{
    public function index(): View
    {
        return view('admin.slides.index', [
            'slides' => HeroSlide::orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.slides.form', ['slide' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        HeroSlide::create($this->withImage($request, $this->validate($request)));

        return redirect()->route('admin.hero-slides.index')->with('admin_ok', 'Slide created.');
    }

    public function edit(HeroSlide $slide): View
    {
        return view('admin.slides.form', ['slide' => $slide]);
    }

    public function update(Request $request, HeroSlide $slide): RedirectResponse
    {
        $slide->update($this->withImage($request, $this->validate($request, $slide), $slide));

        return redirect()->route('admin.hero-slides.index')->with('admin_ok', 'Slide updated.');
    }

    public function destroy(HeroSlide $slide): RedirectResponse
    {
        ImageUploader::delete($slide->image);
        $slide->delete();

        return redirect()->route('admin.hero-slides.index')->with('admin_ok', 'Slide deleted.');
    }

    /* ------------------------------------------------------------------ */

    private function validate(Request $request, ?HeroSlide $slide = null): array
    {
        return $request->validate([
            'label'      => 'required|string|max:190',
            'image'      => 'nullable|string|max:500',
            'image_file' => 'nullable|image|max:6144',
            'sort_order' => 'nullable|integer|min:0|max:9999',
            'is_active'  => 'nullable|boolean',
        ]);
    }

    private function withImage(Request $request, array $data, ?HeroSlide $slide = null): array
    {
        $data['is_active'] = $request->boolean('is_active');

        $file = $request->file('image_file');
        if ($file && $file->isValid()) {
            ImageUploader::delete($slide->image ?? null);
            $data['image'] = ImageUploader::upload($file, 'slides');
        }

        // A slide without an image cannot render.
        if (empty($data['image'])) {
            $request->validate(['image' => 'required_without:image_file']);
        }

        return $data;
    }
}
