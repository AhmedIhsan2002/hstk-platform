<footer class="bg-white border-t border-gray-100 pt-16 pb-8 px-6 md:px-20 mt-20">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-12 text-right">

        <div class="order-last md:order-first">
            <h3 class="font-black text-gray-800 mb-6">بيانات التواصل</h3>
            <p class="text-gray-400 text-xs mb-6 leading-relaxed">
                يمكنك متابعة أخبار منصة حصتك من خلال حسابات التواصل الاجتماعي للمنصة والتواصل من خلال البريد الإلكتروني:
            </p>
            <div class="space-y-3 mb-6">
                <div class="flex items-center justify-end gap-2 text-[#4D8076] font-bold text-sm">
                    <span>+966503565836</span>
                    <img src="https://img.icons8.com/color/24/whatsapp.png" class="w-5 h-5"/>
                </div>
                <div class="flex items-center justify-end gap-2 text-gray-600 text-sm font-bold">
                    <span>info@hstk.com</span>
                    <img src="https://img.icons8.com/color/24/gmail-new.png" class="w-5 h-5"/>
                </div>
            </div>
            <div class="flex justify-end gap-3 mb-8">
                <img src="https://img.icons8.com/ios-filled/24/4D8076/twitter.png" class="w-5 h-5 opacity-50 hover:opacity-100 transition"/>
                <img src="https://img.icons8.com/ios-filled/24/4D8076/instagram-new.png" class="w-5 h-5 opacity-50 hover:opacity-100 transition"/>
                <img src="https://img.icons8.com/ios-filled/24/4D8076/facebook-new.png" class="w-5 h-5 opacity-50 hover:opacity-100 transition"/>
                <img src="https://img.icons8.com/ios-filled/24/4D8076/tiktok.png" class="w-5 h-5 opacity-50 hover:opacity-100 transition"/>
            </div>
            <div class="flex justify-end gap-2 opacity-60 grayscale hover:grayscale-0 transition cursor-pointer">
                <img src="https://upload.wikimedia.org/wikipedia/commons/b/ba/Tabby_logo.svg" class="h-4"/>
                <img src="https://upload.wikimedia.org/wikipedia/commons/a/a4/Apple_Pay_logo.svg" class="h-4"/>
                <img src="https://img.icons8.com/color/48/visa.png" class="h-5"/>
                <img src="https://img.icons8.com/color/48/mastercard.png" class="h-5"/>
            </div>
        </div>

        <div>
            <h3 class="font-black text-gray-800 mb-6">روابط سريعة</h3>
            <ul class="space-y-3 text-gray-400 text-xs font-bold">
                <li><a href="{{ route('home') }}" class="hover:text-[#4D8076] transition">الصفحة الرئيسية</a></li>
                <li><a href="{{ route('login') }}" class="hover:text-[#4D8076] transition">تسجيل الدخول</a></li>
                <li><a href="{{ route('register') }}" class="hover:text-[#4D8076] transition">التسجيل للطلاب والطالبات</a></li>
                <li><a href="{{ route('teacher.register') }}" class="hover:text-[#4D8076] transition">التسجيل للمعلمين والمعلمات</a></li>
                <li><a href="{{ route('marketing.register') }}" class="hover:text-[#4D8076] transition">التسجيل كمسوق</a></li>
                <li><a href="#" class="hover:text-[#4D8076] transition">الاشتراكات</a></li>
            </ul>
        </div>

        <div>
            <h3 class="font-black text-gray-800 mb-6 invisible md:visible">عن المنصة</h3>
            <ul class="space-y-3 text-gray-400 text-xs font-bold">
                <li><a href="#" class="hover:text-[#4D8076] transition">حول المنصة</a></li>
                <li><a href="#" class="hover:text-[#4D8076] transition">تواصل معنا</a></li>
                <li><a href="#" class="hover:text-[#4D8076] transition">الأسئلة الشائعة</a></li>
                <li><a href="#" class="hover:text-[#4D8076] transition">كيف تعمل المنصة</a></li>
                <li><a href="#" class="hover:text-[#4D8076] transition">شروط وأحكام</a></li>
                <li><a href="#" class="hover:text-[#4D8076] transition">سياسة الخصوصية</a></li>
            </ul>
        </div>

        <div class="flex flex-col items-end">
             <a href="{{ route('home') }}">
        <!-- لوجو مؤقت إلى أن تجلب الصورة الأصلية -->
        <div class="bg-[#4D8076] text-white px-4 py-2 rounded-lg font-bold text-lg">
            حصتك
        </div>
    </a>
            <p class="text-gray-400 text-[10px] leading-relaxed text-right font-bold italic">
                المنصة العربية الأولى التي توفر أفضل المعلمين والمعلمات لتقديم الدروس الخاصة للطلاب والطالبات في منطقة الخليج العربي بأسعار منافسة...
            </p>
            <a href="#" class="text-[#4D8076] font-black text-xs mt-4 hover:underline">الإطلاع على المزيد</a>
        </div>
    </div>

    <div class="mt-16 pt-8 border-t border-gray-50 text-center text-gray-300 text-[10px]">
        Copyright © 2026 hstk.com | All Rights Reserved
    </div>
</footer>
