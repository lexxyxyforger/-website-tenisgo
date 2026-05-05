@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

{{-- Top Stats Cards --}}
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:20px;margin-bottom:32px;">
    
    <div class="stat-card" style="display:flex;gap:16px;align-items:center;">
        <div style="width:56px;height:56px;border-radius:16px;background:rgba(34,197,94,0.15);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2"><path d="M19 4H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2z"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        </div>
        <div>
            <p style="color:#94A3B8;font-size:13px;margin:0 0 4px;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;">Total Booking</p>
            <h3 style="font-size:24px;color:white;margin:0;font-weight:800;">{{ $totalBookings }}</h3>
        </div>
    </div>

    <div class="stat-card" style="display:flex;gap:16px;align-items:center;">
        <div style="width:56px;height:56px;border-radius:16px;background:rgba(234,179,8,0.15);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#EAB308" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
        </div>
        <div>
            <p style="color:#94A3B8;font-size:13px;margin:0 0 4px;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;">Pendapatan</p>
            <h3 style="font-size:24px;color:#EAB308;margin:0;font-weight:800;">Rp {{ number_format($totalRevenue,0,',','.') }}</h3>
        </div>
    </div>

    <div class="stat-card" style="display:flex;gap:16px;align-items:center;">
        <div style="width:56px;height:56px;border-radius:16px;background:rgba(59,130,246,0.15);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#3B82F6" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2"/><line x1="12" x2="12" y1="4" y2="20"/><line x1="3" x2="21" y1="12" y2="12"/></svg>
        </div>
        <div>
            <p style="color:#94A3B8;font-size:13px;margin:0 0 4px;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;">Lapangan</p>
            <h3 style="font-size:24px;color:white;margin:0;font-weight:800;">{{ $totalCourts }}</h3>
        </div>
    </div>

    <div class="stat-card" style="display:flex;gap:16px;align-items:center;">
        <div style="width:56px;height:56px;border-radius:16px;background:rgba(236,72,153,0.15);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#EC4899" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <div>
            <p style="color:#94A3B8;font-size:13px;margin:0 0 4px;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;">Total User</p>
            <h3 style="font-size:24px;color:white;margin:0;font-weight:800;">{{ $totalUsers }}</h3>
        </div>
    </div>

</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
    {{-- Recent Bookings --}}
    <div style="background:#1E293B;border:1px solid rgba(255,255,255,0.06);border-radius:16px;padding:20px;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
            <h3 style="font-size:16px;font-weight:700;color:white;margin:0;">Booking Terbaru</h3>
            <a href="{{ route('admin.bookings.index') }}" style="color:#22C55E;font-size:13px;text-decoration:none;">Lihat Semua</a>
        </div>
        <div style="display:flex;flex-direction:column;gap:12px;">
            @foreach($recentBookings as $b)
                <div style="background:rgba(255,255,255,0.02);border:1px solid rgba(255,255,255,0.04);border-radius:12px;padding:12px;display:flex;align-items:center;justify-content:space-between;">
                    <div style="display:flex;align-items:center;gap:12px;">
                        <img src="{{ $b->user->avatar ? asset('storage/'.$b->user->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($b->user->name).'&background=334155&color=fff' }}" style="width:40px;height:40px;border-radius:8px;object-fit:cover;">
                        <div>
                            <p style="font-size:14px;color:white;font-weight:600;margin:0 0 2px;">{{ $b->user->name }} <span style="color:#64748B;font-size:12px;font-weight:400;margin-left:4px;">{{ $b->court->name }}</span></p>
                            <p style="color:#94A3B8;font-size:12px;margin:0;">{{ $b->date->format('d M') }}, {{ substr($b->start_time,0,5) }} • {{ $b->formatted_price }}</p>
                        </div>
                    </div>
                    <span class="badge {{ $b->status_badge }}">{{ $b->status_label }}</span>
                </div>
            @endforeach
            @if($recentBookings->isEmpty())
                <p style="color:#64748B;font-size:13px;text-align:center;padding:20px 0;">Belum ada booking.</p>
            @endif
        </div>
    </div>

    {{-- Pending Bookings --}}
    <div style="background:#1E293B;border:1px solid rgba(255,255,255,0.06);border-radius:16px;padding:20px;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
            <h3 style="font-size:16px;font-weight:700;color:white;margin:0;">Menunggu Pembayaran</h3>
        </div>
        <div style="display:flex;flex-direction:column;gap:12px;">
            @foreach($pendingBookings as $b)
                <div style="background:rgba(255,255,255,0.02);border:1px solid rgba(234,179,8,0.2);border-radius:12px;padding:12px;display:flex;align-items:center;justify-content:space-between;">
                    <div style="display:flex;align-items:center;gap:12px;">
                        <div>
                            <p style="font-size:14px;color:white;font-weight:600;margin:0 0 2px;">{{ $b->user->name }} <span style="color:#64748B;font-size:12px;font-weight:400;margin-left:4px;">{{ $b->booking_code }}</span></p>
                            <p style="color:#94A3B8;font-size:12px;margin:0;">{{ $b->court->name }} • {{ $b->formatted_price }}</p>
                        </div>
                    </div>
                    <span class="badge {{ $b->status_badge }}">{{ $b->status_label }}</span>
                </div>
            @endforeach
            @if($pendingBookings->isEmpty())
                <p style="color:#64748B;font-size:13px;text-align:center;padding:20px 0;">Tidak ada booking yang menunggu.</p>
            @endif
        </div>
    </div>
</div>
@endsection
