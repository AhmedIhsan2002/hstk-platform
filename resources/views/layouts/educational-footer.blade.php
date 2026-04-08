<footer class="bg-[#0a0a0a] text-white pt-20 pb-10 px-6 md:px-20 mt-10">
    <div class="container mx-auto grid grid-cols-1 md:grid-cols-3 gap-20 text-right">

        <div class="flex flex-col items-end">
            <a href="{{ route('home') }}">
        <!-- لوجو مؤقت إلى أن تجلب الصورة الأصلية -->
        <div class="bg-[#4D8076] text-white px-4 py-2 rounded-lg font-bold text-lg">
            حصتك
        </div>
    </a>
            <p class="text-gray-400 text-sm leading-relaxed mb-8 text-justify" style="direction: rtl;">
                المنصة العربية الأولى التي توفر أفضل المعلمين والمعلمات لتقديم الدروس الخاصة للطلاب والطالبات في منطقة الخليج العربي بأسعار منافسة وبأعلى معايير الجودة التعليمية.
            </p>
            <div class="flex gap-4">
                <img src="https://img.icons8.com/color/48/google-play.png" class="h-11 hover:scale-110 transition cursor-pointer"/>
                <img src="https://img.icons8.com/color/48/apple-app-store--v1.png" class="h-11 hover:scale-110 transition cursor-pointer"/>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-10">
            <div>
                <h4 class="font-black mb-8 text-xl text-[#4D8076]">عن حصتك</h4>
                <ul class="space-y-4 text-gray-400 text-sm font-medium">
                    <li><a href="{{ route('home') }}" class="hover:text-white transition cursor-pointer">الصفحة الرئيسية</a></li>
                    <li><a href="{{ route('register') }}" class="hover:text-white transition cursor-pointer">تسجيل الطلاب</a></li>
                    <li><a href="{{ route('teacher.register') }}" class="hover:text-white transition cursor-pointer">تسجيل المعلمين</a></li>
                    <li><a href="#" class="hover:text-white transition cursor-pointer">التسجيل كمسوق</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-black mb-8 text-xl text-[#4D8076]">المزيد</h4>
                <ul class="space-y-4 text-gray-400 text-sm font-medium">
                    <li><a href="#" class="hover:text-white transition cursor-pointer">حول المنصة</a></li>
                    <li><a href="#" class="hover:text-white transition cursor-pointer">تواصل معنا</a></li>
                    <li><a href="#" class="hover:text-white transition cursor-pointer">الأسئلة الشائعة</a></li>
                    <li><a href="#" class="hover:text-white transition cursor-pointer">سياسة الخصوصية</a></li>
                </ul>
            </div>
        </div>

        <div>
            <h4 class="font-black mb-8 text-xl text-[#4D8076]">تواصل معنا</h4>
            <div class="flex justify-end gap-4 mb-10">
                <div class="w-11 h-11 bg-gray-900 border border-gray-800 rounded-xl flex items-center justify-center hover:bg-[#4D8076] transition cursor-pointer shadow-lg">🐦</div>
                <div class="w-11 h-11 bg-gray-900 border border-gray-800 rounded-xl flex items-center justify-center hover:bg-[#4D8076] transition cursor-pointer shadow-lg">📷</div>
                <div class="w-11 h-11 bg-gray-900 border border-gray-800 rounded-xl flex items-center justify-center hover:bg-[#4D8076] transition cursor-pointer shadow-lg">📘</div>
            </div>
            <div class="flex justify-end gap-3 opacity-70">
                <img src="https://img.icons8.com/color/48/visa.png" class="h-7"/>
                <img src="https://img.icons8.com/color/48/mastercard.png" class="h-7"/>
                <img src="https://img.icons8.com/color/48/mada.png" class="h-7"/>
                <img src="https://upload.wikimedia.org/wikipedia/commons/b/ba/Tabby_logo.svg" class="h-4 mt-2 mr-2 grayscale invert"/>
            </div>
        </div>
    </div>
    <div class="text-center text-gray-600 text-xs mt-20 pt-8 border-t border-gray-900 tracking-wider">
        Copyright © 2026 <span class="text-gray-400">moalimy.com</span> _ All Rights Reserved
    </div>
</footer>
