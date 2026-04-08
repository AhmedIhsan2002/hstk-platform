@extends('layouts.app')

@section('title', 'لوحة تحكم المسوق')

@section('content')
<div class="container mx-auto px-8 py-16">
    <div class="bg-white rounded-2xl shadow-sm p-8 text-center">
        <h1 class="text-3xl font-black text-gray-800 mb-4">مرحباً بك في لوحة تحكم المسوق</h1>
        <p class="text-gray-500">تم تسجيلك كمسوق بنجاح</p>
        <a href="{{ route('home') }}" class="inline-block mt-6 bg-[#4D8076] text-white px-6 py-3 rounded-lg">العودة للرئيسية</a>
    </div>
</div>
@endsection
