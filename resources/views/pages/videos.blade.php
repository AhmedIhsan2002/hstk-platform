@extends('layouts.educational')

@section('title', 'فيديوهات تعليمية - حصتك')

@section('content')
@php
use App\Models\Video;
$videos = Video::where('is_active', true)->get();
@endphp

<section class="container mx-auto mt-12 px-6">

    <!-- شريط البحث والعنوان -->
    <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-6">
        <div class="relative w-full md:w-96">
            <form action="{{ route('videos') }}" method="GET">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="بحث عن فيديو..."
                       class="w-full p-3 pr-10 border border-gray-200 rounded-xl outline-none focus:ring-2 focus:ring-[#4D8076] transition-all bg-white shadow-sm">
                <button type="submit" class="absolute left-3 top-3.5 opacity-40 hover:opacity-100 transition">🔍</button>
            </form>
        </div>
        <h1 class="text-2xl font-black text-gray-800 flex items-center gap-2 border-r-4 border-[#4D8076] pr-4">
            فيديوهات تعليمية
        </h1>
    </div>

    <!-- شبكة الفيديوهات -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10 mb-20">

        @forelse($videos as $video)
        <div class="video-card group cursor-pointer" onclick="window.open('{{ $video->youtube_url }}', '_blank')">
            <div class="relative aspect-video rounded-[2rem] overflow-hidden shadow-lg bg-gradient-to-br from-pink-100 to-blue-50 flex items-center justify-center border-4 border-white transition-all">
                @if($video->thumbnail)
                    <img src="{{ $video->thumbnail }}" class="absolute inset-0 w-full h-full object-cover" alt="{{ $video->title }}">
                @endif
                <div class="play-btn w-14 h-14 bg-white/95 rounded-full flex items-center justify-center text-[#4D8076] transition-all duration-300 shadow-xl z-10 text-xl">
                    ▶
                </div>
                <div class="absolute bottom-4 left-4 bg-black/60 text-white text-[10px] px-3 py-1 rounded-full backdrop-blur-sm">{{ $video->duration }}</div>
                <div class="absolute inset-0 flex items-center justify-center p-8 text-center bg-white/10 group-hover:bg-transparent transition-all">
                    <span class="text-[#4D8076] font-extrabold text-sm leading-tight drop-shadow-sm">{{ $video->description }}</span>
                </div>
            </div>
            <p class="mt-5 text-sm text-gray-600 font-bold text-center group-hover:text-[#4D8076] transition-colors">{{ $video->title }}</p>
        </div>
        @empty
        <div class="col-span-3 text-center py-16">
            <p class="text-gray-500">لا توجد فيديوهات متاحة حالياً</p>
        </div>
        @endforelse

    </div>
</section>
@endsection
