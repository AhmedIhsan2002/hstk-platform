<nav class="bg-white py-4 px-6 md:px-20 flex justify-between items-center border-b border-gray-100">
    <div class="flex items-center gap-4">
        <a href="{{ route('cart') }}" class="relative">
            <span class="absolute -top-1 -right-1 bg-black text-white text-[10px] w-4 h-4 rounded-full flex items-center justify-center">
                {{ session('cart_count', 0) }}
            </span>
            <img src="https://img.icons8.com/material-outlined/24/4D8076/shopping-cart--v1.png" alt="cart"/>
        </a>

        @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="bg-gray-100 text-gray-600 px-6 py-2 rounded-full font-bold text-sm hover:bg-gray-200 transition">
                    تسجيل خروج
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="bg-gray-100 text-gray-600 px-6 py-2 rounded-full font-bold text-sm hover:bg-gray-200 transition">
                دخول
            </a>
            <a href="{{ route('register') }}" class="bg-[#4D8076] text-white px-6 py-2 rounded-full font-bold text-sm hover:bg-[#3d665e] transition">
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
</nav>
