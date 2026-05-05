<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Midtrans\Config as MidtransConfig;
use Midtrans\Snap;
use Midtrans\Notification;

class PaymentController extends Controller
{
    public function __construct()
    {
        MidtransConfig::$serverKey    = config('midtrans.server_key');
        MidtransConfig::$isProduction = config('midtrans.is_production');
        MidtransConfig::$isSanitized  = config('midtrans.is_sanitized');
        MidtransConfig::$is3ds        = config('midtrans.is_3ds');
    }

    public function show(Booking $booking)
    {
        abort_if($booking->user_id !== auth()->id(), 403);
        $booking->load(['court', 'payment', 'user']);

        $paymentMethods = $this->paymentMethods();
        $selectedPaymentMethod = $booking->payment?->selected_payment_method;

        if ($selectedPaymentMethod && (!$booking->payment || !$booking->payment->snap_token)) {
            try {
                $this->refreshSnapToken($booking, $selectedPaymentMethod);
                $booking->refresh()->load('payment');
            } catch (\Exception $e) {
                return view('payment.show', compact('booking', 'paymentMethods', 'selectedPaymentMethod'))->withErrors(['payment' => 'Gagal membuat token pembayaran: ' . $e->getMessage()]);
            }
        }

        return view('payment.show', compact('booking', 'paymentMethods', 'selectedPaymentMethod'));
    }

    public function updateMethod(Request $request, Booking $booking)
    {
        abort_if($booking->user_id !== auth()->id(), 403);

        $paymentMethods = $this->paymentMethods();
        $validated = $request->validate([
            'payment_method' => ['required', Rule::in(array_keys($paymentMethods))],
        ]);

        try {
            $this->refreshSnapToken($booking, $validated['payment_method']);
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['payment' => 'Gagal menyiapkan metode pembayaran: ' . $e->getMessage()]);
        }

        return redirect()
            ->route('payment.show', $booking)
            ->with('success', 'Metode pembayaran berhasil dipilih.');
    }

    public function success(Booking $booking)
    {
        abort_if($booking->user_id !== auth()->id(), 403);
        $booking->load(['court', 'payment']);

        // Auto-mark as paid if not already
        if ($booking->status === 'pending' && $booking->payment) {
            try {
                // Verify transaction status with Midtrans
                $status = \Midtrans\Transaction::status($booking->booking_code);
                
                if (in_array($status->transaction_status, ['settlement', 'capture'])) {
                    $booking->update(['status' => 'paid']);
                    $booking->payment->update([
                        'status' => 'settlement',
                        'transaction_id' => $status->transaction_id ?? null,
                        'payment_type' => $status->payment_type ?? null,
                    ]);
                }
            } catch (\Exception $e) {
                // Log error but don't block user view
                \Log::warning('Failed to verify Midtrans status on success page', [
                    'booking_id' => $booking->id,
                    'error' => $e->getMessage()
                ]);
            }
        }

        return view('payment.success', compact('booking'));
    }

    public function webhook(Request $request)
    {
        $notification = new Notification();

        $transactionStatus = $notification->transaction_status;
        $orderId           = $notification->order_id;
        $fraudStatus       = $notification->fraud_status;
        $paymentType       = $notification->payment_type;
        $transactionId     = $notification->transaction_id;

        $booking = Booking::where('booking_code', $orderId)->first();

        if (!$booking) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $paymentStatus = 'pending';
        $bookingStatus = 'pending';

        if ($transactionStatus === 'capture') {
            if ($fraudStatus === 'challenge') {
                $paymentStatus = 'pending';
            } elseif ($fraudStatus === 'accept') {
                $paymentStatus = 'settlement';
                $bookingStatus = 'paid';
            }
        } elseif ($transactionStatus === 'settlement') {
            $paymentStatus = 'settlement';
            $bookingStatus = 'paid';
        } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
            $paymentStatus = $transactionStatus;
            $bookingStatus = 'cancelled';
        }

        $booking->payment()->updateOrCreate(
            ['booking_id' => $booking->id],
            [
                'transaction_id' => $transactionId,
                'payment_type'   => $paymentType,
                'status'         => $paymentStatus,
                'raw_response'   => $request->all(),
            ]
        );

        $booking->update(['status' => $bookingStatus]);

        return response()->json(['message' => 'OK']);
    }

    private function refreshSnapToken(Booking $booking, string $paymentMethod): Payment
    {
        $booking->loadMissing(['court', 'user']);

        $params = $this->buildSnapParams($booking, $paymentMethod);
        $snapToken = Snap::getSnapToken($params);

        return $booking->payment()->updateOrCreate(
            ['booking_id' => $booking->id],
            [
                'snap_token' => $snapToken,
                'selected_payment_method' => $paymentMethod,
                'status' => 'pending',
            ]
        );
    }

    private function buildSnapParams(Booking $booking, string $paymentMethod): array
    {
        $methods = $this->paymentMethods();
        $method = $methods[$paymentMethod] ?? abort(404);

        $params = [
            'transaction_details' => [
                'order_id' => $booking->booking_code,
                'gross_amount' => (int) $booking->total_price,
            ],
            'customer_details' => [
                'first_name' => $booking->user->name,
                'email' => $booking->user->email,
                'phone' => $booking->user->phone ?? '081234567890',
            ],
            'item_details' => [
                [
                    'id' => 'COURT-' . $booking->court_id,
                    'price' => (int) $booking->court->price_per_hour,
                    'quantity' => $booking->duration ?: 1,
                    'name' => substr($booking->court->name, 0, 50),
                ],
            ],
            'enabled_payments' => $method['enabled_payments'],
        ];

        // Callback hanya untuk production (sandbox tidak bisa akses localhost)
        if (config('midtrans.is_production') && $paymentMethod === 'gopay') {
            $params['gopay'] = [
                'enable_callback' => true,
                'callback_url' => route('payment.success', $booking),
            ];
        }

        return $params;
    }

    private function paymentMethods(): array
    {
        return [
            'gopay' => [
                'label' => 'GoPay',
                'subtitle' => 'Masuk ke dompet digital GoPay',
                'badge' => 'E-Wallet',
                'enabled_payments' => ['gopay'],
            ],
            'qris' => [
                'label' => 'QRIS',
                'subtitle' => 'Scan dari aplikasi bank atau e-wallet',
                'badge' => 'Scan QR',
                'enabled_payments' => ['qris'],
            ],
            'bank_transfer' => [
                'label' => 'Transfer Bank (VA)',
                'subtitle' => 'Virtual Account dari berbagai bank',
                'badge' => 'Bank',
                'enabled_payments' => ['bank_transfer'],
            ],
            'credit_card' => [
                'label' => 'Kartu Kredit',
                'subtitle' => 'Visa, Mastercard, dan kartu lainnya',
                'badge' => 'Kartu',
                'enabled_payments' => ['credit_card'],
            ],
        ];
    }
}
