@extends('layouts.admin')

@section('content')
<div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
    <div
        style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; border-bottom: 1px solid #eee; padding-bottom: 15px;">
        <h2 style="margin: 0;  color: #2d3748; display: flex; align-items: center;">
            <i class='fa-solid fa-helmet-safety' style='margin-right: 12px; color: #4f46e5;'></i> Quản lý dự án tiêu biểu
        </h2>
        <div style="display: flex; gap: 16px; align-items: center;">
            <form method="GET" action="" style="display: flex; gap: 8px; align-items: center;">
                <select name="category" style="padding: 6px 12px; border-radius: 6px; border: 1px solid #e2e8f0; font-size: 14px;">
                    <option value="">-- Phân loại --</option>
                    @foreach($categories as $key => $label)
                    <option value="{{ $key }}" {{ request('category') == $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                <select name="sort" style="padding: 6px 12px; border-radius: 6px; border: 1px solid #e2e8f0; font-size: 14px;">
                    <option value="desc" {{ request('sort', 'desc') == 'desc' ? 'selected' : '' }}>Mới nhất</option>
                    <option value="asc" {{ request('sort') == 'asc' ? 'selected' : '' }}>Cũ nhất</option>
                </select>
                <button type="submit" style="background: #4f46e5; color: white; border: none; border-radius: 6px; padding: 7px 16px; font-weight: 600;">Lọc</button>
            </form>
            <a href="{{ route('admin.projects.create') }}"
                style="background: #4f46e5; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px;">
                <i class="fa-solid fa-plus"></i> Thêm dự án mới
            </a>
        </div>
    </div>

    <table style="width: 100%; border-collapse: collapse; ">
        <thead>
            <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                <th style="padding: 15px; text-align: left; color: #64748b; font-size: 13px;">Hình ảnh</th>
                <th style="padding: 15px; text-align: left; color: #64748b; font-size: 13px;">Tên dự án</th>
                <th style="padding: 15px; text-align: left; color: #64748b; font-size: 13px;">Phân loại</th>
                <th style="padding: 15px; text-align: left; color: #64748b; font-size: 13px;">Mô tả</th>
                <th style="padding: 15px; text-align: left; color: #64748b; font-size: 13px;">Địa điểm / Năm</th>
                <th style="padding: 15px; text-align: center; color: #64748b; font-size: 13px;">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            @forelse($projects as $project)
            <tr style="border-bottom: 1px solid #f1f5f9;">
                <td style="padding: 15px;">
                    @php
                    $img = $project->image;
                    $path = null;

                    if ($img) {
                    if (str_starts_with($img, 'http') || str_starts_with($img, 'storage/') || str_starts_with($img, 'images/')) {
                    $path = asset($img);
                    } elseif (\Illuminate\Support\Facades\File::exists(public_path('images/' . $img))) {
                    $path = asset('images/' . $img);
                    } else {
                    $path = \Illuminate\Support\Facades\Storage::url('projects/' . $img);
                    }
                    }
                    @endphp
                    <img src="{{ $path ?? asset('images/Picture5.png') }}"
                        style="width: 90px; height: 60px; object-fit: cover; border-radius: 6px;">
                </td>
                <td style="padding: 15px;">
                    <div style="font-weight: 600; color: #1e293b;">{{ $project->title }}</div>
                    <div style="font-size: 11px; color: #94a3b8;">SLUG: {{ $project->slug }}</div>
                </td>
                <td style="padding: 15px;">
                    @php
                    $catKey = strtolower($project->category ?? '');
                    $label = $categoryLabels[$catKey] ?? $project->category ?? 'Khong xac dinh';
                    @endphp
                    <span
                        style="background: #e0e7ff; color: #3730a3; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                        {{ $label }}
                    </span>
                </td>
                <td style="padding: 15px; color: #64748b; font-size: 14px; max-width: 300px;">
                    {{ Str::limit($project->summary ?? $project->description, 100) }}
                </td>
                <td style="padding: 15px; color: #64748b; font-size: 14px;">
                    {{ $project->location }} <br> <span style="font-size: 12px; color: #94a3b8;">Năm:
                        {{ $project->year }}</span>
                </td>
                <td style="padding: 15px; text-align: center;">
                    <div style="display: flex; justify-content: center; gap: 12px;">
                        <a href="{{ route('admin.projects.edit', $project->id) }}" style="color: #3b82f6;"><i
                                class="fa-solid fa-pen"></i></a>
                        <form action="{{ route('admin.projects.destroy', $project->id) }}" method="POST"
                            onsubmit="return confirm('Xóa dự án này?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                style="background:none; border:none; color: #ef4444; cursor: pointer;"><i
                                    class="fa-solid fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="padding: 40px; text-align: center; color: #94a3b8;">Chưa có dự án nào.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection