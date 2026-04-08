@extends('layouts.app')

@section('title', 'سلة المشتريات - حصتك')

@section('content')
<div class="container mx-auto px-8 py-16">
    <h1 class="text-3xl font-black mb-8">سلة المشتريات</h1>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if(empty($cart))
        <div class="bg-white rounded-2xl shadow-sm p-16 text-center">
            <p class="text-gray-500 text-lg mb-6">سلة المشتريات فارغة حالياً</p>
            <a href="{{ route('home') }}" class="bg-[#4D8076] text-white px-8 py-3 rounded-lg font-bold hover:bg-[#3d665e] transition">
                تصفح الباقات
            </a>
        </div>
    @else
        <div class="bg-white rounded-2xl shadow-sm p-8">
            @foreach($cart as $id => $item)
            <div class="flex items-center justify-between border-b py-4">
                <div class="flex-1">
                    <h3 class="font-bold">{{ $item['title'] }}</h3>
                    <p class="text-sm text-gray-500">
                        @if($item['type'] == 'course')
                            {{ $item['details']['sessions'] ?? '' }} حصص
                        @elseif($item['type'] == 'gift')
                            هدية لـ {{ $item['details']['recipient'] ?? '' }}
                        @endif
                    </p>
                </div>
                <div class="text-center mx-8">
                    <span class="font-bold text-[#4D8076]">{{ $item['price'] * $item['quantity'] }} ريال</span>
                </div>
                <div>
                    <a href="{{ route('cart.remove', $id) }}" class="text-red-500 hover:text-red-700" onclick="return confirm('هل أنت متأكد؟')">
                        🗑️ حذف
                    </a>
                </div>
            </div>
            @endforeach

            <div class="mt-8 pt-4 border-t flex justify-between items-center">
                <div>
                    <a href="{{ route('cart.clear') }}" class="text-gray-500 hover:text-red-500 transition" onclick="return confirm('تفريغ السلة؟')">
                        تفريغ السلة
                    </a>
                </div>
                <div class="text-xl">
                    <span class="text-gray-500">الإجمالي:</span>
                    <span class="font-black text-[#4D8076] mr-2">{{ $total }} ريال</span>
                </div>
            </div>

            <div class="mt-8 flex justify-center">
                <a href="{{ route('checkout') }}" class="bg-[#4D8076] text-white px-12 py-4 rounded-xl font-bold text-lg hover:bg-[#3d665e] transition shadow-lg">
                    إتمام الشراء
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
