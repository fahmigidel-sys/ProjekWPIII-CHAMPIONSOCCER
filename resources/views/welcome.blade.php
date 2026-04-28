<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Champion Soccer - Reservasi Lapangan Mini Soccer</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Inter',sans-serif;background:#f0fdf4;color:#0f172a;overflow-x:hidden}
        nav{position:fixed;top:0;width:100%;padding:1rem 5%;display:flex;justify-content:space-between;align-items:center;z-index:50;background:rgba(255,255,255,.85);backdrop-filter:blur(20px) saturate(180%);border-bottom:1px solid rgba(16,185,129,.08);box-shadow:0 1px 3px rgba(0,0,0,.03)}
        .logo{font-weight:900;font-size:1.15rem;letter-spacing:-.5px;text-transform:uppercase;text-decoration:none;color:#0f172a}
        .logo span{background:linear-gradient(135deg,#10b981,#6366f1);-webkit-background-clip:text;-webkit-text-fill-color:transparent}
        .nav-links{display:flex;align-items:center;gap:.5rem}
        .nav-links a{color:#64748b;text-decoration:none;font-weight:600;font-size:.85rem;padding:.5rem 1rem;border-radius:10px;transition:.3s}
        .nav-links a:hover{color:#0f172a;background:rgba(16,185,129,.05)}
        .nav-links .btn-nav{background:linear-gradient(135deg,#10b981,#059669);color:#fff;font-weight:700;padding:.55rem 1.3rem;border-radius:10px;box-shadow:0 2px 10px rgba(16,185,129,.2)}
        .nav-links .btn-nav:hover{transform:translateY(-2px);box-shadow:0 6px 24px rgba(16,185,129,.3);background:linear-gradient(135deg,#10b981,#059669)}

        .hero{min-height:100vh;display:flex;flex-direction:column;justify-content:center;align-items:center;text-align:center;padding:7rem 2rem 4rem;position:relative;overflow:hidden;background:linear-gradient(180deg,#ecfdf5 0%,#f0fdf4 40%,#fff 100%)}
        .hero-bg{position:absolute;inset:0;z-index:0}
        .hero-bg .orb{position:absolute;border-radius:50%;filter:blur(80px);opacity:.4;animation:float 8s ease-in-out infinite}
        .hero-bg .orb1{width:400px;height:400px;background:rgba(16,185,129,.15);top:-10%;left:-5%;animation-delay:0s}
        .hero-bg .orb2{width:350px;height:350px;background:rgba(99,102,241,.1);top:20%;right:-8%;animation-delay:2s}
        .hero-bg .orb3{width:300px;height:300px;background:rgba(245,158,11,.08);bottom:5%;left:30%;animation-delay:4s}
        .hero-content{position:relative;z-index:3;max-width:720px}
        .hero-badge{display:inline-flex;align-items:center;gap:.5rem;padding:.45rem 1.1rem;border-radius:50px;background:#fff;border:1px solid rgba(16,185,129,.15);font-size:.78rem;font-weight:700;color:#059669;margin-bottom:2rem;box-shadow:0 2px 12px rgba(16,185,129,.08);animation:fadeUp .6s cubic-bezier(.22,1,.36,1) both}
        .hero-badge .dot{width:7px;height:7px;border-radius:50%;background:#10b981;animation:pulse 2s infinite}
        h1{font-size:clamp(2.5rem,6vw,4.2rem);font-weight:900;line-height:1.06;margin-bottom:1.25rem;letter-spacing:-2px;color:#0f172a;animation:fadeUp .6s cubic-bezier(.22,1,.36,1) .08s both}
        h1 .green{background:linear-gradient(135deg,#10b981,#059669);-webkit-background-clip:text;-webkit-text-fill-color:transparent}
        .hero-desc{font-size:1.1rem;color:#64748b;margin-bottom:2.5rem;max-width:520px;margin-inline:auto;line-height:1.7;font-weight:400;animation:fadeUp .6s cubic-bezier(.22,1,.36,1) .16s both}
        .cta-group{display:flex;gap:.75rem;justify-content:center;animation:fadeUp .6s cubic-bezier(.22,1,.36,1) .24s both}
        .btn{padding:.85rem 2.2rem;border-radius:14px;font-weight:700;text-decoration:none;transition:.35s;cursor:pointer;font-size:.95rem;font-family:'Inter',sans-serif;border:none}
        .btn-primary{background:linear-gradient(135deg,#10b981,#059669);color:#fff;box-shadow:0 4px 20px rgba(16,185,129,.2)}
        .btn-primary:hover{transform:translateY(-3px);box-shadow:0 8px 32px rgba(16,185,129,.3)}
        .btn-outline{border:1.5px solid rgba(16,185,129,.15);color:#0f172a;background:#fff;box-shadow:0 1px 3px rgba(0,0,0,.03)}
        .btn-outline:hover{border-color:#10b981;color:#059669;background:#ecfdf5;transform:translateY(-2px)}

        .stats-bar{position:relative;z-index:3;margin-top:4rem;display:inline-flex;background:#fff;border:1px solid rgba(16,185,129,.08);border-radius:20px;overflow:hidden;box-shadow:0 4px 24px rgba(16,185,129,.06);animation:fadeUp .6s cubic-bezier(.22,1,.36,1) .32s both}
        .stat-item{padding:1.5rem 2.8rem;border-right:1px solid rgba(16,185,129,.06);transition:.3s}
        .stat-item:last-child{border-right:none}
        .stat-item:hover{background:#ecfdf5}
        .stat-item h3{font-size:1.6rem;font-weight:900;color:#0f172a;margin-bottom:.15rem}
        .stat-item h3 .accent{background:linear-gradient(135deg,#10b981,#6366f1);-webkit-background-clip:text;-webkit-text-fill-color:transparent}
        .stat-item p{font-size:.7rem;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:1.2px}

        @keyframes fadeUp{from{opacity:0;transform:translateY(28px)}to{opacity:1;transform:translateY(0)}}
        @keyframes pulse{0%,100%{opacity:1}50%{opacity:.3}}
        @keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-30px)}}
        @media(max-width:768px){.nav-links a:not(.btn-nav){display:none}.stats-bar{flex-direction:column}.stat-item{border-right:none;border-bottom:1px solid rgba(16,185,129,.06);padding:1.25rem 2rem}.stat-item:last-child{border-bottom:none}h1{font-size:2.2rem}.hero{padding:5rem 1.5rem 3rem}}
    </style>
</head>
<body>
    <nav>
        <a href="/" class="logo">CHAMPION<span>SOCCER</span></a>
        <div class="nav-links">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn-nav">Dashboard</a>
                @else
                    <a href="{{ route('login') }}">Masuk</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-nav">Daftar Sekarang</a>
                    @endif
                @endauth
            @endif
        </div>
    </nav>
    <section class="hero">
        <div class="hero-bg">
            <div class="orb orb1"></div>
            <div class="orb orb2"></div>
            <div class="orb orb3"></div>
        </div>
        <div class="hero-content">
            <div class="hero-badge"><span class="dot"></span>Booking Online 24 Jam — Langsung Main!</div>
            <h1>Reservasi Lapangan<br>Mini Soccer <span class="green">Terbaik.</span></h1>
            <p class="hero-desc">Pesan lapangan dalam hitungan detik. Cek jadwal real-time, pilih jam favorit, sewa atribut lengkap, dan siap bermain bersama tim Anda.</p>
            <div class="cta-group">
                <a href="{{ route('register') }}" class="btn btn-primary">Mulai Booking</a>
                <a href="{{ route('login') }}" class="btn btn-outline">Sudah Punya Akun</a>
            </div>
        </div>
        <div class="stats-bar">
            <div class="stat-item"><h3><span class="accent">2+</span></h3><p>Lapangan Premium</p></div>
            <div class="stat-item"><h3>24<span class="accent">/7</span></h3><p>Booking Online</p></div>
            <div class="stat-item"><h3><span class="accent">Lengkap</span></h3><p>Sewa Alat Olahraga</p></div>
        </div>
    </section>
</body>
</html>
