<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CollectionBand;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CollectionBandController extends Controller
{
    public function index(): View
    {
        return view('admin.bands.index', [
            'bands' => CollectionBand::orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.bands.form', ['band' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        CollectionBand::create($this->withImage($request, $this->validate($request)));

        return redirect()->route('admin.collection-bands.index')->with('admin_ok', 'Collection band created.');
    }

    public function edit(CollectionBand $band): View
    {
        return view('admin.bands.form', ['band' => $band]);
    }

    public function update(Request $request, CollectionBand $band): RedirectResponse
    {
        $band->update($this->withImage($request, $this->validate($request, $band), $band));

        return redirect()->route('admin.collection-bands.index')->with('admin_ok', 'Collection band updated.');
    }

    public function destroy(CollectionBand $band): RedirectResponse
    {
        ImageUploader::delete($band->image);
        $band->delete();

        return redirect()->route('admin.collection-bands.index')->with('admin_ok', 'Collection band deleted.');
    }

    /* ------------------------------------------------------------------ */

    private function validate(Request $request, ?CollectionBand $band = null): array
    {
        return $request->validate([
            'eyebrow'    => 'required|string|max:120',
            'title'      => 'required|string|max:190',
            'description' => 'required|string',
            'image'      => 'nullable|string|max:500',
            'image_file' => 'nullable|image|max:6144',
            'link_url'   => 'nullable|string|max:255',
            'link_text'  => 'nullable|string|max:60',
            'flip'       => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0|max:9999',
            'is_active'  => 'nullable|boolean',
        ]);
    }

    private function withImage(Request $request, array $data, ?CollectionBand $band = null): array
    {
        $data['flip']      = $request->boolean('flip');
        $data['is_active'] = $request->boolean('is_active');

        $file = $request->file('image_file');
        if ($file && $file->isValid()) {
            ImageUploader::delete($band->image ?? null);
            $data['image'] = ImageUploader::upload($file, 'bands');
        }

        if (empty($data['image'])) {
            $request->validate(['image' => 'required_without:image_file']);
        }

        return $data;
    }
}
