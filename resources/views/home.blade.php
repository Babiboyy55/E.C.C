@extends('layouts.app')

@php

// Dữ liệu Dự án tiêu biểu
$featuredProjects = \App\Models\Project::latest()->limit(4)->get();
@endphp

@section('content')

@php
$homeSliderImages = $homeSliderImages ?? [];
@endphp

{{-- 1. HERO BANNER (Clean & Corporate) --}}
<section class="relative w-full min-h-[75vh] flex items-center bg-[#003b73] py-20 overflow-hidden">
    {{-- Background mờ nhẹ cho có chiều sâu, không làm rối chữ --}}
    <div class="absolute inset-0 z-0 bg-[url('/images/banner-bg.jpg')] opacity-10 bg-cover bg-center mix-blend-overlay">
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

            {{-- CỘT TRÁI: TEXT & BUTTONS --}}
            <div class="lg:col-span-6 text-left space-y-6">
                <h2 class="text-sm md:text-base font-bold text-gray-300 uppercase tracking-widest">
                    CÔNG TY CỔ PHẦN E.C.C
                </h2>

                {{-- Dòng kẻ ngang trang trí --}}
                <div class="w-20 h-1 bg-[#00a2e8]"></div>

                <p class="text-lg md:text-xl font-bold text-white uppercase tracking-wide leading-snug">
                    GIẢI PHÁP TƯ VẤN, KHẢO SÁT VÀ KIỂM ĐỊNH CHẤT LƯỢNG HÀNG ĐẦU
                </p>

                {{-- SLOGAN 3 DÒNG --}}
                <div class="space-y-3" role="heading" aria-level="1">

                    {{-- Dòng 1: CHÍNH XÁC --}}
                    <div class="flex items-center gap-4 pl-4 border-l-4 border-white/60">
                        <span
                            class="text-4xl md:text-5xl lg:text-[58px] font-black uppercase tracking-tight text-white drop-shadow-md leading-none">
                            CHÍNH XÁC
                        </span>
                    </div>

                    {{-- Dòng 2: MINH BẠCH --}}
                    <div class="flex items-center gap-4 pl-4 border-l-4 border-[#E27121]">
                        <span
                            class="text-4xl md:text-5xl lg:text-[58px] font-black uppercase tracking-tight text-[#E27121] drop-shadow-md leading-none"
                            style="text-shadow: 0 0 40px rgba(226,113,33,0.35);">
                            MINH BẠCH
                        </span>
                    </div>

                    {{-- Dòng 3: HIỆU QUẢ --}}
                    <div class="flex items-center gap-4 pl-4 border-l-4 border-[#00a2e8]">
                        <span
                            class="text-4xl md:text-5xl lg:text-[58px] font-black uppercase tracking-tight text-[#00a2e8] drop-shadow-md leading-none"
                            style="text-shadow: 0 0 40px rgba(0,162,232,0.35);">
                            HIỆU QUẢ
                        </span>
                    </div>

                </div>

                {{-- Accent bar 3 màu --}}
                <div class="flex items-center gap-1 pt-2">
                    <div class="h-[3px] w-10 bg-white rounded-full"></div>
                    <div class="h-[3px] w-10 bg-[#E27121] rounded-full"></div>
                    <div class="h-[3px] w-10 bg-[#00a2e8] rounded-full"></div>
                </div>

                <p class="text-base text-gray-300 max-w-md leading-relaxed">
                    Đơn vị dẫn đầu về thí nghiệm, kiểm định xây dựng và địa kỹ thuật với hơn 30 năm kinh nghiệm.
                </p>

                <div class="flex flex-wrap gap-4 pt-4">
                    <a href="/du-an"
                        class="border border-[#00a2e8] text-[#00a2e8] hover:bg-[#00a2e8] hover:text-white font-bold uppercase py-3 px-8 text-sm transition-colors duration-300">
                        KHÁM PHÁ DỰ ÁN
                    </a>
                    <a href="/lien-he"
                        class="border border-white text-white hover:bg-white hover:text-[#003b73] font-bold uppercase py-3 px-8 text-sm transition-colors duration-300">
                        LIÊN HỆ TƯ VẤN
                    </a>
                </div>
            </div>

            {{-- CỘT PHẢI: SLIDER ẢNH --}}
            <div class="lg:col-span-6 flex justify-center lg:justify-end relative">
                <div class="w-full max-w-[560px]">
                    <div class="relative bg-white p-2 shadow-2xl overflow-hidden">
                        <div data-home-slider class="relative">
                            @foreach($homeSliderImages as $index => $slide)
                            <div data-slide class="{{ $index === 0 ? '' : 'hidden' }}">
                                <img src="{{ $slide['url'] }}" alt="{{ $slide['title'] ?? 'Ảnh slider' }}"
                                    class="w-full h-auto object-contain border border-gray-100">
                            </div>
                            @endforeach
                        </div>

                        <button type="button" data-home-prev
                            class="absolute left-2 top-1/2 -translate-y-1/2 bg-white/90 hover:bg-white text-[#003b73] w-9 h-9 rounded-full shadow flex items-center justify-center">
                            <i class="fa-solid fa-angle-left"></i>
                        </button>
                        <button type="button" data-home-next
                            class="absolute right-2 top-1/2 -translate-y-1/2 bg-white/90 hover:bg-white text-[#003b73] w-9 h-9 rounded-full shadow flex items-center justify-center">
                            <i class="fa-solid fa-angle-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var slider = document.querySelector('[data-home-slider]');
        if (!slider) {
            return;
        }

        var slides = Array.prototype.slice.call(slider.querySelectorAll('[data-slide]'));
        if (slides.length <= 1) {
            return;
        }

        var index = 0;
        var intervalMs = 5000;
        var timer = null;

        function showSlide(nextIndex) {
            slides.forEach(function(slide, idx) {
                slide.classList.toggle('hidden', idx !== nextIndex);
            });
            index = nextIndex;
        }

        function nextSlide() {
            var nextIndex = (index + 1) % slides.length;
            showSlide(nextIndex);
        }

        function prevSlide() {
            var nextIndex = (index - 1 + slides.length) % slides.length;
            showSlide(nextIndex);
        }

        function startTimer() {
            timer = window.setInterval(nextSlide, intervalMs);
        }

        function resetTimer() {
            if (timer) {
                window.clearInterval(timer);
            }
            startTimer();
        }

        var prevBtn = document.querySelector('[data-home-prev]');
        var nextBtn = document.querySelector('[data-home-next]');

        if (prevBtn) {
            prevBtn.addEventListener('click', function() {
                prevSlide();
                resetTimer();
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', function() {
                nextSlide();
                resetTimer();
            });
        }

        startTimer();
    });
</script>

{{-- 2. GIỚI THIỆU TRUNG TÂM --}}
<section class="py-24 bg-white">
    <div class="mx-auto max-w-7xl px-4">
        <div class="flex flex-col lg:flex-row gap-16 items-center">
            {{-- Ảnh Giới thiệu --}}
            <div class="w-full lg:w-5/12">
                <img src="{{ asset('images/03.png') }}" class="w-full h-auto shadow-lg" alt="Văn phòng trung tâm">
            </div>

            {{-- Nội dung Giới thiệu --}}
            <div class="w-full lg:w-7/12 space-y-6">
                <h2 class="text-2xl md:text-3xl font-bold text-[#0088cc] uppercase leading-snug">
                    CÔNG TY CỔ PHẦN E.C.C
                </h2>
                <div class="text-gray-600 text-[15px] leading-relaxed space-y-4">
                    <p>Được thành lập từ năm 2009, Công ty Cổ phần E.C.C tự hào là doanh nghiệp được Bộ Xây dựng cấp chứng chỉ năng lực hạng 1 về Khảo sát và hạng 2 về Tư vấn giám sát.</p>
                    <p>Chúng tôi sở hữu phòng thí nghiệm chuyên ngành LAS-XD 730 và VALAS 196 đạt chuẩn Quốc tế (ISO/IEC 17025:2017), đáp ứng mọi yêu cầu khắt khe nhất về địa kỹ thuật và vật liệu xây dựng.</p>
                </div>
                <div class="pt-4">
                    <a href="/gioi-thieu"
                        class="inline-block px-8 py-2.5 border border-[#0088cc] text-[#0088cc] font-semibold text-sm hover:bg-[#0088cc] hover:text-white transition-colors duration-300 rounded-sm">
                        Xem Thêm <i class="fa-solid fa-angle-right ml-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 3. DỊCH VỤ (Layout Equal Height Cards) --}}
<section class="py-24 bg-[#f8fafc]">
    <div class="mx-auto max-w-7xl px-4">
        {{-- Tiêu đề Section --}}
        <div class="text-center mb-16">
            <h2 class="text-3xl font-black text-[#0088cc] uppercase tracking-wide">DỊCH VỤ</h2>
            <div class="w-16 h-1 bg-[#0088cc] mx-auto mt-4"></div>
        </div>

        {{-- Grid Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @forelse($servicesHome as $service)
            <div
                class="bg-white border border-gray-100 flex flex-col h-full shadow-sm hover:shadow-xl transition-all duration-300 group">
                {{-- Ảnh dịch vụ --}}
                <div class="h-48 w-full overflow-hidden">
                    @php
                    $img = $service->image;
                    $path = null;

                    if ($img) {
                    if (str_starts_with($img, 'http') || str_starts_with($img, 'storage/') || str_starts_with($img, 'images/')) {
                    $path = asset($img);
                    } elseif (\Illuminate\Support\Facades\File::exists(public_path('images/' . $img))) {
                    $path = asset('images/' . $img);
                    } else {
                    $path = \Illuminate\Support\Facades\Storage::url('services/' . $img);
                    }
                    }
                    @endphp
                    <img src="{{ $service->image ? $path : asset('images/banner.jpg') }}" alt="{{ $service->title }}"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                </div>
                {{-- Nội dung dịch vụ --}}
                <div class="p-8 flex flex-col flex-grow items-center text-center">
                    <h3 class="text-[17px] font-bold text-[#003b73] mb-3 uppercase">{{ $service->title }}</h3>
                    <p class="text-[13px] text-gray-500 line-clamp-3 mb-6 leading-relaxed">
                        {{ Str::limit($service->summary, 80) }}
                    </p>

                    {{-- Nút Xem chi tiết (luôn ép xuống đáy nhờ flex-grow của thẻ cha) --}}
                    <div class="mt-auto">
                        <a href="{{ route('services.show', $service->slug) }}"
                            class="inline-block px-6 py-2 border border-[#00a2e8] text-[#00a2e8] text-[13px] font-semibold hover:bg-[#00a2e8] hover:text-white transition-colors duration-300">
                            Xem Chi Tiết
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center text-gray-500 italic py-8">Đang cập nhật dịch vụ...</div>
            @endforelse
        </div>

        <div class="text-center mt-12">
            <a href="/dich-vu"
                class="inline-block px-10 py-3 border border-[#0088cc] text-[#0088cc] font-bold text-sm hover:bg-[#0088cc] hover:text-white transition-colors duration-300">
                Xem Tất Cả Dịch Vụ
            </a>
        </div>
    </div>
</section>

{{-- 4. VĂN PHÒNG HÀ NỘI --}}
<section class="py-24 bg-white">
    <div class="mx-auto max-w-7xl px-4">
        <div class="flex flex-col md:flex-row gap-16 items-center">
            <div class="w-full md:w-5/12 space-y-8 pl-0 md:pl-8">
                <div>
                    <h3 class="text-2xl font-black text-[#0088cc] uppercase tracking-wide">VĂN PHÒNG TẠI THÀNH
                        PHỐ HẢI PHÒNG</h3>
                    <div class="w-16 h-1 bg-[#0088cc] mt-4"></div>
                </div>

                <div class="space-y-6 text-[15px] text-gray-700">
                    <div class="flex items-start gap-4">
                        <i class="fa-solid fa-map-location-dot text-2xl text-[#00a2e8] mt-1"></i>
                        <div>
                            <p class="font-bold text-[#003b73]">Địa chỉ</p>
                            <p class="text-gray-600 mt-1">Số 566 lô 22 đường Lê Hồng Phong, Thành phố Hải Phòng, Việt Nam</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <i class="fa-solid fa-phone-volume text-2xl text-[#00a2e8] mt-1"></i>
                        <div>
                            <p class="font-bold text-[#003b73]">Số điện thoại</p>
                            <p class="text-gray-600 mt-1">0948.886.565</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="w-full md:w-7/12">
                <img src="{{ asset('images/Group-635707.png') }}" alt="Bản đồ Việt Nam"
                    class="w-full max-w-lg mx-auto object-contain">
            </div>
        </div>
    </div>
</section>

{{-- 5. DỰ ÁN --}}
<section class="py-24 bg-[#f8fafc] border-t border-gray-100">
    <div class="mx-auto max-w-7xl px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-black text-[#0088cc] uppercase tracking-wide">DỰ ÁN</h2>
            <div class="w-16 h-1 bg-[#0088cc] mx-auto mt-4"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @forelse($featuredProjects as $project)
            <div
                class="bg-white border border-gray-100 flex flex-col h-full shadow-sm hover:shadow-xl transition-all duration-300 group">
                <div class="h-48 w-full overflow-hidden border-b border-gray-100">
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
                    <img src="{{ $path ?? asset('images/Picture5.png') }}" alt="{{ $project->title }}"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                </div>
                <div class="p-8 flex flex-col flex-grow items-center text-center">
                    <h3 class="text-[15px] font-bold text-[#003b73] mb-2 uppercase leading-snug line-clamp-2">
                        {{ $project->title }}
                    </h3>
                    <p class="text-[12px] text-gray-400 mb-6 tracking-widest">
                        {{ $project->created_at->format('d/m/Y') }}
                    </p>

                    <div class="mt-auto">
                        <a href="{{ route('projects.show', $project->slug) }}"
                            class="inline-block px-6 py-2 border border-[#00a2e8] text-[#00a2e8] text-[13px] font-semibold hover:bg-[#00a2e8] hover:text-white transition-colors duration-300">
                            Xem Chi Tiết
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center text-gray-500 italic py-8">Đang cập nhật dự án...</div>
            @endforelse
        </div>

        <div class="text-center mt-12">
            <a href="/du-an"
                class="inline-block px-10 py-3 border border-[#0088cc] text-[#0088cc] font-bold text-sm hover:bg-[#0088cc] hover:text-white transition-colors duration-300">
                Xem Tất Cả Dự Án
            </a>
        </div>
    </div>
</section>
@endsection