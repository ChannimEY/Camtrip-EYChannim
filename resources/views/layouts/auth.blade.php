<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Cambodia Travel Explorer') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Poppins', sans-serif; font-size: 16px; margin: 0; padding: 0; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Poppins', sans-serif; font-weight: 600; }
        p, span, div, a, li, input, textarea, select { font-family: 'Poppins', sans-serif; }
        .bg-primary { background-color: #E8612A; }
        .bg-primary-hover:hover { background-color: #D5541F; }
        .bg-secondary { background-color: #1A1A1A; }
        .bg-secondary-hover:hover { background-color: #333333; }
        .text-primary { color: #E8612A; }
        .text-secondary { color: #1A1A1A; }
        .border-primary { border-color: #E8612A; }
        .ring-primary:focus { --tw-ring-color: #E8612A; }
    </style>
    @yield('styles')
</head>
<body class="min-h-screen">
    <!-- Auth Page Header with Logo -->
    <div class="fixed top-0 left-0 right-0 z-50 p-4">
        <a href="{{ route('home') }}" class="flex items-center space-x-2 text-white">
            <i class="fas fa-plane-departure text-3xl text-primary"></i>
            <span class="font-bold text-2xl">CamTrip</span>
        </a>
    </div>

    <!-- Main Content -->
    <main class="min-h-screen">
        @yield('content')
    </main>
</body>
</html>