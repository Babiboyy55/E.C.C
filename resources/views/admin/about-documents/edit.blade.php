@extends('layouts.admin')

@section('content')
<style>
    .doc-card {
        background: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        max-width: 900px;
        margin: 0 auto;
    }

    .doc-row {
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 16px 18px;
        background: #f8fafc;
    }

    .doc-label {
        display: block;
        font-weight: 700;
        margin-bottom: 8px;
        color: #334155;
    }

    .doc-meta {
        margin-top: 8px;
        font-size: 13px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }

    .doc-badge {
        padding: 2px 8px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
    }

    .doc-badge--ok {
        background: #dcfce7;
        color: #15803d;
    }

    .doc-badge--empty {
        background: #fee2e2;
        color: #b91c1c;
    }

    .doc-delete {
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 12px;
        cursor: pointer;
    }

    .doc-link {
        color: #0f172a;
        text-decoration: underline;
        text-underline-offset: 3px;
    }
</style>
<div class="doc-card">
    <div style="border-bottom: 2px solid #f1f5f9; padding-bottom: 15px; margin-bottom: 25px; display: flex; align-items: center; justify-content: space-between;">
        <h2 style="margin: 0; color: #1e293b;">
            <i class="fa-solid fa-file-pdf" style="margin-right: 10px; color: #e27121;"></i> Tài liệu giới thiệu
        </h2>
    </div>

    @if(session('success'))
    <div style="background: #ecfdf3; border: 1px solid #34d399; color: #047857; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-weight: 600;">
        {{ session('success') }}
    </div>
    @endif

    <form action="{{ route('admin.about-documents.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div style="display: grid; gap: 18px;">
            <div class="doc-row">
                <label class="doc-label">Giấy đăng ký kinh doanh (JPG/PNG/PDF)</label>
                <input type="file" name="business_license" accept=".jpg,.jpeg,.png,.pdf" style="display:block;">
                <div class="doc-meta">
                    @if($documentMeta['business_license']['exists'])
                    <a class="doc-link" href="{{ asset('documents/' . $documents['business_license']) }}" target="_blank">Xem file hiện tại</a>
                    <span class="doc-badge doc-badge--ok">Đã tải lên</span>
                    <button type="button" onclick="document.getElementById('delete-business-license').submit();" class="doc-delete">Xóa</button>
                    @else
                    <span class="doc-badge doc-badge--empty">Chưa có file</span>
                    @endif
                </div>
                @error('business_license')
                <div style="color: #e74c3c; font-size: 13px; margin-top: 6px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="doc-row">
                <label class="doc-label">Bản công bố thông tin năng lực hoạt động thí nghiệm (PDF)</label>
                <input type="file" name="capability" accept=".pdf" style="display:block;">
                <div class="doc-meta">
                    @if($documentMeta['capability']['exists'])
                    <a class="doc-link" href="{{ asset('documents/' . $documents['capability']) }}" target="_blank">Xem file hiện tại</a>
                    <span class="doc-badge doc-badge--ok">Đã tải lên</span>
                    <button type="button" onclick="document.getElementById('delete-capability').submit();" class="doc-delete">Xóa</button>
                    @else
                    <span class="doc-badge doc-badge--empty">Chưa có file</span>
                    @endif
                </div>
                @error('capability')
                <div style="color: #e74c3c; font-size: 13px; margin-top: 6px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="doc-row">
                <label class="doc-label">Giấy chứng nhận đủ điều kiện hoạt động thí nghiệm (PDF)</label>
                <input type="file" name="eligibility" accept=".pdf" style="display:block;">
                <div class="doc-meta">
                    @if($documentMeta['eligibility']['exists'])
                    <a class="doc-link" href="{{ asset('documents/' . $documents['eligibility']) }}" target="_blank">Xem file hiện tại</a>
                    <span class="doc-badge doc-badge--ok">Đã tải lên</span>
                    <button type="button" onclick="document.getElementById('delete-eligibility').submit();" class="doc-delete">Xóa</button>
                    @else
                    <span class="doc-badge doc-badge--empty">Chưa có file</span>
                    @endif
                </div>
                @error('eligibility')
                <div style="color: #e74c3c; font-size: 13px; margin-top: 6px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="doc-row">
                <label class="doc-label">Giấy chứng nhận hiệu chuẩn thiết bị (PDF)</label>
                <input type="file" name="calibration" accept=".pdf" style="display:block;">
                <div class="doc-meta">
                    @if($documentMeta['calibration']['exists'])
                    <a class="doc-link" href="{{ asset('documents/' . $documents['calibration']) }}" target="_blank">Xem file hiện tại</a>
                    <span class="doc-badge doc-badge--ok">Đã tải lên</span>
                    <button type="button" onclick="document.getElementById('delete-calibration').submit();" class="doc-delete">Xóa</button>
                    @else
                    <span class="doc-badge doc-badge--empty">Chưa có file</span>
                    @endif
                </div>
                @error('calibration')
                <div style="color: #e74c3c; font-size: 13px; margin-top: 6px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="doc-row">
                <label class="doc-label">Danh mục máy móc, thiết bị phòng thí nghiệm (PDF)</label>
                <input type="file" name="equipment" accept=".pdf" style="display:block;">
                <div class="doc-meta">
                    @if($documentMeta['equipment']['exists'])
                    <a class="doc-link" href="{{ asset('documents/' . $documents['equipment']) }}" target="_blank">Xem file hiện tại</a>
                    <span class="doc-badge doc-badge--ok">Đã tải lên</span>
                    <button type="button" onclick="document.getElementById('delete-equipment').submit();" class="doc-delete">Xóa</button>
                    @else
                    <span class="doc-badge doc-badge--empty">Chưa có file</span>
                    @endif
                </div>
                @error('equipment')
                <div style="color: #e74c3c; font-size: 13px; margin-top: 6px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="doc-row">
                <label class="doc-label">Danh sách cán bộ phòng thí nghiệm (PDF)</label>
                <input type="file" name="staff" accept=".pdf" style="display:block;">
                <div class="doc-meta">
                    @if($documentMeta['staff']['exists'])
                    <a class="doc-link" href="{{ asset('documents/' . $documents['staff']) }}" target="_blank">Xem file hiện tại</a>
                    <span class="doc-badge doc-badge--ok">Đã tải lên</span>
                    <button type="button" onclick="document.getElementById('delete-staff').submit();" class="doc-delete">Xóa</button>
                    @else
                    <span class="doc-badge doc-badge--empty">Chưa có file</span>
                    @endif
                </div>
                @error('staff')
                <div style="color: #e74c3c; font-size: 13px; margin-top: 6px;">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div style="margin-top: 24px; display: flex; gap: 10px;">
            <button type="submit" style="background: #e27121; color: white; padding: 10px 22px; border: none; border-radius: 8px; font-weight: bold; cursor: pointer;">
                <i class="fa-solid fa-upload"></i> Cập nhật tài liệu
            </button>
            <a href="{{ route('admin.dashboard') }}" style="background: #f1f5f9; color: #64748b; padding: 10px 22px; border-radius: 8px; text-decoration: none; font-weight: bold;">
                Quay lại
            </a>
        </div>
    </form>

    <form id="delete-business-license" action="{{ route('admin.about-documents.destroy', 'business_license') }}" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>
    <form id="delete-capability" action="{{ route('admin.about-documents.destroy', 'capability') }}" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>
    <form id="delete-eligibility" action="{{ route('admin.about-documents.destroy', 'eligibility') }}" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>
    <form id="delete-calibration" action="{{ route('admin.about-documents.destroy', 'calibration') }}" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>
    <form id="delete-equipment" action="{{ route('admin.about-documents.destroy', 'equipment') }}" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>
    <form id="delete-staff" action="{{ route('admin.about-documents.destroy', 'staff') }}" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>
</div>
@endsection