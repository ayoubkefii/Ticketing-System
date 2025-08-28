<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>TixFlow • Sign in</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            @keyframes aurora { 0%{background-position:0% 50%} 50%{background-position:100% 50%} 100%{background-position:0% 50%} }
            @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-8px)} }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <!-- animated backdrop -->
        <div class="fixed inset-0 -z-10 overflow-hidden">
            <div class="absolute inset-0 bg-[linear-gradient(120deg,#0ea5e9,40%,#2563eb,60%,#60a5fa)] bg-[length:200%_200%] animate-[aurora_16s_ease-in-out_infinite] opacity-20"></div>
            <div class="absolute -top-32 -left-32 h-[28rem] w-[28rem] rounded-full bg-blue-400/25 blur-3xl animate-[float_9s_ease-in-out_infinite]"></div>
            <div class="absolute -bottom-32 -right-24 h-[30rem] w-[30rem] rounded-full bg-sky-300/25 blur-3xl animate-[float_11s_ease-in-out_infinite]" style="animation-delay:.8s"></div>
        </div>

        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            <div class="mb-4">
                <a href="/" class="flex items-center gap-3 group">
                    <span class="inline-flex w-12 h-12 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-600 to-sky-400 text-white shadow-xl shadow-blue-600/30 group-hover:scale-105 transition">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor"><path d="M4 6h16v2H4zM6 10h12v9a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1v-9z"/></svg>
                    </span>
                    <span class="text-xl font-semibold bg-clip-text text-transparent bg-[linear-gradient(90deg,#1d4ed8,#60a5fa,#1d4ed8)] bg-[length:200%_200%] animate-[aurora_10s_linear_infinite]">TixFlow</span>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-6 bg-white/80 backdrop-blur shadow-xl ring-1 ring-white/60 sm:rounded-2xl">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
