<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['user', 'court']);

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($from = $request->get('from')) {
            $query->where('date', '>=', $from);
        }

        if ($to = $request->get('to')) {
            $query->where('date', '<=', $to);
        }

        $bookings = $query->orderByDesc('created_at')->paginate(15);

        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'court', 'payment']);
        return view('admin.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate(['status' => 'required|in:pending,paid,cancelled']);
        $booking->update(['status' => $request->status]);

        if ($request->status === 'paid' && $booking->payment) {
            $booking->payment->update(['status' => 'settlement']);
        } elseif ($request->status === 'cancelled' && $booking->payment) {
            $booking->payment->update(['status' => 'cancel']);
        }

        return back()->with('success', 'Status booking diperbarui.');
    }
}
