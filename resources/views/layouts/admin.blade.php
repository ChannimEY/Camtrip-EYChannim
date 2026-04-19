<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Dashboard - {{ config('app.name', 'Cambodia Travel Explorer') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Poppins', sans-serif; }
        .custom-bg { background-color: #E8612A; }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-5px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        .sidebar-link { transition: all 0.2s ease; }
        .sidebar-link:hover { background: rgba(255,255,255,0.1); }
        .sidebar-link.active { background: rgba(255,255,255,0.2); border-left: 4px solid white; }
    </style>
    @yield('styles')
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-64 custom-bg min-h-screen fixed left-0 top-0 z-50">
            <div class="p-6">
                <div class="flex items-center space-x-2 mb-8">
                    <i class="fas fa-plane-departure text-white text-2xl"></i>
                    <span class="text-white font-bold text-xl">Admin Panel</span>
                </div>
                
                <nav class="space-y-2">
                    <a href="{{ route('admin.dashboard') }}" class="sidebar-link flex items-center space-x-3 text-white py-3 px-4 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-tachometer-alt w-5"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.users') }}" class="sidebar-link flex items-center space-x-3 text-white py-3 px-4 rounded-lg {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                        <i class="fas fa-users w-5"></i>
                        <span>Manage Users</span>
                    </a>
                    <a href="{{ route('admin.places') }}" class="sidebar-link flex items-center space-x-3 text-white py-3 px-4 rounded-lg {{ request()->routeIs('admin.places*') ? 'active' : '' }}">
                        <i class="fas fa-map-marker-alt w-5"></i>
                        <span>Manage Places</span>
                    </a>
                    <a href="{{ route('admin.places.create') }}" class="sidebar-link flex items-center space-x-3 text-white py-3 px-4 rounded-lg {{ request()->routeIs('admin.places.create') ? 'active' : '' }}">
                        <i class="fas fa-plus w-5"></i>
                        <span>Add New Place</span>
                    </a>
                </nav>
            </div>
            
            <div class="absolute bottom-0 left-0 right-0 p-6">
                <div class="border-t border-white/20 pt-4">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-white"></i>
                        </div>
                        <div>
                            <p class="text-white font-medium">{{ auth()->user()->name }}</p>
                            <p class="text-white/70 text-sm">Administrator</p>
                        </div>
                    </div>
                    <a href="{{ route('profile.show') }}" class="flex items-center space-x-2 text-white/70 hover:text-white transition py-2 mb-2">
                        <i class="fas fa-user"></i>
                        <span>My Profile</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center space-x-2 text-white/70 hover:text-white transition py-2">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 ml-64 p-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        // Mobile menu toggle (if needed)
    </script>
    @yield('scripts')
</body>
</html>
