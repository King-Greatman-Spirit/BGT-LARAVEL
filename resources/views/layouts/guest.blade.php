<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('styles')
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-br from-brand-navy via-blue-950 to-brand-navy dark:from-gray-900 dark:via-gray-950 dark:to-gray-900">
            <div class="mb-4">
                <a href="/">
                    <img src="{{ asset('images/logo/logo.png') }}" alt="BGT Logo" class="h-16 w-auto" />
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-2 px-8 py-6 bg-white/95 dark:bg-gray-800/95 shadow-xl backdrop-blur-sm overflow-hidden sm:rounded-xl border-t-4 border-brand-orange">
                <!-- Brand accent line -->
                <div class="text-center mb-6">
                    <h2 class="text-xl font-bold text-brand-navy dark:text-white">Create Account</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Join BGT - Your trusted partner in energy solutions</p>
                </div>

                {{ $slot }}

                <!-- Footer -->
                <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 text-center">
                    <p class="text-xs text-gray-400 dark:text-gray-500">&copy; {{ date('Y') }} BGT. All rights reserved.</p>
                </div>
            </div>
        </div>
    </body>
</html>
