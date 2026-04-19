<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();
        $user->load(['reviews', 'favorites.place', 'trips']);

        $stats = [
            'reviews_count' => $user->reviews->count(),
            'favorites_count' => $user->favorites->count(),
            'trips_count' => $user->trips->count(),
        ];

        return view('profile.show', compact('user', 'stats'));
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
        ], [
            'name.required' => 'Name is required',
            'email.required' => 'Email is required',
            'email.email' => 'Please enter a valid email',
            'email.unique' => 'This email is already taken',
        ]);

        $user->update($request->only(['name', 'email']));

        return back()->with('success', 'Profile updated successfully');
    }
}
