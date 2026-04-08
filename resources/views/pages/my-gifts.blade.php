@extends('layouts.app')

@section('title', 'هداياي - حصتك')

@section('content')
<div class="container mx-auto px-8 py-16">
    <h1 class="text-3xl font-black text-gray-800 mb-8">هداياي المشتراة</h1>

    @if($gifts->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($gifts as $gift)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition">
                <div class="flex justify-between items-start mb-4">
                    <span class="px-3 py-1 rounded-full text-xs {{ $gift->is_used ? 'bg-gray-100 text-gray-600' : 'bg-green-100 text-green-600 font-bold' }}">
                        {{ $gift->is_used ? 'مستخدمة' : 'غير مستخدمة' }}
                    </span>
                    <span class="text-xl font-black text-[#4D8076]">{{ $gift->price }} ريال</span>
                </div>

                <div class="space-y-3">
                    <div class="flex items-center gap-2">
                        <span class="text-gray-400">👤</span>
                        <span class="font-bold">{{ $gift->recipient_name }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-gray-400">📞</span>
                        <span>{{ $gift->recipient_phone }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-gray-400">📚</span>
                        <span>{{ $gift->subject }} - {{ $gift->stage }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-gray-400">📊</span>
                        <span>{{ $gift->sessions_count }} حصص</span>
                    </div>
                </div>

                <div class="mt-4 pt-4 border-t text-xs text-gray-400">
                    {{ $gift->created_at->format('Y-m-d') }}
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $gifts->links() }}
        </div>
    @else
        <div class="text-center py-16 bg-gray-50 rounded-2xl">
            <p class="text-gray-500 mb-4">لا توجد هدايا مشتراة حتى الآن</p>
            <a href="{{ route('gifts') }}" class="inline-block bg-[#4D8076] text-white px-6 py-3 rounded-lg font-bold hover:bg-[#3d665e] transition">
                🎁 اشتري هدية الآن
            </a>
        </div>
    @endif
</div>
@endsection
