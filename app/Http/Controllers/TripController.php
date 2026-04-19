<?php

namespace App\Http\Controllers;

use App\Models\Place;
use App\Models\Trip;
use App\Models\TripItem;
use Illuminate\Http\Request;

class TripController extends Controller
{
    public function index()
    {
        $trips = auth()->user()->trips()->with('items.place')->get();
        return view('trips.index', compact('trips'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $trip = auth()->user()->trips()->create($request->only('name'));

        return redirect()->route('trips.show', $trip)->with('success', 'Trip created successfully');
    }

    public function show(Trip $trip)
    {
        if ($trip->user_id !== auth()->id()) {
            abort(403);
        }

        $trip->load('items.place.images');
        $places = Place::with('images')->get();

        return view('trips.show', compact('trip', 'places'));
    }

    public function destroy(Trip $trip)
    {
        if ($trip->user_id !== auth()->id()) {
            abort(403);
        }

        $trip->delete();
        return redirect()->route('trips.index')->with('success', 'Trip deleted successfully');
    }

    public function addItem(Request $request, Trip $trip)
    {
        if ($trip->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'place_id' => 'required|exists:places,id',
            'day' => 'required|integer|min:1',
        ]);

        $trip->items()->create($request->only(['place_id', 'day']));

        return back()->with('success', 'Place added to trip');
    }

    public function removeItem(Trip $trip, TripItem $item)
    {
        if ($trip->user_id !== auth()->id()) {
            abort(403);
        }

        $item->delete();
        return back()->with('success', 'Place removed from trip');
    }
}
