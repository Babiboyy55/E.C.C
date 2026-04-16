@extends('layouts.app')

@section('content')
@php
$title = 'Về chúng tôi - ';
@endphp

<section class="relative w-full h-[40vh] min-h-[300px] bg-[#003366] overflow-hidden">
    <img src="{{ asset('images/banner.jpg') }}" alt="Về trung tâm" class="absolute inset-0 w-full h-full object-cover opacity-40">
    <div class="absolute inset-0 bg-gradient-to-t from-[#003366] to-transparent"></div>
    <div class="relative max-w-7xl mx-auto px-4 h-full flex flex-col justify-end pb-12">
        <p class="text-[#E27121] font-bold tracking-[0.3em] uppercase mb-2">Hồ Sơ Năng Lực</p>
        <h1 class="text-4xl md:text-5xl font-black text-white uppercase tracking-wide">Về Chúng Tôi</h1>
    </div>
</section>

<section class="py-16 md:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 grid gap-12 lg:grid-cols-2 items-center">
        <div class="space-y-6">
            <h4 class="text-[#E27121] font-bold uppercase tracking-widest text-sm">Câu chuyện phát triển</h4>
            <h2 class="text-[#003366] text-3xl md:text-4xl font-black uppercase leading-snug">
                Công ty Cổ phần <br> <span class="text-[#E27121]">E.C.C</span>
            </h2>
            <div class="w-20 h-1 bg-[#E27121]"></div>

            <p class="text-gray-600 leading-relaxed text-justify">
                Công ty Cổ phần E.C.C được thành lập ngày 09/10/2009, là doanh nghiệp chuyên môn trong lĩnh vực khảo sát địa chất công trình, địa hình, thí nghiệm vật liệu xây dựng, tư vấn thiết kế và giám sát.
            </p>
            <ul class="text-gray-600 leading-relaxed text-[15px] space-y-2 mt-4 marker:text-[#E27121] list-disc pl-5">
                <li><strong>Tên tiếng Việt:</strong> Công ty Cổ phần E.C.C.</li>
                <li><strong>Tên tiếng Anh:</strong> E.C.C Joint Stock Company.</li>
                <li><strong>Mã số thuế:</strong> 0200994888.</li>
                <li><strong>Vốn điều lệ:</strong> 11.000.000.000 đồng (Mười một tỷ đồng).</li>
                <li><strong>HT quản lý chất lượng:</strong> Đạt tiêu chuẩn ISO 9001:2015.</li>
            </ul>

            <div class="flex items-center gap-4 pt-4">
                <div class="w-12 h-12 bg-[#003366] text-white rounded-full flex items-center justify-center text-xl shadow-lg">
                    <i class="fa-solid fa-phone"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500 font-bold uppercase">Hotline</p>
                    <p class="text-[#E27121] font-black text-xl">0948.886.565</p>
                    <p class="text-xs text-gray-500 font-bold mt-1">(Giám đốc: TS. Vũ Văn Lợi)</p>
                </div>
            </div>
        </div>

        <figure class="relative rounded-lg overflow-hidden shadow-2xl group">
            <img src="{{ asset('images/03.png') }}" onerror="this.src='{{ asset('images/03.png') }}'" alt="Trung tâm thí nghiệm" class="w-full h-[450px] object-cover group-hover:scale-105 transition duration-700">
            <div class="absolute inset-0 bg-[#003366]/20 group-hover:bg-transparent transition duration-500"></div>
            <figcaption class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-[#003366] to-transparent p-6 pt-12 text-white">
                <p class="font-bold text-lg">Công ty Cổ phần E.C.C</p>
                <p class="text-sm opacity-80">LAS-XD 730 & VALAS 196</p>
            </figcaption>
        </figure>
    </div>
</section>

<section class="py-16 md:py-20 bg-gray-50 border-t border-gray-200">
    <div class="max-w-7xl mx-auto px-4 grid gap-8 md:grid-cols-3">
        <div class="bg-white p-10 border-b-4 border-[#003366] shadow-sm hover:shadow-xl transition-shadow">
            <div class="w-16 h-16 bg-[#003366]/10 text-[#003366] rounded-full flex items-center justify-center text-2xl mb-6">
                <i class="fa-solid fa-eye"></i>
            </div>
            <h3 class="text-xl font-black text-[#003366] uppercase mb-4">Tầm Nhìn</h3>
            <p class="text-gray-600 leading-relaxed">
                Trở thành đơn vị thí nghiệm, kiểm định uy tín hàng đầu, cung cấp số liệu chính xác và minh bạch cho các công trình xây dựng và môi trường.
            </p>
        </div>

        <div class="bg-white p-10 border-b-4 border-[#E27121] shadow-sm hover:shadow-xl transition-shadow transform md:-translate-y-4">
            <div class="w-16 h-16 bg-[#E27121]/10 text-[#E27121] rounded-full flex items-center justify-center text-2xl mb-6">
                <i class="fa-solid fa-bullseye"></i>
            </div>
            <h3 class="text-xl font-black text-[#E27121] uppercase mb-4">Sứ Mệnh</h3>
            <p class="text-gray-600 leading-relaxed">
                Bảo đảm chất lượng công trình thông qua hoạt động thí nghiệm, kiểm định và phân tích khoa học, phục vụ hiệu quả cho Chủ đầu tư và cộng đồng.
            </p>
        </div>

        <div class="bg-white p-10 border-b-4 border-[#003366] shadow-sm hover:shadow-xl transition-shadow">
            <div class="w-16 h-16 bg-[#003366]/10 text-[#003366] rounded-full flex items-center justify-center text-2xl mb-6">
                <i class="fa-solid fa-gem"></i>
            </div>
            <h3 class="text-xl font-black text-[#003366] uppercase mb-4">Giá Trị Cốt Lõi</h3>
            <ul class="space-y-3 text-gray-600">
                <li class="flex items-center gap-2"><i class="fa-solid fa-chevron-right text-[#E27121] text-xs"></i> <strong>Chính xác:</strong> Số liệu tin cậy, nhất quán.</li>
                <li class="flex items-center gap-2"><i class="fa-solid fa-chevron-right text-[#E27121] text-xs"></i> <strong>Minh bạch:</strong> Quy trình rõ ràng, khách quan.</li>
                <li class="flex items-center gap-2"><i class="fa-solid fa-chevron-right text-[#E27121] text-xs"></i> <strong>Hiệu quả:</strong> Đáp ứng tiến độ khắt khe.</li>
            </ul>
        </div>
    </div>
</section>

<section class="py-16 md:py-24 bg-[#003366] text-white overflow-hidden relative">
    <div class="absolute right-0 top-0 w-1/2 h-full bg-[#004080] opacity-50" style="clip-path: polygon(20% 0, 100% 0, 100% 100%, 0% 100%);"></div>

    @php
    $aboutImages = $aboutImages ?? [];
    @endphp

    <div class="max-w-7xl mx-auto px-4 relative z-10 grid md:grid-cols-2 gap-12 items-center">
        <div>
            <h4 class="text-[#E27121] font-bold uppercase tracking-widest text-sm mb-2">Đội Ngũ & Thiết Bị</h4>
            <h2 class="text-3xl md:text-4xl font-black uppercase mb-8 leading-snug">
                Đội ngũ chuyên gia <br> & Trang thiết bị hiện đại
            </h2>
            <div class="space-y-8">
                <div class="flex gap-5 items-start">
                    <div class="w-12 h-12 bg-[#E27121] shrink-0 flex items-center justify-center rounded-lg text-xl font-black shadow-lg">1</div>
                    <div>
                        <h3 class="text-xl font-bold mb-4">Năng lực nhân sự</h3>
                        <ul class="text-gray-300 leading-relaxed text-sm space-y-2">
                            <li><strong class="text-white">TS. Vũ Văn Lợi:</strong> Giám đốc - Chủ tịch HĐQT. Chuyên gia với học vị Tiến sĩ Địa chất.</li>
                            <li><strong class="text-white">ThS. Vũ Thị Thanh Thủy:</strong> Phó giám đốc, Phó chủ tịch HĐQT. Phụ trách chuyên môn cơ học đất, nền móng và VLXD.</li>
                            <li><strong class="text-white">TS. Nguyễn Đình Nguyên:</strong> Phó giám đốc. Phụ trách chuyên môn và chuyển giao công nghệ.</li>
                            <li class="pt-2 italic">Cùng đội ngũ chuyên gia, kỹ sư và kỹ thuật viên biên chế chính thức, dày dạn kinh nghiệm thực địa và phòng thí nghiệm.</li>
                        </ul>
                    </div>
                </div>
                <div class="flex gap-5 items-start">
                    <div class="w-12 h-12 bg-[#E27121] shrink-0 flex items-center justify-center rounded-lg text-xl font-black shadow-lg">2</div>
                    <div>
                        <h3 class="text-xl font-bold mb-4">Năng lực thiết bị</h3>
                        <ul class="text-gray-300 leading-relaxed text-sm space-y-2">
                            <li>Hệ thống máy nén, kéo kim loại và bê tông công suất cao (Kích thủy lực 2000kN, thiết bị kéo nén WA-1000B, WDW-100...).</li>
                            <li>Hệ thống máy móc hiện trường hiện đại như máy xuyên tĩnh GOUDA (Hà Lan), máy cắt cánh (Pháp), máy đo độ chặt CBR.</li>
                            <li>Toàn bộ máy móc định kỳ được hiệu chuẩn bởi các Trung tâm Đo lường Công nghiệp đạt tiêu chuẩn.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            @foreach($aboutImages as $index => $image)
            @php
            $offsetClass = '';
            if ($index === 1) {
            $offsetClass = 'mt-8';
            } elseif ($index === 2) {
            $offsetClass = '-mt-8';
            }
            @endphp
            <img src="{{ $image['url'] }}" class="w-full h-48 md:h-60 object-cover rounded-lg shadow-lg {{ $offsetClass }} hover:scale-105 transition duration-500" alt="{{ $image['title'] ?? 'Hinh anh gioi thieu' }}">
            @endforeach
        </div>
    </div>
</section>

<section class="py-16 md:py-20 bg-white border-t border-gray-100">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h4 class="text-[#E27121] font-bold uppercase tracking-widest text-sm mb-2">Hồ sơ pháp lý</h4>
        <h2 class="text-[#003366] text-3xl font-black uppercase mb-6">Chứng Chỉ Năng Lực Xây Dựng</h2>
        <p class="text-gray-600 mb-8 max-w-2xl mx-auto leading-relaxed">
            Trung tâm đáp ứng đầy đủ các tiêu chuẩn khắt khe nhất của Nhà nước về điều kiện năng lực hoạt động thí nghiệm, kiểm định trong lĩnh vực xây dựng và môi trường.
        </p>

        <a href="{{ asset('HSNL_USCO_2026.pdf') }}" target="_blank" class="inline-flex items-center gap-3 bg-[#003366] hover:bg-[#E27121] text-white font-bold uppercase py-4 px-10 rounded shadow-xl hover:shadow-2xl transition duration-300 transform hover:-translate-y-1">
            <i class="fa-solid fa-file-pdf text-2xl"></i> Xem & Tải Hồ Sơ Năng Lực (PDF)
        </a>
    </div>
</section>
@endsection