@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-4xl font-bold text-gray-800 mb-2">My Profile</h1>
    <p class="text-gray-500">View and manage your account information</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Main Profile Card -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-lg p-8 mb-8">
            <div class="flex items-center justify-between mb-8">
                <div class="flex items-center">
                    <div class="w-24 h-24 bg-gradient-to-r from-primary-400 to-indigo-500 rounded-full flex items-center justify-center mr-6">
                        <span class="text-white font-bold text-4xl">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">{{ $user->name }}</h2>
                        <p class="text-gray-500">{{ $user->email }}</p>
                        @if($user->hasRole('admin'))
                            <span class="inline-block mt-2 bg-red-100 text-red-600 px-3 py-1 rounded-full text-sm font-medium">
                                <i class="fas fa-shield-alt mr-1"></i> Administrator
                            </span>
                        @else
                            <span class="inline-block mt-2 bg-green-100 text-green-600 px-3 py-1 rounded-full text-sm font-medium">
                                <i class="fas fa-user mr-1"></i> User
                            </span>
                        @endif
                    </div>
                </div>
                @if(!$user->hasRole('admin'))
                <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Are you sure you want to logout?')">
                    @csrf
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg font-semibold transition">
                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                    </button>
                </form>
                @endif
            </div>

            <div class="border-t border-gray-200 pt-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Account Information</h3>
                <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    @if(session('success'))
                        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
                        @error('name')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
                        @error('email')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Member Since</label>
                        <p class="text-gray-600">{{ $user->created_at->format('F j, Y') }}</p>
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="bg-gradient-to-r from-primary-600 to-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:from-primary-700 hover:to-indigo-700 transition">
                            <i class="fas fa-save mr-2"></i> Update Profile
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Sidebar Stats -->
    <div class="lg:col-span-1">
        <!-- Stats Card -->
        <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Your Statistics</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between p-4 bg-primary-50 rounded-xl">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-heart text-primary-600"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Favorites</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $stats['favorites_count'] }}</p>
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-between p-4 bg-green-50 rounded-xl">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-star text-green-600"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Reviews</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $stats['reviews_count'] }}</p>
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-between p-4 bg-blue-50 rounded-xl">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-suitcase text-blue-600"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Trips</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $stats['trips_count'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Quick Actions</h3>
            <div class="space-y-3">
                <a href="{{ route('explore') }}" class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                    <div class="flex items-center">
                        <i class="fas fa-search text-primary-600 mr-3"></i>
                        <span class="font-medium text-gray-700">Explore Places</span>
                    </div>
                    <i class="fas fa-chevron-right text-gray-400"></i>
                </a>

                <a href="{{ route('favorites.index') }}" class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                    <div class="flex items-center">
                        <i class="fas fa-heart text-red-500 mr-3"></i>
                        <span class="font-medium text-gray-700">My Favorites</span>
                    </div>
                    <i class="fas fa-chevron-right text-gray-400"></i>
                </a>

                <a href="{{ route('trips.index') }}" class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                    <div class="flex items-center">
                        <i class="fas fa-suitcase text-blue-500 mr-3"></i>
                        <span class="font-medium text-gray-700">My Trips</span>
                    </div>
                    <i class="fas fa-chevron-right text-gray-400"></i>
                </a>

                @if(auth()->user()->hasRole('admin'))
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-between p-3 bg-red-50 rounded-lg hover:bg-red-100 transition">
                        <div class="flex items-center">
                            <i class="fas fa-tachometer-alt text-red-600 mr-3"></i>
                            <span class="font-medium text-gray-700">Admin Dashboard</span>
                        </div>
                        <i class="fas fa-chevron-right text-gray-400"></i>
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
