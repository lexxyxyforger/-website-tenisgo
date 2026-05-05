<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Court;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function create(Request $request, Court $court)
    {
        $date       = $request->get('date', today()->format('Y-m-d'));
        $start_time = $request->get('start_time');
        $end_time   = $request->get('end_time');

        return view('booking.create', compact('court', 'date', 'start_time', 'end_time'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'court_id'   => 'required|exists:courts,id',
            'date'       => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time'   => 'required|date_format:H:i|after:start_time',
        ]);

        $court = Court::findOrFail($validated['court_id']);

        // Anti double-booking check
        $conflict = Booking::where('court_id', $court->id)
            ->where('date', $validated['date'])
            ->whereIn('status', ['pending', 'paid'])
            ->where(function ($q) use ($validated) {
                $q->where('start_time', '<', $validated['end_time'])
                  ->where('end_time', '>', $validated['start_time']);
            })
            ->exists();

        if ($conflict) {
            return back()->withErrors(['slot' => 'Slot waktu ini sudah dipesan. Silakan pilih waktu lain.']);
        }

        // Calculate price
        $start    = \Carbon\Carbon::parse($validated['start_time']);
        $end      = \Carbon\Carbon::parse($validated['end_time']);
        $hours    = $end->diffInHours($start);
        $total    = $court->price_per_hour * $hours;

        $booking = DB::transaction(function () use ($validated, $court, $total) {
            $booking = Booking::create([
                'user_id'    => auth()->id(),
                'court_id'   => $court->id,
                'date'       => $validated['date'],
                'start_time' => $validated['start_time'],
                'end_time'   => $validated['end_time'],
                'total_price'=> $total,
                'status'     => 'pending',
            ]);

            Payment::create([
                'booking_id' => $booking->id,
                'status'     => 'pending',
            ]);

            return $booking;
        });

        return redirect()->route('payment.show', $booking);
    }

    public function index()
    {
        $bookings = Booking::with(['court'])
            ->where('user_id', auth()->id())
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('booking.history', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        abort_if($booking->user_id !== auth()->id(), 403);
        $booking->load(['court', 'payment']);
        return view('booking.show', compact('booking'));
    }

    public function cancel(Booking $booking)
    {
        abort_if($booking->user_id !== auth()->id(), 403);

        if ($booking->status !== 'pending') {
            return back()->withErrors(['cancel' => 'Booking tidak dapat dibatalkan.']);
        }

        $booking->update(['status' => 'cancelled']);
        if ($booking->payment) {
            $booking->payment->update(['status' => 'cancel']);
        }

        return redirect()->route('booking.history')->with('success', 'Booking berhasil dibatalkan.');
    }
}
