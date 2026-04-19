@extends('layouts.admin')

@section('content')
<div class="mb-8">
    <h1 class="text-4xl font-bold text-gray-800 mb-2">Admin Dashboard</h1>
    <p class="text-gray-500">System overview and statistics</p>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Users</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ $totalUsers }}</h3>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                <i class="fas fa-users text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Places</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ $totalPlaces }}</h3>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                <i class="fas fa-map-marker-alt text-purple-600 text-xl"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Reviews</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ \App\Models\Review::count() }}</h3>
            </div>
            <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                <i class="fas fa-star text-yellow-600 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <a href="{{ route('admin.users') }}" class="bg-white rounded-2xl shadow-lg p-6 card-hover">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                <i class="fas fa-users text-blue-600 text-xl"></i>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-gray-800">Manage Users</h3>
                <p class="text-gray-500 text-sm">View, edit, and delete users</p>
            </div>
        </div>
    </a>
    <a href="{{ route('admin.places') }}" class="bg-white rounded-2xl shadow-lg p-6 card-hover">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mr-4">
                <i class="fas fa-list text-purple-600 text-xl"></i>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-gray-800">Manage Places</h3>
                <p class="text-gray-500 text-sm">View, edit, and delete places</p>
            </div>
        </div>
    </a>
    <a href="{{ route('admin.places.create') }}" class="bg-white rounded-2xl shadow-lg p-6 card-hover">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-4">
                <i class="fas fa-plus text-green-600 text-xl"></i>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-gray-800">Add New Place</h3>
                <p class="text-gray-500 text-sm">Create a new tourist destination</p>
            </div>
        </div>
    </a>
</div>

<!-- Popular Places -->
<div class="bg-white rounded-2xl shadow-lg p-6">
    <h3 class="text-xl font-bold text-gray-800 mb-6">Popular Places</h3>
    <div class="space-y-4">
        @forelse($popularPlaces as $place)
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                <div class="flex items-center">
                    @if($place->images->first())
                        <img src="{{ $place->images->first()->image_url }}" alt="{{ $place->name }}" 
                            class="w-12 h-12 object-cover rounded-lg mr-4">
                    @else
                        <div class="w-12 h-12 bg-gradient-to-r from-purple-400 to-indigo-500 rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-image text-white"></i>
                        </div>
                    @endif
                    <div>
                        <h4 class="font-semibold text-gray-800">{{ $place->name }}</h4>
                        <p class="text-sm text-gray-500">{{ $place->province }}</p>
                    </div>
                </div>
                <div class="flex items-center">
                    <span class="text-gray-600 mr-4">{{ $place->reviews_count }} reviews</span>
                    <a href="{{ route('admin.places.edit', $place) }}" class="text-purple-600 hover:text-purple-700">
                        <i class="fas fa-edit"></i>
                    </a>
                </div>
            </div>
        @empty
            <p class="text-gray-500 text-center py-4">No places yet</p>
        @endforelse
    </div>
</div>
@endsection
