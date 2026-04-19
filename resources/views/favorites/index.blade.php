@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-4xl font-bold text-gray-800 mb-2">My Favorites</h1>
    <p class="text-gray-500">Your saved destinations</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
    @forelse($favorites as $favorite)
        <div class="bg-white rounded-2xl overflow-hidden shadow-lg card-hover">
            <div class="relative h-56">
                @if($favorite->place->images->first())
                    <img src="{{ $favorite->place->images->first()->image_url }}" alt="{{ $favorite->place->name }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full bg-gradient-to-r from-purple-400 to-indigo-500 flex items-center justify-center">
                        <i class="fas fa-image text-white text-4xl"></i>
                    </div>
                @endif
                <div class="absolute top-4 right-4">
                    <form action="{{ route('favorites.toggle', $favorite->place) }}" method="POST">
                        @csrf
                        <button type="submit" class="favorite-btn w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-lg active">
                            <i class="fas fa-heart"></i>
                        </button>
                    </form>
                </div>
                <div class="absolute bottom-4 left-4">
                    <span class="bg-white/90 text-purple-600 px-3 py-1 rounded-full text-sm font-medium">
                        {{ $favorite->place->category }}
                    </span>
                </div>
            </div>
            <div class="p-6">
                <div class="flex items-center text-gray-500 text-sm mb-2">
                    <i class="fas fa-map-marker-alt mr-2"></i>
                    {{ $favorite->place->province }}
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $favorite->place->name }}</h3>
                <p class="text-gray-600 mb-4 line-clamp-2">{{ Str::limit($favorite->place->description, 100) }}</p>
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        @php $avgRating = $favorite->place->averageRating(); @endphp
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star {{ $i <= $avgRating ? 'star-rating' : 'text-gray-300' }}"></i>
                        @endfor
                        <span class="ml-2 text-gray-600 text-sm">{{ number_format($avgRating, 1) }}</span>
                    </div>
                    <a href="{{ route('places.show', $favorite->place) }}" class="text-purple-600 font-semibold hover:text-purple-700">
                        View Details <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full text-center py-12">
            <i class="fas fa-heart text-gray-300 text-6xl mb-4"></i>
            <p class="text-gray-500 text-lg mb-4">You haven't saved any favorites yet.</p>
            <a href="{{ route('explore') }}" class="text-purple-600 font-semibold hover:text-purple-700">
                <i class="fas fa-compass mr-2"></i> Start Exploring
            </a>
        </div>
    @endforelse
</div>
@endsection
