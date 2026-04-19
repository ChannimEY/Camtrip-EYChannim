@extends('layouts.app')

@section('content')
<div class="mb-8">
    <a href="{{ route('explore') }}" class="text-purple-600 hover:text-purple-700 flex items-center mb-4">
        <i class="fas fa-arrow-left mr-2"></i> Back to Explore
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Main Content -->
    <div class="lg:col-span-2">
        <!-- Image Gallery -->
        <div class="bg-white rounded-2xl overflow-hidden shadow-lg mb-8">
            @if($place->images->count() > 0)
                <div class="relative h-96">
                    <img id="mainImage" src="{{ $place->images->first()->image_url }}" alt="{{ $place->name }}" class="w-full h-full object-cover">
                </div>
                @if($place->images->count() > 1)
                    <div class="p-4 flex gap-2 overflow-x-auto">
                        @foreach($place->images as $image)
                            <img src="{{ $image->image_url }}" alt="{{ $place->name }}" 
                                class="w-24 h-24 object-cover rounded-lg cursor-pointer hover:opacity-80 transition thumbnail"
                                onclick="document.getElementById('mainImage').src='{{ $image->image_url }}'">
                        @endforeach
                    </div>
                @endif
            @else
                <div class="h-96 bg-gradient-to-r from-purple-400 to-indigo-500 flex items-center justify-center">
                    <i class="fas fa-image text-white text-6xl"></i>
                </div>
            @endif
        </div>

        <!-- Place Details -->
        <div class="bg-white rounded-2xl shadow-lg p-8 mb-8">
            <div class="flex items-start justify-between mb-6">
                <div>
                    <span class="bg-purple-100 text-purple-600 px-3 py-1 rounded-full text-sm font-medium">
                        {{ $place->category }}
                    </span>
                    <h1 class="text-3xl font-bold text-gray-800 mt-3">{{ $place->name }}</h1>
                    <div class="flex items-center text-gray-500 mt-2">
                        <i class="fas fa-map-marker-alt mr-2"></i>
                        {{ $place->location }}, {{ $place->province }}
                    </div>
                </div>
                @auth
                    <form action="{{ route('favorites.toggle', $place) }}" method="POST">
                        @csrf
                        <button type="submit" class="favorite-btn w-12 h-12 bg-white border-2 border-gray-200 rounded-full flex items-center justify-center hover:border-red-300 transition {{ $isFavorited ? 'active border-red-300' : '' }}">
                            <i class="fas fa-heart text-xl"></i>
                        </button>
                    </form>
                @endauth
            </div>

            <div class="flex items-center mb-6">
                @for($i = 1; $i <= 5; $i++)
                    <i class="fas fa-star {{ $i <= $averageRating ? 'star-rating' : 'text-gray-300' }} text-xl"></i>
                @endfor
                <span class="ml-2 text-gray-600">{{ number_format($averageRating, 1) }} ({{ $place->reviews->count() }} reviews)</span>
            </div>

            <div class="prose max-w-none">
                <h3 class="text-xl font-semibold text-gray-800 mb-3">About this place</h3>
                <p class="text-gray-600 leading-relaxed">{{ $place->description }}</p>
            </div>

            @if($place->latitude && $place->longitude)
                <div class="mt-8">
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">Location</h3>
                    <div id="map" class="h-64 rounded-lg bg-gray-200"></div>
                </div>
            @endif
        </div>

        <!-- Reviews Section -->
        <div class="bg-white rounded-2xl shadow-lg p-8">
            <h3 class="text-2xl font-bold text-gray-800 mb-6">Reviews & Ratings</h3>

            @auth
                <form action="{{ route('reviews.store', $place) }}" method="POST" class="mb-8 p-6 bg-gray-50 rounded-xl">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Your Rating</label>
                        <div class="flex gap-2" id="ratingStars">
                            @for($i = 1; $i <= 5; $i++)
                                <button type="button" class="text-3xl text-gray-300 hover:text-yellow-400 transition rating-star" data-rating="{{ $i }}">
                                    <i class="fas fa-star"></i>
                                </button>
                            @endfor
                        </div>
                        <input type="hidden" name="rating" id="ratingInput" value="5">
                    </div>
                    <div class="mb-4">
                        <label for="comment" class="block text-sm font-medium text-gray-700 mb-2">Your Review</label>
                        <textarea name="comment" id="comment" rows="4" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
                            placeholder="Share your experience..."></textarea>
                    </div>
                    <button type="submit" class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:from-purple-700 hover:to-indigo-700 transition">
                        <i class="fas fa-paper-plane mr-2"></i> Submit Review
                    </button>
                </form>
            @else
                <div class="mb-8 p-6 bg-gray-50 rounded-xl text-center">
                    <p class="text-gray-600 mb-4">Please login to write a review</p>
                    <a href="{{ route('login') }}" class="text-purple-600 font-semibold hover:text-purple-700">
                        Login now
                    </a>
                </div>
            @endauth

            <!-- Reviews List -->
            <div class="space-y-6">
                @forelse($place->reviews as $review)
                    <div class="border-b border-gray-200 pb-6 last:border-0">
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-user text-purple-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-800">{{ $review->user->name }}</h4>
                                    <div class="flex items-center">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star {{ $i <= $review->rating ? 'star-rating' : 'text-gray-300' }} text-sm"></i>
                                        @endfor
                                    </div>
                                </div>
                            </div>
                            <span class="text-sm text-gray-500">{{ $review->created_at->diffForHumans() }}</span>
                        </div>
                        @if($review->comment)
                            <p class="text-gray-600">{{ $review->comment }}</p>
                        @endif
                        @if(auth()->id() === $review->user_id)
                            <form action="{{ route('reviews.destroy', [$place, $review]) }}" method="POST" class="mt-3">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 text-sm hover:text-red-700">
                                    <i class="fas fa-trash mr-1"></i> Delete
                                </button>
                            </form>
                        @endif
                    </div>
                @empty
                    <div class="text-center py-8">
                        <i class="fas fa-comments text-gray-300 text-4xl mb-3"></i>
                        <p class="text-gray-500">No reviews yet. Be the first to review!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="lg:col-span-1">
        <!-- Quick Actions -->
        <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Quick Actions</h3>
            @auth
                <form action="{{ route('favorites.toggle', $place) }}" method="POST" class="mb-3">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-2 py-3 rounded-lg border-2 {{ $isFavorited ? 'border-red-300 bg-red-50 text-red-600' : 'border-gray-200 hover:border-purple-300' }} transition">
                        <i class="fas fa-heart"></i>
                        {{ $isFavorited ? 'Remove from Favorites' : 'Add to Favorites' }}
                    </button>
                </form>
                <a href="{{ route('trips.index') }}" class="w-full flex items-center justify-center gap-2 py-3 rounded-lg border-2 border-gray-200 hover:border-purple-300 transition">
                    <i class="fas fa-suitcase"></i>
                    Add to Trip
                </a>
            @else
                <a href="{{ route('login') }}" class="w-full flex items-center justify-center gap-2 py-3 rounded-lg bg-purple-600 text-white hover:bg-purple-700 transition">
                    <i class="fas fa-sign-in-alt"></i>
                    Login to Save
                </a>
            @endauth
        </div>

        <!-- Place Info -->
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Place Information</h3>
            <div class="space-y-4">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-tag text-purple-600"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Category</p>
                        <p class="font-medium text-gray-800">{{ $place->category }}</p>
                    </div>
                </div>
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-map text-purple-600"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Province</p>
                        <p class="font-medium text-gray-800">{{ $place->province }}</p>
                    </div>
                </div>
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-map-marker-alt text-purple-600"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Location</p>
                        <p class="font-medium text-gray-800">{{ $place->location }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
    // Rating stars functionality
    const stars = document.querySelectorAll('.rating-star');
    const ratingInput = document.getElementById('ratingInput');

    stars.forEach(star => {
        star.addEventListener('click', function() {
            const rating = this.dataset.rating;
            ratingInput.value = rating;
            
            stars.forEach((s, index) => {
                if (index < rating) {
                    s.classList.remove('text-gray-300');
                    s.classList.add('text-yellow-400');
                } else {
                    s.classList.remove('text-yellow-400');
                    s.classList.add('text-gray-300');
                }
            });
        });
    });

    // Initialize map if coordinates exist
    @if($place->latitude && $place->longitude)
        // You can integrate Leaflet or Google Maps here
        const mapDiv = document.getElementById('map');
        mapDiv.innerHTML = `
            <div class="w-full h-full flex items-center justify-center bg-gray-100 rounded-lg">
                <div class="text-center">
                    <i class="fas fa-map-marked-alt text-gray-400 text-4xl mb-2"></i>
                    <p class="text-gray-500">Map coordinates: {{ $place->latitude }}, {{ $place->longitude }}</p>
                    <a href="https://www.google.com/maps?q={{ $place->latitude }},{{ $place->longitude }}" target="_blank" 
                        class="text-purple-600 hover:text-purple-700 mt-2 inline-block">
                        <i class="fas fa-external-link-alt mr-1"></i> Open in Google Maps
                    </a>
                </div>
            </div>
        `;
    @endif
</script>
@endsection
@endsection
