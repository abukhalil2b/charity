<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(['resources/css/app.css','resources/css/app.js'])

    <title>Laravel</title>
</head>

<body class="dark:bg-black dark:text-white/50 bg-gradient-to-b from-white to-blue-200 h-screen flex items-center justify-center">
    @if (Route::has('login'))
    <div class="">
        @auth
        <a href="{{ url('/dashboard') }}" class="rounded-md px-3 py-2 text-blue-800 ring-1 ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#FF2D20] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white">
            Dashboard
        </a>
        @else
        <a href="{{ route('login') }}" class="rounded-md px-3 py-2 text-blue-800 ring-1 ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#FF2D20] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white">
            Log in
        </a>

        @if (Route::has('register'))
        <a href="{{ route('register') }}" class="rounded-md px-3 py-2 text-blue-800 ring-1 ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#FF2D20] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white">
            Register
        </a>
        @endif
        @endauth
    </div>
    @endif
</body>

</html>