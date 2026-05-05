<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <meta name="theme-color" content="#0F172A">
    <title>PadelGo – Selamat Datang</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <style>
        body { margin: 0; background: #0F172A; font-family: 'Inter', sans-serif; }
        .ob-wrap { max-width: 430px; margin: 0 auto; min-height: 100dvh; display: flex; flex-direction: column; position: relative; overflow: hidden; }
        .ob-hero { flex: 1; position: relative; overflow: hidden; }
        .ob-hero-img { width: 100%; height: 100%; object-fit: cover; }
        .ob-overlay { position: absolute; inset: 0; background: linear-gradient(to bottom, rgba(15,23,42,0.2) 0%, rgba(15,23,42,0.95) 70%); }
        .ob-content { position: absolute; bottom: 0; left: 0; right: 0; padding: 32px 28px; }
        .slide { display: none; }
        .slide.active { display: block; }
        @keyframes slideIn { from { opacity:0; transform: translateY(30px); } to { opacity:1; transform: none; } }
        .slide.active .ob-content > * { animation: slideIn 0.5s ease forwards; }
        .dot { width: 8px; height: 8px; border-radius: 50%; background: rgba(255,255,255,0.3); transition: all 0.3s; cursor: pointer; }
        .dot.active { width: 24px; border-radius: 4px; background: #22C55E; }
    </style>
</head>
<body>
<div class="ob-wrap">

    {{-- Slide 1 --}}
    <div class="slide active ob-hero" style="height:100dvh;">
        <div style="width:100%;height:100%;background:linear-gradient(135deg,#0F172A 0%,#1E3A2B 50%,#0F172A 100%);display:flex;align-items:center;justify-content:center;flex-direction:column;gap:20px;">
            <div style="width:120px;height:120px;background:linear-gradient(135deg,#22C55E,#16A34A);border-radius:32px;display:flex;align-items:center;justify-content:center;box-shadow:0 0 60px rgba(34,197,94,0.5);">
                <svg width="70" height="70" viewBox="0 0 70 70" fill="none">
                    <circle cx="35" cy="35" r="28" stroke="white" stroke-width="3" fill="none"/>
                    <path d="M21 35c0-7.732 6.268-14 14-14s14 6.268 14 14" stroke="white" stroke-width="3" stroke-linecap="round"/>
                    <circle cx="35" cy="35" r="4" fill="white"/>
                    <path d="M31 39l4-4 4 4" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
        </div>
        <div class="ob-overlay"></div>
        <div class="ob-content">
            <h1 style="font-size:28px;font-weight:800;color:white;margin:0 0 12px;">Booking Lapangan<br><span style="color:#22C55E;">Padel Lebih Mudah</span></h1>
            <p style="color:#94A3B8;font-size:15px;line-height:1.6;margin:0 0 32px;">Temukan dan booking lapangan padel terbaik kapan saja dan di mana saja.</p>
            <div style="display:flex;gap:8px;margin-bottom:24px;">
                <div class="dot active" onclick="goToSlide(0)"></div>
                <div class="dot" onclick="goToSlide(1)"></div>
                <div class="dot" onclick="goToSlide(2)"></div>
            </div>
            <button onclick="goToSlide(1)" class="btn btn-primary btn-full" style="margin-bottom:12px;">Lanjut</button>
        </div>
    </div>

    {{-- Slide 2 --}}
    <div class="slide ob-hero" style="height:100dvh;">
        <div style="width:100%;height:100%;background:linear-gradient(135deg,#0F172A 0%,#1E2A3B 50%,#0F172A 100%);display:flex;align-items:center;justify-content:center;">
            <div style="text-align:center;">
                <svg width="180" height="180" viewBox="0 0 180 180" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="30" y="40" width="120" height="100" rx="12" fill="#1E293B" stroke="rgba(34,197,94,0.3)" stroke-width="1.5"/>
                    <rect x="44" y="56" width="32" height="24" rx="6" fill="rgba(34,197,94,0.2)" stroke="rgba(34,197,94,0.4)" stroke-width="1"/>
                    <rect x="82" y="56" width="32" height="24" rx="6" fill="#334155"/>
                    <rect x="106" y="56" width="8" height="24" rx="3" fill="rgba(239,68,68,0.5)"/>
                    <rect x="44" y="88" width="70" height="8" rx="4" fill="#334155"/>
                    <rect x="44" y="104" width="50" height="8" rx="4" fill="#334155"/>
                    <circle cx="140" cy="50" r="16" fill="#22C55E"/>
                    <path d="M133 50l5 5 8-9" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
        </div>
        <div class="ob-overlay"></div>
        <div class="ob-content">
            <h1 style="font-size:28px;font-weight:800;color:white;margin:0 0 12px;">Pilih Slot Waktu<br><span style="color:#22C55E;">yang Tersedia</span></h1>
            <p style="color:#94A3B8;font-size:15px;line-height:1.6;margin:0 0 32px;">Lihat ketersediaan lapangan secara real-time dan pilih jam main favoritmu.</p>
            <div style="display:flex;gap:8px;margin-bottom:24px;">
                <div class="dot" onclick="goToSlide(0)"></div>
                <div class="dot active" onclick="goToSlide(1)"></div>
                <div class="dot" onclick="goToSlide(2)"></div>
            </div>
            <button onclick="goToSlide(2)" class="btn btn-primary btn-full" style="margin-bottom:12px;">Lanjut</button>
        </div>
    </div>

    {{-- Slide 3 --}}
    <div class="slide ob-hero" style="height:100dvh;">
        <div style="width:100%;height:100%;background:linear-gradient(135deg,#0F172A 0%,#1B2D1B 50%,#0F172A 100%);display:flex;align-items:center;justify-content:center;">
            <div style="text-align:center;">
                <svg width="160" height="160" viewBox="0 0 160 160" fill="none">
                    <rect x="30" y="30" width="100" height="100" rx="20" fill="#1E293B" stroke="rgba(34,197,94,0.2)" stroke-width="1.5"/>
                    <path d="M50 80c0-16.569 13.431-30 30-30s30 13.431 30 30" stroke="rgba(34,197,94,0.5)" stroke-width="2" stroke-linecap="round"/>
                    <circle cx="80" cy="80" r="6" fill="#22C55E"/>
                    <path d="M65 95l15-15 15 15" stroke="#22C55E" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <rect x="46" y="105" width="68" height="12" rx="6" fill="#22C55E" opacity="0.9"/>
                    <text x="80" y="115" text-anchor="middle" fill="white" font-size="7" font-weight="600" font-family="Inter">Bayar Sekarang</text>
                </svg>
            </div>
        </div>
        <div class="ob-overlay"></div>
        <div class="ob-content">
            <h1 style="font-size:28px;font-weight:800;color:white;margin:0 0 12px;">Bayar dengan<br><span style="color:#22C55E;">Mudah & Aman</span></h1>
            <p style="color:#94A3B8;font-size:15px;line-height:1.6;margin:0 0 32px;">Proses pembayaran aman dengan berbagai metode. Transfer bank, e-wallet, dan lainnya.</p>
            <div style="display:flex;gap:8px;margin-bottom:24px;">
                <div class="dot" onclick="goToSlide(0)"></div>
                <div class="dot" onclick="goToSlide(1)"></div>
                <div class="dot active" onclick="goToSlide(2)"></div>
            </div>
            <a href="{{ route('login') }}" class="btn btn-primary btn-full" style="margin-bottom:12px;display:flex;">Mulai Sekarang</a>
        </div>
    </div>

</div>

<script>
let current = 0;
const slides = document.querySelectorAll('.slide');
function goToSlide(n) {
    slides[current].classList.remove('active');
    current = n;
    slides[current].classList.add('active');
}
</script>
</body>
</html>
