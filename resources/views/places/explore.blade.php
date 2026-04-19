@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-4xl font-bold text-gray-800 mb-2">Explore Destinations</h1>
    <p class="text-gray-500">Discover amazing places across Cambodia</p>
</div>

<!-- Search and Filter Section -->
<div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
    <form action="{{ route('explore') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-search text-gray-400"></i>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" 
                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
                    placeholder="Search places...">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Province</label>
            <select name="province" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition">
                <option value="">All Provinces</option>
                @foreach($provinces as $province)
                    <option value="{{ $province }}" {{ request('province') == $province ? 'selected' : '' }}>
                        {{ $province }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
            <select name="category" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition">
                <option value="">All Categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                        {{ $category }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="md:col-span-4 flex gap-4">
            <button type="submit" class="flex-1 bg-gradient-to-r from-purple-600 to-indigo-600 text-white py-3 rounded-lg font-semibold hover:from-purple-700 hover:to-indigo-700 transition">
                <i class="fas fa-filter mr-2"></i> Apply Filters
            </button>
            <a href="{{ route('explore') }}" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                <i class="fas fa-times mr-2"></i> Clear
            </a>
        </div>
    </form>
</div>

<!-- Results Count -->
<div class="mb-6">
    <p class="text-gray-600">
        Showing <span class="font-semibold">{{ $places->total() }}</span> destinations
        @if(request('search'))
            for "<span class="font-semibold">{{ request('search') }}</span>"
        @endif
    </p>
</div>

<!-- Places Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
    @forelse($places as $place)
        <div class="bg-white rounded-2xl overflow-hidden shadow-lg card-hover">
            <div class="relative h-56">
                @if($place->images->first())
                    <img src="{{ $place->images->first()->image_url }}" alt="{{ $place->name }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full bg-gradient-to-r from-purple-400 to-indigo-500 flex items-center justify-center">
                        <i class="fas fa-image text-white text-4xl"></i>
                    </div>
                @endif
                <div class="absolute top-4 right-4">
                    @auth
                        <form action="{{ route('favorites.toggle', $place) }}" method="POST">
                            @csrf
                            <button type="submit" class="favorite-btn w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-lg {{ $place->isFavoritedBy(auth()->id()) ? 'active' : '' }}">
                                <i class="fas fa-heart"></i>
                            </button>
                        </form>
                    @endauth
                </div>
                <div class="absolute bottom-4 left-4">
                    <span class="bg-white/90 text-purple-600 px-3 py-1 rounded-full text-sm font-medium">
                        {{ $place->category }}
                    </span>
                </div>
            </div>
            <div class="p-6">
                <div class="flex items-center text-gray-500 text-sm mb-2">
                    <i class="fas fa-map-marker-alt mr-2"></i>
                    {{ $place->province }}
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $place->name }}</h3>
                <p class="text-gray-600 mb-4 line-clamp-2">{{ Str::limit($place->description, 100) }}</p>
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        @php $avgRating = $place->averageRating(); @endphp
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star {{ $i <= $avgRating ? 'star-rating' : 'text-gray-300' }}"></i>
                        @endfor
                        <span class="ml-2 text-gray-600 text-sm">{{ number_format($avgRating, 1) }}</span>
                    </div>
                    <a href="{{ route('places.show', $place) }}" class="text-purple-600 font-semibold hover:text-purple-700">
                        View Details <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full text-center py-12">
            <i class="fas fa-search text-gray-300 text-6xl mb-4"></i>
            <p class="text-gray-500 text-lg">No places found matching your criteria.</p>
            <a href="{{ route('explore') }}" class="text-purple-600 font-semibold hover:text-purple-700 mt-4 inline-block">
                Clear filters
            </a>
        </div>
    @endforelse
</div>

<!-- Pagination -->
<div class="mt-8">
    {{ $places->withQueryString()->links() }}
</div>
@endsection
