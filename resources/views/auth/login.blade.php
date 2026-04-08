@extends('layouts.app')

@section('title', 'تسجيل الدخول - حصتك')

@section('content')
<div class="min-h-screen flex flex-col md:flex-row bg-gray-50 md:bg-white">

    <!-- الجزء الأيمن - الصورة -->
    <div class="hidden md:flex md:w-1/2 items-center justify-center p-12 bg-white">
        <img src="https://img.freepik.com/free-vector/access-control-system-abstract-concept_335657-3180.jpg"
             alt="Login Illustration" class="max-w-lg">
    </div>

    <!-- الجزء الأيسر - نموذج تسجيل الدخول -->
    <div class="w-full md:w-1/2 flex items-center justify-center p-6 bg-white relative">

        <!-- العنصر الزخرفي -->
        <div class="absolute top-10 right-0 hidden md:block">
            <div class="flex items-center">
                <div class="w-16 h-[2px] bg-gray-200"></div>
                <div class="w-4 h-4 rounded-full border-4 border-[#4D8076] bg-white"></div>
            </div>
        </div>

        <div class="w-full max-w-md">
            <div class="text-center md:text-right mb-8">
                <h1 class="text-2xl font-black text-gray-800 mb-6">تسجيل الدخول في منصة حصتك</h1>

                <!-- أزرار الدخول السريع -->
                <div class="space-y-3">
                    <a href="{{ route('auth.google') }}" class="w-full flex items-center justify-center gap-3 py-2 px-4 border border-gray-300 rounded-lg text-sm font-bold hover:bg-gray-50 transition">
                        <img src="https://img.icons8.com/color/24/google-logo.png" alt="Google">
                        المتابعة باستخدام جوجل
                    </a>
                    <a href="{{ route('auth.apple') }}" class="w-full flex items-center justify-center gap-3 py-2 px-4 bg-black text-white rounded-lg text-sm font-bold hover:bg-gray-800 transition">
                        <img src="https://img.icons8.com/ios-filled/24/ffffff/apple-logo.png" alt="Apple">
                        المتابعة باستخدام أبل
                    </a>
                </div>

                <!-- خط فاصل -->
                <div class="flex items-center my-8">
                    <div class="flex-grow border-t border-gray-100"></div>
                    <span class="px-4 text-xs text-gray-400">يرجى إدخال بيانات تسجيل الدخول</span>
                    <div class="flex-grow border-t border-gray-100"></div>
                </div>
            </div>

            <!-- نموذج تسجيل الدخول -->
            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <!-- البريد الإلكتروني -->
                <div class="border border-gray-200 rounded-lg flex items-center p-1 focus-within:border-[#4D8076] transition">
                    <div class="p-2 text-gray-400 border-r border-gray-100">
                        ✉️
                    </div>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="يرجى إدخال البريد الإلكتروني"
                           class="flex-grow p-2 text-right outline-none text-sm @error('email') border-red-500 @enderror"
                           required autofocus>
                </div>
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror

                <!-- كلمة المرور -->
                <div class="border border-gray-200 rounded-lg flex items-center p-1 focus-within:border-[#4D8076] transition">
                    <div class="p-2 text-gray-400 border-r border-gray-100">
                        🔒
                    </div>
                    <input type="password" name="password" placeholder="يرجى إدخال كلمة المرور"
                           class="flex-grow p-2 text-right outline-none text-sm @error('password') border-red-500 @enderror"
                           required>
                    <span class="p-2 cursor-pointer text-gray-400" onclick="togglePassword()">👁️</span>
                </div>
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror

                <!-- خيارات إضافية -->
                <div class="flex justify-between items-center text-xs">
                    <a href="{{ route('password.request') }}" class="text-[#4D8076] hover:underline font-bold">
                        استعادة كلمة المرور؟
                    </a>
                    <label class="flex items-center gap-2 text-gray-400">
                        تذكرني
                        <input type="checkbox" name="remember" class="accent-[#4D8076]">
                    </label>
                </div>

                <!-- زر تسجيل الدخول -->
                <button type="submit" class="w-full bg-[#5D9289] text-white py-3 rounded-lg font-bold flex items-center justify-center gap-2 hover:bg-[#4D8076] transition shadow-lg">
                    <span>تسجيل الدخول</span>
                    <span class="text-xl">←</span>
                </button>
            </form>

            <!-- روابط التطبيقات -->
            <div class="flex justify-center gap-4 mt-8">
                <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" class="h-10 cursor-pointer" alt="Google Play">
                <img src="https://upload.wikimedia.org/wikipedia/commons/3/3c/Download_on_the_App_Store_Badge.svg" class="h-10 cursor-pointer" alt="App Store">
            </div>

            <!-- روابط التسجيل -->
            <div class="mt-10 text-center">
                <p class="text-xs text-gray-500 mb-4">لا يوجد لديك حساب، يمكنك التسجيل الآن؟</p>
                <div class="flex justify-center gap-4 text-xs font-bold text-[#4D8076]">
                    <a href="{{ route('register') }}" class="hover:underline border-b border-[#4D8076]">التسجيل للطلاب والطالبات</a>
                    <span class="text-gray-200">|</span>
                    <a href="{{ route('teacher.register') }}" class="hover:underline border-b border-[#4D8076]">التسجيل للمعلمين والمعلمات</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePassword() {
        const passwordInput = document.querySelector('input[name="password"]');
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
    }
</script>
@endsection
