<?php

namespace App\Http\Controllers;

use App\Models\Place;
use App\Models\PlaceImage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::count();
        $totalPlaces = Place::count();
        $popularPlaces = Place::withCount('reviews')
            ->orderBy('reviews_count', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('totalUsers', 'totalPlaces', 'popularPlaces'));
    }

    public function places()
    {
        $places = Place::with('images')->latest()->paginate(10);

        return view('admin.places.index', compact('places'));
    }

    public function createPlace()
    {
        return view('admin.places.create');
    }

    public function storePlace(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'province' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $place = Place::create($request->only([
            'name', 'description', 'location', 'province', 'category', 'latitude', 'longitude',
        ]));

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('places', 'public');
                $place->images()->create(['image_url' => Storage::url($path)]);
            }
        }

        return redirect()->route('admin.places')->with('success', 'Place created successfully');
    }

    public function editPlace(Place $place)
    {
        return view('admin.places.edit', compact('place'));
    }

    public function updatePlace(Request $request, Place $place)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'province' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $place->update($request->only([
            'name', 'description', 'location', 'province', 'category', 'latitude', 'longitude',
        ]));

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('places', 'public');
                $place->images()->create(['image_url' => Storage::url($path)]);
            }
        }

        return redirect()->route('admin.places')->with('success', 'Place updated successfully');
    }

    public function deletePlace(Place $place)
    {
        foreach ($place->images as $image) {
            Storage::delete(str_replace('/storage', 'public', $image->image_url));
        }
        $place->delete();

        return redirect()->route('admin.places')->with('success', 'Place deleted successfully');
    }

    public function deleteImage(PlaceImage $image)
    {
        Storage::delete(str_replace('/storage', 'public', $image->image_url));
        $image->delete();

        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Image deleted successfully']);
        }

        return back()->with('success', 'Image deleted successfully');
    }

    public function users()
    {
        $users = User::latest()->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
            'role' => 'required|in:user,admin',
        ]);

        $user->update($request->only(['name', 'email', 'role']));
        $user->syncRoles([$request->role]);

        return redirect()->route('admin.users')->with('success', 'User updated successfully');
    }

    public function deleteUser(User $user)
    {
        if ($user->isAdmin()) {
            return redirect()->route('admin.users')->with('error', 'Cannot delete admin users');
        }

        $user->delete();

        return redirect()->route('admin.users')->with('success', 'User deleted successfully');
    }
}
