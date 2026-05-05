<?php

namespace App\Http\Controllers;

use App\Models\Court;
use Illuminate\Http\Request;

class CourtController extends Controller
{
    public function show(Court $court)
    {
        abort_if(!$court->is_active, 404);
        return view('court.show', compact('court'));
    }

    public function slots(Request $request, Court $court)
    {
        $date   = $request->get('date', today()->format('Y-m-d'));
        $booked = $court->bookedSlots($date);

        $allSlots = [];
        foreach ($court->allSlots() as $slot) {
            $start    = $slot['start'];
            $end      = $slot['end'];
            $isBooked = false;

            foreach ($booked as $b) {
                if ($b['start'] <= $start && $end <= $b['end']) {
                    $isBooked = true;
                    break;
                }
            }

            $allSlots[] = [
                'start'     => $start,
                'end'       => $end,
                'is_booked' => $isBooked,
            ];
        }

        return response()->json($allSlots);
    }
}
