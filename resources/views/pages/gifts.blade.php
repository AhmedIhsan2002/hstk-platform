@extends('layouts.gift')

@section('title', 'شراء باقات الهدايا - حصتك')

@section('content')
@if(session('success'))
    <div class="container mx-auto px-4 mt-4">
        <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-xl text-right">
            {{ session('success') }}
        </div>
    </div>
@endif
@php
use App\Models\Gift;
$gifts = Gift::where('is_used', false)->latest()->take(6)->get();
@endphp
<div class="gift-header flex items-center justify-center">
    <h1 class="text-white text-2xl font-black">شراء باقات الهدايا</h1>
</div>

<div class="container mx-auto px-4 -mt-6 pb-20">
    <div class="max-w-4xl mx-auto bg-white rounded-xl shadow-lg p-8">

        <p class="text-center text-[#4D8076] font-bold text-sm mb-10">
            يمكنك من خلال هذه الخدمة إهداء من تحب من الأصدقاء والأهل باقات تعليمية لدى منصة حصتك
        </p>

        <form action="{{ route('gift.store') }}" method="POST" class="space-y-10">
            @csrf

            <!-- نوع الباقة -->
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <span class="text-lg">⌨️</span>
                    <h3 class="font-bold text-gray-700">نوع الباقة</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <label class="card-option active p-4 rounded-xl flex items-center justify-center gap-2 cursor-pointer">
                        <input type="radio" name="package_type" value="specific" class="hidden" checked>
                        <span class="text-gray-500">👤</span>
                        <span class="font-bold text-[#4D8076]">باقة محددة</span>
                    </label>
                    <label class="card-option p-4 rounded-xl flex items-center justify-center gap-2 cursor-pointer bg-gray-50">
                        <input type="radio" name="package_type" value="diverse" class="hidden">
                        <span class="text-gray-500">🪄</span>
                        <span class="font-bold text-gray-500">باقة متنوعة</span>
                    </label>
                </div>
            </div>

            <!-- بيانات المستلم -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="input-group">
                    <label>👤 اسم الذي تود إهدائه</label>
                    <input type="text" name="recipient_name" placeholder="اسم الذي تود إهدائه" class="custom-input text-right" required>
                </div>
                <div class="input-group">
                    <label>📞 هاتف الذي تود إهدائه</label>
                    <div class="flex gap-2">
                        <div class="border rounded px-2 flex items-center bg-gray-50 text-xs font-bold">+20 🇪🇬</div>
                        <input type="tel" name="recipient_phone" placeholder="هاتف الذي تود إهدائه" class="custom-input text-right" required>
                    </div>
                </div>
            </div>

            <!-- المرحلة والمادة -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="input-group">
                    <label>📖 المرحلة الدراسية</label>
                    <select name="stage" class="custom-input bg-white appearance-none" required>
                        <option value="">اختر المرحلة</option>
                        <option value="primary">الابتدائي</option>
                        <option value="middle">المتوسط</option>
                        <option value="secondary">الثانوي</option>
                    </select>
                </div>
                <div class="input-group">
                    <label>📖 المادة</label>
                    <select name="subject" class="custom-input bg-white appearance-none" required>
                        <option value="">اختر المادة</option>
                        <option value="math">رياضيات</option>
                        <option value="english">لغة إنجليزية</option>
                        <option value="arabic">لغة عربية</option>
                        <option value="science">علوم</option>
                    </select>
                </div>
            </div>

            <!-- عدد الحصص -->
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <span class="text-lg">⌨️</span>
                    <h3 class="font-bold text-gray-700">عدد الحصص</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <label class="card-option active p-4 rounded-xl text-center cursor-pointer">
                        <input type="radio" name="sessions_count" value="2" class="hidden" checked>
                        <span class="block font-bold text-[#4D8076] text-sm">2 حصص ( سعر الحصة 64 ريال)</span>
                    </label>
                    <label class="card-option p-4 rounded-xl text-center border-gray-200 cursor-pointer">
                        <input type="radio" name="sessions_count" value="8" class="hidden">
                        <span class="block font-bold text-gray-500 text-sm">8 حصص ( سعر الحصة 56 ريال)</span>
                    </label>
                </div>
            </div>

            <!-- الأزرار -->
            <div class="flex flex-wrap items-center justify-center gap-4 pt-6 border-t">
                <a href="{{ route('home') }}" class="px-8 py-2 border border-[#4D8076] text-[#4D8076] rounded-lg font-bold hover:bg-gray-50 transition">
                    🏠 عودة
                </a>
                <button type="button" class="px-8 py-2 bg-[#6B7280] text-white rounded-lg font-bold hover:bg-gray-600 transition flex items-center gap-2">
                   <a href="{{ route('my-gifts') }}" class="flex items-center gap-2">
                     👥 معاينة الهدية
                   </a>
                </button>
             <button type="submit" class="px-8 py-2 bg-[#4D8076] text-white rounded-lg font-bold hover:bg-[#3d665e] transition flex items-center gap-2 shadow-md">
    🛒 أضف للسلة
</button>
            </div>

        </form>
    </div>
</div>

<script>
    // تفعيل اختيار البطاقات
    document.querySelectorAll('.card-option').forEach(card => {
        card.addEventListener('click', function() {
            // إذا كان هذا card يحتوي على input radio
            const radio = this.querySelector('input[type="radio"]');
            if (radio) {
                // إلغاء تفعيل كل البطاقات في نفس المجموعة
                const name = radio.getAttribute('name');
                document.querySelectorAll(`input[name="${name}"]`).forEach(input => {
                    input.closest('.card-option').classList.remove('active');
                });

                // تفعيل هذه البطاقة
                radio.checked = true;
                this.classList.add('active');
            }
        });
    });
</script>
@endsection
