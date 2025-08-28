<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>TixFlow</title>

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
    <body class="font-sans antialiased">
        <!-- Animated backdrop -->
        <div class="fixed inset-0 -z-10 overflow-hidden">
            <div class="absolute inset-0 bg-[linear-gradient(120deg,#0ea5e9,40%,#2563eb,60%,#60a5fa)] bg-[length:200%_200%] animate-[aurora_16s_ease-in-out_infinite] opacity-10"></div>
            <div class="absolute -top-32 -left-32 h-[28rem] w-[28rem] rounded-full bg-blue-400/20 blur-3xl animate-[float_9s_ease-in-out_infinite]"></div>
            <div class="absolute -bottom-32 -right-24 h-[30rem] w-[30rem] rounded-full bg-sky-300/20 blur-3xl animate-[float_11s_ease-in-out_infinite]" style="animation-delay:.8s"></div>
        </div>

        <div class="min-h-screen">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white/70 backdrop-blur ring-1 ring-white/60">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="py-4">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
