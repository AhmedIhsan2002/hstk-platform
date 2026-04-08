@extends('layouts.app')

@section('title', 'تسجيل المعلمين - حصتك')

@section('content')
<div class="flex flex-col md:flex-row min-h-screen bg-white">
    <!-- الجزء الأيمن - الصورة (يظهر فقط في الديسكتوب) -->
    <div class="hidden md:flex md:w-1/2 bg-white items-center justify-center p-12">
        <img src="https://img.freepik.com/free-vector/online-tutorials-concept_52683-37480.jpg" alt="Teacher illustration" class="max-w-md">
    </div>

    <!-- الجزء الأيسر - نموذج التسجيل -->
    <div class="w-full md:w-1/2 p-8 md:p-16 flex flex-col justify-center">
        <h1 class="text-2xl font-black text-center mb-8">التسجيل للمعلمين والمعلمات</h1>

        <form method="POST" action="{{ route('teacher.register') }}" class="space-y-4">
            @csrf

            <!-- الاسم -->
            <div>
                <input type="text" name="name" placeholder="يرجى إدخال الإسم"
                       class="w-full p-4 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-[#4D8076] outline-none @error('name') border-red-500 @enderror"
                       value="{{ old('name') }}" required>
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- الجنس -->
            <div class="grid grid-cols-2 gap-4">
                <label class="flex items-center justify-center gap-2 p-4 bg-gray-50 rounded-xl border cursor-pointer hover:bg-gray-100 transition">
                    <input type="radio" name="gender" value="male" class="accent-[#4D8076]" required> ذكر
                </label>
                <label class="flex items-center justify-center gap-2 p-4 bg-gray-50 rounded-xl border cursor-pointer hover:bg-gray-100 transition">
                    <input type="radio" name="gender" value="female" class="accent-[#4D8076]" required> أنثى
                </label>
            </div>
            @error('gender')
                <p class="text-red-500 text-xs">{{ $message }}</p>
            @enderror

            <!-- البريد الإلكتروني -->
            <div>
                <input type="email" name="email" placeholder="يرجى إدخال البريد الإلكتروني"
                       class="w-full p-4 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-[#4D8076] outline-none @error('email') border-red-500 @enderror"
                       value="{{ old('email') }}" required>
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- رقم الجوال -->
            <div>
                <input type="tel" name="phone" placeholder="رقم الجوال (واتس اب)"
                       class="w-full p-4 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-[#4D8076] outline-none @error('phone') border-red-500 @enderror"
                       value="{{ old('phone') }}" required>
                @error('phone')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- الخبرات -->
            <div>
                <textarea name="experience" placeholder="يرجى إدخال الخبرات والمهارات التعليمية..."
                          class="w-full p-4 bg-gray-50 border border-gray-100 rounded-xl h-32 outline-none focus:ring-2 focus:ring-[#4D8076] @error('experience') border-red-500 @enderror"
                          required>{{ old('experience') }}</textarea>
                @error('experience')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- كلمة المرور -->
            <div>
                <input type="password" name="password" placeholder="كلمة المرور"
                       class="w-full p-4 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-[#4D8076] outline-none @error('password') border-red-500 @enderror" required>
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <input type="password" name="password_confirmation" placeholder="تأكيد كلمة المرور"
                       class="w-full p-4 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-[#4D8076] outline-none" required>
            </div>

            <button type="submit" class="w-full bg-[#4D8076] text-white py-4 rounded-xl font-bold text-lg hover:bg-[#3d665e] transition-all shadow-lg hover:shadow-xl">
                تسجيل
            </button>
        </form>

        <p class="text-center mt-6 text-gray-500 text-sm">
            لديك حساب بالفعل؟
            <a href="{{ route('login') }}" class="text-[#4D8076] font-bold hover:underline">تسجيل الدخول</a>
        </p>
    </div>
</div>

<!-- القسم التسويقي (الفوائد) -->
<section class="py-20 bg-gray-50 px-6">
    <div class="container mx-auto text-center">
        <h2 class="text-3xl font-black mb-12">حقق دخلاً إضافياً في الأوقات التي ترغب بالعمل فيها</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            <div class="bg-white p-10 rounded-3xl shadow-sm hover:shadow-md transition">
                <div class="text-[#4D8076] text-4xl mb-4">💰</div>
                <h3 class="font-bold text-xl mb-3">حقق دخلاً إضافياً</h3>
                <p class="text-gray-500 text-sm">من خلال تقديم الدروس الخصوصية عن بعد تستطيع تحقيق دخل إضافي</p>
            </div>

            <div class="bg-white p-10 rounded-3xl shadow-sm hover:shadow-md transition">
                <div class="text-[#4D8076] text-4xl mb-4">⏰</div>
                <h3 class="font-bold text-xl mb-3">أوقات عمل مرنة</h3>
                <p class="text-gray-500 text-sm">حدد الأيام الأسبوعية والساعات التي ترغب بالعمل بها بكل مرونة</p>
            </div>

            <div class="bg-white p-10 rounded-3xl shadow-sm hover:shadow-md transition">
                <div class="text-[#4D8076] text-4xl mb-4">🏠</div>
                <h3 class="font-bold text-xl mb-3">وسيلة عمل مريحة</h3>
                <p class="text-gray-500 text-sm">يمكنك تقديم الدروس الخصوصية عن بعد من المنزل وبشكل مريح</p>
            </div>

        </div>
    </div>
</section>
@endsection
