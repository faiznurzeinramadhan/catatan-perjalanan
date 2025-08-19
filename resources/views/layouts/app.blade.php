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
    
    <style>
        /* Custom scrollbar untuk dark theme */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #1f2937;
        }
        ::-webkit-scrollbar-thumb {
            background: #4b5563;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #6b7280;
        }
    </style>
</head>
<body class="font-sans antialiased bg-gradient-to-br from-gray-900 via-gray-800 to-black min-h-screen">
    <div class="min-h-screen">
        @include('layouts.navigation')

        @if (isset($header))
            <header>
                {{ $header }}
            </header>
        @endif

        <main class="relative">
            <!-- Background Pattern (Optional) -->
            <div class="absolute inset-0 opacity-5 pointer-events-none">
                <div class="absolute inset-0" style="background-image: 
                    radial-gradient(circle at 25px 25px, rgba(99, 102, 241, 0.2) 2px, transparent 0),
                    radial-gradient(circle at 75px 75px, rgba(34, 197, 94, 0.2) 2px, transparent 0);
                    background-size: 100px 100px;">
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="relative z-10">
                {{ $slot }}
            </div>
        </main>
    </div>

    <!-- Optional: Background Particles Animation -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden z-0">
        <div class="absolute top-1/4 left-1/4 w-2 h-2 bg-cyan-400/20 rounded-full animate-pulse"></div>
        <div class="absolute top-3/4 right-1/4 w-1 h-1 bg-purple-400/20 rounded-full animate-ping" style="animation-delay: 1s;"></div>
        <div class="absolute top-1/2 left-3/4 w-1.5 h-1.5 bg-emerald-400/20 rounded-full animate-pulse" style="animation-delay: 2s;"></div>
        <div class="absolute bottom-1/4 left-1/2 w-1 h-1 bg-orange-400/20 rounded-full animate-ping" style="animation-delay: 3s;"></div>
    </div>
</body>
</html>