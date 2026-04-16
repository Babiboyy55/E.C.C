@extends('layouts.admin')

@section('content')
<div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
    @if(session('success'))
    <div style="background: #dcfce7; color: #15803d; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-weight: 500;">
        <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
    </div>
    @endif

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; border-bottom: 1px solid #eee; padding-bottom: 15px;">
        <h2 style="margin: 0; color: #2d3748; display: flex; align-items: center;">
            <i class="fa-solid fa-images" style="margin-right: 12px; color: #4f46e5;"></i> Ảnh đội ngũ & thiết bị
        </h2>
        <a href="{{ route('admin.about-images.create') }}" style="background: #4f46e5; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; transition: 0.3s;">
            <i class="fa-solid fa-plus"></i> Thêm ảnh
        </a>
    </div>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                <th style="padding: 15px; text-align: left; color: #64748b; font-size: 13px;">Ảnh</th>
                <th style="padding: 15px; text-align: left; color: #64748b; font-size: 13px;">Tiêu đề</th>
                <th style="padding: 15px; text-align: center; color: #64748b; font-size: 13px;">Thứ tự</th>
                <th style="padding: 15px; text-align: center; color: #64748b; font-size: 13px;">Trạng thái</th>
                <th style="padding: 15px; text-align: center; color: #64748b; font-size: 13px;">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            @forelse($images as $image)
            <tr style="border-bottom: 1px solid #f1f5f9;">
                <td style="padding: 15px;">
                    <div style="width: 70px; margin-left: 1cm; border-radius: 8px; overflow: hidden; border: 1px solid #e2e8f0; background: #f8fafc;">
                        <img src="{{ Storage::url($image->image_path) }}" alt="{{ $image->title ?? 'Anh gioi thieu' }}" style="width: 100%; max-height: 50px; object-fit: contain; display: block;">
                    </div>
                </td>
                <td style="padding: 15px; color: #1e293b; font-size: 14px; font-weight: 600;">
                    {{ $image->title ?? '—' }}
                </td>
                <td style="padding: 15px; text-align: center; color: #475569; font-size: 13px;">
                    {{ $image->sort_order }}
                </td>
                <td style="padding: 15px; text-align: center;">
                    @if($image->is_active)
                    <span style="color: #15803d; background: #dcfce7; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 600;">Hiển thị</span>
                    @else
                    <span style="color: #991b1b; background: #fee2e2; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 600;">Ẩn</span>
                    @endif
                </td>
                <td style="padding: 15px; text-align: center;">
                    <div style="display: flex; justify-content: center; gap: 12px;">
                        <a href="{{ route('admin.about-images.edit', $image->id) }}" style="color: #3b82f6;" title="Sửa">
                            <i class="fa-solid fa-pen"></i>
                        </a>
                        <form action="{{ route('admin.about-images.destroy', $image->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa ảnh này?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background:none; border:none; color: #ef4444; cursor: pointer; padding: 0;" title="Xóa">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="padding: 40px; text-align: center; color: #94a3b8;">Chưa có ảnh nào được tạo.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($images->hasPages())
    <div style="margin-top: 20px; display: flex; align-items: center; justify-content: space-between;">
        <div style="color: #64748b; font-size: 13px;">
            Hiển thị {{ $images->firstItem() }}-{{ $images->lastItem() }} / {{ $images->total() }}
        </div>
        <div style="display: flex; gap: 8px;">
            @if($images->onFirstPage())
            <span style="padding: 8px 12px; border-radius: 6px; border: 1px solid #e2e8f0; color: #cbd5e1; font-size: 13px;">Trước</span>
            @else
            <a href="{{ $images->previousPageUrl() }}" style="padding: 8px 12px; border-radius: 6px; border: 1px solid #e2e8f0; color: #475569; text-decoration: none; font-size: 13px;">Trước</a>
            @endif

            @if($images->hasMorePages())
            <a href="{{ $images->nextPageUrl() }}" style="padding: 8px 12px; border-radius: 6px; border: 1px solid #e2e8f0; color: #475569; text-decoration: none; font-size: 13px;">Sau</a>
            @else
            <span style="padding: 8px 12px; border-radius: 6px; border: 1px solid #e2e8f0; color: #cbd5e1; font-size: 13px;">Sau</span>
            @endif
        </div>
    </div>
    @endif
</div>
@endsection