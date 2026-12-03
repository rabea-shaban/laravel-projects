<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel App') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-50 flex items-center justify-center">

    <main class="w-full max-w-lg px-6 text-center">

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-10">

            <div class="mb-6">
                <h1 class="text-4xl font-bold text-gray-900">
                    {{ config('app.name', 'Laravel App') }}
                </h1>

                <p class="text-gray-500 mt-3">
                    Welcome to our application.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">

                @if (Route::has('login'))
                @auth
                <a href="{{ url('/dashboard') }}"
                    class="w-full sm:w-auto px-6 py-3 bg-gray-900 text-white rounded-lg hover:bg-gray-700 transition">
                    Dashboard
                </a>
                @else
                <a href="{{ route('login') }}"
                    class="w-full sm:w-auto px-6 py-3 bg-gray-900 text-white rounded-lg hover:bg-gray-700 transition">
                    Login
                </a>

                @if (Route::has('register'))
                <a href="{{ route('register') }}"
                    class="w-full sm:w-auto px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                    Register
                </a>
                @endif
                @endauth
                @endif

            </div>

            <p class="mt-8 text-sm text-gray-400">
                Powered by Laravel {{ app()->version() }}
            </p>

        </div>

    </main>

</body>

</html>