<?php

namespace App\Http\Controllers;

use App\Models\Place;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $places = Place::with('images')->latest()->paginate(12);
        return view('home', compact('places'));
    }

    public function explore(Request $request)
    {
        $query = Place::with('images');

        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->has('province') && $request->province) {
            $query->where('province', $request->province);
        }

        if ($request->has('category') && $request->category) {
            $query->where('category', $request->category);
        }

        $places = $query->latest()->paginate(12);
        $provinces = Place::distinct()->pluck('province');
        $categories = Place::distinct()->pluck('category');

        return view('places.explore', compact('places', 'provinces', 'categories'));
    }

    public function show(Place $place)
    {
        $place->load(['images', 'reviews.user']);
        $averageRating = $place->averageRating();
        $isFavorited = auth()->check() ? $place->isFavoritedBy(auth()->id()) : false;

        return view('places.show', compact('place', 'averageRating', 'isFavorited'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        // In a real application, you would send an email or store the message
        // For now, we'll just return a success message
        return redirect()->route('contact')->with('success', 'Thank you for your message! We will get back to you soon.');
    }
}
