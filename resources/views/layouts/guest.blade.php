@props(['bannerImage' => asset('images/banner/seven.jpg')])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('styles')
    </head>
    <body class="font-sans antialiased bg-brand-navy">

        <div class="min-h-screen flex">

            <!-- LEFT PANEL -->
            <div class="hidden lg:flex lg:w-[65%] relative overflow-hidden border-r-3 border-brand-orange">

                <img src="{{ $bannerImage }}" class="absolute inset-0 w-full h-full object-cover" alt="BGT">

                <div class="absolute inset-0 bg-brand-navy/20"></div>

                <div class="relative z-10 flex flex-col justify-start px-16 pt-16 text-white max-w-xl h-full">
                    <img src="{{ asset('images/logo/logo.png') }}" class="h-16 w-fit mb-4" alt="Logo">
                    <h1 class="text-3xl font-bold leading-tight">
                        Building Tomorrow,<br>
                        Today.
                    </h1>
                </div>

            </div>

            <!-- RIGHT SIDE (dark card look) -->
            <div class="w-full lg:w-[35%] bg-[#0b1220] flex items-center justify-center px-8 py-10 overflow-y-auto">

                <div class="w-full max-w-md">

                    <!-- Mobile Logo -->
                    <div class="flex justify-center mb-8 lg:hidden">
                        <img src="{{ asset('images/logo/logo.png') }}" class="h-14" alt="">
                    </div>

                    {{ $slot }}

                    <div class="mt-10 border-t border-white/10 pt-6 text-center">
                        <p class="text-sm text-white/30">
                            © {{ date('Y') }} BGT. All rights reserved.
                        </p>
                    </div>
                </div>

            </div>

        </div>

    </body>
</html>