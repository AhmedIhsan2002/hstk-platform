<nav class="flex items-center justify-between px-8 py-4 shadow-sm bg-white sticky top-0 z-50">
    <div class="flex items-center gap-4">
        <div class="font-bold text-2xl text-[#4D8076]">حصتك<span class="text-[#D98E73]">.</span></div>
        <div class="h-10 w-[1px] bg-gray-200 mx-2"></div>
        <div class="text-[10px] leading-tight text-gray-500">
            المنصة معتمدة من:<br>
            <span class="font-bold text-gray-700 text-[12px]">المركز الوطني للتعليم الإلكتروني</span>
        </div>
    </div>

    <div class="hidden md:flex items-center gap-3">
        <a href="{{ route('videos') }}" class="bg-[#D98E73] text-white px-5 py-2 rounded-full flex items-center gap-2 hover:bg-[#c57d63] transition">
            <span>🎥</span> فيديوهات تعليمية
        </a>
        <a href="{{ route('gifts') }}" class="border border-gray-300 text-gray-600 px-5 py-2 rounded-full flex items-center gap-2 hover:bg-gray-50">
            <span>🎁</span> بطاقات هدايا
        </a>


        <span class="font-bold text-gray-400 px-2 cursor-pointer hover:text-gray-600">ع</span>
    </div>

    <div class="flex items-center gap-4">
        @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="bg-gray-100 text-gray-700 px-6 py-2 rounded-full font-medium hover:bg-gray-200">
                    تسجيل خروج
                </button>
            </form>
            @else
            @auth
             @if(Auth::user()->is_admin)
        <a href="{{ url('/dashboard-admin') }}" class="bg-purple-600 text-white px-4 py-2 rounded-full text-sm font-bold hover:bg-purple-700 transition ml-2">
            ⚙️ لوحة التحكم
        </a>
    @endif
    <a href="{{ route('orders') }}" class="text-gray-600 hover:text-[#4D8076] transition ml-4">
        📋 مشترياتي
    </a>

@endauth
            <a href="{{ route('teacher.register') }}" class="border border-[#4D8076] text-[#4D8076] px-5 py-2 rounded-full font-bold hover:bg-[#4D8076] hover:text-white transition">
                انضم كمعلم
            </a>
            <a href="{{ route('register') }}" class="bg-[#4D8076] text-white px-8 py-2 rounded-full font-bold hover:bg-[#3d665e] transition">
                اشترك معنا
            </a>
            <a href="{{ route('login') }}" class="bg-gray-100 text-gray-700 px-6 py-2 rounded-full font-medium hover:bg-gray-200">
                دخول
            </a>


        @endauth
        <a href="{{ route('cart') }}" class="relative cursor-pointer">
            <span class="absolute -top-2 -right-2 bg-black text-white text-[10px] w-5 h-5 flex items-center justify-center rounded-full">
               {{ app('App\Cart')->count() }}
            </span>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
        </a>
    </div>
</nav>
