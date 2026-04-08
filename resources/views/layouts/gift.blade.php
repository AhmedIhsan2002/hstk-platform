<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'باقات الهدايا - حصتك')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; background-color: #f8f9fa; }
        .gift-header {
            background: linear-gradient(rgba(77, 128, 118, 0.8), rgba(77, 128, 118, 0.8)),
                        url('https://img.freepik.com/free-photo/top-view-wrapped-gifts-with-copy-space_23-2148310344.jpg');
            background-size: cover; background-position: center; height: 120px;
        }
        .card-option { border: 2px solid #e5e7eb; transition: 0.3s; cursor: pointer; position: relative; }
        .card-option.active { border-color: #4D8076; background-color: #F0F7F5; }
        .card-option.active::after { content: '✓'; position: absolute; top: -10px; left: -10px; background: #E68A6E; color: white; width: 24px; height: 24px; border-radius: 5px; display: flex; justify-content: center; align-items: center; font-size: 12px; }
        .input-group label { display: block; font-weight: bold; font-size: 13px; color: #333; margin-bottom: 8px; }
        .custom-input { width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; outline: none; transition: 0.3s; }
        .custom-input:focus { border-color: #4D8076; box-shadow: 0 0 5px rgba(77,128,118,0.2); }
        @stack('styles')
    </style>
</head>
<body>

    @yield('content')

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
