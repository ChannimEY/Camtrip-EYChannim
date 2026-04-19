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
        body { font-family: 'Poppins', sans-serif; }
        .custom-bg { background-color: #E8612A; }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-5px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        .star-rating { color: #fbbf24; }
        .favorite-btn { transition: all 0.2s ease; }
        .favorite-btn:hover { transform: scale(1.1); }
        .favorite-btn.active { color: #ef4444; }
        .dropdown-menu { display: none; }
        .dropdown:hover .dropdown-menu { display: block; }
    </style>
    @yield('styles')
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Navigation -->
    <nav class="custom-bg shadow-lg sticky top-0 z-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2">
                        <i class="fas fa-plane-departure text-white text-2xl"></i>
                        <span class="text-white font-bold text-xl">CamTrip</span>
                    </a>
                </div>

                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-white hover:text-gray-200 transition">Home</a>
                    <a href="{{ route('explore') }}" class="text-white hover:text-gray-200 transition">Explore</a>
                    <a href="{{ route('about') }}" class="text-white hover:text-gray-200 transition">About</a>
                    <a href="{{ route('contact') }}" class="text-white hover:text-gray-200 transition">Contact</a>
                </div>

                <div class="flex items-center space-x-4">
                    @auth
                        <div class="relative dropdown">
                            <button class="flex items-center space-x-2 text-white hover:text-gray-200 transition">
                                <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user"></i>
                                </div>
                                <span class="hidden md:block">{{ auth()->user()->name }}</span>
                                <i class="fas fa-chevron-down text-xs"></i>
                            </button>
                            <div class="dropdown-menu absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2">
                                <a href="{{ route('favorites.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-heart mr-2"></i> Favorites
                                </a>
                                <a href="{{ route('trips.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-suitcase mr-2"></i> My Trips
                                </a>
                                <a href="{{ route('profile.show') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-id-card mr-2"></i> My Profile
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-white hover:text-gray-200 transition">Login</a>
                        <a href="{{ route('register') }}" class="bg-white text-orange-600 px-4 py-2 rounded-lg font-medium hover:bg-gray-100 transition">
                            Register
                        </a>
                    @endauth
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-btn" class="text-white hover:text-gray-200">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-orange-600">
            <div class="px-4 py-3 space-y-3">
                <a href="{{ route('home') }}" class="block text-white hover:text-gray-200">Home</a>
                <a href="{{ route('explore') }}" class="block text-white hover:text-gray-200">Explore</a>
                <a href="{{ route('about') }}" class="block text-white hover:text-gray-200">About</a>
                <a href="{{ route('contact') }}" class="block text-white hover:text-gray-200">Contact</a>
                @auth
                    <a href="{{ route('favorites.index') }}" class="block text-white hover:text-gray-200">Favorites</a>
                    <a href="{{ route('trips.index') }}" class="block text-white hover:text-gray-200">My Trips</a>
                    <a href="{{ route('profile.show') }}" class="block text-white hover:text-gray-200">My Profile</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block text-white hover:text-gray-200">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block text-white hover:text-gray-200">Login</a>
                    <a href="{{ route('register') }}" class="block text-white hover:text-gray-200">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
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

    <!-- Footer -->
    <footer class="bg-gray-700 text-white mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <i class="fas fa-plane-departure text-2xl"></i>
                        <span class="font-bold text-xl">CamTrip</span>
                    </div>
                    <p class="text-gray-400">Discover the beauty of Cambodia through our comprehensive travel platform.</p>
                </div>
                <div>
                    <h3 class="font-semibold mb-4">Quick Links</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition">Home</a></li>
                        <li><a href="{{ route('explore') }}" class="hover:text-white transition">Explore</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-white transition">About Us</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white transition">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-semibold mb-4">Popular Destinations</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white transition">Angkor Wat</a></li>
                        <li><a href="#" class="hover:text-white transition">Phnom Penh</a></li>
                        <li><a href="#" class="hover:text-white transition">Siem Reap</a></li>
                        <li><a href="#" class="hover:text-white transition">Sihanoukville</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-semibold mb-4">Connect With Us</h3>
    
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition text-xl"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition text-xl"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition text-xl"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition text-xl"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            

            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; {{ date('Y') }} Cambodia Travel Explorer. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });

        // Dropdown toggle
        const dropdown = document.querySelector('.dropdown');
        dropdown.addEventListener('click', function() {
            const menu = this.querySelector('.dropdown-menu');
            menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
        });
    </script>
    @yield('scripts')
</body>
</html>
