@extends('layouts.admin')

@section('title', 'Manajemen Booking')

@section('content')

<div style="background:#1E293B;border:1px solid rgba(255,255,255,0.06);border-radius:16px;overflow:hidden;">
    <div style="padding:20px;border-bottom:1px solid rgba(255,255,255,0.04);">
        <form method="GET" action="{{ route('admin.bookings.index') }}" style="display:flex;gap:16px;align-items:flex-end;flex-wrap:wrap;">
            
            <div style="flex:1;min-width:150px;">
                <label style="display:block;font-size:12px;color:#94A3B8;margin-bottom:6px;">Status</label>
                <select name="status" class="input" style="padding:8px 12px;appearance:auto;">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                    <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Selesai</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>
            
            <div style="flex:1;min-width:150px;">
                <label style="display:block;font-size:12px;color:#94A3B8;margin-bottom:6px;">Dari Tanggal</label>
                <input type="date" name="from" value="{{ request('from') }}" class="input" style="padding:8px 12px;">
            </div>
            
            <div style="flex:1;min-width:150px;">
                <label style="display:block;font-size:12px;color:#94A3B8;margin-bottom:6px;">Sampai Tanggal</label>
                <input type="date" name="to" value="{{ request('to') }}" class="input" style="padding:8px 12px;">
            </div>
            
            <div>
                <button type="submit" class="btn btn-secondary" style="padding:8px 24px;">Filter</button>
                @if(request()->anyFilled(['status', 'from', 'to']))
                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary" style="padding:8px 16px;background:transparent;border-color:transparent;color:#94A3B8;">Reset</a>
                @endif
            </div>

        </form>
    </div>

    <div style="overflow-x:auto;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Kode Booking</th>
                    <th>User</th>
                    <th>Lapangan</th>
                    <th>Jadwal Main</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th style="width:120px;text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                <tr>
                    <td><span style="font-family:monospace;font-weight:700;color:#CBD5E1;">{{ $booking->booking_code }}</span></td>
                    <td>
                        <span style="display:block;color:white;font-weight:600;">{{ $booking->user->name }}</span>
                        <span style="color:#64748B;font-size:12px;">{{ $booking->user->phone ?? $booking->user->email }}</span>
                    </td>
                    <td>{{ $booking->court->name }}</td>
                    <td>
                        <span style="display:block;">{{ $booking->date->translatedFormat('d M Y') }}</span>
                        <span style="color:#94A3B8;font-size:12px;">{{ substr($booking->start_time,0,5) }} - {{ substr($booking->end_time,0,5) }}</span>
                    </td>
                    <td><span style="color:#22C55E;font-weight:600;">{{ $booking->formatted_price }}</span></td>
                    <td><span class="badge {{ $booking->status_badge }}">{{ $booking->status_label }}</span></td>
                    <td>
                        <div style="display:flex;align-items:center;justify-content:center;gap:8px;">
                            <a href="{{ route('admin.bookings.show', $booking) }}" style="color:#3B82F6;background:rgba(59,130,246,0.1);padding:6px;border-radius:6px;text-decoration:none;" title="Lihat Detail">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;padding:32px;color:#64748B;">Tidak ada data booking.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($bookings->hasPages())
    <div style="padding:16px 20px;border-top:1px solid rgba(255,255,255,0.04);">
        {{ $bookings->links() }}
    </div>
    @endif
</div>

@endsection
