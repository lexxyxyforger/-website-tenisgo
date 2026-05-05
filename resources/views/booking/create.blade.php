@extends('layouts.app')

@section('title', 'Konfirmasi Booking')

@section('content')
<div class="page-content">

    {{-- Header --}}
    <div class="page-header">
        <a href="{{ route('courts.show', $court) }}" style="display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#1E293B;border-radius:10px;text-decoration:none;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
        </a>
        <span class="page-header-title">Konfirmasi Booking</span>
    </div>

    <div style="padding:20px;">

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- Court Summary --}}
        <div style="background:#1E293B;border:1px solid rgba(255,255,255,0.08);border-radius:20px;overflow:hidden;margin-bottom:20px;">
            <div style="padding:16px;display:flex;gap:14px;align-items:center;">
                <div style="width:64px;height:64px;background:#334155;border-radius:14px;overflow:hidden;flex-shrink:0;display:flex;align-items:center;justify-content:center;">
                    @if($court->image && file_exists(public_path('storage/'.$court->image)))
                        <img src="{{ asset('storage/'.$court->image) }}" style="width:100%;height:100%;object-fit:cover;">
                    @else
                        <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2"><circle cx="12" cy="12" r="10"/></svg>
                    @endif
                </div>
                <div>
                    <h2 style="font-size:16px;font-weight:800;color:white;margin:0 0 4px;">{{ $court->name }}</h2>
                    <span class="court-type-badge" style="font-size:11px;">{{ $court->type }}</span>
                </div>
            </div>
        </div>

        {{-- Booking Details --}}
        <div style="background:#1E293B;border:1px solid rgba(255,255,255,0.08);border-radius:20px;padding:20px;margin-bottom:20px;">
            <h3 style="font-size:14px;font-weight:700;color:white;margin:0 0 16px;">Detail Booking</h3>

            @php
                $start = \Carbon\Carbon::parse($start_time);
                $end   = \Carbon\Carbon::parse($end_time);
                $hours = (int) abs($start->diffInHours($end));
                $total = $court->price_per_hour * $hours;
            @endphp

            <div style="display:flex;flex-direction:column;gap:12px;">
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span style="color:#64748B;font-size:13px;">Tanggal</span>
                    <span style="color:white;font-weight:600;font-size:14px;">{{ \Carbon\Carbon::parse($date)->translatedFormat('d M Y') }}</span>
                </div>
                <div style="height:1px;background:rgba(255,255,255,0.06);"></div>
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span style="color:#64748B;font-size:13px;">Waktu</span>
                    <span style="color:white;font-weight:600;font-size:14px;">{{ $start_time }} – {{ $end_time }}</span>
                </div>
                <div style="height:1px;background:rgba(255,255,255,0.06);"></div>
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span style="color:#64748B;font-size:13px;">Durasi</span>
                    <span style="color:white;font-weight:600;font-size:14px;">{{ $hours }} jam</span>
                </div>
                <div style="height:1px;background:rgba(255,255,255,0.06);"></div>
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span style="color:#64748B;font-size:13px;">Harga/jam</span>
                    <span style="color:white;font-weight:600;font-size:14px;">{{ $court->formatted_price }}</span>
                </div>
                <div style="height:1px;background:rgba(255,255,255,0.06);"></div>
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span style="color:white;font-weight:700;font-size:15px;">Total</span>
                    <span style="color:#22C55E;font-weight:800;font-size:20px;">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        {{-- Payment Note --}}
        <div style="display:flex;gap:10px;background:rgba(34,197,94,0.08);border:1px solid rgba(34,197,94,0.2);border-radius:14px;padding:14px;margin-bottom:28px;align-items:flex-start;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2" flex-shrink="0" style="flex-shrink:0;margin-top:1px;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <p style="color:#94A3B8;font-size:13px;margin:0;line-height:1.5;">Anda akan diarahkan ke halaman pembayaran setelah mengkonfirmasi booking ini.</p>
        </div>

        {{-- Submit --}}
        <form method="POST" action="{{ route('booking.store') }}">
            @csrf
            <input type="hidden" name="court_id" value="{{ $court->id }}">
            <input type="hidden" name="date" value="{{ $date }}">
            <input type="hidden" name="start_time" value="{{ $start_time }}">
            <input type="hidden" name="end_time" value="{{ $end_time }}">
            <button type="submit" class="btn btn-primary btn-full btn-lg">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 12l2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/></svg>
                Konfirmasi & Bayar
            </button>
        </form>

        <a href="{{ route('courts.show', $court) }}" class="btn btn-secondary btn-full" style="display:flex;margin-top:12px;">Kembali</a>

    </div>
</div>

<x-bottom-nav />
@endsection
