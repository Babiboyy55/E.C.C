@extends('layouts.admin')

@section('content')
<h1 style="margin-bottom: 20px;">Thống kê trang chủ</h1>

@if (session('success'))
<div style="background: #ecfdf3; border: 1px solid #86efac; color: #166534; padding: 12px 16px; border-radius: 8px; margin-bottom: 18px;">
    {{ session('success') }}
</div>
@endif

<form method="POST" action="{{ route('admin.home-stats.update') }}" style="max-width: 720px;">
    @csrf
    @method('PUT')

    <div style="display: grid; gap: 18px;">
        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 12px; align-items: center;">
            <label>Giá trị 1</label>
            <input type="text" name="stat1_value" value="{{ old('stat1_value', $homeStats->stat1_value ?? '10+') }}" required
                style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px;">
        </div>
        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 12px; align-items: center;">
            <label>Nhãn 1</label>
            <input type="text" name="stat1_label" value="{{ old('stat1_label', $homeStats->stat1_label ?? 'Năm Kinh Nghiệm') }}" required
                style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px;">
        </div>

        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 12px; align-items: center;">
            <label>Giá trị 2</label>
            <input type="text" name="stat2_value" value="{{ old('stat2_value', $homeStats->stat2_value ?? '23+') }}" required
                style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px;">
        </div>
        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 12px; align-items: center;">
            <label>Nhãn 2</label>
            <input type="text" name="stat2_label" value="{{ old('stat2_label', $homeStats->stat2_label ?? 'Dự Án Tiêu Biểu') }}" required
                style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px;">
        </div>

        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 12px; align-items: center;">
            <label>Giá trị 3</label>
            <input type="text" name="stat3_value" value="{{ old('stat3_value', $homeStats->stat3_value ?? '150+') }}" required
                style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px;">
        </div>
        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 12px; align-items: center;">
            <label>Nhãn 3</label>
            <input type="text" name="stat3_label" value="{{ old('stat3_label', $homeStats->stat3_label ?? 'Nhân Sự & Kỹ Sư') }}" required
                style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px;">
        </div>

        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 12px; align-items: center;">
            <label>Giá trị 4</label>
            <input type="text" name="stat4_value" value="{{ old('stat4_value', $homeStats->stat4_value ?? '100%') }}" required
                style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px;">
        </div>
        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 12px; align-items: center;">
            <label>Nhãn 4</label>
            <input type="text" name="stat4_label" value="{{ old('stat4_label', $homeStats->stat4_label ?? 'Đảm Bảo Tiến Độ') }}" required
                style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px;">
        </div>
    </div>

    <button type="submit" style="margin-top: 20px; width: 100%; background: #4f46e5; color: white; padding: 14px; border: none; border-radius: 8px; font-weight: 700; cursor: pointer;">
        Lưu thay đổi
    </button>
</form>
@endsection