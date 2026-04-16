<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Công ty Cổ phần E.C.C' }}</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('images/logo.png') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link
        href="https://fonts.bunny.net/css?family=be-vietnam-pro:300,400,500,600,700,800&family=fraunces:400,500,600,700"
        rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-800 font-sans">
    @php
    $businessLicenseDoc = null;
    $businessLicenseBase = 'giay-dang-ky-kinh-doanh';
    foreach (['jpg', 'jpeg', 'png', 'pdf'] as $ext) {
    $candidate = 'documents/' . $businessLicenseBase . '.' . $ext;
    if (\Illuminate\Support\Facades\File::exists(public_path($candidate))) {
    $businessLicenseDoc = $candidate;
    break;
    }
    }
    $businessLicenseDoc = $businessLicenseDoc ?? 'documents/' . $businessLicenseBase . '.jpg';
    @endphp
    <a href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:bg-white focus:px-4 focus:py-2 focus:rounded-full">
        Bỏ qua nội dung điều hướng
    </a>

    <div class="min-h-screen flex flex-col">
        <header class="sticky top-0 z-40 bg-white shadow-md border-b border-gray-100">
            <div class="mx-auto w-full max-w-7xl px-4 flex items-center justify-between py-2">

                <a href="/" class="flex items-center gap-3 md:gap-4 group">
                    <div class="relative">
                        <img src="{{ asset('images/logo.png') }}" alt=""
                            class="h-14 md:h-[72px] w-auto object-contain drop-shadow-sm transition-transform duration-300 group-hover:scale-105">
                    </div>

                    {{-- Divider dọc --}}
                    <div
                        class="hidden sm:block w-px h-14 bg-gradient-to-b from-transparent via-[#E27121]/40 to-transparent self-center mx-1">
                    </div>

                    <div class="flex flex-col items-start justify-center gap-1">
                        {{-- Dòng tên công ty --}}
                        <div class="flex items-center gap-2">
                            <span
                                class="text-[10.5px] md:text-[12px] font-bold uppercase text-[#E27121] tracking-widest leading-none">
                                Công ty Cổ phần E.C.C
                            </span>
                        </div>

                        {{-- Tên trung tâm nổi bật --}}
                        <div class="relative flex items-center">
                            <div class="bg-[#003366] text-white pl-3 md:pl-4 pr-5 md:pr-7 py-[7px] text-[12px] md:text-[16px] font-black uppercase tracking-[0.05em] leading-none shadow-md"
                                style="clip-path: polygon(8px 0, 100% 0, calc(100% - 8px) 100%, 0 100%);">
                                <span class="text-white/90">LAS-XD 730 & VALAS 196</span>
                            </div>
                        </div>
                    </div>
                </a>

                <button type="button"
                    class="lg:hidden inline-flex items-center justify-center h-10 w-10 rounded-full border border-gray-200 text-[#1f2a44] bg-white shadow-sm"
                    data-menu-toggle aria-controls="mobile-nav" aria-expanded="false">
                    <span class="sr-only">Mo menu</span>
                    <svg class="w-5 h-5" data-menu-open-icon viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="4" y1="7" x2="20" y2="7" />
                        <line x1="4" y1="12" x2="20" y2="12" />
                        <line x1="4" y1="17" x2="20" y2="17" />
                    </svg>
                    <svg class="w-5 h-5 hidden" data-menu-close-icon viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="6" y1="6" x2="18" y2="18" />
                        <line x1="6" y1="18" x2="18" y2="6" />
                    </svg>
                </button>

                <div class="hidden lg:flex flex-col items-end gap-2">
                    <div class="flex items-center gap-2 text-[#003366] font-bold text-sm pr-1">
                        <svg class="w-4 h-4 text-[#E27121]" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z" />
                        </svg>
                        094 8886565
                    </div>

                    <nav class="flex items-center gap-6 text-[13px] font-bold uppercase tracking-wider text-[#003366]">
                        <a href="/" class="hover:text-[#E27121] transition-colors duration-200">Trang chủ</a>
                        <div class="relative group py-4">
                            <button
                                class="flex items-center gap-1 hover:text-[#E27121] transition-colors duration-200 uppercase outline-none">
                                Giới thiệu
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <div
                                class="absolute top-full left-1/2 -translate-x-1/2 mt-0 invisible opacity-0 group-hover:visible group-hover:opacity-100 bg-white shadow-2xl border-t-2 border-[#E27121] rounded-b-lg p-3 w-[320px] z-50 transition-all duration-300 normal-case tracking-normal">
                                <a href="/gioi-thieu"
                                    class="block px-3 py-2 text-[13px] font-bold text-[#003366] hover:text-[#E27121] hover:bg-gray-50 rounded transition-colors">Về
                                    chúng tôi</a>
                                <div class="relative group/sub mt-1">
                                    <button
                                        class="w-full flex items-center justify-between px-3 py-2 text-[13px] font-bold text-[#003366] hover:text-[#E27121] hover:bg-gray-50 rounded transition-colors outline-none cursor-pointer">
                                        Công bố thông tin năng lực
                                        <svg class="w-3 h-3 transform -rotate-90 ml-2" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                                d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </button>

                                    <div
                                        class="absolute top-0 left-full ml-1 invisible opacity-0 group-hover/sub:visible group-hover/sub:opacity-100 bg-white shadow-xl border-l-[3px] border-[#E27121] rounded-r-lg rounded-bl-lg p-3 w-[340px] z-50 transition-all duration-300">
                                        <div class="flex flex-col gap-1">
                                            <a href="{{ asset($businessLicenseDoc) }}"
                                                target="_blank"
                                                class="block px-3 py-2.5 text-[12.5px] font-semibold text-[#003366] border-b border-gray-50 hover:text-[#E27121] hover:bg-gray-50 rounded transition-colors">Giấy
                                                đăng ký kinh doanh</a>
                                            <a href="{{ asset('documents/cong-bo-nang-luc-thi-nghiem.pdf') }}"
                                                target="_blank"
                                                class="block px-3 py-2.5 text-[12.5px] font-semibold text-[#003366] border-b border-gray-50 hover:text-[#E27121] hover:bg-gray-50 rounded transition-colors">Bản
                                                công bố thông tin năng lực hoạt động thí nghiệm</a>
                                            <a href="{{ asset('documents/giay-chung-nhan-du-dieu-kien.pdf') }}"
                                                target="_blank"
                                                class="block px-3 py-2.5 text-[12.5px] font-semibold text-[#003366] border-b border-gray-50 hover:text-[#E27121] hover:bg-gray-50 rounded transition-colors">Giấy
                                                chứng nhận đủ điều kiện hoạt động thí nghiệm</a>
                                            <a href="{{ asset('documents/giay-chung-nhan-hieu-chuan.pdf') }}"
                                                target="_blank"
                                                class="block px-3 py-2.5 text-[12.5px] font-semibold text-[#003366] border-b border-gray-50 hover:text-[#E27121] hover:bg-gray-50 rounded transition-colors">Giấy
                                                chứng nhận hiệu chuẩn thiết bị</a>
                                            <a href="{{ asset('documents/danh-muc-may-moc-thiet-bi.pdf') }}"
                                                target="_blank"
                                                class="block px-3 py-2.5 text-[12.5px] font-semibold text-[#003366] border-b border-gray-50 hover:text-[#E27121] hover:bg-gray-50 rounded transition-colors">Danh
                                                mục máy móc, thiết bị phòng thí nghiệm</a>
                                            <a href="{{ asset('documents/danh-sach-can-bo-phong-thi-nghiem.pdf') }}"
                                                target="_blank"
                                                class="block px-3 py-2.5 text-[12.5px] font-semibold text-[#003366] hover:text-[#E27121] hover:bg-gray-50 rounded transition-colors">Danh
                                                sách cán bộ phòng thí nghiệm</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <a href="/dich-vu" class="hover:text-[#E27121] transition-colors duration-200">Dịch vụ</a>
                        <a href="/du-an" class="hover:text-[#E27121] transition-colors duration-200">Dự án</a>
                        <a href="/tin-tuc" class="hover:text-[#E27121] transition-colors duration-200">Tin tức</a>

                        <a href="/lien-he" class="hover:text-[#E27121] transition-colors duration-200">Liên hệ</a>
                    </nav>
                </div>

                <div class="lg:hidden">
                    <div class="fixed inset-0 bg-black/35 opacity-0 pointer-events-none transition-opacity duration-300"
                        data-menu-overlay></div>

                    <div id="mobile-nav"
                        class="fixed top-0 right-0 h-full w-[78%] max-w-[320px] bg-white shadow-2xl translate-x-full transition-transform duration-300"
                        data-menu-target>
                        <div class="px-5 py-5 border-b border-gray-100 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <img src="{{ asset('images/logo.png') }}" alt="E.C.C"
                                    class="h-8 w-8 rounded-full object-contain border border-gray-200 bg-white">
                                <div class="text-sm font-bold text-[#1f2a44] leading-tight"></div>
                            </div>
                            <button type="button" class="h-9 w-9 rounded-full border border-gray-200 text-[#1f2a44]"
                                data-menu-close>
                                <span class="sr-only">Dong menu</span>
                                <svg class="w-4 h-4 mx-auto" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="6" y1="6" x2="18" y2="18" />
                                    <line x1="6" y1="18" x2="18" y2="6" />
                                </svg>
                            </button>
                        </div>

                        <nav class="px-5 py-4 flex flex-col text-[15px] font-semibold text-[#1f2a44]" data-menu-links>
                            <a href="/" class="py-3 border-b border-gray-100">Trang chủ</a>
                            <div class="py-3 border-b border-gray-100">
                                <div class="text-[13px] font-semibold text-[#7a8797]">Giới thiệu</div>
                                <div class="mt-3 flex flex-col gap-2 pl-3 text-[14px] font-semibold text-[#1f2a44]">
                                    <a href="/gioi-thieu" class="hover:text-[#E27121]">Về chúng tôi</a>
                                    <div class="text-[13px] font-semibold text-[#7a8797] mt-2">Công bố thông tin năng
                                        lực</div>
                                    <a href="{{ asset($businessLicenseDoc) }}" target="_blank"
                                        class="hover:text-[#E27121]">Giấy đăng ký kinh doanh</a>
                                    <a href="{{ asset('documents/cong-bo-nang-luc-thi-nghiem.pdf') }}" target="_blank"
                                        class="hover:text-[#E27121]">Bản công bố thông tin năng lực hoạt động thí
                                        nghiệm</a>
                                    <a href="{{ asset('documents/giay-chung-nhan-du-dieu-kien.pdf') }}" target="_blank"
                                        class="hover:text-[#E27121]">Giấy chứng nhận đủ điều kiện hoạt động thí
                                        nghiệm</a>
                                    <a href="{{ asset('documents/giay-chung-nhan-hieu-chuan.pdf') }}" target="_blank"
                                        class="hover:text-[#E27121]">Giấy chứng nhận hiệu chuẩn thiết bị</a>
                                    <a href="{{ asset('documents/danh-muc-may-moc-thiet-bi.pdf') }}" target="_blank"
                                        class="hover:text-[#E27121]">Danh mục máy móc, thiết bị phòng thí nghiệm</a>
                                    <a href="{{ asset('documents/danh-sach-can-bo-phong-thi-nghiem.pdf') }}"
                                        target="_blank" class="hover:text-[#E27121]">Danh sách cán bộ phòng thí
                                        nghiệm</a>
                                </div>
                            </div>
                            <a href="/dich-vu" class="py-3 border-b border-gray-100">Dịch vụ</a>
                            <a href="/du-an" class="py-3 border-b border-gray-100">Dự án</a>
                            <a href="/tin-tuc" class="py-3 border-b border-gray-100">Tin tức</a>

                            <a href="/lien-he" class="py-3">Liên hệ</a>
                        </nav>
                    </div>
                </div>
            </div>
        </header>

        <main id="main-content" class="flex-1">
            @yield('content')
        </main>

        <footer class="relative bg-[#003366] overflow-hidden text-white mt-12 font-sans">
            <div class="absolute inset-0 z-0 pointer-events-none opacity-40">
                <div class="absolute right-0 bottom-0 w-[60%] h-full bg-[#004a99]"
                    style="clip-path: polygon(15% 0, 100% 0, 100% 100%, 0 100%);"></div>
                <div class="absolute right-0 bottom-0 w-[55%] h-full bg-[#005bb5] opacity-50"
                    style="clip-path: polygon(20% 0, 100% 0, 100% 100%, 0 100%);"></div>
            </div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 py-10 md:py-16 grid grid-cols-1 md:grid-cols-3 gap-12">
                <div class="flex flex-col items-start gap-6">
                    <img src="{{ asset('images/logo.png') }}" alt="E.C.C"
                        class="h-24 w-auto object-contain bg-white rounded-xl p-2 shadow-lg">
                    <div class="space-y-3">
                        <h3 class="font-bold uppercase tracking-wider text-[16px]">
                            CÔNG TY CỔ PHẦN E.C.C
                        </h3>
                        <p class="text-sm text-white/80 leading-relaxed">
                            Tiêu chí hoạt động: “Chính xác, minh bạch, hiệu quả”
                        </p>
                    </div>
                </div>

                <div class="flex flex-col space-y-5">
                    <h3 class="font-bold uppercase tracking-wider text-[16px]">Liên hệ</h3>
                    <div class="flex items-start gap-4">
                        <div class="w-9 h-9 shrink-0 rounded-full bg-[#E27121] flex items-center justify-center shadow">
                            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" />
                            </svg>
                        </div>
                        <div class="text-sm leading-relaxed">Số 566 lô 22 đường Lê Hồng Phong, Thành phố Hải Phòng, Việt Nam</div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-9 h-9 shrink-0 rounded-full bg-[#E27121] flex items-center justify-center shadow">
                            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z" />
                            </svg>
                        </div>
                        <div class="text-sm">0225 3722 136 / 094 8886565 / 094 5503355</div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-9 h-9 shrink-0 rounded-full bg-[#E27121] flex items-center justify-center shadow">
                            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z" />
                            </svg>
                        </div>
                        <div class="text-sm">Vuvanloi36@gmail.com</div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div
                            class="w-9 h-9 shrink-0 rounded-full bg-[#E27121] flex items-center justify-center shadow text-white">
                            <i class="fa-solid fa-building-columns text-sm"></i>
                        </div>
                        <div class="text-sm">230 120 100 2684 - Agribank CN thành phố Hải Dương</div>
                    </div>
                </div>

                <div class="flex flex-col">
                    <h3 class="font-bold uppercase tracking-wider text-[16px] mb-4">Bản đồ</h3>
                    <div class="overflow-hidden rounded-xl border border-white/10 bg-white/5">
                        <iframe title="Bản đồ E.C.C" class="h-[220px] w-full"
                            src="https://www.google.com/maps?q=Số 566 lô 22 đường Lê Hồng Phong, Thành phố Hải Phòng, Việt Nam&output=embed"
                            style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
            </div>

            <div class="relative z-10 bg-[#001f4d] py-3 text-center">
                <p class="text-white/60 text-[12px] tracking-wide">
                    &copy; 2024. All rights reserved.
                </p>
            </div>
        </footer>
    </div>
</body>

</html>