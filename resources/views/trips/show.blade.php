@extends('layouts.app')

@section('content')
<div class="mb-8">
    <a href="{{ route('trips.index') }}" class="text-primary-600 hover:text-primary-700 flex items-center mb-4">
        <i class="fas fa-arrow-left mr-2"></i> Back to Trips
    </a>
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-4xl font-bold text-gray-800 mb-2">{{ $trip->name }}</h1>
            <p class="text-gray-500">{{ $trip->items->count() }} {{ Str::plural('place', $trip->items->count()) }} planned</p>
        </div>
        <button onclick="document.getElementById('addPlaceModal').classList.remove('hidden')" 
            class="bg-linear-to-r from-primary-600 to-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:from-primary-700 hover:to-indigo-700 transition">
            <i class="fas fa-plus mr-2"></i> Add Place
        </button>
    </div>
</div>

<!-- Add Place Modal -->
<div id="addPlaceModal" class="hidden fixed inset-0 bg-black/50  items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-8 max-w-2xl w-full mx-4 max-h-[80vh] overflow-y-auto">
        <h3 class="text-2xl font-bold text-gray-800 mb-6">Add Place to Trip</h3>
        <form action="{{ route('trips.items.add', $trip) }}" method="POST">
            @csrf
            <div class="mb-6">
                <label for="place_id" class="block text-sm font-medium text-gray-700 mb-2">Select Place</label>
                <select name="place_id" id="place_id" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
                    <option value="">Choose a place...</option>
                    @foreach($places as $place)
                        <option value="{{ $place->id }}">{{ $place->name }} - {{ $place->province }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-6">
                <label for="day" class="block text-sm font-medium text-gray-700 mb-2">Day Number</label>
                <input type="number" name="day" id="day" min="1" value="1" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
            </div>
            <div class="flex gap-4">
                <button type="button" onclick="document.getElementById('addPlaceModal').classList.add('hidden')" 
                    class="flex-1 px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                    Cancel
                </button>
                <button type="submit" class="flex-1 bg-linear-to-r from-primary-600 to-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:from-primary-700 hover:to-indigo-700 transition">
                    Add to Trip
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Trip Itinerary -->
<div class="bg-white rounded-2xl shadow-lg p-8">
    @php
        $groupedItems = $trip->items->groupBy('day');
    @endphp

    @if($groupedItems->count() > 0)
        @foreach($groupedItems as $day => $items)
            <div class="mb-8 last:mb-0">
                <div class="flex items-center mb-4">
                    <div class="w-10 h-10 bg-primary-600 text-white rounded-full flex items-center justify-center font-bold mr-3">
                        {{ $day }}
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">Day {{ $day }}</h3>
                </div>
                <div class="ml-13 pl-8 border-l-2 border-primary-200 space-y-4">
                    @foreach($items as $item)
                        <div class="bg-gray-50 rounded-xl p-4 flex items-center justify-between">
                            <div class="flex items-center">
                                @if($item->place->images->first())
                                    <img src="{{ $item->place->images->first()->image_url }}" alt="{{ $item->place->name }}" 
                                        class="w-16 h-16 object-cover rounded-lg mr-4">
                                @else
                                    <div class="w-16 h-16 bg-linear-to-r from-primary-400 to-indigo-500 rounded-lg flex items-center justify-center mr-4">
                                        <i class="fas fa-image text-white"></i>
                                    </div>
                                @endif
                                <div>
                                    <h4 class="font-semibold text-gray-800">{{ $item->place->name }}</h4>
                                    <p class="text-sm text-gray-500">{{ $item->place->location }}, {{ $item->place->province }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <a href="{{ route('places.show', $item->place) }}" class="text-primary-600 hover:text-primary-700">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <form action="{{ route('trips.items.remove', [$trip, $item]) }}" method="POST" onsubmit="return confirm('Remove this place from trip?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    @else
        <div class="text-center py-12">
            <i class="fas fa-route text-gray-300 text-6xl mb-4"></i>
            <p class="text-gray-500 text-lg mb-4">Your trip is empty. Add some places to get started!</p>
            <button onclick="document.getElementById('addPlaceModal').classList.remove('hidden')" 
                class="text-primary-600 font-semibold hover:text-primary-700">
                <i class="fas fa-plus mr-2"></i> Add Your First Place
            </button>
        </div>
    @endif
</div>
@endsection
