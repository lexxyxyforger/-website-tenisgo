<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <meta name="theme-color" content="#0F172A">
    <title>Daftar – PadelGo</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body style="margin:0; background:#0F172A;">
<div class="app-container" style="min-height:100dvh; padding:28px 24px; display:flex; flex-direction:column; justify-content:center;">

    {{-- Logo --}}
    <div style="text-align:center; margin-bottom:32px;">
        <div style="width:64px;height:64px;background:linear-gradient(135deg,#22C55E,#16A34A);border-radius:18px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;box-shadow:0 0 30px rgba(34,197,94,0.4);">
            <svg width="36" height="36" viewBox="0 0 36 36" fill="none">
                <circle cx="18" cy="18" r="14" stroke="white" stroke-width="2" fill="none"/>
                <path d="M10 18c0-4.418 3.582-8 8-8s8 3.582 8 8" stroke="white" stroke-width="2" stroke-linecap="round"/>
                <circle cx="18" cy="18" r="2.5" fill="white"/>
            </svg>
        </div>
        <h1 style="font-size:24px;font-weight:800;color:white;margin:0 0 6px;">Buat Akun</h1>
        <p style="color:#64748B;font-size:14px;margin:0;">Daftar dan mulai booking lapangan</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        {{-- Name --}}
        <div class="input-group">
            <label class="input-label">Nama Lengkap</label>
            <div class="input-icon-wrap">
                <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="8" r="4"/><path d="M6 20v-2a6 6 0 0 1 12 0v2"/>
                </svg>
                <input class="input" type="text" name="name" value="{{ old('name') }}" placeholder="Nama Anda" required autofocus>
            </div>
            @error('name') <p style="color:#F87171;font-size:12px;margin-top:6px;">{{ $message }}</p> @enderror
        </div>

        {{-- Email --}}
        <div class="input-group">
            <label class="input-label">Email</label>
            <div class="input-icon-wrap">
                <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>
                </svg>
                <input class="input" type="email" name="email" value="{{ old('email') }}" placeholder="email@contoh.com" required>
            </div>
            @error('email') <p style="color:#F87171;font-size:12px;margin-top:6px;">{{ $message }}</p> @enderror
        </div>

        {{-- Phone --}}
        <div class="input-group">
            <label class="input-label">No. Handphone</label>
            <div class="input-icon-wrap">
                <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.15 12 19.79 19.79 0 0 1 1.08 3.4 2 2 0 0 1 3.05 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.09 8.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>
                </svg>
                <input class="input" type="tel" name="phone" value="{{ old('phone') }}" placeholder="08XXXXXXXXXX">
            </div>
        </div>

        {{-- Password --}}
        <div class="input-group">
            <label class="input-label">Password</label>
            <div class="input-icon-wrap">
                <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
                <input class="input" type="password" name="password" placeholder="Min. 8 karakter" required autocomplete="new-password">
            </div>
            @error('password') <p style="color:#F87171;font-size:12px;margin-top:6px;">{{ $message }}</p> @enderror
        </div>

        {{-- Confirm Password --}}
        <div class="input-group" style="margin-bottom:28px;">
            <label class="input-label">Konfirmasi Password</label>
            <div class="input-icon-wrap">
                <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
                <input class="input" type="password" name="password_confirmation" placeholder="Ulangi password" required autocomplete="new-password">
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-full">
            Daftar Sekarang
        </button>
    </form>

    <p style="text-align:center;color:#64748B;font-size:14px;margin-top:24px;">
        Sudah punya akun?
        <a href="{{ route('login') }}" style="color:#22C55E;font-weight:700;text-decoration:none;"> Login</a>
    </p>

</div>
</body>
</html>
