<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Service::query();

        // Sắp xếp
        $sort = $request->input('sort', 'desc');
        $query->orderBy('created_at', $sort === 'asc' ? 'asc' : 'desc');

        $services = $query->get();
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $request->validate(['title' => 'required|max:255']);

        $baseSlug = Str::slug($request->title);
        $slug = $baseSlug;
        $counter = 1;
        while (Service::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        // 1. Lưu thông tin cơ bản và gán vào biến $service
        $service = Service::create([
            'title' => $request->title,
            'slug' => $slug,
            'summary' => $request->summary,
            'description' => $request->description,
            'status' => $request->status ?? 'published',
        ]);

        // 2. Xử lý ảnh và CẬP NHẬT vào database
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $base = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $ext  = $file->getClientOriginalExtension();
            $filename = time() . '_' . \Illuminate\Support\Str::slug($base) . '.' . $ext;
            Storage::disk('public')->putFileAs('services', $file, $filename);

            // PHẢI CÓ DÒNG NÀY ĐỂ LƯU VÀO DB
            $service->update(['image' => $filename]);
        }

        return redirect()->route('admin.services.index')->with('success', 'Thêm dịch vụ thành công!');
    }

    public function edit($id)
    {
        $service = Service::findOrFail($id);
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);
        $request->validate(['title' => 'required|max:255']);

        $baseSlug = Str::slug($request->title);
        $slug = $baseSlug;
        $counter = 1;
        while (Service::where('slug', $slug)->where('id', '!=', $service->id)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        $service->update([
            'title' => $request->title,
            'slug' => $slug,
            'summary' => $request->summary,
            'description' => $request->description,
            'status' => $request->status,
        ]);

        if ($request->hasFile('image')) {
            // Xóa ảnh cũ để tránh rác server
            if ($service->image) {
                Storage::disk('public')->delete('services/' . $service->image);
            }

            $file = $request->file('image');
            $base = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $ext  = $file->getClientOriginalExtension();
            $filename = time() . '_' . \Illuminate\Support\Str::slug($base) . '.' . $ext;
            Storage::disk('public')->putFileAs('services', $file, $filename);

            // CẬP NHẬT TÊN ẢNH MỚI VÀO DB
            $service->update(['image' => $filename]);
        }

        return redirect()->route('admin.services.index')->with('success', 'Cập nhật thành công!');
    }

    public function destroy($id)
    {
        Service::findOrFail($id)->delete();
        return redirect()->route('admin.services.index')->with('success', 'Đã xóa dịch vụ.');
    }
}
