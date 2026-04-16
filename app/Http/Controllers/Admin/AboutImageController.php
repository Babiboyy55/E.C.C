<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutImageController extends Controller
{
    public function index()
    {
        $images = AboutImage::query()
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.about-images.index', [
            'images' => $images,
        ]);
    }

    public function create()
    {
        return view('admin.about-images.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $path = $request->file('image')->store('about-gallery', 'public');

        AboutImage::create([
            'title' => $data['title'] ?? null,
            'image_path' => $path,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.about-images.index')
            ->with('success', 'Da them anh moi.');
    }

    public function edit(AboutImage $aboutImage)
    {
        return view('admin.about-images.edit', [
            'aboutImage' => $aboutImage,
        ]);
    }

    public function update(Request $request, AboutImage $aboutImage)
    {
        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            if ($aboutImage->image_path && Storage::disk('public')->exists($aboutImage->image_path)) {
                Storage::disk('public')->delete($aboutImage->image_path);
            }
            $aboutImage->image_path = $request->file('image')->store('about-gallery', 'public');
        }

        $aboutImage->title = $data['title'] ?? null;
        $aboutImage->sort_order = $data['sort_order'] ?? 0;
        $aboutImage->is_active = $request->boolean('is_active');
        $aboutImage->save();

        return redirect()
            ->route('admin.about-images.index')
            ->with('success', 'Da cap nhat anh.');
    }

    public function destroy(AboutImage $aboutImage)
    {
        if ($aboutImage->image_path && Storage::disk('public')->exists($aboutImage->image_path)) {
            Storage::disk('public')->delete($aboutImage->image_path);
        }

        $aboutImage->delete();

        return redirect()
            ->route('admin.about-images.index')
            ->with('success', 'Da xoa anh.');
    }
}
