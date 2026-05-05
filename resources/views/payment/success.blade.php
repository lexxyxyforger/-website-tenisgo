@extends('layouts.app')

@section('title', 'Booking Berhasil!')

@section('content')
<div style="min-height:100dvh;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:28px 24px;background:#0F172A;">

    {{-- Success Icon --}}
    <div class="success-icon" style="width:96px;height:96px;background:linear-gradient(135deg,#22C55E,#16A34A);border-radius:50%;display:flex;align-items:center;justify-content:center;margin-bottom:24px;box-shadow:0 0 48px rgba(34,197,94,0.5);">
        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
            <polyline points="22 4 12 14.01 9 11.01"/>
        </svg>
    </div>

    <h1 style="font-size:26px;font-weight:800;color:white;margin:0 0 8px;text-align:center;">Booking Berhasil!</h1>
    <p style="color:#64748B;font-size:15px;text-align:center;margin:0 0 32px;line-height:1.5;">Terima kasih, booking kamu sudah dikonfirmasi.</p>

    {{-- Booking card --}}
    <div style="width:100%;max-width:340px;background:#1E293B;border:1px solid rgba(255,255,255,0.08);border-radius:20px;padding:20px;margin-bottom:28px;">
        <div style="text-align:center;margin-bottom:16px;padding-bottom:16px;border-bottom:1px solid rgba(255,255,255,0.06);">
            <p style="color:#64748B;font-size:11px;margin:0 0 6px;text-transform:uppercase;letter-spacing:0.08em;">Kode Booking</p>
            <p style="font-size:20px;font-weight:800;color:#22C55E;margin:0;font-family:monospace;">{{ $booking->booking_code }}</p>
        </div>
        <div style="display:flex;flex-direction:column;gap:10px;">
            <div style="display:flex;justify-content:space-between;"><span style="color:#94A3B8;font-size:13px;">Lapangan</span><span style="color:white;font-weight:600;font-size:13px;">{{ $booking->court->name }}</span></div>
            <div style="display:flex;justify-content:space-between;"><span style="color:#94A3B8;font-size:13px;">Tanggal</span><span style="color:white;font-weight:600;font-size:13px;">{{ $booking->date->translatedFormat('d M Y') }}</span></div>
            <div style="display:flex;justify-content:space-between;"><span style="color:#94A3B8;font-size:13px;">Waktu</span><span style="color:white;font-weight:600;font-size:13px;">{{ substr($booking->start_time,0,5) }} – {{ substr($booking->end_time,0,5) }}</span></div>
            <div style="display:flex;justify-content:space-between;"><span style="color:#94A3B8;font-size:13px;">Total</span><span style="color:#22C55E;font-weight:800;font-size:16px;">{{ $booking->formatted_price }}</span></div>
        </div>
    </div>

    {{-- Actions --}}
    <div style="width:100%;max-width:340px;display:flex;flex-direction:column;gap:12px;">
        <a href="{{ route('booking.history') }}" class="btn btn-primary btn-full" style="display:flex;">
            Lihat Detail Booking
        </a>
        <a href="{{ route('home') }}" class="btn btn-secondary btn-full" style="display:flex;">
            Kembali ke Home
        </a>
    </div>

</div>
@endsection
