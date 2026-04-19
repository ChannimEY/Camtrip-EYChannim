@extends('layouts.app')

@section('content')
<div class="mb-8">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-4xl font-bold text-gray-800 mb-2">My Trips</h1>
            <p class="text-gray-500">Plan your perfect Cambodia adventure</p>
        </div>
        <button onclick="document.getElementById('createTripModal').classList.remove('hidden')" 
            class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:from-purple-700 hover:to-indigo-700 transition">
            <i class="fas fa-plus mr-2"></i> Create Trip
        </button>
    </div>
</div>

<!-- Create Trip Modal -->
<div id="createTripModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4">
        <h3 class="text-2xl font-bold text-gray-800 mb-6">Create New Trip</h3>
        <form action="{{ route('trips.store') }}" method="POST">
            @csrf
            <div class="mb-6">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Trip Name</label>
                <input type="text" name="name" id="name" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
                    placeholder="e.g., Siem Reap Adventure">
            </div>
            <div class="flex gap-4">
                <button type="button" onclick="document.getElementById('createTripModal').classList.add('hidden')" 
                    class="flex-1 px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                    Cancel
                </button>
                <button type="submit" class="flex-1 bg-gradient-to-r from-purple-600 to-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:from-purple-700 hover:to-indigo-700 transition">
                    Create
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Trips Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
    @forelse($trips as $trip)
        <div class="bg-white rounded-2xl overflow-hidden shadow-lg card-hover">
            <div class="p-6">
                <div class="flex items-start justify-between mb-4">
                    <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-suitcase text-purple-600 text-xl"></i>
                    </div>
                    <form action="{{ route('trips.destroy', $trip) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this trip?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-gray-400 hover:text-red-500 transition">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $trip->name }}</h3>
                <p class="text-gray-500 text-sm mb-4">
                    {{ $trip->items->count() }} {{ Str::plural('place', $trip->items->count()) }} planned
                </p>
                <div class="flex flex-wrap gap-2 mb-4">
                    @foreach($trip->items->take(3) as $item)
                        <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-sm">
                            {{ $item->place->name }}
                        </span>
                    @endforeach
                    @if($trip->items->count() > 3)
                        <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-sm">
                            +{{ $trip->items->count() - 3 }} more
                        </span>
                    @endif
                </div>
                <a href="{{ route('trips.show', $trip) }}" class="block text-center text-purple-600 font-semibold hover:text-purple-700">
                    View Trip <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>
    @empty
        <div class="col-span-full text-center py-12">
            <i class="fas fa-suitcase text-gray-300 text-6xl mb-4"></i>
            <p class="text-gray-500 text-lg mb-4">You haven't created any trips yet.</p>
            <button onclick="document.getElementById('createTripModal').classList.remove('hidden')" 
                class="text-purple-600 font-semibold hover:text-purple-700">
                <i class="fas fa-plus mr-2"></i> Create Your First Trip
            </button>
        </div>
    @endforelse
</div>
@endsection
