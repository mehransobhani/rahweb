<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'سیستم احراز هویت')</title>

    <!-- Tailwind CSS -->
    @vite('resources/css/app.css')


</head>
<body class="bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 min-h-screen">

<!-- کانتینر اصلی -->
<div class="container mx-auto px-4 py-8 md:py-16">
    <div class="max-w-md mx-auto  ">

        <!-- لوگو/برند -->
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-gray-800">@yield('header')</h1>
            <p class="text-gray-500 mt-2">@yield('subheader')</p>
        </div>

        <!-- کارت فرم -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="p-6 md:p-8">
                @yield('content')
            </div>
        </div>

        <!-- فوتر -->
        <div class="text-center mt-8 text-gray-500 text-sm">
            <p>© 2024 همه حقوق محفوظ است</p>
        </div>
    </div>
</div>

<!-- جاوااسکریپت اضافی در صورت نیاز -->
@stack('scripts')
</body>
</html>
