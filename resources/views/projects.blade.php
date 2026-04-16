@extends('layouts.app')

@section('content')
@php
$title = 'Dự án tiêu biểu - ';
@endphp

<section class="relative w-full h-[40vh] min-h-[300px] bg-[#003366] overflow-hidden">
    <img src="{{ asset('images/banner.jpg') }}" alt="Dự án tiêu biểu" class="absolute inset-0 w-full h-full object-cover opacity-30">
    <div class="absolute inset-0 bg-gradient-to-t from-[#003366] to-transparent"></div>
    <div class="relative max-w-7xl mx-auto px-4 h-full flex flex-col justify-end pb-12">
        <p class="text-[#E27121] font-bold tracking-[0.3em] uppercase mb-2">Hồ Sơ Năng Lực</p>
        <h1 class="text-4xl md:text-5xl font-black text-white uppercase tracking-wide">Dự Án Tiêu Biểu</h1>
    </div>
</section>

<section class="py-16 bg-gray-50 min-h-screen">

    <div class="max-w-7xl mx-auto px-4">

        <div class="text-center max-w-3xl mx-auto mb-12">
            <h2 class="text-[#003366] text-3xl font-black uppercase mb-4">Hồ Sơ Kinh Nghiệm</h2>
            <p class="text-gray-600 leading-relaxed text-lg">
                Danh mục dự án tiêu biểu thể hiện năng lực của Phòng Thí Nghiệm Cơ Học Đất và VLXD LAS-XD 1109 trực thuộc .
            </p>
            <div class="w-24 h-1 bg-[#E27121] mx-auto mt-6"></div>
        </div>

        <div class="flex flex-wrap items-center justify-center gap-3 mb-10" id="projectFilters">
            <button
                class="filter-btn px-4 py-2 rounded-full text-sm font-semibold transition bg-[#003366] text-white"
                data-filter="all">
                Tất cả
            </button>
            @foreach($categoryLabels as $slug => $label)
            <button
                class="filter-btn px-4 py-2 rounded-full text-sm font-semibold transition bg-white text-[#003366] border border-[#003366]/20"
                data-filter="{{ $slug }}">
                {{ $label }}
            </button>
            @endforeach
        </div>

        <div class="grid gap-8 md:grid-cols-3" id="projectGrid">
            @forelse($projects as $project)
            @php
            $categoryKey = $project->category ?? 'other';
            $categoryLabel = $categoryLabelsAll[$categoryKey] ?? ($project->category ?: 'Khac');
            if ($project->image) {
            if (str_starts_with($project->image, 'http') || str_starts_with($project->image, 'storage/') || str_starts_with($project->image, 'images/')) {
            $imageUrl = asset($project->image);
            } elseif (\Illuminate\Support\Facades\File::exists(public_path('images/' . $project->image))) {
            $imageUrl = asset('images/' . $project->image);
            } else {
            $imageUrl = \Illuminate\Support\Facades\Storage::url('projects/' . $project->image);
            }
            } else {
            $imageUrl = asset('images/Picture5.png');
            }
            @endphp
            <article class="project-card bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden" data-category="{{ $categoryKey }}">
                <div class="h-48 overflow-hidden">
                    <img src="{{ $imageUrl }}" alt="{{ $project->title }}" class="h-full w-full object-cover"
                        onerror="this.onerror=null;this.src='{{ asset('images/banner.jpg') }}';">
                </div>
                <div class="p-6">
                    <span class="inline-flex items-center rounded-full bg-[#E27121]/10 px-3 py-1 text-xs font-semibold uppercase text-[#E27121]">
                        {{ $categoryLabel }}
                    </span>
                    <h3 class="mt-4 text-lg font-bold text-[#003366]">{{ $project->title }}</h3>
                    <p class="mt-2 text-gray-600 text-sm leading-relaxed">
                        {{ Str::limit($project->summary ?? strip_tags($project->description ?? ''), 120) }}
                    </p>
                    <div class="mt-4 flex flex-wrap gap-3 text-xs font-semibold text-gray-500">
                        @if ($project->location)
                        <span>{{ $project->location }}</span>
                        @endif
                        @if ($project->year)
                        <span>Năm: {{ $project->year }}</span>
                        @endif
                    </div>
                    <a href="{{ route('projects.show', $project->slug) }}" class="mt-5 inline-flex items-center gap-2 text-[#003366] font-semibold text-sm hover:text-[#E27121]">
                        Xem chi tiết
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                </div>
            </article>
            @empty
            <div class="col-span-full text-center text-gray-500">Chưa có dự án nào.</div>
            @endforelse
        </div>

    </div>
</section>

<script>
    const filterButtons = document.querySelectorAll('#projectFilters .filter-btn');
    const projectCards = document.querySelectorAll('#projectGrid .project-card');

    const activeClasses = ['bg-[#003366]', 'text-white', 'border-transparent'];
    const inactiveClasses = ['bg-white', 'text-[#003366]', 'border', 'border-[#003366]/20'];

    const setActive = (button, isActive) => {
        button.classList.remove(...activeClasses, ...inactiveClasses);
        if (isActive) {
            button.classList.add(...activeClasses);
        } else {
            button.classList.add(...inactiveClasses);
        }
    };

    filterButtons.forEach((button) => {
        setActive(button, button.dataset.filter === 'all');
        button.addEventListener('click', () => {
            const filter = button.dataset.filter;
            filterButtons.forEach((btn) => setActive(btn, btn === button));
            projectCards.forEach((card) => {
                const matches = filter === 'all' || card.dataset.category === filter;
                card.classList.toggle('hidden', !matches);
            });
        });
    });
</script>
@endsection
