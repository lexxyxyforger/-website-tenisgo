@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<div class="page-content">

    {{-- Header --}}
    <div style="padding:24px 20px 0; display:flex; align-items:flex-start; justify-content:space-between;">
        <div>
            <p style="color:#64748B;font-size:13px;margin:0 0 2px;">Halo, {{ auth()->user()->name }} 👋</p>
            <h1 style="font-size:20px;font-weight:800;color:white;margin:0;">Siap main padel hari ini?</h1>
        </div>
        <a href="{{ route('profile.show') }}" style="width:42px;height:42px;border-radius:14px;background:#1E293B;border:1px solid rgba(255,255,255,0.08);display:flex;align-items:center;justify-content:center;text-decoration:none;overflow:hidden;flex-shrink:0;">
            @if(auth()->user()->avatar)
                <img src="{{ asset('storage/'.auth()->user()->avatar) }}" style="width:100%;height:100%;object-fit:cover;">
            @else
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M6 20v-2a6 6 0 0 1 12 0v2"/></svg>
            @endif
        </a>
    </div>

    {{-- Promo Banner --}}
    <div style="padding:16px 20px;">
        <div class="promo-banner">
            <div style="font-size:11px;font-weight:700;color:#22C55E;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:4px;">🎉 Promo Spesial</div>
            <div style="font-size:18px;font-weight:800;color:white;margin-bottom:4px;">DISKON 20%</div>
            <div style="font-size:13px;color:#94A3B8;">Booking sebelum jam 7 pagi</div>
            <div style="margin-top:10px;">
                <span style="background:rgba(34,197,94,0.2);color:#22C55E;border:1px solid rgba(34,197,94,0.3);padding:4px 10px;border-radius:999px;font-size:11px;font-weight:700;">Gunakan Code: PAGI20</span>
            </div>
        </div>
    </div>

    {{-- Search --}}
    <div style="padding:0 20px 16px;">
        <form method="GET" action="{{ route('home') }}" style="position:relative;">
            <svg style="position:absolute;left:16px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:#64748B;" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"/><line x1="21" x2="16.65" y1="21" y2="16.65"/>
            </svg>
            <input type="text" name="search" class="search-bar" value="{{ request('search') }}" placeholder="Cari lapangan...">
        </form>
    </div>

    {{-- Filter Chips --}}
    <div style="padding:0 20px 16px;display:flex;gap:8px;overflow-x:auto;scrollbar-width:none;">
        <a href="{{ route('home') }}" class="filter-chip {{ !request('type') ? 'active' : '' }}">Semua</a>
        <a href="{{ route('home', ['type' => 'Indoor']) }}" class="filter-chip {{ request('type') === 'Indoor' ? 'active' : '' }}">Indoor</a>
        <a href="{{ route('home', ['type' => 'Outdoor']) }}" class="filter-chip {{ request('type') === 'Outdoor' ? 'active' : '' }}">Outdoor</a>
        <a href="{{ route('home', ['type' => 'Semi Indoor']) }}" class="filter-chip {{ request('type') === 'Semi Indoor' ? 'active' : '' }}">Semi Indoor</a>
    </div>

    {{-- Courts List --}}
    <div style="padding:0 20px;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
            <h2 class="section-title" style="margin:0;">Lapangan Tersedia</h2>
            <span style="color:#64748B;font-size:13px;">{{ $courts->count() }} lapangan</span>
        </div>

        @if($courts->isEmpty())
            <div style="text-align:center;padding:48px 20px;">
                <div style="font-size:48px;margin-bottom:12px;">🏸</div>
                <p style="color:#64748B;font-size:15px;">Tidak ada lapangan ditemukan.</p>
            </div>
        @else
            <div style="display:flex;flex-direction:column;gap:16px;">
                @foreach($courts as $court)
                <a href="{{ route('courts.show', $court) }}" class="court-card">
                    <div style="position:relative;">
                        <div style="width:100%;height:160px;background:linear-gradient(135deg,#1E293B,#334155);display:flex;align-items:center;justify-content:center;">
                            @if($court->image && file_exists(public_path('storage/'.$court->image)))
                                <img src="{{ asset('storage/'.$court->image) }}" alt="{{ $court->name }}" style="width:100%;height:160px;object-fit:cover;">
                            @else
                                <svg width="60" height="60" viewBox="0 0 60 60" fill="none" opacity="0.3">
                                    <circle cx="30" cy="30" r="24" stroke="#22C55E" stroke-width="2" fill="none"/>
                                    <path d="M18 30c0-6.627 5.373-12 12-12s12 5.373 12 12" stroke="#22C55E" stroke-width="2" stroke-linecap="round"/>
                                    <circle cx="30" cy="30" r="3" fill="#22C55E"/>
                                </svg>
                            @endif
                        </div>
                        <div style="position:absolute;top:12px;left:12px;">
                            <span class="court-type-badge">{{ $court->type }}</span>
                        </div>
                    </div>
                    <div class="court-card-body">
                        <div class="court-card-name">{{ $court->name }}</div>
                        <div class="court-card-meta">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#64748B" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            <span style="color:#64748B;font-size:12px;">{{ $court->location ?? 'Lokasi belum diatur' }}</span>
                            <div class="court-rating" style="margin-left:auto;">
                                <svg width="12" height="12" fill="#FCD34D" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                {{ number_format($court->rating, 1) }}
                            </div>
                        </div>
                        <div style="display:flex;align-items:center;justify-content:space-between;">
                            <div>
                                <span class="court-price">{{ $court->formatted_price }}</span>
                                <span style="color:#64748B;font-size:12px;"> /jam</span>
                            </div>
                            <div style="width:36px;height:36px;background:rgba(34,197,94,0.15);border:1px solid rgba(34,197,94,0.3);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2.5" stroke-linecap="round"><polyline points="9 18 15 12 9 6"/></svg>
                            </div>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        @endif
    </div>

</div>

<x-bottom-nav />
@endsection
