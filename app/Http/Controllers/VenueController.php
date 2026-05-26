<?php

namespace App\Http\Controllers;

use App\Models\Venue;

class VenueController extends Controller
{
    public function index()
    {
        $result = Venue::all();
        return response()->json($result);
    }

    public function display()
    {
        $venues = Venue::with('courts')
            ->where('is_active', 1)
            ->orderBy('name')
            ->get()
            ->map(fn($venue) => [
                'id' => $venue->id,
                'owner_id'      => $venue->owner_id,
                'name'          => $venue->name,
                'address'       => $venue->address,
                'city'          => $venue->city,
                'district'      => $venue->district,
                'mapsLink'      => $venue->mapsLink,
                'courts'        => $venue->courts->map(fn($c) => [
                    'name'           => $c->name,
                    'sport_type'     => $c->sport_type,
                    'price_per_hour' => $c->price_per_hour,
                    'indoor' => $c->is_indoor
                ]),
            ]);

        return response()->json($venues);
    }
}
