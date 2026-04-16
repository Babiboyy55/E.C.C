<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AboutDocumentController extends Controller
{
    private function documentMap(): array
    {
        return [
            'business_license' => $this->businessLicenseBase() . '.jpg',
            'capability' => 'cong-bo-nang-luc-thi-nghiem.pdf',
            'eligibility' => 'giay-chung-nhan-du-dieu-kien.pdf',
            'calibration' => 'giay-chung-nhan-hieu-chuan.pdf',
            'equipment' => 'danh-muc-may-moc-thiet-bi.pdf',
            'staff' => 'danh-sach-can-bo-phong-thi-nghiem.pdf',
        ];
    }

    private function businessLicenseBase(): string
    {
        return 'giay-dang-ky-kinh-doanh';
    }

    private function businessLicenseExtensions(): array
    {
        return ['jpg', 'jpeg', 'png', 'pdf'];
    }

    private function resolveBusinessLicenseFilename(): ?string
    {
        $base = $this->businessLicenseBase();
        foreach ($this->businessLicenseExtensions() as $ext) {
            $filename = $base . '.' . $ext;
            if (File::exists(public_path('documents/' . $filename))) {
                return $filename;
            }
        }

        return null;
    }

    private function deleteBusinessLicenseFiles(string $documentsPath): void
    {
        $base = $this->businessLicenseBase();
        foreach ($this->businessLicenseExtensions() as $ext) {
            $fullPath = $documentsPath . DIRECTORY_SEPARATOR . $base . '.' . $ext;
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }
    }

    public function edit()
    {
        $documents = $this->documentMap();

        $businessLicenseFilename = $this->resolveBusinessLicenseFilename();
        if ($businessLicenseFilename) {
            $documents['business_license'] = $businessLicenseFilename;
        }

        $documentsPath = '/home/nhlasupi/public_html/documents';
        $documentMeta = [];
        foreach ($documents as $key => $filename) {
            $fullPath = $documentsPath . DIRECTORY_SEPARATOR . $filename;
            $documentMeta[$key] = [
                'filename' => $filename,
                'exists' => File::exists($fullPath),
            ];
        }

        return view('admin.about-documents.edit', [
            'documents' => $documents,
            'documentMeta' => $documentMeta,
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'business_license' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:51200',
            'capability' => 'nullable|file|mimes:pdf|max:51200',
            'eligibility' => 'nullable|file|mimes:pdf|max:51200',
            'calibration' => 'nullable|file|mimes:pdf|max:51200',
            'equipment' => 'nullable|file|mimes:pdf|max:51200',
            'staff' => 'nullable|file|mimes:pdf|max:51200',
        ]);

        $targets = $this->documentMap();

        $documentsPath = '/home/nhlasupi/public_html/documents';
        if (!File::exists($documentsPath)) {
            File::makeDirectory($documentsPath, 0755, true);
        }

        foreach ($targets as $field => $filename) {
            if ($request->hasFile($field)) {
                if ($field === 'business_license') {
                    $this->deleteBusinessLicenseFiles($documentsPath);
                    $extension = strtolower($request->file($field)->getClientOriginalExtension());
                    $filename = $this->businessLicenseBase() . '.' . $extension;
                }

                $request->file($field)->move($documentsPath, $filename);
            }
        }

        return redirect()
            ->route('admin.about-documents.edit')
            ->with('success', 'Da cap nhat tai lieu gioi thieu.');
    }

    public function destroy(string $key)
    {
        $targets = $this->documentMap();
        if (!array_key_exists($key, $targets)) {
            abort(404);
        }

        $documentsPath = '/home/nhlasupi/public_html/documents';
        if ($key === 'business_license') {
            $this->deleteBusinessLicenseFiles($documentsPath);
        } else {
            $fullPath = $documentsPath . DIRECTORY_SEPARATOR . $targets[$key];
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }

        return redirect()
            ->route('admin.about-documents.edit')
            ->with('success', 'Da xoa tai lieu da chon.');
    }
}
