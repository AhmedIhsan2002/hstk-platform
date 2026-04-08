<header class="bg-white shadow-sm py-4 px-6 md:px-20 flex justify-between items-center sticky top-0 z-50">
    <div class="flex items-center gap-4">
        <a href="{{ route('gifts') }}" class="bg-[#F97316] text-white px-4 py-2 rounded-lg text-sm font-bold flex items-center gap-2 hover:bg-[#ea6a0f] transition shadow-md">
            🎁 بطاقات هدايا
        </a>
        <a href="{{ route('videos') }}" class="bg-[#4D8076] text-white px-4 py-2 rounded-lg text-sm font-bold shadow-md">
            فيديوهات تعليمية 🎥
        </a>
    </div>

    <div class="flex items-center gap-4">
        @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-200 transition">
                    تسجيل خروج
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-200 transition">
                دخول
            </a>
            <a href="{{ route('register') }}" class="bg-[#4D8076] text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-[#3d665e] transition shadow-md">
                اشترك معنا
            </a>
        @endauth
    </div>

    <a href="{{ route('home') }}">
        <!-- لوجو مؤقت إلى أن تجلب الصورة الأصلية -->
        <div class="bg-[#4D8076] text-white px-4 py-2 rounded-lg font-bold text-lg">
            حصتك
        </div>
    </a>
</header>
