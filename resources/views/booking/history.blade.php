@extends('layouts.app')

@section('title', 'Riwayat Booking')

@section('content')
<div class="page-content">

    {{-- Header --}}
    <div class="page-header">
        <span class="page-header-title">Riwayat Booking</span>
    </div>

    <div style="padding:20px;">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($bookings->isEmpty())
            <div style="text-align:center;padding:60px 20px;">
                <div style="width:80px;height:80px;background:#1E293B;border-radius:24px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#334155" stroke-width="1.5"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                </div>
                <h3 style="font-size:16px;font-weight:700;color:#94A3B8;margin:0 0 8px;">Belum Ada Booking</h3>
                <p style="color:#475569;font-size:14px;margin:0 0 24px;">Mulai booking lapangan favoritmu sekarang!</p>
                <a href="{{ route('home') }}" class="btn btn-primary">Cari Lapangan</a>
            </div>
        @else
            <div style="display:flex;flex-direction:column;gap:12px;">
                @foreach($bookings as $booking)
                <a href="{{ route('booking.show', $booking) }}" class="history-item">
                    {{-- Court image thumb --}}
                    <div style="width:56px;height:56px;background:#334155;border-radius:14px;overflow:hidden;flex-shrink:0;display:flex;align-items:center;justify-content:center;">
                        @if($booking->court->image && file_exists(public_path('storage/'.$booking->court->image)))
                            <img src="{{ asset('storage/'.$booking->court->image) }}" style="width:100%;height:100%;object-fit:cover;">
                        @else
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="1.5"><circle cx="12" cy="12" r="10"/></svg>
                        @endif
                    </div>
                    <div style="flex:1;min-width:0;">
                        <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:4px;">
                            <h3 style="font-size:14px;font-weight:700;color:white;margin:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:160px;">{{ $booking->court->name }}</h3>
                            <span class="badge {{ $booking->status_badge }}">{{ $booking->status_label }}</span>
                        </div>
                        <p style="color:#64748B;font-size:12px;margin:0 0 4px;">{{ $booking->date->translatedFormat('d M Y') }} • {{ substr($booking->start_time,0,5) }}–{{ substr($booking->end_time,0,5) }}</p>
                        <p style="color:#22C55E;font-size:14px;font-weight:700;margin:0;">{{ $booking->formatted_price }}</p>
                    </div>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#334155" stroke-width="2" style="flex-shrink:0;"><polyline points="9 18 15 12 9 6"/></svg>
                </a>
                @endforeach
            </div>

            <div style="margin-top:20px;">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>

</div>

<x-bottom-nav />
@endsection
