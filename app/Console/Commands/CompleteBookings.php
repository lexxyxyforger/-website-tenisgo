<?php

namespace App\Console\Commands;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:complete-bookings')]
#[Description('Auto-complete paid bookings after their end time has passed')]
class CompleteBookings extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $now = Carbon::now();
        $today = $now->toDateString();

        // Find all paid bookings where the end time has passed
        $completedCount = Booking::where('status', 'paid')
            ->where(function ($query) use ($today, $now) {
                // Bookings from past dates
                $query->where('date', '<', $today)
                    // Or bookings from today where end_time has passed
                    ->orWhere(function ($q) use ($today, $now) {
                        $q->where('date', '=', $today)
                          ->where('end_time', '<=', $now->toTimeString());
                    });
            })
            ->update(['status' => 'completed']);

        $this->info("✓ Auto-completed {$completedCount} bookings.");
        
        return self::SUCCESS;
    }
}

