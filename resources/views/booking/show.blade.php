@extends('layouts.app')

@section('title', 'Detail Booking')

@section('content')
<div class="page-content">
    <div class="page-header">
        <a href="{{ route('booking.history') }}" style="display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#1E293B;border-radius:10px;text-decoration:none;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
        </a>
        <span class="page-header-title">Detail Booking</span>
    </div>

    <div style="padding:20px;">

        {{-- Booking Code --}}
        <div style="background:#1E293B;border:1px solid rgba(255,255,255,0.08);border-radius:20px;padding:20px;margin-bottom:16px;text-align:center;">
            <p style="color:#64748B;font-size:12px;margin:0 0 8px;text-transform:uppercase;letter-spacing:0.08em;">Kode Booking</p>
            <p style="font-size:22px;font-weight:800;color:#22C55E;margin:0 0 8px;font-family:monospace;">{{ $booking->booking_code }}</p>
            <span class="badge {{ $booking->status_badge }}" style="margin:0 auto;">{{ $booking->status_label }}</span>
        </div>

        {{-- Court info --}}
        <div style="background:#1E293B;border:1px solid rgba(255,255,255,0.08);border-radius:20px;padding:16px;margin-bottom:16px;display:flex;gap:14px;align-items:center;">
            <div style="width:60px;height:60px;background:#334155;border-radius:14px;overflow:hidden;flex-shrink:0;display:flex;align-items:center;justify-content:center;">
                @if($booking->court->image && file_exists(public_path('storage/'.$booking->court->image)))
                    <img src="{{ asset('storage/'.$booking->court->image) }}" style="width:100%;height:100%;object-fit:cover;">
                @else
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="1.5"><circle cx="12" cy="12" r="10"/></svg>
                @endif
            </div>
            <div>
                <h2 style="font-size:16px;font-weight:800;color:white;margin:0 0 4px;">{{ $booking->court->name }}</h2>
                <span class="court-type-badge" style="font-size:11px;">{{ $booking->court->type }}</span>
            </div>
        </div>

        {{-- Details --}}
        <div style="background:#1E293B;border:1px solid rgba(255,255,255,0.08);border-radius:20px;padding:20px;margin-bottom:16px;">
            <h3 style="font-size:14px;font-weight:700;color:white;margin:0 0 16px;">Informasi Booking</h3>
            <div style="display:flex;flex-direction:column;gap:12px;">
                <div style="display:flex;justify-content:space-between;"><span style="color:#64748B;font-size:13px;">Tanggal</span><span style="color:white;font-weight:600;font-size:13px;">{{ $booking->date->translatedFormat('d M Y') }}</span></div>
                <div style="height:1px;background:rgba(255,255,255,0.06);"></div>
                <div style="display:flex;justify-content:space-between;"><span style="color:#64748B;font-size:13px;">Waktu</span><span style="color:white;font-weight:600;font-size:13px;">{{ substr($booking->start_time,0,5) }} – {{ substr($booking->end_time,0,5) }}</span></div>
                <div style="height:1px;background:rgba(255,255,255,0.06);"></div>
                <div style="display:flex;justify-content:space-between;"><span style="color:#64748B;font-size:13px;">Durasi</span><span style="color:white;font-weight:600;font-size:13px;">{{ $booking->duration }} jam</span></div>
                <div style="height:1px;background:rgba(255,255,255,0.06);"></div>
                <div style="display:flex;justify-content:space-between;"><span style="color:white;font-weight:700;font-size:14px;">Total</span><span style="color:#22C55E;font-weight:800;font-size:18px;">{{ $booking->formatted_price }}</span></div>
            </div>
        </div>

        @if($booking->payment && $booking->payment->payment_type)
        <div style="background:#1E293B;border:1px solid rgba(255,255,255,0.08);border-radius:20px;padding:20px;margin-bottom:16px;">
            <h3 style="font-size:14px;font-weight:700;color:white;margin:0 0 12px;">Pembayaran</h3>
            <div style="display:flex;justify-content:space-between;"><span style="color:#64748B;font-size:13px;">Metode</span><span style="color:white;font-weight:600;font-size:13px;text-transform:uppercase;">{{ $booking->payment->payment_type ?? '-' }}</span></div>
        </div>
        @endif

        {{-- Actions --}}
        @if($booking->status === 'pending')
            <a href="{{ route('payment.show', $booking) }}" class="btn btn-primary btn-full" style="margin-bottom:12px;display:flex;">
                Bayar Sekarang
            </a>
            <form method="POST" action="{{ route('booking.cancel', $booking) }}" onsubmit="return confirm('Batalkan booking ini?')">
                @csrf
                <button type="submit" class="btn btn-danger btn-full">Batalkan Booking</button>
            </form>
        @elseif($booking->status === 'paid')
            <div style="background:rgba(34,197,94,0.08);border:1px solid rgba(34,197,94,0.2);border-radius:14px;padding:14px;text-align:center;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2" style="margin-bottom:6px;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                <p style="color:#4ADE80;font-size:14px;font-weight:600;margin:0;">Booking telah dibayar</p>
            </div>
        @endif

    </div>
</div>
<x-bottom-nav />
@endsection
