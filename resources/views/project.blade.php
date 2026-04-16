@extends('layouts.app')

@section('content')
@php
$catKey = strtolower($project->category ?? '');
$categoryName = $categoryLabels[$catKey] ?? ($project->category ?? 'Du an');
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

<section class="mx-auto w-full max-w-5xl px-5 py-16">
    <div class="space-y-4">
        <p class="text-sm uppercase tracking-[0.3em] text-black/50">Du an</p>
        <h1 class="text-4xl md:text-5xl font-display">{{ $project->title }}</h1>
        <div class="flex flex-wrap items-center gap-3 text-black/60">
            <span class="rounded-full bg-[#E27121]/10 px-3 py-1 text-xs font-semibold uppercase text-[#E27121]">
                {{ $categoryName }}
            </span>
            <span>Vi tri: {{ $project->location ?? 'Dang cap nhat' }}</span>
            @if ($project->year)
            <span>Nam: {{ $project->year }}</span>
            @endif
        </div>
    </div>

    <img src="{{ $imageUrl }}" alt="{{ $project->title }}" class="mt-8 w-full rounded-3xl object-cover shadow-lg"
        onerror="this.onerror=null;this.src='{{ asset('images/banner.jpg') }}';">

    <div class="prose max-w-none mt-10 text-black/70 leading-relaxed">
        @if ($project->summary)
        <p class="text-lg font-medium text-black/80 mb-6 border-l-4 border-brand pl-4">
            {{ $project->summary }}
        </p>
        @endif

        <div class="content-body">
            {!! $project->description ?? nl2br(e($project->summary ?? '')) !!}
        </div>
    </div>

    <div class="mt-16 pt-8 border-t border-black/5">
        <a href="{{ url('/du-an') }}" class="text-brand font-semibold hover:underline">
            ← Quay lại danh sách dự án
        </a>
    </div>
</section>
@endsection