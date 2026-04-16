@extends('layouts.admin')

@section('content')
<div style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); max-width: 900px; margin: 0 auto;">
    <div style="border-bottom: 2px solid #f1f5f9; padding-bottom: 15px; margin-bottom: 25px; display: flex; align-items: center; justify-content: space-between;">
        <h2 style="margin: 0; color: #1e293b;">
            <i class="fa-solid fa-image" style="margin-right: 10px; color: #4f46e5;"></i> Cập nhật ảnh đội ngũ & thiết bị
        </h2>
        <a href="{{ route('admin.about-images.index') }}" style="color: #64748b; text-decoration: none; font-size: 14px;">Quay lại</a>
    </div>

    <form action="{{ route('admin.about-images.update', $aboutImage->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div style="display: grid; gap: 18px;">
            <div style="border: 1px solid #e5e7eb; border-radius: 10px; padding: 16px 18px; background: #f8fafc;">
                <label style="display: block; font-weight: 700; margin-bottom: 8px; color: #334155;">Ảnh hiện tại</label>
                <div style="margin-bottom: 12px; border-radius: 8px; overflow: hidden; border: 1px solid #e2e8f0; background: white; max-width: 520px;">
                    <img src="{{ Storage::url($aboutImage->image_path) }}" alt="{{ $aboutImage->title ?? 'Anh gioi thieu' }}" style="width: 100%; display: block;">
                </div>
                <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" style="display:block;">
                <p style="font-size: 11px; color: #94a3b8; margin-top: 6px;">Hỗ trợ: JPG, PNG, WebP (Tối đa 4MB).</p>
                @error('image')
                <div style="color: #e74c3c; font-size: 13px; margin-top: 6px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="border: 1px solid #e5e7eb; border-radius: 10px; padding: 16px 18px; background: #f8fafc;">
                <label style="display: block; font-weight: 700; margin-bottom: 8px; color: #334155;">Tiêu đề (tuỳ chọn)</label>
                <input type="text" name="title" value="{{ old('title', $aboutImage->title) }}" placeholder="Ví dụ: Hình ảnh phòng thí nghiệm" style="width: 100%; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 12px;">
                @error('title')
                <div style="color: #e74c3c; font-size: 13px; margin-top: 6px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px;">
                <div style="border: 1px solid #e5e7eb; border-radius: 10px; padding: 16px 18px; background: #f8fafc;">
                    <label style="display: block; font-weight: 700; margin-bottom: 8px; color: #334155;">Thứ tự hiển thị</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $aboutImage->sort_order) }}" min="0" style="width: 100%; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 12px;">
                    @error('sort_order')
                    <div style="color: #e74c3c; font-size: 13px; margin-top: 6px;">{{ $message }}</div>
                    @enderror
                </div>
                <div style="border: 1px solid #e5e7eb; border-radius: 10px; padding: 16px 18px; background: #f8fafc; display: flex; align-items: center;">
                    <label style="display: flex; align-items: center; gap: 8px; font-weight: 700; color: #334155;">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $aboutImage->is_active) ? 'checked' : '' }}>
                        Hiển thị ảnh
                    </label>
                </div>
            </div>
        </div>

        <div style="margin-top: 24px; display: flex; gap: 10px;">
            <button type="submit" style="background: #4f46e5; color: white; padding: 10px 22px; border: none; border-radius: 8px; font-weight: bold; cursor: pointer;">
                Cập nhật ảnh
            </button>
        </div>
    </form>
</div>
@endsection