<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'لوحة التحكم - حصتك')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; background-color: #f8f9fa; }
    </style>
</head>
<body>
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-[#2C3E50] text-white p-6">
            <h2 class="text-2xl font-black mb-8 text-center">حصتك</h2>
            <nav class="space-y-3">
                <a href="{{ route('admin.dashboard') }}" class="block p-3 rounded-lg hover:bg-[#34495E] transition">📊 الرئيسية</a>
                <a href="{{ route('admin.orders') }}" class="block p-3 rounded-lg hover:bg-[#34495E] transition">📦 الطلبات</a>
                <a href="{{ route('admin.courses') }}" class="block p-3 rounded-lg hover:bg-[#34495E] transition">📚 الباقات</a>
                <a href="{{ route('admin.videos') }}" class="block p-3 rounded-lg hover:bg-[#34495E] transition">🎥 الفيديوهات</a>
                <a href="{{ route('admin.users') }}" class="block p-3 rounded-lg hover:bg-[#34495E] transition">👥 المستخدمين</a>
                <a href="{{ route('home') }}" class="block p-3 rounded-lg hover:bg-[#34495E] transition mt-8">🔙 العودة للموقع</a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 overflow-y-auto p-8">
            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-4 rounded-xl mb-6">{{ session('success') }}</div>
            @endif
            @yield('content')
        </div>
    </div>
</body>
</html>
