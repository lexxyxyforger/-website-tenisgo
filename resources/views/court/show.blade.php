@extends('layouts.app')

@section('title', $court->name)

@section('content')
<div class="page-content">

    {{-- Hero Image --}}
    <div style="position:relative;height:240px;overflow:hidden;">
        @if($court->image && file_exists(public_path('storage/'.$court->image)))
            <img src="{{ asset('storage/'.$court->image) }}" alt="{{ $court->name }}" style="width:100%;height:100%;object-fit:cover;">
        @else
            <div style="width:100%;height:100%;background:linear-gradient(135deg,#1E293B,#0F4D2A);display:flex;align-items:center;justify-content:center;">
                <svg width="80" height="80" viewBox="0 0 80 80" fill="none" opacity="0.4">
                    <circle cx="40" cy="40" r="32" stroke="#22C55E" stroke-width="2.5" fill="none"/>
                    <path d="M24 40c0-8.837 7.163-16 16-16s16 7.163 16 16" stroke="#22C55E" stroke-width="2.5" stroke-linecap="round"/>
                    <circle cx="40" cy="40" r="4" fill="#22C55E"/>
                </svg>
            </div>
        @endif
        <div style="position:absolute;inset:0;background:linear-gradient(to bottom,rgba(15,23,42,0.3),rgba(15,23,42,0.8));"></div>

        {{-- Back button --}}
        <a href="{{ route('home') }}" style="position:absolute;top:16px;left:16px;width:40px;height:40px;background:rgba(15,23,42,0.7);backdrop-filter:blur(12px);border-radius:12px;display:flex;align-items:center;justify-content:center;text-decoration:none;border:1px solid rgba(255,255,255,0.1);">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round"><polyline points="15 18 9 12 15 6"/></svg>
        </a>

        {{-- Type badge --}}
        <div style="position:absolute;bottom:16px;left:16px;">
            <span class="court-type-badge" style="font-size:12px;padding:4px 12px;">{{ $court->type }}</span>
        </div>
    </div>

    <div style="padding:20px;">
        {{-- Court Info --}}
        <div style="margin-bottom:20px;">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:8px;">
                <h1 style="font-size:22px;font-weight:800;color:white;margin:0;flex:1;">{{ $court->name }}</h1>
                <div class="court-rating" style="flex-shrink:0;margin-left:12px;">
                    <svg width="14" height="14" fill="#FCD34D" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    <span style="font-size:14px;font-weight:700;color:white;">{{ number_format($court->rating, 1) }}</span>
                </div>
            </div>

            <div style="display:flex;align-items:center;gap:6px;margin-bottom:12px;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#64748B" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                <span style="color:#64748B;font-size:13px;">{{ $court->location ?? 'Lokasi belum diatur' }}</span>
            </div>

            @if($court->description)
            <p style="color:#94A3B8;font-size:14px;line-height:1.6;margin:0;">{{ $court->description }}</p>
            @endif
        </div>

        {{-- Price --}}
        <div style="background:#1E293B;border:1px solid rgba(255,255,255,0.08);border-radius:16px;padding:16px;margin-bottom:24px;display:flex;align-items:center;justify-content:space-between;">
            <div>
                <p style="color:#64748B;font-size:12px;margin:0 0 4px;">Harga per jam</p>
                <p style="font-size:24px;font-weight:800;color:#22C55E;margin:0;">{{ $court->formatted_price }}</p>
            </div>
            <div style="width:48px;height:48px;background:rgba(34,197,94,0.15);border-radius:14px;display:flex;align-items:center;justify-content:center;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2"><path d="M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            </div>
        </div>

        {{-- Date Picker --}}
        <div style="margin-bottom:20px;">
            <h2 style="font-size:16px;font-weight:700;color:white;margin:0 0 12px;">Pilih Tanggal</h2>
            <input type="date" id="booking-date"
                class="input"
                min="{{ today()->format('Y-m-d') }}"
                value="{{ today()->format('Y-m-d') }}"
                style="width:100%;">
        </div>

        {{-- Time Slots --}}
        <div style="margin-bottom:24px;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                <h2 style="font-size:16px;font-weight:700;color:white;margin:0;">Pilih Waktu</h2>
                <div style="display:flex;gap:8px;align-items:center;">
                    <span style="display:flex;align-items:center;gap:4px;font-size:11px;color:#22C55E;">
                        <span style="width:10px;height:10px;background:rgba(34,197,94,0.3);border:1px solid #22C55E;border-radius:3px;display:inline-block;"></span>Tersedia
                    </span>
                    <span style="display:flex;align-items:center;gap:4px;font-size:11px;color:#F87171;">
                        <span style="width:10px;height:10px;background:rgba(239,68,68,0.3);border:1px solid #F87171;border-radius:3px;display:inline-block;"></span>Terpesan
                    </span>
                </div>
            </div>
            <div class="slot-grid" id="slot-grid">
                <div class="skeleton" style="height:44px;"></div>
                <div class="skeleton" style="height:44px;"></div>
                <div class="skeleton" style="height:44px;"></div>
                <div class="skeleton" style="height:44px;"></div>
                <div class="skeleton" style="height:44px;"></div>
                <div class="skeleton" style="height:44px;"></div>
                <div class="skeleton" style="height:44px;"></div>
                <div class="skeleton" style="height:44px;"></div>
            </div>
        </div>

        {{-- Selection Summary --}}
        <div id="selection-summary" style="display:none; background:#1E293B; border:1px solid rgba(34,197,94,0.2); border-radius:16px; padding:16px; margin-bottom:20px;">
            <p style="color:#64748B;font-size:12px;margin:0 0 8px;">Rangkuman Pilihan</p>
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px;">
                <span style="color:#94A3B8;font-size:13px;">Waktu</span>
                <span id="selected-time" style="color:white;font-weight:700;font-size:14px;"></span>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <span style="color:#94A3B8;font-size:13px;">Total</span>
                <span id="selected-price" style="color:#22C55E;font-weight:800;font-size:16px;"></span>
            </div>
        </div>

        {{-- Book Button --}}
        <a id="book-btn" href="#" class="btn btn-primary btn-full" style="display:none;font-size:16px;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
            Pesan Sekarang
        </a>
    </div>

</div>

<x-bottom-nav />

@push('scripts')
<script>
const courtId = {{ $court->id }};
const pricePerHour = {{ $court->price_per_hour }};
const slotsUrl = "{{ route('courts.slots', $court) }}";
const bookingBase = "{{ route('booking.create', $court) }}";

let selectedStart = null;
let selectedEnd = null;

async function loadSlots(date) {
    const grid = document.getElementById('slot-grid');
    grid.innerHTML = Array(8).fill('<div class="skeleton" style="height:44px;"></div>').join('');
    selectedStart = null; selectedEnd = null;
    updateSummary();

    const res = await fetch(`${slotsUrl}?date=${date}`);
    const slots = await res.json();

    grid.innerHTML = '';
    slots.forEach(slot => {
        const div = document.createElement('div');
        div.className = 'slot-item ' + (slot.is_booked ? 'slot-booked' : 'slot-available');
        div.textContent = slot.start;
        div.dataset.start = slot.start;
        div.dataset.end = slot.end;
        div.dataset.booked = slot.is_booked;
        if (!slot.is_booked) {
            div.addEventListener('click', () => selectSlot(div, slot));
        }
        grid.appendChild(div);
    });
}

function selectSlot(el, slot) {
    if (slot.is_booked) return;

    if (!selectedStart) {
        // Select start
        document.querySelectorAll('.slot-item').forEach(s => s.classList.remove('slot-selected'));
        el.classList.add('slot-selected');
        selectedStart = slot.start;
        selectedEnd = slot.end;
    } else if (selectedStart === slot.start) {
        // Deselect
        el.classList.remove('slot-selected');
        selectedStart = null; selectedEnd = null;
    } else {
        // Extend range
        const allSlots = Array.from(document.querySelectorAll('.slot-item'));
        const startIdx = allSlots.findIndex(s => s.dataset.start === selectedStart);
        const endIdx = allSlots.findIndex(s => s.dataset.start === slot.start);
        const [from, to] = startIdx < endIdx ? [startIdx, endIdx] : [endIdx, startIdx];

        // Check no booked in range
        const hasBooked = allSlots.slice(from, to+1).some(s => s.dataset.booked === 'true');
        if (hasBooked) {
            alert('Ada slot yang sudah dipesan dalam rentang waktu ini.');
            return;
        }

        document.querySelectorAll('.slot-item').forEach(s => s.classList.remove('slot-selected'));
        allSlots.slice(from, to+1).forEach(s => s.classList.add('slot-selected'));
        selectedStart = allSlots[from].dataset.start;
        selectedEnd = allSlots[to].dataset.end;
    }

    updateSummary();
}

function updateSummary() {
    const summary = document.getElementById('selection-summary');
    const bookBtn = document.getElementById('book-btn');

    if (selectedStart && selectedEnd) {
        const hours = timeDiff(selectedStart, selectedEnd);
        const total = pricePerHour * hours;
        document.getElementById('selected-time').textContent = `${selectedStart} – ${selectedEnd} (${hours} jam)`;
        document.getElementById('selected-price').textContent = 'Rp ' + total.toLocaleString('id-ID');
        summary.style.display = 'block';

        const date = document.getElementById('booking-date').value;
        bookBtn.href = `${bookingBase}?date=${date}&start_time=${selectedStart}&end_time=${selectedEnd}`;
        bookBtn.style.display = 'flex';
    } else {
        summary.style.display = 'none';
        bookBtn.style.display = 'none';
    }
}

function timeDiff(start, end) {
    const [sh,sm] = start.split(':').map(Number);
    const [eh,em] = end.split(':').map(Number);
    return (eh * 60 + em - sh * 60 - sm) / 60;
}

document.getElementById('booking-date').addEventListener('change', e => loadSlots(e.target.value));
loadSlots(document.getElementById('booking-date').value);
</script>
@endpush
@endsection
