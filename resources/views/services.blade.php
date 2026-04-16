@extends('layouts.app')

@section('content')
@php
$title = 'Lĩnh vực hoạt động';

$detailedServices = [
'Khảo sát địa chất công trình – Địa kỹ thuật (ĐCCT - ĐKT)',
'Khảo sát địa hình và đo đạc bản đồ',
'Thăm dò địa chất và nguồn nước',
'Thí nghiệm, kiểm định chất lượng vật liệu xây dựng (VLXD)',
'Thí nghiệm cơ học đất đá và kiểm định chất lượng công trình',
'Kiểm tra và phân tích kỹ thuật',
'Tư vấn xây dựng đối với công trình dân dụng, công nghiệp, giao thông',
'Tư vấn thiết kế, thiết kế kết cấu công trình dân dụng, công nghiệp',
'Tư vấn giám sát thi công và hoàn thiện công trình dân dụng, công nghiệp',
'Thi công xây dựng các công trình dân dụng, công nghiệp, giao thông thủy lợi và hạ tầng kỹ thuật',
'Xây dựng nhà các loại, công trình đường sắt, đường bộ, và công trình công ích',
'Xử lý nền đất yếu',
'Chuẩn bị mặt bằng và phá dỡ công trình',
'Lắp đặt hệ thống điện, cấp thoát nước, lò sưởi, điều hoà không khí và hoàn thiện công trình',
'Đánh giá chất lượng mặt đường: Kiểm tra độ bằng phẳng, độ nhám mặt đường, đo mô đun đàn hồi bằng cần Benkelman'
];
@endphp
<section class="relative w-full h-[45vh] min-h-[350px] bg-[#003366] overflow-hidden">
    <img src="{{ asset('images/banner.jpg') }}" alt="Dịch vụ thí nghiệm"
        class="absolute inset-0 w-full h-full object-cover opacity-30">
    <div class="absolute inset-0 bg-gradient-to-t from-[#003366] to-transparent"></div>
    <div class="relative max-w-7xl mx-auto px-4 h-full flex flex-col justify-center items-center text-center pt-10">
        <p
            class="text-[#E27121] font-bold tracking-[0.3em] uppercase mb-4 border-b-2 border-[#E27121] inline-block pb-1">
            Lĩnh vực hoạt động</p>
        <h1 class="text-4xl md:text-6xl font-black text-white uppercase tracking-wide"
            style="line-height: 1.3 !important;">
            Dịch Vụ Thí Nghiệm <br> & Kiểm Định Xây Dựng
        </h1>
    </div>
</section>

<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-[#003366] text-3xl md:text-4xl font-black uppercase mb-4">Lĩnh Vực Hoạt Động Chiến Lược</h2>
            <p class="text-gray-600 max-w-3xl mx-auto text-lg">Trung tâm cung cấp các dịch vụ thí nghiệm, kiểm định và
                phân tích vật liệu theo tiêu chuẩn, bảo đảm số liệu chính xác và minh bạch.</p>
        </div>

        <div class="grid gap-8 md:grid-cols-2">
            @forelse ($services as $service)
            <a href="{{ route('services.show', $service->slug) }}"
                class="flex flex-col md:flex-row bg-white rounded-xl overflow-hidden shadow-lg border border-gray-100 hover:shadow-2xl hover:border-[#003366]/30 transition duration-500 group">
                <div class="w-full md:w-2/5 h-48 md:h-auto overflow-hidden relative">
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
                    <img src="{{ $service->image ? $path : asset('images/banner.jpg') }}"
                        class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    <div class="absolute inset-0 bg-[#003366]/20 group-hover:bg-transparent transition duration-500">
                    </div>
                </div>
                <div class="w-full md:w-3/5 p-6 md:p-8 flex flex-col justify-center">
                    <div
                        class="w-12 h-12 bg-[#003366]/10 text-[#003366] rounded-lg flex items-center justify-center text-2xl mb-4 group-hover:bg-[#E27121] group-hover:text-white transition-colors">
                        <i class="fa-solid fa-gears"></i>
                    </div>
                    <h3 class="text-xl font-black text-[#003366] uppercase mb-3">{{ $service->title }}</h3>
                    <p class="text-gray-600 leading-relaxed">{{ Str::limit($service->summary, 120) }}</p>
                    <div
                        class="mt-4 text-[#E27121] font-bold text-sm uppercase tracking-wider flex items-center gap-2 group-hover:translate-x-2 transition-transform">
                        Xem chi tiết <i class="fa-solid fa-arrow-right"></i>
                    </div>
                </div>
            </a>
            @empty
            <div class="col-span-full text-center text-gray-500 py-10">
                Đang cập nhật dịch vụ...
            </div>
            @endforelse
        </div>
    </div>
</section>

<section class="py-20 bg-gray-50 border-t border-gray-200">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center gap-4 mb-10">
            <div class="w-2 h-10 bg-[#E27121]"></div>
            <h2 class="text-[#003366] text-2xl md:text-3xl font-black uppercase tracking-wide">Danh Mục Dịch Vụ Chi Tiết
            </h2>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-4">
            @foreach ($detailedServices as $detail)
            <div
                class="flex items-start gap-3 bg-white p-4 rounded-lg shadow-sm border border-gray-100 hover:border-[#E27121] transition-colors">
                <div class="mt-0.5 text-[#E27121] shrink-0">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <p class="text-gray-700 font-medium">{{ $detail }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-16 bg-[#003366] text-white relative overflow-hidden">
    <div
        class="absolute left-0 bottom-0 w-[500px] h-[500px] bg-white opacity-5 rounded-full -ml-40 -mb-40 pointer-events-none">
    </div>
    <div class="max-w-4xl mx-auto px-4 text-center relative z-10">
        <h2 class="text-3xl font-black uppercase mb-4">Triển Khai Dự Án Cùng E.C.C</h2>
        <p class="text-gray-300 mb-8 text-lg">Khảo sát tận nơi - Báo giá minh bạch - Số liệu chính xác</p>
        <a href="/lien-he"
            class="inline-flex items-center gap-3 bg-[#E27121] hover:bg-orange-600 text-white font-bold uppercase py-4 px-10 rounded shadow-xl transition transform hover:-translate-y-1">
            <i class="fa-solid fa-phone-volume text-xl"></i> Yêu cầu tư vấn & báo giá
        </a>
    </div>
</section>
@endsection