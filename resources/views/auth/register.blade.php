@extends('layouts.app')

@section('title', 'تسجيل الطلاب والطالبات - حصتك')

@section('content')
<div class="min-h-screen flex flex-col md:flex-row">

    <!-- الجزء الأيمن - الصورة -->
    <div class="hidden md:flex md:w-1/2 bg-white items-center justify-center p-12">
        <div class="max-w-md text-center">
            <img src="https://img.freepik.com/free-vector/happy-students-reading-books-stack_74855-5285.jpg" alt="education illustration" class="w-full h-auto mb-8">
            <div class="flex justify-center gap-4 opacity-30">
                <span class="text-4xl">✨</span>
                <span class="text-4xl">📚</span>
                <span class="text-4xl">🎓</span>
            </div>
        </div>
    </div>

    <!-- الجزء الأيسر - نموذج التسجيل -->
    <div class="w-full md:w-1/2 flex flex-col items-center justify-center p-6 md:p-16">
        <div class="w-full max-w-lg bg-white md:bg-transparent p-8 md:p-0 rounded-3xl shadow-lg md:shadow-none">

            <h1 class="text-2xl font-black text-center mb-8 text-gray-800">التسجيل للطلاب والطالبات</h1>

            <!-- أزرار التسجيل السريع -->
            <div class="space-y-3 mb-8">
                <a href="{{ route('auth.google') }}" class="w-full border border-gray-300 py-3 rounded-lg flex items-center justify-center gap-3 hover:bg-gray-50 transition font-bold text-gray-600">
                    <img src="https://img.icons8.com/color/24/000000/google-logo.png" class="w-5 h-5"/>
                    المتابعة باستخدام جوجل
                </a>
                <a href="{{ route('auth.apple') }}" class="w-full bg-black text-white py-3 rounded-lg flex items-center justify-center gap-3 hover:bg-gray-900 transition font-bold">
                    <img src="https://img.icons8.com/ios-filled/24/ffffff/apple-logo.png" class="w-5 h-5"/>
                    المتابعة باستخدام آبل
                </a>
            </div>

            <!-- خط فاصل -->
            <div class="relative flex items-center justify-center mb-8">
                <div class="flex-grow border-t border-gray-200"></div>
                <span class="px-4 text-xs text-gray-400 bg-white md:bg-gray-50">نأمل تعبئة الحقول وإكمال عملية التسجيل</span>
                <div class="flex-grow border-t border-gray-200"></div>
            </div>

            <!-- نموذج التسجيل -->
            <form method="POST" action="{{ route('register') }}" class="space-y-4 text-right">
                @csrf

                <!-- الاسم -->
                <div>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="يرجى إدخال الإسم"
                           class="w-full p-4 bg-gray-50 border border-gray-100 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#4D8076] transition @error('name') border-red-500 @enderror"
                           required autofocus>
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- المرحلة والصف -->
                <div class="grid grid-cols-2 gap-4">
                    <select name="stage" class="w-full p-4 bg-gray-50 border border-gray-100 rounded-xl focus:outline-none text-gray-500 @error('stage') border-red-500 @enderror">
                        <option value="">المرحلة الدراسية</option>
                        <option value="primary">الابتدائي</option>
                        <option value="middle">المتوسط</option>
                        <option value="secondary">الثانوي</option>
                    </select>

                    <select name="grade" class="w-full p-4 bg-gray-50 border border-gray-100 rounded-xl focus:outline-none text-gray-500 @error('grade') border-red-500 @enderror">
                        <option value="">اختر الصف الدراسي</option>
                        <option value="1">الصف الأول</option>
                        <option value="2">الصف الثاني</option>
                        <option value="3">الصف الثالث</option>
                    </select>
                </div>
                @error('stage')
                    <p class="text-red-500 text-xs">{{ $message }}</p>
                @enderror

                <!-- البريد الإلكتروني -->
                <div>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="يرجى إدخال البريد الإلكتروني"
                           class="w-full p-4 bg-gray-50 border border-gray-100 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#4D8076] transition @error('email') border-red-500 @enderror"
                           required>
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <input type="email" name="email_confirmation" placeholder="إعادة إدخال البريد الإلكتروني"
                           class="w-full p-4 bg-gray-50 border border-gray-100 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#4D8076] transition">
                </div>

                <!-- رقم الجوال -->
                <div class="flex gap-2">
                    <select name="country_code" class="w-1/4 p-4 bg-gray-50 border border-gray-100 rounded-xl focus:outline-none">
                        <option value="966">🇸🇦 +966</option>
                    </select>
                    <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="يرجى إدخال رقم الجوال"
                           class="w-3/4 p-4 bg-gray-50 border border-gray-100 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#4D8076] transition @error('phone') border-red-500 @enderror"
                           required>
                </div>
                @error('phone')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror

                <!-- المنطقة الزمنية -->
                <div>
                    <select name="timezone" class="w-full p-4 bg-gray-50 border border-gray-100 rounded-xl focus:outline-none text-gray-500">
                        <option value="+03:00">المملكة العربية السعودية (+03:00)</option>
                    </select>
                </div>

                <!-- كلمة المرور -->
                <div class="relative">
                    <input type="password" name="password" placeholder="يرجى إدخال كلمة المرور"
                           class="w-full p-4 bg-gray-50 border border-gray-100 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#4D8076] transition @error('password') border-red-500 @enderror"
                           required>
                    <span class="absolute left-4 top-4 text-gray-400 cursor-pointer" onclick="togglePassword('password')">👁️</span>
                </div>
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror

                <!-- تأكيد كلمة المرور -->
                <div class="relative">
                    <input type="password" name="password_confirmation" placeholder="تأكيد كلمة المرور"
                           class="w-full p-4 bg-gray-50 border border-gray-100 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#4D8076] transition"
                           required>
                    <span class="absolute left-4 top-4 text-gray-400 cursor-pointer" onclick="togglePassword('password_confirmation')">👁️</span>
                </div>

                <!-- الموافقة على الشروط -->
                <div class="flex items-start gap-2 py-2">
                    <input type="checkbox" name="terms" class="mt-1 accent-[#4D8076]" required>
                    <label class="text-[10px] text-gray-500 leading-relaxed">
                        بالضغط على "تسجيل"، فإنك توافق على شروط استخدام منصة حصتك وتقر بأنك قرأت سياسة الخصوصية، كما توافق أيضاً على تلقي وسائل التواصل الإلكتروني أو المكالمات أو الرسائل النصية القصيرة من منصة حصتك، إلى البريد الإلكتروني والجوال الذي قدمته وذلك للأغراض الإعلانية أو لتوفير الموافقة على تلقي الرسائل التسويقية، ليست شرطاً لاستخدام خدمات منصة حصتك، أنت تدرك أنه يمكنك إلغاء الاشتراك من خلال إرسال طلب لإدارة منصة حصتك.
                    </label>
                </div>
                @error('terms')
                    <p class="text-red-500 text-xs">{{ $message }}</p>
                @enderror

                <!-- زر التسجيل -->
                <button type="submit" class="w-full bg-[#4D8076] text-white py-4 rounded-xl font-bold text-lg hover:bg-[#3d665e] transition shadow-lg shadow-green-100">
                    تسجيل
                </button>
            </form>

            <!-- روابط إضافية -->
            <div class="mt-8 text-center space-y-2">
                <p class="text-gray-500 text-sm">إذا كنت مسجلاً مسبقاً، يمكنك الدخول مباشرة للمنصة من خلال الضغط على <a href="{{ route('login') }}" class="text-[#4D8076] font-bold underline">تسجيل الدخول</a></p>
                <p class="text-sm"><a href="{{ route('teacher.register') }}" class="text-[#4D8076] font-bold underline">التسجيل كمعلم أو معلمة</a></p>
            </div>

        </div>
    </div>
</div>

<script>
    function togglePassword(fieldId) {
        const field = document.querySelector(`input[name="${fieldId}"]`);
        const type = field.getAttribute('type') === 'password' ? 'text' : 'password';
        field.setAttribute('type', type);
    }
</script>
@endsection
