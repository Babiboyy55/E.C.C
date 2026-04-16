<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomeImageController extends Controller
{
    public function index()
    {
        $images = HomeImage::query()
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.home-images.index', [
            'images' => $images,
        ]);
    }

    public function create()
    {
        return view('admin.home-images.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $path = $request->file('image')->store('home-slider', 'public');

        HomeImage::create([
            'title' => $data['title'] ?? null,
            'image_path' => $path,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.home-images.index')
            ->with('success', 'Da them anh slider moi.');
    }

    public function edit(HomeImage $homeImage)
    {
        return view('admin.home-images.edit', [
            'homeImage' => $homeImage,
        ]);
    }

    public function update(Request $request, HomeImage $homeImage)
    {
        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            if ($homeImage->image_path && Storage::disk('public')->exists($homeImage->image_path)) {
                Storage::disk('public')->delete($homeImage->image_path);
            }
            $homeImage->image_path = $request->file('image')->store('home-slider', 'public');
        }

        $homeImage->title = $data['title'] ?? null;
        $homeImage->sort_order = $data['sort_order'] ?? 0;
        $homeImage->is_active = $request->boolean('is_active');
        $homeImage->save();

        return redirect()
            ->route('admin.home-images.index')
            ->with('success', 'Da cap nhat anh slider.');
    }

    public function destroy(HomeImage $homeImage)
    {
        if ($homeImage->image_path && Storage::disk('public')->exists($homeImage->image_path)) {
            Storage::disk('public')->delete($homeImage->image_path);
        }

        $homeImage->delete();

        return redirect()
            ->route('admin.home-images.index')
            ->with('success', 'Da xoa anh slider.');
    }
}
