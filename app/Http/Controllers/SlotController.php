<?php

namespace App\Http\Controllers;

use App\Models\Slot;
use Illuminate\Http\Request;

class SlotController extends Controller
{
    public function getSlots(Request $request)
    {
        $id = $request->input('court_id');
        $date = $request->input('date');
        $reslt = Slot::where('court_id', $id)
            ->whereDate('date', $date)
            ->get();

        return response()->json($reslt);
    }
}
