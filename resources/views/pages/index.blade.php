<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصتي التعليمية - الواجهة الرئيسية</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; }
        .custom-shape-1 { border-radius: 50px 0 50px 0; }
        .custom-shape-2 { border-radius: 0 50px 0 50px; }
    </style>
</head>
<body class="bg-white text-gray-800">
    @php
        use App\Models\Course;
        $courses = Course::where('is_active', true)->get();
    @endphp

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
            <a href="{{route('gifts')}}" class="border border-gray-300 text-gray-600 px-5 py-2 rounded-full flex items-center gap-2 hover:bg-gray-50">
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
                <a href="{{ route('register') }}" class="bg-[#4D8076] text-white px-8 py-2 rounded-full font-bold hover:bg-[#3d665e] transition">
                    اشترك معنا
                </a>
                <a href="{{ route('login') }}" class="bg-gray-100 text-gray-700 px-6 py-2 rounded-full font-medium hover:bg-gray-200">
                    دخول
                </a>
            @endauth
            <a href="{{ route('cart') }}" class="relative cursor-pointer">
                <span class="absolute -top-2 -right-2 bg-black text-white text-[10px] w-5 h-5 flex items-center justify-center rounded-full">
                    0
                </span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </a>
        </div>
    </nav>

    @if(session('success'))
        <div class="container mx-auto px-8 mt-4">
            <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-xl text-right">
                {{ session('success') }}
            </div>
        </div>
    @endif

    <section class="container mx-auto px-8 py-16 flex flex-col-reverse md:flex-row items-center gap-12">
        <div class="w-full md:w-1/2 grid grid-cols-2 gap-3">
            <img src="https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=400&q=80" class="custom-shape-1 w-full h-44 object-cover shadow-lg" alt="student">
            <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=400&q=80" class="custom-shape-2 w-full h-44 object-cover shadow-lg" alt="student">
            <img src="https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=400&q=80" class="custom-shape-2 w-full h-44 object-cover shadow-lg" alt="student">
            <img src="https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=400&q=80" class="custom-shape-1 w-full h-44 object-cover shadow-lg" alt="student">
        </div>

        <div class="w-full md:w-1/2 text-right">
            <div class="flex items-center gap-3 mb-6">
                <div class="flex gap-1">
                    <div class="w-3 h-3 rotate-45 bg-[#4D8076]"></div>
                    <div class="w-3 h-3 rotate-45 bg-[#D98E73]"></div>
                    <div class="w-3 h-3 rotate-45 bg-[#4D8076]"></div>
                </div>
                <h2 class="text-xl md:text-2xl font-bold text-gray-800">المنصة الأولى لتوفير معلمين ومعلمات</h2>
            </div>

            <h1 class="text-4xl md:text-6xl font-black text-[#D98E73] mb-8 leading-[1.3]">
                التدريس الخاص <br> عن بعد
            </h1>

            <p class="text-gray-500 text-lg leading-relaxed max-w-xl">
                تم تصميم منصة حصتك بشكل مبتكر لتوفير خيارات متعددة للحصول على نخبة من المعلمين والمعلمات لتقديم الدروس الخاصة عن بعد لتحقيق التفوق العلمي للطلاب والطالبات.
            </p>
        </div>
    </section>

    <div class="text-center py-10">
        <h2 class="text-3xl font-bold text-gray-800">اختر الباقة المناسبة</h2>
    </div>

    <div class="fixed bottom-8 left-8 bg-[#25D366] p-4 rounded-full shadow-2xl cursor-pointer hover:scale-110 transition-transform z-50"
         onclick="window.open('https://wa.me/966XXXXXXXXX?text=مرحبا%20احتاج%20مساعدة', '_blank')">
        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="white" viewBox="0 0 24 24">
            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.246 2.248 3.484 5.232 3.484 8.412-.003 6.557-5.338 11.892-11.893 11.892-1.997-.001-3.951-.5-5.688-1.448l-6.309 1.656zm6.29-4.143c1.589.943 3.503 1.441 5.451 1.442 5.566 0 10.091-4.523 10.091-10.088s-4.525-10.089-10.092-10.089c-2.699 0-5.237 1.051-7.144 2.96s-2.959 4.444-2.959 7.143c0 1.9.482 3.75 1.396 5.38l-1.011 3.693 3.769-.989z"/>
        </svg>
    </div>

    <!-- قسم الباقات -->
    <section class="bg-[#F9F9F9] py-16 px-8">
        <div class="container mx-auto">

            <!-- التبويبات -->
            <div class="flex flex-wrap justify-center items-center gap-1 bg-white p-2 rounded-t-2xl shadow-sm border-b border-gray-100">
                <button class="flex items-center gap-2 px-6 py-3 bg-[#4D8076] text-white rounded-lg font-bold">
                    <span>🏫</span> الابتدائي
                </button>
                <button class="flex items-center gap-2 px-6 py-3 text-gray-500 hover:bg-gray-50 rounded-lg transition">
                    <span>🎓</span> المتوسط
                </button>
                <button class="flex items-center gap-2 px-6 py-3 text-gray-500 hover:bg-gray-50 rounded-lg transition">
                    <span>👨‍🏫</span> الثانوي
                </button>
                <button class="mr-auto px-6 py-3 bg-[#5D9289] text-white rounded-lg font-bold flex items-center gap-2">
                     باقة متنوعة ✨
                </button>
            </div>

            <!-- المواد -->
            <div class="flex flex-wrap justify-center gap-3 bg-white p-6 shadow-sm mb-10 rounded-b-2xl">
                <button class="border border-gray-200 px-6 py-2 rounded-lg hover:border-[#4D8076] hover:text-[#4D8076] transition">تأسيس الأطفال</button>
                <button class="border border-gray-200 px-6 py-2 rounded-lg hover:border-[#4D8076] hover:text-[#4D8076] transition">القرآن الكريم</button>
                <button class="border border-gray-200 px-6 py-2 rounded-lg hover:border-[#4D8076] hover:text-[#4D8076] transition font-bold text-[#4D8076] border-[#4D8076]">الرياضيات</button>
                <button class="border border-gray-200 px-6 py-2 rounded-lg hover:border-[#4D8076] hover:text-[#4D8076] transition">العلوم</button>
                <button class="border border-gray-200 px-6 py-2 rounded-lg hover:border-[#4D8076] hover:text-[#4D8076] transition">اللغة العربية</button>
                <button class="border border-gray-200 px-6 py-2 rounded-lg hover:border-[#4D8076] hover:text-[#4D8076] transition">اللغة الإنجليزية</button>
                <button class="border border-gray-200 px-6 py-2 rounded-lg hover:border-[#4D8076] hover:text-[#4D8076] transition">الاجتماعيات</button>
            </div>

            <!-- الباقات من قاعدة البيانات -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

                @forelse($courses as $course)
                <div class="bg-white rounded-3xl overflow-hidden shadow-md hover:shadow-xl transition-shadow border border-gray-100">
                    <div class="relative h-48 bg-gray-800">
                        <img src="{{ $course->image }}" class="w-full h-full object-cover opacity-60" alt="{{ $course->title }}">
                        <div class="absolute inset-0 flex items-center justify-center">
                            <h3 class="text-white text-3xl font-bold">{{ $course->title }}</h3>
                        </div>
                    </div>
                    <div class="p-8 text-right">
                        <div class="flex gap-4 text-xs text-gray-400 mb-4">
                            <span>💻 كمبيوتر</span>
                            <span>📱 آيباد</span>
                            <span>📱 أجهزة ذكية</span>
                        </div>
                        <h4 class="text-xl font-bold text-gray-800 mb-4">{{ $course->description }}</h4>
                        <ul class="space-y-3 text-gray-600">
                            @foreach(json_decode($course->features) as $feature)
                            <li class="flex items-center gap-2">🔹 {{ $feature }}</li>
                            @endforeach

                            <div class="mt-6 space-y-3">
    @php $prices = json_decode($course->prices, true); @endphp

    @if(isset($prices['2']))
    <form action="{{ route('cart.add') }}" method="POST">
        @csrf
        <input type="hidden" name="item_id" value="{{ $course->id }}">
        <input type="hidden" name="item_type" value="course">
        <input type="hidden" name="sessions" value="2">
        <input type="hidden" name="price" value="{{ $prices['2'] }}">
        <button type="submit" class="w-full bg-[#5D9289] text-white py-3 rounded-xl font-bold flex justify-center items-center gap-2 hover:bg-[#4d7a72] transition shadow-sm">
            <span>2 حصص ( سعر الحصة {{ $prices['2'] }} ريال )</span>
        </button>
    </form>
    @endif

    @if(isset($prices['8']))
    <form action="{{ route('cart.add') }}" method="POST">
        @csrf
        <input type="hidden" name="item_id" value="{{ $course->id }}">
        <input type="hidden" name="item_type" value="course">
        <input type="hidden" name="sessions" value="8">
        <input type="hidden" name="price" value="{{ $prices['8'] }}">
        <button type="submit" class="w-full bg-[#5D9289] text-white py-3 rounded-xl font-bold flex justify-center items-center gap-2 hover:bg-[#4d7a72] transition shadow-sm">
            <span>8 حصص ( سعر الحصة {{ $prices['8'] }} ريال )</span>
        </button>
    </form>
    @endif

    @if(isset($prices['urgent']))
    <form action="{{ route('cart.add') }}" method="POST">
        @csrf
        <input type="hidden" name="item_id" value="{{ $course->id }}">
        <input type="hidden" name="item_type" value="course">
        <input type="hidden" name="sessions" value="1">
        <input type="hidden" name="price" value="{{ $prices['urgent'] }}">
        <button type="submit" class="w-full bg-[#5D9289] text-white py-3 rounded-xl font-bold flex justify-center items-center gap-2 hover:bg-[#4d7a72] transition shadow-sm border-2 border-transparent">
            <span>حصة <span class="text-red-300">مستعجلة</span> اليوم ( سعر الحصة {{ $prices['urgent'] }} ريال )</span>
        </button>
    </form>
    @endif
</div>
                        </ul>
                        <button class="w-full mt-8 py-4 bg-[#F1F5F9] text-[#4D8076] font-bold rounded-2xl hover:bg-[#4D8076] hover:text-white transition-colors">عرض التفاصيل</button>
                    </div>
                </div>
                @empty
                <div class="col-span-3 text-center py-16">
                    <p class="text-gray-500">لا توجد باقات متاحة حالياً</p>
                </div>
                @endforelse

            </div>
        </div>
    </section>

    <!-- باقي أقسام الصفحة (لماذا حصتك، التقييمات، خطوات التسجيل، الفوتر) -->
    <section class="py-20 bg-[#F8F9FA] px-6">
        <div class="container mx-auto">
            <h2 class="text-4xl font-black text-center mb-12 text-gray-800">لماذا منصة <span class="text-[#4D8076]">حصتك</span> الأفضل</h2>
            <!-- ... باقي المحتوى ... -->
        </div>
    </section>

    <!-- استمر في بقية الأقسام كما هي من صفحتك الأصلية -->
    <!-- ... -->

</body>
</html>
