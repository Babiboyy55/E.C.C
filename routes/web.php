<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ServiceController;
use App\Models\HomeStat;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\HomeImage;
use App\Models\AboutImage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\Admin\HomeStatController;
use App\Http\Controllers\Admin\AboutDocumentController;
use App\Http\Controllers\Admin\HomeImageController;
use App\Http\Controllers\Admin\AboutImageController;

Route::get('/linkstorage', function () {
    Artisan::call('storage:link');
    return "The [public/storage] directory has been linked.";
});

Route::get('/clear-all', function () {
    Artisan::call('config:cache');
    Artisan::call('view:cache');
    Artisan::call('route:cache');
    Artisan::call('cache:clear');
    return "All caches have been cleared and optimized.";
});

Route::get('/migrate', function () {
    Artisan::call('migrate', ['--force' => true]);
    return "Database has been migrated.";
});

Route::get('/', function () {
    $homeStats = HomeStat::query()->first();
    $latestPosts = Post::query()
        ->orderByDesc('created_at')
        ->limit(3)
        ->get();

    $servicesHome = Service::query()
        ->where('status', 'published')
        ->orderBy('sort_order')
        ->limit(4)
        ->get();

    $projectsHome = Project::query()
        ->where('status', 'published')
        ->orderByDesc('year')
        ->orderByDesc('created_at')
        ->limit(10)
        ->get();

    $homeSliderImages = HomeImage::query()
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get()
        ->map(function (HomeImage $image) {
            return [
                'url' => Storage::url($image->image_path),
                'title' => $image->title,
            ];
        })
        ->values()
        ->all();

    if (empty($homeSliderImages)) {
        $fallbacks = [
            ['base' => 'hero-1', 'default' => asset('images/0.png')],
            ['base' => 'hero-2', 'default' => asset('images/01.png')],
        ];

        foreach ($fallbacks as $fallback) {
            $resolved = null;
            foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
                $candidate = 'home/' . $fallback['base'] . '.' . $ext;
                if (Storage::disk('public')->exists($candidate)) {
                    $resolved = Storage::url($candidate);
                    break;
                }
            }

            $homeSliderImages[] = [
                'url' => $resolved ?? $fallback['default'],
                'title' => null,
            ];
        }
    }

    return view('home', [
        'latestPosts' => $latestPosts,
        'servicesHome' => $servicesHome,
        'projectsHome' => $projectsHome,
        'homeStats' => $homeStats,
        'homeSliderImages' => $homeSliderImages,
    ]);
})->name('home');

Route::get('/gioi-thieu', function () {
    $aboutImages = AboutImage::query()
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get()
        ->map(function (AboutImage $image) {
            return [
                'url' => Storage::url($image->image_path),
                'title' => $image->title,
            ];
        })
        ->values()
        ->all();

    if (empty($aboutImages)) {
        $fallbacks = [
            asset('images/001.png'),
            asset('images/002.png'),
            asset('images/003.png'),
            asset('images/004.png'),
        ];

        foreach ($fallbacks as $fallback) {
            $aboutImages[] = [
                'url' => $fallback,
                'title' => null,
            ];
        }
    }

    return view('about', [
        'aboutImages' => $aboutImages,
    ]);
})->name('about');

Route::get('/ve-chung-toi', function () {
    return redirect()->route('about');
});
Route::get('/dich-vu', [ServiceController::class, 'index'])->name('services');
Route::get('/dich-vu/{slug}', [ServiceController::class, 'show'])->name('services.show');
Route::get('/du-an', [ProjectController::class, 'index'])->name('projects');
Route::get('/du-an/{slug}', [ProjectController::class, 'show'])->name('projects.show');
Route::view('/doi-tac-khach-hang', 'partners')->name('partners');
Route::view('/chung-chi', 'certificates')->name('certificates');
Route::get('/tin-tuc', [PostController::class, 'index'])->name('news');
Route::get('/tin-tuc/{slug}', [PostController::class, 'show'])->name('posts.show');
Route::get('/lien-he', function () {
    return view('contact');
})->name('contact');
Route::post('/lien-he', [\App\Http\Controllers\Admin\ContactController::class, 'store'])->name('contact.store');
Route::view('/chinh-sach-bao-mat', 'privacy')->name('privacy');

Route::get('/giam-sat-va-tu-van-xay-dung', function () {
    return app(ServiceController::class)->showLegacy('giam-sat-va-tu-van-xay-dung');
});
Route::get('/thi-nghiem-kiem-dinh-vat-lieu-xay-dung', function () {
    return app(ServiceController::class)->showLegacy('thi-nghiem-va-kiem-dinh-vat-lieu-xay-dung');
});
Route::get('/khao-sat-dia-chat-dia-hinh', function () {
    return app(ServiceController::class)->showLegacy('khao-sat-dia-chat-dia-hinh');
});

Route::get('/danh-muc-thiet-bi', function () {
    return view('news-category', [
        'title' => 'Danh muc thiet bi',
    ]);
});

Route::get('/danh-muc-phep-thu', function () {
    return view('news-category', [
        'title' => 'Danh muc phep thu',
    ]);
});

Route::get('/documents/giay-dang-ky-kinh-doanh', function () {
    $base = 'giay-dang-ky-kinh-doanh';
    $extensions = ['jpg', 'jpeg', 'png', 'pdf'];

    foreach ($extensions as $ext) {
        $relative = 'documents/' . $base . '.' . $ext;
        if (File::exists(public_path($relative))) {
            return redirect()->to(asset($relative));
        }
    }

    abort(404);
});

Route::middleware(['auth', 'role:admin|editor'])->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/dashboard');

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::resource('posts', \App\Http\Controllers\Admin\PostController::class);
    Route::resource('services', \App\Http\Controllers\Admin\ServiceController::class);
    Route::resource('projects', \App\Http\Controllers\Admin\ProjectController::class);

    Route::get('home-stats', [HomeStatController::class, 'edit'])->name('home-stats.edit');
    Route::put('home-stats', [HomeStatController::class, 'update'])->name('home-stats.update');

    Route::resource('home-images', HomeImageController::class)->except(['show']);
    Route::resource('about-images', AboutImageController::class)->except(['show']);

    Route::get('about-documents', [AboutDocumentController::class, 'edit'])->name('about-documents.edit');
    Route::post('about-documents', [AboutDocumentController::class, 'update'])->name('about-documents.update');
    Route::delete('about-documents/{key}', [AboutDocumentController::class, 'destroy'])->name('about-documents.destroy');

    // Bọc route users lại để chỉ ADMIN mới có quyền thêm/sửa/xóa user
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
    });

    Route::resource('contacts', \App\Http\Controllers\Admin\ContactController::class)->only(['index', 'destroy']);

    Route::post('/contacts/{id}/status', [\App\Http\Controllers\Admin\ContactController::class, 'updateStatus'])->name('contacts.updateStatus');

    // Danh sách tài liệu
    Route::get('thu-vien', [DocumentController::class, 'adminIndex'])->name('documents.index');

    // Trang hiển thị Form Upload
    Route::get('thu-vien/them-moi', [DocumentController::class, 'create'])->name('documents.create');

    // Xử lý dữ liệu khi bấm nút "Tải lên"
    Route::post('thu-vien/luu', [DocumentController::class, 'store'])->name('documents.store');

    // Trang sửa tài liệu
    Route::get('thu-vien/{document}/sua', [DocumentController::class, 'edit'])->name('documents.edit');

    // Cập nhật tài liệu
    Route::put('thu-vien/{document}', [DocumentController::class, 'update'])->name('documents.update');

    // Xóa tài liệu
    Route::delete('thu-vien/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');
});
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Hiển thị danh sách tài liệu theo danh mục
Route::get('/thu-vien/{category}', [DocumentController::class, 'index']);

// Xử lý nút Tải về
Route::get('/thu-vien/download/{id}', [DocumentController::class, 'download'])->name('document.download');
require __DIR__ . '/auth.php';
