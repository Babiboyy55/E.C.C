<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::with('category');

        // Lọc theo category nếu có
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Sắp xếp
        $sort = $request->input('sort', 'desc');
        $query->orderBy('created_at', $sort === 'asc' ? 'asc' : 'desc');

        $posts = $query->paginate(10)->appends($request->all());

        // Lấy danh sách category để render filter
        $categories = \App\Models\Category::all();

        return view('admin.posts.index', compact('posts', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.posts.create', compact('categories'));
    }

    public function store(Request $request)
    {
        // 1. Validate dữ liệu
        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'category_id' => 'required|exists:categories,id',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ], [
            'category_id.required' => 'Vui lòng chọn danh mục bài viết.',
            'category_id.exists' => 'Danh mục không hợp lệ.'
        ]);

        // 2. Tạo bài viết mới (Lúc này chưa có ảnh)
        $post = Post::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'content' => $request->input('content'),
            'category_id' => $request->category_id,
            'status' => $request->status ?? 'published',
            'author_id' => auth()->id(),
        ]);

        // 3. Xử lý upload ảnh và CẬP NHẬT tên file vào Database
        if ($request->hasFile('featured_image')) {
            $file = $request->file('featured_image');

            // Làm sạch tên file để tránh lỗi trên server thực tế
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();

            // Lưu file vào storage/app/public/posts
            Storage::disk('public')->putFileAs('posts', $file, $filename);

            // LƯU TÊN FILE VÀO DATABASE
            $post->update(['featured_image' => $filename]);
        }

        return redirect()->route('admin.posts.index')->with('success', 'Thêm bài viết mới thành công!');
    }

    public function edit($id)
    {
        // Tìm bài viết theo ID, nếu không thấy sẽ hiện lỗi 404
        $post = Post::findOrFail($id);

        // Lấy danh sách danh mục để hiện ở ô Select
        $categories = Category::all();

        // Trả về view sửa bài viết và truyền dữ liệu sang
        return view('admin.posts.edit', compact('post', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'category_id' => 'required|exists:categories,id',
        ]);

        $baseSlug = Str::slug($request->input('title'));
        $slug = $baseSlug;
        $counter = 1;
        while (Post::where('slug', $slug)->where('id', '!=', $post->id)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        // Cập nhật thông tin cơ bản
        $post->title = $request->input('title');
        $post->slug = $slug;
        $post->excerpt = $request->input('excerpt');
        $post->content = $request->input('content');
        $post->category_id = $request->input('category_id');

        // QUAN TRỌNG: Kiểm tra trạng thái có bị đổi thành draft không
        $post->status = $request->input('status', 'published');

        if ($request->hasFile('featured_image')) {
            try {
                $file = $request->file('featured_image');
                $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();

                // Lưu file vào storage/app/public/posts
                Storage::disk('public')->putFileAs('posts', $file, $filename);

                // Xóa ảnh cũ nếu có để sạch server
                if ($post->featured_image && !str_contains($post->featured_image, 'post-item')) {
                    Storage::disk('public')->delete('posts/' . $post->featured_image);
                }

                $post->featured_image = $filename;
            } catch (\Exception $e) {
                // Nếu lỗi upload, vẫn quay lại trang edit và báo lỗi cụ thể
                return back()->withErrors(['featured_image' => 'Lỗi upload ảnh: ' . $e->getMessage()])->withInput();
            }
        }

        // Lưu tất cả thay đổi vào Database
        $post->save();

        // CHỈ KHI LƯU THÀNH CÔNG MỚI REDIRECT
        return redirect()->route('admin.posts.index')->with('success', 'Cập nhật bài viết thành công!');
    }

    public function show($id)
    {
        return redirect()->route('admin.posts.edit', $id);
    }

    public function destroy($id)
    {
        // 1. Tìm bài viết cần xóa
        $post = Post::findOrFail($id);

        // 2. Xóa ảnh đính kèm trong thư mục public/images (nếu có)
        if ($post->featured_image && !str_contains($post->featured_image, 'post-item')) {
            if (Storage::disk('public')->exists('posts/' . $post->featured_image)) {
                Storage::disk('public')->delete('posts/' . $post->featured_image);
            }
        }

        // 3. Thực hiện xóa trong Database
        $post->delete();

        // 4. Quay về trang danh sách với thông báo thành công
        return redirect()->route('admin.posts.index')->with('success', 'Đã xóa bài viết thành công!');
    }
}
