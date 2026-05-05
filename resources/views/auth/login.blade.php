<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <meta name="theme-color" content="#0F172A">
    <title>Login – PadelGo</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body style="margin:0; background:#0F172A;">
<div class="app-container" style="min-height:100dvh; display:flex; flex-direction:column; justify-content:center; padding:28px 24px;">

    {{-- Logo --}}
    <div style="text-align:center; margin-bottom:40px;">
        <div style="width:64px;height:64px;background:linear-gradient(135deg,#22C55E,#16A34A);border-radius:18px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;box-shadow:0 0 30px rgba(34,197,94,0.4);">
            <svg width="36" height="36" viewBox="0 0 36 36" fill="none">
                <circle cx="18" cy="18" r="14" stroke="white" stroke-width="2" fill="none"/>
                <path d="M10 18c0-4.418 3.582-8 8-8s8 3.582 8 8" stroke="white" stroke-width="2" stroke-linecap="round"/>
                <circle cx="18" cy="18" r="2.5" fill="white"/>
            </svg>
        </div>
        <h1 style="font-size:24px;font-weight:800;color:white;margin:0 0 6px;">Login ke Akun</h1>
        <p style="color:#64748B;font-size:14px;margin:0;">Masuk untuk melanjutkan booking</p>
    </div>

    {{-- Session Status --}}
    @if (session('status'))
        <div class="alert alert-success" style="margin-bottom:20px;">{{ session('status') }}</div>
    @endif

    {{-- Form --}}
    <form method="POST" action="{{ route('login') }}">
        @csrf

        {{-- Email --}}
        <div class="input-group">
            <label class="input-label">Email</label>
            <div class="input-icon-wrap">
                <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>
                </svg>
                <input class="input @error('email') border-red-500/50 @enderror" type="email" name="email" value="{{ old('email') }}" placeholder="email@contoh.com" required autocomplete="email" autofocus>
            </div>
            @error('email') <p style="color:#F87171;font-size:12px;margin-top:6px;">{{ $message }}</p> @enderror
        </div>

        {{-- Password --}}
        <div class="input-group">
            <label class="input-label">Password</label>
            <div class="input-icon-wrap">
                <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
                <input class="input @error('password') border-red-500/50 @enderror" type="password" name="password" placeholder="••••••••" required autocomplete="current-password">
            </div>
            @error('password') <p style="color:#F87171;font-size:12px;margin-top:6px;">{{ $message }}</p> @enderror
        </div>

        {{-- Remember + Forgot --}}
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
            <label style="display:flex;align-items:center;gap:8px;color:#94A3B8;font-size:14px;cursor:pointer;">
                <input type="checkbox" name="remember" style="accent-color:#22C55E;" id="remember">
                Ingat saya
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" style="color:#22C55E;font-size:14px;font-weight:600;text-decoration:none;">Lupa password?</a>
            @endif
        </div>

        <button type="submit" class="btn btn-primary btn-full" id="login-btn">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" x2="3" y1="12" y2="12"/></svg>
            Login
        </button>
    </form>

    {{-- Divider --}}
    <div style="display:flex;align-items:center;gap:12px;margin:24px 0;">
        <div style="flex:1;height:1px;background:rgba(255,255,255,0.08);"></div>
        <span style="color:#475569;font-size:13px;">atau</span>
        <div style="flex:1;height:1px;background:rgba(255,255,255,0.08);"></div>
    </div>

    {{-- Register link --}}
    <p style="text-align:center;color:#64748B;font-size:14px;margin:0;">
        Belum punya akun?
        <a href="{{ route('register') }}" style="color:#22C55E;font-weight:700;text-decoration:none;"> Daftar</a>
    </p>

</div>
</body>
</html>
