@extends('layouts.admin')

@section('content')
<div class="mb-8">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-4xl font-bold text-gray-800 mb-2">Manage Places</h1>
            <p class="text-gray-500">View and manage all tourist destinations</p>
        </div>
        <a href="{{ route('admin.places.create') }}" class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:from-purple-700 hover:to-indigo-700 transition">
            <i class="fas fa-plus mr-2"></i> Add New Place
        </a>
    </div>
</div>

<!-- Places Table -->
<div class="bg-white rounded-2xl shadow-lg overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Place</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Location</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Category</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Reviews</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($places as $place)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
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
                                    <p class="text-sm text-gray-500">{{ Str::limit($place->description, 50) }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-gray-800">{{ $place->location }}</p>
                            <p class="text-sm text-gray-500">{{ $place->province }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <span class="bg-purple-100 text-purple-600 px-3 py-1 rounded-full text-sm">
                                {{ $place->category }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                @php $avgRating = $place->averageRating(); @endphp
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= $avgRating ? 'text-yellow-400' : 'text-gray-300' }} text-sm"></i>
                                @endfor
                                <span class="ml-2 text-gray-600 text-sm">{{ $place->reviews->count() }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('admin.places.edit', $place) }}" class="text-blue-600 hover:text-blue-700">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.places.delete', $place) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this place?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-700">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <i class="fas fa-map-marked-alt text-gray-300 text-4xl mb-3"></i>
                            <p class="text-gray-500">No places found</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
<div class="mt-6">
    {{ $places->links() }}
</div>
@endsection
