@extends('layouts.admin')

@section('content')
<div class="mb-8">
    <a href="{{ route('admin.places') }}" class="text-purple-600 hover:text-purple-700 flex items-center mb-4">
        <i class="fas fa-arrow-left mr-2"></i> Back to Places
    </a>
    <h1 class="text-4xl font-bold text-gray-800 mb-2">Edit Place</h1>
    <p class="text-gray-500">Update tourist destination information</p>
</div>

<div class="bg-white rounded-2xl shadow-lg p-8">
    <form action="{{ route('admin.places.update', $place) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Place Name *</label>
                <input type="text" name="name" id="name" value="{{ old('name', $place->name) }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition @error('name') border-red-500 @enderror">
                @error('name')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="md:col-span-2">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description *</label>
                <textarea name="description" id="description" rows="5" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition @error('description') border-red-500 @enderror">{{ old('description', $place->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="location" class="block text-sm font-medium text-gray-700 mb-2">Location *</label>
                <input type="text" name="location" id="location" value="{{ old('location', $place->location) }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition @error('location') border-red-500 @enderror">
                @error('location')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="province" class="block text-sm font-medium text-gray-700 mb-2">Province *</label>
                <input type="text" name="province" id="province" value="{{ old('province', $place->province) }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition @error('province') border-red-500 @enderror">
                @error('province')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="category" class="block text-sm font-medium text-gray-700 mb-2">Category *</label>
                <select name="category" id="category" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition @error('category') border-red-500 @enderror">
                    <option value="">Select category</option>
                    <option value="Temple" {{ old('category', $place->category) == 'Temple' ? 'selected' : '' }}>Temple</option>
                    <option value="Beach" {{ old('category', $place->category) == 'Beach' ? 'selected' : '' }}>Beach</option>
                    <option value="Mountain" {{ old('category', $place->category) == 'Mountain' ? 'selected' : '' }}>Mountain</option>
                    <option value="City" {{ old('category', $place->category) == 'City' ? 'selected' : '' }}>City</option>
                    <option value="Historical" {{ old('category', $place->category) == 'Historical' ? 'selected' : '' }}>Historical</option>
                    <option value="Nature" {{ old('category', $place->category) == 'Nature' ? 'selected' : '' }}>Nature</option>
                    <option value="Cultural" {{ old('category', $place->category) == 'Cultural' ? 'selected' : '' }}>Cultural</option>
                </select>
                @error('category')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="latitude" class="block text-sm font-medium text-gray-700 mb-2">Latitude</label>
                <input type="number" name="latitude" id="latitude" value="{{ old('latitude', $place->latitude) }}" step="0.00000001"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition @error('latitude') border-red-500 @enderror">
                @error('latitude')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="longitude" class="block text-sm font-medium text-gray-700 mb-2">Longitude</label>
                <input type="number" name="longitude" id="longitude" value="{{ old('longitude', $place->longitude) }}" step="0.00000001"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition @error('longitude') border-red-500 @enderror">
                @error('longitude')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Current Images</label>
                @if($place->images->count() > 0)
                    <div class="grid grid-cols-4 gap-4 mb-4">
                        @foreach($place->images as $image)
                            <div class="relative group">
                                <img src="{{ $image->image_url }}" alt="{{ $place->name }}" class="w-full h-24 object-cover rounded-lg">
                                <form action="{{ route('admin.images.delete', $image) }}" method="POST" class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center rounded-lg">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-white hover:text-red-400" onclick="return confirm('Delete this image?')">
                                        <i class="fas fa-trash text-xl"></i>
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 mb-4">No images uploaded</p>
                @endif

                <label for="images" class="block text-sm font-medium text-gray-700 mb-2">Add More Images</label>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-purple-500 transition">
                    <input type="file" name="images[]" id="images" multiple accept="image/*" class="hidden">
                    <label for="images" class="cursor-pointer">
                        <i class="fas fa-cloud-upload-alt text-gray-400 text-4xl mb-3"></i>
                        <p class="text-gray-600">Click to upload images</p>
                        <p class="text-sm text-gray-400">PNG, JPG, GIF up to 2MB</p>
                    </label>
                </div>
                <div id="imagePreview" class="mt-4 grid grid-cols-4 gap-4"></div>
                @error('images.*')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-8 flex gap-4">
            <a href="{{ route('admin.places') }}" class="flex-1 px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition text-center">
                Cancel
            </a>
            <button type="submit" class="flex-1 bg-gradient-to-r from-purple-600 to-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:from-purple-700 hover:to-indigo-700 transition">
                <i class="fas fa-save mr-2"></i> Update Place
            </button>
        </div>
    </form>
</div>

@section('scripts')
<script>
    document.getElementById('images').addEventListener('change', function(e) {
        const preview = document.getElementById('imagePreview');
        preview.innerHTML = '';
        
        Array.from(e.target.files).forEach(file => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'relative';
                div.innerHTML = `
                    <img src="${e.target.result}" class="w-full h-24 object-cover rounded-lg">
                `;
                preview.appendChild(div);
            }
            reader.readAsDataURL(file);
        });
    });
</script>
@endsection
@endsection
