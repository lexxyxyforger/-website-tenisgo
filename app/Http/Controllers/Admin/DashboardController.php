<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Court;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBookings  = Booking::count();
        $totalRevenue   = Booking::where('status', 'paid')->sum('total_price');
        $totalCourts    = Court::count();
        $totalUsers     = User::where('role', 'user')->count();

        $recentBookings = Booking::with(['user', 'court'])
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $pendingBookings = Booking::with(['user', 'court'])
            ->where('status', 'pending')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        // Revenue per day (last 7 days)
        $revenueData = Booking::where('status', 'paid')
            ->where('created_at', '>=', now()->subDays(7))
            ->selectRaw('DATE(created_at) as date, SUM(total_price) as total')
            ->groupByRaw('DATE(created_at)')
            ->orderByRaw('DATE(created_at) asc')
            ->get();


        return view('admin.dashboard', compact(
            'totalBookings', 'totalRevenue', 'totalCourts', 'totalUsers',
            'recentBookings', 'pendingBookings', 'revenueData'
        ));
    }
}
