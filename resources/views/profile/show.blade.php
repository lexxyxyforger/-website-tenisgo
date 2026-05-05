@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="page-content">

    <div style="padding:20px 20px 0;">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
    </div>

    {{-- Avatar & Name --}}
    <div style="text-align:center;padding:28px 20px 20px;">
        <div style="width:84px;height:84px;border-radius:50%;background:linear-gradient(135deg,#1E293B,#334155);border:3px solid rgba(34,197,94,0.35);margin:0 auto 12px;overflow:hidden;display:flex;align-items:center;justify-content:center;position:relative;">
            @if($user->avatar)
                <img src="{{ asset('storage/'.$user->avatar) }}" style="width:100%;height:100%;object-fit:cover;">
            @else
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#334155" stroke-width="1.5"><circle cx="12" cy="8" r="4"/><path d="M6 20v-2a6 6 0 0 1 12 0v2"/></svg>
            @endif
        </div>
        <h2 style="font-size:20px;font-weight:800;color:white;margin:0 0 4px;">{{ $user->name }}</h2>
        <p style="color:#64748B;font-size:13px;margin:0 0 4px;">{{ $user->email }}</p>
        @if($user->phone)
            <p style="color:#64748B;font-size:13px;margin:0;">📞 {{ $user->phone }}</p>
        @endif
        @if($user->isAdmin())
            <span style="display:inline-block;margin-top:8px;background:rgba(234,179,8,0.15);border:1px solid rgba(234,179,8,0.3);color:#FCD34D;font-size:11px;font-weight:700;padding:3px 12px;border-radius:999px;letter-spacing:0.06em;text-transform:uppercase;">Admin</span>
        @endif
    </div>

    <div style="padding:0 20px 20px;">

        {{-- Quick Stats --}}
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:20px;">
            @php
                $totalBookings = $user->bookings()->count();
                $paidBookings  = $user->bookings()->where('status','paid')->count();
            @endphp
            <div style="background:#1E293B;border:1px solid rgba(255,255,255,0.06);border-radius:16px;padding:16px;text-align:center;">
                <p style="font-size:26px;font-weight:800;color:#22C55E;margin:0;">{{ $totalBookings }}</p>
                <p style="font-size:12px;color:#64748B;margin:4px 0 0;">Total Booking</p>
            </div>
            <div style="background:#1E293B;border:1px solid rgba(255,255,255,0.06);border-radius:16px;padding:16px;text-align:center;">
                <p style="font-size:26px;font-weight:800;color:#22C55E;margin:0;">{{ $paidBookings }}</p>
                <p style="font-size:12px;color:#64748B;margin:4px 0 0;">Selesai</p>
            </div>
        </div>

        {{-- Menu Group 1: Akun --}}
        <div style="background:#1E293B;border:1px solid rgba(255,255,255,0.06);border-radius:20px;overflow:hidden;margin-bottom:14px;">
            <p style="font-size:11px;font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:0.08em;padding:14px 20px 6px;">Akun</p>

            <a href="{{ route('profile.edit') }}" style="display:flex;align-items:center;gap:14px;padding:14px 20px;text-decoration:none;border-top:1px solid rgba(255,255,255,0.04);">
                <div style="width:36px;height:36px;background:rgba(34,197,94,0.1);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                </div>
                <span style="color:#CBD5E1;font-size:14px;font-weight:500;flex:1;">Edit Profil</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#334155" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            </a>

            <a href="{{ route('profile.edit') }}#change-password" style="display:flex;align-items:center;gap:14px;padding:14px 20px;text-decoration:none;border-top:1px solid rgba(255,255,255,0.04);">
                <div style="width:36px;height:36px;background:rgba(34,197,94,0.1);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </div>
                <span style="color:#CBD5E1;font-size:14px;font-weight:500;flex:1;">Ubah Password</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#334155" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            </a>
        </div>

        {{-- Menu Group 2: Pembayaran --}}
        <div style="background:#1E293B;border:1px solid rgba(255,255,255,0.06);border-radius:20px;overflow:hidden;margin-bottom:14px;">
            <p style="font-size:11px;font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:0.08em;padding:14px 20px 6px;">Pembayaran</p>

            <a href="{{ route('profile.payment') }}" style="display:flex;align-items:center;gap:14px;padding:14px 20px;text-decoration:none;border-top:1px solid rgba(255,255,255,0.04);">
                <div style="width:36px;height:36px;background:rgba(34,197,94,0.1);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                </div>
                <div style="flex:1;">
                    <span style="color:#CBD5E1;font-size:14px;font-weight:500;display:block;">Metode Pembayaran</span>
                    @if($user->preferred_payment)
                        <span style="color:#22C55E;font-size:12px;">{{ $user->preferred_payment }}</span>
                    @else
                        <span style="color:#475569;font-size:12px;">Belum diatur</span>
                    @endif
                </div>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#334155" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            </a>
        </div>

        {{-- Menu Group 3: Informasi --}}
        <div style="background:#1E293B;border:1px solid rgba(255,255,255,0.06);border-radius:20px;overflow:hidden;margin-bottom:20px;">
            <p style="font-size:11px;font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:0.08em;padding:14px 20px 6px;">Informasi</p>

            <a href="{{ route('profile.help') }}" style="display:flex;align-items:center;gap:14px;padding:14px 20px;text-decoration:none;border-top:1px solid rgba(255,255,255,0.04);">
                <div style="width:36px;height:36px;background:rgba(34,197,94,0.1);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                </div>
                <span style="color:#CBD5E1;font-size:14px;font-weight:500;flex:1;">Bantuan & FAQ</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#334155" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            </a>

            <a href="{{ route('profile.about') }}" style="display:flex;align-items:center;gap:14px;padding:14px 20px;text-decoration:none;border-top:1px solid rgba(255,255,255,0.04);">
                <div style="width:36px;height:36px;background:rgba(34,197,94,0.1);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                </div>
                <span style="color:#CBD5E1;font-size:14px;font-weight:500;flex:1;">Tentang PadelGo</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#334155" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            </a>
        </div>

        {{-- Logout --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" style="width:100%;padding:14px;background:rgba(239,68,68,0.12);border:1px solid rgba(239,68,68,0.25);border-radius:16px;color:#F87171;font-size:14px;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                Keluar dari Akun
            </button>
        </form>

    </div>
</div>

<x-bottom-nav />
@endsection
