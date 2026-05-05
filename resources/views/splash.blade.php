<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <meta name="theme-color" content="#0F172A">
    <title>PadelGo – Loading</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <style>
        body { margin: 0; background: #0F172A; }
        .splash { display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 100dvh; max-width: 430px; margin: 0 auto; }
        @keyframes fadeUp { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:none; } }
        @keyframes pulse-ring {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(34,197,94,0.6); }
            70% { transform: scale(1); box-shadow: 0 0 0 20px rgba(34,197,94,0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(34,197,94,0); }
        }
        .pulse-logo { animation: pulse-ring 2s cubic-bezier(0.455,0.03,0.515,0.955) infinite; }
        .fade-up { animation: fadeUp 0.6s ease forwards; }
        .fade-up:nth-child(2) { animation-delay: 0.2s; opacity: 0; }
        .fade-up:nth-child(3) { animation-delay: 0.4s; opacity: 0; }
        .loader { width: 40px; height: 4px; background: rgba(34,197,94,0.2); border-radius: 4px; overflow: hidden; margin-top: 48px; }
        .loader-bar { height: 100%; background: #22C55E; border-radius: 4px; animation: load 2s ease forwards; }
        @keyframes load { from { width: 0; } to { width: 100%; } }
    </style>
</head>
<body>
<div class="splash">
    <div class="logo-mark pulse-logo fade-up" style="width:90px;height:90px;background:linear-gradient(135deg,#22C55E,#16A34A);border-radius:26px;display:flex;align-items:center;justify-content:center;">
        <svg width="50" height="50" viewBox="0 0 50 50" fill="none">
            <circle cx="25" cy="25" r="20" stroke="white" stroke-width="2.5" fill="none"/>
            <path d="M15 25c0-5.523 4.477-10 10-10s10 4.477 10 10" stroke="white" stroke-width="2.5" stroke-linecap="round"/>
            <circle cx="25" cy="25" r="3" fill="white"/>
            <path d="M22 28l3-3 3 3" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </div>
    <div style="margin-top:20px;">
        <div class="logo-text fade-up" style="font-size:40px;font-weight:800;background:linear-gradient(135deg,#22C55E,#4ADE80);-webkit-background-clip:text;-webkit-text-fill-color:transparent;">PadelGo</div>
    </div>
    <p class="fade-up" style="color:#64748B;font-size:14px;font-family:'Inter',sans-serif;margin-top:8px;">Booking Lapangan Padel Lebih Mudah</p>
    <div class="loader">
        <div class="loader-bar"></div>
    </div>
</div>
<script>
    setTimeout(() => {
        window.location.href = '/onboarding';
    }, 2500);
</script>
</body>
</html>
