@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
<div class="page-content">

    <div class="page-header">
        <a href="{{ route('booking.history') }}" style="display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#1E293B;border-radius:10px;text-decoration:none;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
        </a>
        <span class="page-header-title">Pembayaran</span>
    </div>

    <div style="padding:20px;">

        @if($errors->any())
            <div class="alert alert-error">@foreach($errors->all() as $e){{ $e }}@endforeach</div>
        @endif

        @if(session('success'))
            <div class="alert alert-success" style="margin-bottom:16px;">{{ session('success') }}</div>
        @endif

        @php
            $selectedMethod = $paymentMethods[$selectedPaymentMethod] ?? null;
        @endphp

        <div style="position:relative;overflow:hidden;background:linear-gradient(135deg,#0F172A 0%,#12233F 55%,#0F766E 100%);border:1px solid rgba(255,255,255,0.08);border-radius:24px;padding:22px;margin-bottom:20px;box-shadow:0 20px 45px rgba(2,6,23,0.35);">
            <div style="position:absolute;inset:-40px auto auto -40px;width:130px;height:130px;border-radius:999px;background:rgba(34,197,94,0.14);filter:blur(8px);"></div>
            <div style="position:absolute;right:-30px;top:-30px;width:120px;height:120px;border-radius:999px;background:rgba(14,165,233,0.16);filter:blur(10px);"></div>
            <div style="position:relative;display:flex;align-items:flex-start;justify-content:space-between;gap:16px;">
                <div>
                    <p style="color:#86EFAC;font-size:11px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;margin:0 0 8px;">Midtrans Sandbox</p>
                    <h3 style="font-size:22px;line-height:1.2;font-weight:800;margin:0 0 10px;max-width:220px;">Pilih bank atau e-wallet tujuan</h3>
                    <p style="color:#CBD5E1;font-size:13px;line-height:1.6;margin:0;max-width:250px;">Metode yang dipilih akan mengarahkan Snap ke bank VA atau e-wallet tertentu.</p>
                </div>
                <div style="width:62px;height:62px;border-radius:20px;background:rgba(15,23,42,0.55);border:1px solid rgba(255,255,255,0.12);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#86EFAC" stroke-width="2">
                        <path d="M12 2l2.5 6.5L21 11l-6.5 2.5L12 20l-2.5-6.5L3 11l6.5-2.5L12 2z"/>
                    </svg>
                </div>
            </div>
            <div style="position:relative;display:flex;flex-wrap:wrap;gap:8px;margin-top:16px;">
                <span style="padding:8px 12px;border-radius:999px;background:rgba(15,23,42,0.55);border:1px solid rgba(255,255,255,0.08);color:#E2E8F0;font-size:12px;font-weight:700;">GoPay</span>
                <span style="padding:8px 12px;border-radius:999px;background:rgba(15,23,42,0.55);border:1px solid rgba(255,255,255,0.08);color:#E2E8F0;font-size:12px;font-weight:700;">QRIS</span>
                <span style="padding:8px 12px;border-radius:999px;background:rgba(15,23,42,0.55);border:1px solid rgba(255,255,255,0.08);color:#E2E8F0;font-size:12px;font-weight:700;">Transfer Bank VA</span>
                <span style="padding:8px 12px;border-radius:999px;background:rgba(15,23,42,0.55);border:1px solid rgba(255,255,255,0.08);color:#E2E8F0;font-size:12px;font-weight:700;">Kartu Kredit</span>
            </div>
        </div>

        {{-- Booking Summary --}}
        <div style="background:#1E293B;border:1px solid rgba(255,255,255,0.08);border-radius:20px;padding:20px;margin-bottom:20px;">
            <h3 style="font-size:13px;font-weight:700;color:#64748B;margin:0 0 16px;text-transform:uppercase;letter-spacing:0.08em;">Ringkasan Booking</h3>
            <div style="display:flex;flex-direction:column;gap:10px;">
                <div style="display:flex;justify-content:space-between;"><span style="color:#94A3B8;font-size:13px;">Lapangan</span><span style="color:white;font-weight:600;font-size:13px;">{{ $booking->court->name }}</span></div>
                <div style="display:flex;justify-content:space-between;"><span style="color:#94A3B8;font-size:13px;">Tanggal</span><span style="color:white;font-weight:600;font-size:13px;">{{ $booking->date->translatedFormat('d M Y') }}</span></div>
                <div style="display:flex;justify-content:space-between;"><span style="color:#94A3B8;font-size:13px;">Waktu</span><span style="color:white;font-weight:600;font-size:13px;">{{ substr($booking->start_time,0,5) }} – {{ substr($booking->end_time,0,5) }}</span></div>
                <div style="height:1px;background:rgba(255,255,255,0.06);"></div>
                <div style="display:flex;justify-content:space-between;"><span style="color:white;font-weight:700;">Total</span><span style="color:#22C55E;font-weight:800;font-size:20px;">{{ $booking->formatted_price }}</span></div>
            </div>
        </div>

        {{-- Kode Booking --}}
        <div style="background:#1E293B;border:1px solid rgba(255,255,255,0.08);border-radius:16px;padding:16px;margin-bottom:20px;display:flex;align-items:center;justify-content:space-between;">
            <div>
                <p style="color:#64748B;font-size:11px;margin:0 0 4px;text-transform:uppercase;letter-spacing:0.08em;">Kode Booking</p>
                <p style="color:#22C55E;font-size:16px;font-weight:800;font-family:monospace;margin:0;">{{ $booking->booking_code }}</p>
            </div>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#334155" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
        </div>

        <form method="POST" action="{{ route('payment.method', $booking) }}" style="margin-bottom:24px;">
            @csrf
            <div style="background:#1E293B;border:1px solid rgba(255,255,255,0.08);border-radius:20px;padding:18px;margin-bottom:14px;">
                <h3 style="font-size:13px;font-weight:700;color:#64748B;margin:0 0 10px;text-transform:uppercase;letter-spacing:0.08em;">Metode Pembayaran</h3>
                <p style="color:#94A3B8;font-size:13px;margin:0;line-height:1.5;">Pilih satu metode agar Snap langsung membuka bank atau e-wallet tujuan yang sesuai.</p>
            </div>

            <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin-bottom:16px;">
                @foreach($paymentMethods as $methodKey => $method)
                    <label style="display:block;cursor:pointer;">
                        <input type="radio" name="payment_method" value="{{ $methodKey }}" style="position:absolute;opacity:0;pointer-events:none;" {{ $selectedPaymentMethod === $methodKey ? 'checked' : '' }}>
                        <div style="height:100%;min-height:140px;border-radius:18px;padding:14px;display:flex;flex-direction:column;justify-content:space-between;background:{{ $selectedPaymentMethod === $methodKey ? 'linear-gradient(135deg, rgba(34,197,94,0.18), rgba(15,23,42,0.92))' : '#0F172A' }};border:1px solid {{ $selectedPaymentMethod === $methodKey ? 'rgba(34,197,94,0.45)' : 'rgba(255,255,255,0.08)' }};box-shadow:{{ $selectedPaymentMethod === $methodKey ? '0 0 0 1px rgba(34,197,94,0.12), 0 12px 24px rgba(2,6,23,0.35)' : 'none' }};">
                            <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;">
                                <div style="width:46px;height:46px;border-radius:14px;background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.08);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                    @switch($methodKey)
                                        @case('gopay')
                                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none">
                                                <path d="M8 5h5.5a4 4 0 1 1 0 8H8V5z" fill="#00AA5B"/>
                                                <path d="M8 13h4.2c1.8 0 3.3 1.2 3.3 2.9S14 19 12.2 19H8v-6z" fill="#00AA5B" opacity="0.72"/>
                                            </svg>
                                            @break
                                        @case('qris')
                                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4z"/>
                                                <path d="M14 14h3v3h-3z"/>
                                                <path d="M17 17h3v3h-3z"/>
                                                <path d="M14 17h3v3h-3z"/>
                                            </svg>
                                            @break
                                        @case('bank_transfer')
                                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#2563EB" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                <line x1="3" y1="9" x2="21" y2="9"/>
                                                <path d="M4 21h16a1 1 0 0 0 1-1V9a1 1 0 0 0-1-1H4a1 1 0 0 0-1 1v11a1 1 0 0 0 1 1z"/>
                                                <path d="M7 14h2m4 0h2m4 0h2"/>
                                            </svg>
                                            @break
                                        @case('credit_card')
                                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#EC4899" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="1" y="4" width="22" height="16" rx="2" ry="2"/>
                                                <line x1="1" y1="10" x2="23" y2="10"/>
                                            </svg>
                                            @break
                                    @endswitch
                                </div>
                                <span style="padding:6px 10px;border-radius:999px;background:rgba(255,255,255,0.06);color:#CBD5E1;font-size:11px;font-weight:700;">{{ $method['badge'] }}</span>
                            </div>
                            <div style="margin-top:12px;">
                                <p style="color:white;font-size:14px;font-weight:800;margin:0 0 4px;">{{ $method['label'] }}</p>
                                <p style="color:#94A3B8;font-size:12px;line-height:1.45;margin:0;">{{ $method['subtitle'] }}</p>
                            </div>
                            <div style="margin-top:12px;color:#86EFAC;font-size:11px;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;">{{ $selectedPaymentMethod === $methodKey ? 'Terpilih' : 'Pilih metode ini' }}</div>
                        </div>
                    </label>
                @endforeach
            </div>

            <button type="submit" class="btn btn-primary btn-full btn-lg" style="margin-bottom:10px;">
                Simpan Pilihan Metode
            </button>
        </form>

        @if($selectedMethod)
            <div style="background:#1E293B;border:1px solid rgba(34,197,94,0.2);border-radius:16px;padding:16px;margin-bottom:18px;display:flex;justify-content:space-between;gap:16px;align-items:center;">
                <div>
                    <p style="color:#64748B;font-size:11px;margin:0 0 4px;text-transform:uppercase;letter-spacing:0.08em;">Metode terpilih</p>
                    <p style="color:white;font-size:15px;font-weight:800;margin:0 0 4px;">{{ $selectedMethod['label'] }}</p>
                    <p style="color:#94A3B8;font-size:12px;margin:0;">{{ $selectedMethod['subtitle'] }}</p>
                </div>
                <div style="padding:10px 12px;border-radius:999px;background:rgba(34,197,94,0.12);color:#86EFAC;font-size:12px;font-weight:800;white-space:nowrap;">Siap dibayar</div>
            </div>
        @endif

        {{-- Pay Button --}}
        @if($booking->status === 'pending' && $booking->payment && $booking->payment->snap_token)
            <button id="pay-btn" class="btn btn-primary btn-full btn-lg glow-pulse" onclick="payNow()">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                Bayar Sekarang
            </button>
        @elseif($booking->status === 'paid')
            <div style="background:rgba(34,197,94,0.1);border:1px solid rgba(34,197,94,0.25);border-radius:14px;padding:16px;text-align:center;">
                <p style="color:#4ADE80;font-weight:700;margin:0;">✅ Pembayaran sudah selesai</p>
            </div>
        @else
            <div class="alert alert-error">Pilih metode pembayaran dulu untuk membuat token Midtrans.</div>
        @endif

    </div>
</div>

<x-bottom-nav />

@push('scripts')
@if($booking->status === 'pending' && $booking->payment && $booking->payment->snap_token)
<script src="{{ config('midtrans.snap_url') }}" data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
function payNow() {
    const btn = document.getElementById('pay-btn');
    btn.disabled = true;
    btn.innerHTML = '<div class="spinner"></div>';

    window.snap.pay('{{ $booking->payment->snap_token }}', {
        onSuccess: function(result) {
            window.location.href = "{{ route('payment.success', $booking) }}";
        },
        onPending: function(result) {
            alert('Menunggu konfirmasi pembayaran.');
            window.location.href = "{{ route('booking.history') }}";
        },
        onError: function(result) {
            alert('Pembayaran gagal: ' + result.status_message);
            btn.disabled = false;
            btn.innerHTML = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg> Bayar Sekarang';
        },
        onClose: function() {
            btn.disabled = false;
            btn.innerHTML = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg> Bayar Sekarang';
        }
    });
}
</script>
@endif
@endpush

@endsection
