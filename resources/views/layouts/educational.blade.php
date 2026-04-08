<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'حصتك التعليمية')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; background-color: #fcfcfc; }
        .video-card:hover .play-btn {
            transform: scale(1.1);
            background-color: #4D8076;
            color: white;
            box-shadow: 0 0 20px rgba(77, 128, 118, 0.4);
        }
        .video-card img { transition: transform 0.5s ease; }
        .video-card:hover img { transform: scale(1.05); }
        @stack('styles')
    </style>
</head>
<body>

    @include('layouts.educational-header')

    <main>
        @yield('content')
    </main>

    @include('layouts.educational-footer')

    <!-- WhatsApp Button (نفس الأيقونة) -->
<a href="https://wa.me/{{ config('whatsapp.number') }}?text={{ urlencode(config('whatsapp.message')) }}"
   target="_blank"

   class="fixed bottom-8 left-8 bg-[#25D366] p-4 rounded-full shadow-2xl cursor-pointer hover:scale-110 transition-transform z-50">
    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="white" viewBox="0 0 24 24">
        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.246 2.248 3.484 5.232 3.484 8.412-.003 6.557-5.338 11.892-11.893 11.892-1.997-.001-3.951-.5-5.688-1.448l-6.309 1.656zm6.29-4.143c1.589.943 3.503 1.441 5.451 1.442 5.566 0 10.091-4.523 10.091-10.088s-4.525-10.089-10.092-10.089c-2.699 0-5.237 1.051-7.144 2.96s-2.959 4.444-2.959 7.143c0 1.9.482 3.75 1.396 5.38l-1.011 3.693 3.769-.989z"/>
    </svg>
</a>

    @stack('scripts')
</body>
</html>
