<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Court;
use App\Models\Venue;

class CourtController extends Controller
{
    public function getVenueByCourt($id)
    {
        $court = Court::findOrFail($id);
        $venue = Venue::findOrFail($court->venue_id);
        return response()->json(['venue' => $venue, 'court' => $court]);
    }
}
