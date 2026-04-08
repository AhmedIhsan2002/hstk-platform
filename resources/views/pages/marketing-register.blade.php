@extends('layouts.marketing')

@section('title', 'التسجيل كمسوق - حصتك')

@section('content')
<main class="container mx-auto py-10 px-4 flex flex-col md:flex-row gap-10 items-start">

    <!-- نموذج التسجيل -->
    <div class="w-full md:w-1/2 bg-white rounded-[2rem] p-8 md:p-12 shadow-sm border border-gray-50">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-black text-gray-800">التسجيل كمسوق</h1>
            <p class="text-gray-400 text-sm mt-2 italic">نأمل تعبئة الحقول وإكمال عملية التسجيل</p>
        </div>

        <form action="{{ route('marketing.register.store') }}" method="POST" class="space-y-4">
            @csrf

            <!-- الاسم -->
            <div class="relative border-b border-gray-100">
                <input type="text" name="name" placeholder="يرجى إدخال الإسم"
                       class="w-full p-4 pr-12 outline-none text-sm text-right @error('name') border-red-500 @enderror"
                       value="{{ old('name') }}" required>
                <span class="absolute right-4 top-4 opacity-30 text-lg">👤</span>
            </div>
            @error('name')
                <p class="text-red-500 text-xs">{{ $message }}</p>
            @enderror

            <!-- البريد الإلكتروني -->
            <div class="relative border-b border-gray-100">
                <input type="email" name="email" placeholder="يرجى إدخال البريد الإلكتروني"
                       class="w-full p-4 pr-12 outline-none text-sm text-right @error('email') border-red-500 @enderror"
                       value="{{ old('email') }}" required>
                <span class="absolute right-4 top-4 opacity-30 text-lg">✉️</span>
            </div>
            @error('email')
                <p class="text-red-500 text-xs">{{ $message }}</p>
            @enderror

            <!-- إعادة البريد -->
            <div class="relative border-b border-gray-100">
                <input type="email" name="email_confirmation" placeholder="إعادة إدخال البريد الإلكتروني"
                       class="w-full p-4 pr-12 outline-none text-sm text-right" required>
                <span class="absolute right-4 top-4 opacity-30 text-lg">✉️</span>
            </div>

            <!-- رقم الجوال -->
            <div class="flex gap-2 border-b border-gray-100 p-1">
                <div class="flex items-center gap-2 px-3 bg-gray-50 rounded-lg">
                    <img src="https://img.icons8.com/color/20/saudi-arabia.png" alt="sa">
                    <span class="text-xs font-bold">+966</span>
                    <span class="text-gray-300">▼</span>
                </div>
                <input type="tel" name="phone" placeholder="يرجى إدخال رقم الجوال"
                       class="flex-1 p-3 outline-none text-sm text-right bg-transparent @error('phone') border-red-500 @enderror"
                       value="{{ old('phone') }}" required>
                <span class="p-3 opacity-30">📞</span>
            </div>
            @error('phone')
                <p class="text-red-500 text-xs">{{ $message }}</p>
            @enderror

            <!-- الخبرات -->
            <div class="relative">
                <textarea name="experience" placeholder="يرجى إدخال الخبرات والمهارات التسويقية"
                          class="w-full p-4 bg-gray-50 border border-gray-100 rounded-xl h-28 outline-none text-sm text-right focus:border-[#4D8076] transition @error('experience') border-red-500 @enderror"
                          required>{{ old('experience') }}</textarea>
            </div>
            @error('experience')
                <p class="text-red-500 text-xs">{{ $message }}</p>
            @enderror

            <!-- كلمة المرور -->
            <div class="relative border-b border-gray-100">
                <input type="password" name="password" id="password" placeholder="يرجى إدخال كلمة المرور"
                       class="w-full p-4 pr-12 outline-none text-sm text-right @error('password') border-red-500 @enderror"
                       required>
                <span class="absolute right-4 top-4 opacity-30 text-lg">🔒</span>
                <span class="absolute left-4 top-4 opacity-30 cursor-pointer" onclick="togglePassword()">👁️</span>
            </div>
            @error('password')
                <p class="text-red-500 text-xs">{{ $message }}</p>
            @enderror

            <!-- تأكيد كلمة المرور -->
            <div class="relative border-b border-gray-100">
                <input type="password" name="password_confirmation" placeholder="تأكيد كلمة المرور"
                       class="w-full p-4 pr-12 outline-none text-sm text-right" required>
                <span class="absolute right-4 top-4 opacity-30 text-lg">🔒</span>
            </div>

            <!-- الموافقة على الشروط -->
            <div class="flex items-start gap-2 p-2">
                <input type="checkbox" name="terms" class="mt-1 accent-[#4D8076]" required>
                <p class="text-[10px] text-gray-400 leading-relaxed text-right">
                    بالضغط على "تسجيل"، فإنك توافق على شروط استخدام منصة حصتك بما فيها الرموز الترويجية، وتقر بأنك قرأت سياسة الخصوصية.
                </p>
            </div>
            @error('terms')
                <p class="text-red-500 text-xs">{{ $message }}</p>
            @enderror

            <!-- زر التسجيل -->
            <button type="submit" class="w-full gradient-btn text-white py-4 rounded-xl font-bold flex items-center justify-center gap-2 hover:opacity-90 transition shadow-lg">
                <span class="text-xl">←</span>
                <span>تسجيل</span>
            </button>
        </form>

        <!-- روابط إضافية -->
        <div class="mt-8 text-center space-y-3">
            <p class="text-xs text-gray-500 font-bold underline cursor-pointer hover:text-[#4D8076]">
                <a href="{{ route('login') }}">إذا كنت مسجلاً مسبقاً، يمكنك الدخول مباشرة</a>
            </p>
            <div class="flex justify-center gap-4 text-[10px] font-black text-[#4D8076]">
                <a href="{{ route('teacher.register') }}" class="hover:underline">التسجيل كمعلم أو معلمة</a>
                <span class="text-gray-200">|</span>
                <a href="{{ route('register') }}" class="hover:underline">التسجيل كطالب أو طالبة</a>
            </div>
        </div>
    </div>

    <!-- الجزء الأيمن - الصورة التوضيحية -->
    <div class="w-full md:w-1/2 flex flex-col items-center justify-center pt-10">
        <img src="https://img.freepik.com/free-vector/blogging-concept-illustration_114360-788.jpg" alt="Marketing Illustration" class="max-w-md drop-shadow-xl">
        <div class="text-center mt-6">
            <h2 class="text-[#4D8076] text-xl font-black italic">أهلاً بك في فريق حصتك التسويقي</h2>
            <p class="text-gray-400 text-sm mt-2">ابدأ بربح عمولات مجزية من خلال نشر العلم</p>
        </div>
    </div>

</main>

<script>
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
    }
</script>
@endsection
