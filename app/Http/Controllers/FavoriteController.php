<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Place;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = auth()->user()->favorites()->with('place.images')->get();
        return view('favorites.index', compact('favorites'));
    }

    public function toggle(Place $place)
    {
        $user = auth()->user();
        
        $favorite = $user->favorites()->where('place_id', $place->id)->first();

        if ($favorite) {
            $favorite->delete();
            return back()->with('success', 'Removed from favorites');
        }

        $user->favorites()->create(['place_id' => $place->id]);
        return back()->with('success', 'Added to favorites');
    }
}
