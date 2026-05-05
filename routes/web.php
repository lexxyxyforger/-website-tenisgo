<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\CourtController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CourtController as AdminCourtController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

// Splash / Landing
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('home')
        : view('splash');
})->name('splash');

// Dashboard stub redirect (Breeze compatibility)
Route::get('/dashboard', function () {
    if (auth()->check() && auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('home');
})->middleware('auth')->name('dashboard');
// Onboarding
Route::get('/onboarding', function () {
    return view('onboarding');
})->name('onboarding');

// Auth routes (from Breeze)
require __DIR__ . '/auth.php';

// --- USER ROUTES (auth required) ---
Route::middleware(['auth'])->group(function () {

    // Home (Court Listing)
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // Court detail & slots
    Route::get('/courts/{court}', [CourtController::class, 'show'])->name('courts.show');
    Route::get('/courts/{court}/slots', [CourtController::class, 'slots'])->name('courts.slots');

    // Booking
    Route::get('/booking/create/{court}', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/booking/history', [BookingController::class, 'index'])->name('booking.history');
    Route::get('/booking/{booking}', [BookingController::class, 'show'])->name('booking.show');
    Route::post('/booking/{booking}/cancel', [BookingController::class, 'cancel'])->name('booking.cancel');

    // Payment
    Route::get('/payment/{booking}', [PaymentController::class, 'show'])->name('payment.show');
    Route::post('/payment/{booking}/method', [PaymentController::class, 'updateMethod'])->name('payment.method');
    Route::get('/payment/{booking}/success', [PaymentController::class, 'success'])->name('payment.success');

    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/change-password', [ProfileController::class, 'changePassword'])->name('profile.change-password');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Profile — payment method
    Route::get('/profile/payment', [ProfileController::class, 'payment'])->name('profile.payment');
    Route::post('/profile/payment', [ProfileController::class, 'updatePayment'])->name('profile.payment.update');

    // Profile — static info pages
    Route::get('/profile/help', [ProfileController::class, 'help'])->name('profile.help');
    Route::get('/profile/about', [ProfileController::class, 'about'])->name('profile.about');
});

// --- ADMIN ROUTES ---
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Courts CRUD
    Route::resource('courts', AdminCourtController::class);

    // Bookings
    Route::get('bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::get('bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show');
    Route::patch('bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.status');

    // Users
    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::patch('users/{user}/toggle-role', [UserController::class, 'toggleRole'])->name('users.toggle-role');
    Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
});

// Midtrans Webhook (no CSRF)
Route::post('/payment/webhook', [PaymentController::class, 'webhook'])
    ->name('payment.webhook')
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);
