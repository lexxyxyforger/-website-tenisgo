@extends('layouts.admin')

@section('title', 'Detail Booking')

@section('content')

<div style="display:grid;grid-template-columns:2fr 1fr;gap:24px;">
    
    {{-- Main Detail --}}
    <div>
        <div style="background:#1E293B;border:1px solid rgba(255,255,255,0.06);border-radius:16px;padding:24px;margin-bottom:24px;">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:24px;">
                <div>
                    <p style="color:#94A3B8;font-size:12px;text-transform:uppercase;letter-spacing:0.05em;margin:0 0 4px;">Kode Booking</p>
                    <h3 style="font-family:monospace;font-size:24px;color:#22C55E;font-weight:800;margin:0;">{{ $booking->booking_code }}</h3>
                </div>
                <span class="badge {{ $booking->status_badge }}" style="padding:6px 16px;font-size:13px;">{{ $booking->status_label }}</span>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:24px;">
                <div>
                    <h4 style="font-size:14px;color:#64748B;margin:0 0 6px;">Informasi Pemesan</h4>
                    <p style="color:white;font-weight:600;margin:0 0 2px;">{{ $booking->user->name }}</p>
                    <p style="color:#CBD5E1;font-size:13px;margin:0;">{{ $booking->user->email }}</p>
                    <p style="color:#CBD5E1;font-size:13px;margin:0;">{{ $booking->user->phone ?? '-' }}</p>
                </div>
                <div>
                    <h4 style="font-size:14px;color:#64748B;margin:0 0 6px;">Informasi Lapangan</h4>
                    <p style="color:white;font-weight:600;margin:0 0 2px;">{{ $booking->court->name }}</p>
                    <p style="color:#CBD5E1;font-size:13px;margin:0;">{{ $booking->court->type }}</p>
                </div>
            </div>

            <div>
                <h4 style="font-size:14px;color:#64748B;margin:0 0 12px;">Waktu & Tagihan</h4>
                <div style="background:rgba(255,255,255,0.02);border:1px solid rgba(255,255,255,0.04);border-radius:12px;padding:16px;">
                    <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
                        <span style="color:#94A3B8;">Tanggal Main</span>
                        <span style="color:white;font-weight:600;">{{ $booking->date->translatedFormat('l, d F Y') }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;margin-bottom:8px;">
                        <span style="color:#94A3B8;">Jam</span>
                        <span style="color:white;font-weight:600;">{{ substr($booking->start_time,0,5) }} - {{ substr($booking->end_time,0,5) }} ({{ $booking->duration }} Jam)</span>
                    </div>
                    <div style="height:1px;background:rgba(255,255,255,0.04);margin:12px 0;"></div>
                    <div style="display:flex;justify-content:space-between;align-items:center;">
                        <span style="color:#94A3B8;font-size:15px;">Total Harga</span>
                        <span style="color:#22C55E;font-size:20px;font-weight:800;">{{ $booking->formatted_price }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Sidebar Details (Status Update & Payment Info) --}}
    <div>
        <div style="background:#1E293B;border:1px solid rgba(255,255,255,0.06);border-radius:16px;padding:24px;margin-bottom:24px;">
            <h3 style="font-size:16px;font-weight:700;color:white;margin:0 0 16px;">Ubah Status</h3>
            <form method="POST" action="{{ route('admin.bookings.status', $booking) }}">
                @csrf @method('PATCH')
                <div style="margin-bottom:16px;">
                    <select name="status" class="input" style="appearance:auto;">
                        <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Menunggu</option>
                        <option value="paid" {{ $booking->status == 'paid' ? 'selected' : '' }}>Selesai (Paid)</option>
                        <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;padding:10px;">Update Status</button>
            </form>
        </div>

        @if($booking->payment)
        <div style="background:#1E293B;border:1px solid rgba(255,255,255,0.06);border-radius:16px;padding:24px;">
            <h3 style="font-size:16px;font-weight:700;color:white;margin:0 0 16px;">Data Pembayaran (Gateway)</h3>
            <div style="display:flex;flex-direction:column;gap:10px;font-size:13px;">
                <div style="display:flex;justify-content:space-between;">
                    <span style="color:#94A3B8;">Tipe Bayar</span>
                    <span style="color:white;font-weight:600;text-transform:uppercase;">{{ $booking->payment->payment_type ?? '-' }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span style="color:#94A3B8;">Trx ID</span>
                    <span style="color:white;font-weight:600;">{{ $booking->payment->transaction_id ?? '-' }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span style="color:#94A3B8;">Status Gateway</span>
                    <span style="color:white;font-weight:600;">{{ ucfirst($booking->payment->status) }}</span>
                </div>
            </div>
            
            @if($booking->payment->raw_response)
                <div style="margin-top:16px;">
                    <p style="color:#64748B;font-size:12px;margin:0 0 6px;">Raw Response</p>
                    <pre style="background:rgba(0,0,0,0.3);padding:10px;border-radius:8px;font-size:11px;color:#A78BFA;overflow-x:auto;margin:0;">{{ json_encode($booking->payment->raw_response, JSON_PRETTY_PRINT) }}</pre>
                </div>
            @endif
        </div>
        @endif
    </div>

</div>

@endsection
