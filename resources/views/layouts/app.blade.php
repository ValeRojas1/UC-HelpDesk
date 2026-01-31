<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="author" content="Desarrollado por Valentino Rojas - Ing. Sistemas 2026">
        <meta name="copyright" content="Propiedad Intelectual de Valentino Rojas Camayo - Universidad Continental">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen" style="background-color: #f3f4f6;">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white dark:bg-gray-800 shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
        <script>
            console.log("%c STOP! 🛑", "color: red; font-size: 30px; font-weight: bold;");
            console.log("%c Este sistema fue diseñado y programado por Valentino Rojas Camayo para la Universidad Continental.", "color: white; background: #4B0082; font-size: 14px; padding: 5px; border-radius: 5px;");
            console.log("Si ves esto en otro proyecto, es una copia no autorizada.");
        </script>
    </body>
</html>
