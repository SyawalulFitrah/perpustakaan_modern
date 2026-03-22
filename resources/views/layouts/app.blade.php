<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'LibSys PSDKU') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body {
                font-family: 'Plus Jakarta Sans', sans-serif !important;
                background-color: #f8fafc;
            }

            /* Animasi Halus untuk Semua Elemen */
            * {
                transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            }

            /* Efek Modern Card */
            .modern-card {
                border-radius: 1.25rem;
                border: 1px solid rgba(255, 255, 255, 0.3);
                background: rgba(255, 255, 255, 0.8);
                backdrop-filter: blur(12px);
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
            }

            .modern-card:hover {
                transform: translateY(-4px);
                box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            }

            /* Custom Scrollbar */
            ::-webkit-scrollbar {
                width: 6px;
            }
            ::-webkit-scrollbar-track {
                background: #f1f1f1;
            }
            ::-webkit-scrollbar-thumb {
                background: #cbd5e1;
                border-radius: 10px;
            }
            ::-webkit-scrollbar-thumb:hover {
                background: #6366f1;
            }

            /* Navigasi Overlay Fix */
            .sticky-nav {
                backdrop-filter: blur(8px);
                background-color: rgba(255, 255, 255, 0.8) !important;
            }
        </style>
    </head>
    <body class="font-sans antialiased text-gray-900">
        <div class="min-h-screen">
            <div class="sticky-nav">
                @include('layouts.navigation')
            </div>

            @isset($header)
                <header class="bg-white/50 backdrop-blur-sm border-b border-gray-100">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        <div class="flex items-center space-x-2">
                             <div class="h-8 w-1 bg-indigo-600 rounded-full"></div>
                             <div class="text-2xl font-extrabold tracking-tight text-gray-900">
                                {{ $header }}
                             </div>
                        </div>
                    </div>
                </header>
            @endisset

            <main class="animate-fade-in">
                {{ $slot }}
            </main>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </body>
</html>
