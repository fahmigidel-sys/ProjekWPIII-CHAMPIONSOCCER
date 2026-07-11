<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SICHAMP - Sistem Reservasi Modern</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #3730a3;
            --accent: #06b6d4;
            --bg-light: #f8fafc;
            --text-dark: #0f172a;
            --text-muted: #64748b;
        }
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Plus Jakarta Sans',sans-serif;background:var(--bg-light);color:var(--text-dark);overflow-x:hidden}
        
        /* Navbar - Light Glassmorphism */
        nav{position:fixed;top:0;width:100%;padding:1rem 5%;display:flex;justify-content:space-between;align-items:center;z-index:50;background:rgba(255,255,255,0.85);backdrop-filter:blur(20px);border-bottom:1px solid rgba(0,0,0,0.05);box-shadow:0 4px 20px rgba(0,0,0,0.02)}
        .logo{font-weight:900;font-size:1.3rem;letter-spacing:-0.5px;text-transform:uppercase;text-decoration:none;color:var(--text-dark);display:flex;align-items:center;gap:0.5rem;}
        .logo .icon-box{background:linear-gradient(135deg,var(--primary),var(--accent));width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;color:white;box-shadow:0 4px 10px rgba(79,70,229,0.3);}
        .nav-links{display:flex;align-items:center;gap:1.5rem}
        .nav-links a{color:var(--text-muted);text-decoration:none;font-weight:700;font-size:0.95rem;transition:0.3s;}
        .nav-links a:hover{color:var(--primary);}
        .btn-nav{background:var(--primary);color:#fff !important;padding:0.7rem 1.5rem;border-radius:12px;box-shadow:0 4px 15px rgba(79,70,229,0.25);transition:0.3s;}
        .btn-nav:hover{transform:translateY(-2px);box-shadow:0 8px 25px rgba(79,70,229,0.4);background:var(--primary-dark);}

        /* Hero Section */
        .hero{min-height:100vh;display:flex;align-items:center;padding:7rem 5% 4rem;position:relative;overflow:hidden;background:radial-gradient(circle at top left, #fff, #f1f5f9);}
        
        /* Decorative Background Shapes */
        .shape{position:absolute;z-index:0;border-radius:50%;filter:blur(80px);opacity:0.6;animation:float 8s ease-in-out infinite alternate}
        .shape-1{width:400px;height:400px;background:rgba(6,182,212,0.15);top:-10%;left:-5%;}
        .shape-2{width:500px;height:500px;background:rgba(79,70,229,0.1);bottom:-10%;right:10%;animation-delay:2s;}

        .hero-container{position:relative;z-index:2;display:grid;grid-template-columns:1.1fr 0.9fr;gap:4rem;align-items:center;width:100%;max-width:1400px;margin:0 auto;}
        
        /* Left Content */
        .hero-content{display:flex;flex-direction:column;align-items:flex-start;}
        .hero-badge{display:inline-flex;align-items:center;gap:0.5rem;padding:0.5rem 1rem;background:rgba(79,70,229,0.1);border:1px solid rgba(79,70,229,0.2);border-radius:50px;color:var(--primary);font-weight:800;font-size:0.85rem;margin-bottom:1.5rem;animation:fadeUp 0.8s both;}
        
        h1{font-size:clamp(3rem, 5vw, 4.5rem);font-weight:900;line-height:1.1;letter-spacing:-2px;color:var(--text-dark);margin-bottom:1.5rem;animation:fadeUp 0.8s 0.1s both;}
        h1 span{background:linear-gradient(135deg, var(--primary), var(--accent));-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
        
        p.hero-desc{font-size:1.15rem;color:var(--text-muted);line-height:1.7;margin-bottom:2.5rem;font-weight:500;max-width:550px;animation:fadeUp 0.8s 0.2s both;}
        
        .cta-group{display:flex;gap:1rem;animation:fadeUp 0.8s 0.3s both;}
        .btn-main{padding:1rem 2rem;border-radius:14px;background:linear-gradient(135deg, var(--primary), #3730a3);color:#fff;font-weight:800;font-size:1.05rem;text-decoration:none;display:inline-flex;align-items:center;gap:0.5rem;box-shadow:0 10px 25px rgba(79,70,229,0.3);transition:0.3s;}
        .btn-main:hover{transform:translateY(-3px);box-shadow:0 15px 35px rgba(79,70,229,0.4);}
        .btn-sec{padding:1rem 2rem;border-radius:14px;background:#fff;color:var(--text-dark);font-weight:800;font-size:1.05rem;text-decoration:none;border:1px solid rgba(0,0,0,0.1);box-shadow:0 4px 10px rgba(0,0,0,0.03);transition:0.3s;display:inline-flex;align-items:center;gap:0.5rem;}
        .btn-sec:hover{border-color:var(--primary);color:var(--primary);transform:translateY(-3px);box-shadow:0 10px 20px rgba(0,0,0,0.05);}

        /* Right Image Grid */
        .hero-visual{position:relative;animation:fadeUp 0.8s 0.4s both;}
        .image-wrapper{position:relative;border-radius:32px;overflow:hidden;box-shadow:0 20px 50px rgba(0,0,0,0.15);transform:perspective(1000px) rotateY(-5deg);transition:0.5s;}
        .image-wrapper:hover{transform:perspective(1000px) rotateY(0deg) scale(1.02);}
        .image-wrapper img{width:100%;height:auto;display:block;object-fit:cover;aspect-ratio:4/3;}
        
        /* Floating Cards */
        .float-card{position:absolute;background:rgba(255,255,255,0.9);backdrop-filter:blur(10px);padding:1rem 1.5rem;border-radius:16px;box-shadow:0 10px 30px rgba(0,0,0,0.1);border:1px solid rgba(255,255,255,1);display:flex;align-items:center;gap:1rem;}
        .fc-1{bottom:-20px;left:-40px;animation:float 6s infinite alternate;}
        .fc-2{top:40px;right:-30px;animation:float 7s infinite alternate-reverse;}
        
        .fc-icon{width:40px;height:40px;background:var(--primary);border-radius:10px;display:flex;align-items:center;justify-content:center;color:white;}
        .fc-icon.cyan{background:var(--accent);}
        .fc-text{font-weight:800;color:var(--text-dark);font-size:0.95rem;line-height:1.2;}
        .fc-sub{font-size:0.75rem;color:var(--text-muted);font-weight:600;}

        /* Features Section */
        .features{padding:5rem 5%;background:#fff;position:relative;z-index:2;}
        .features-grid{display:grid;grid-template-columns:repeat(auto-fit, minmax(300px, 1fr));gap:2rem;max-width:1400px;margin:0 auto;}
        .feat-card{background:var(--bg-light);padding:2rem;border-radius:24px;border:1px solid rgba(0,0,0,0.03);transition:0.3s;}
        .feat-card:hover{background:#fff;box-shadow:0 15px 35px rgba(0,0,0,0.05);transform:translateY(-5px);border-color:rgba(79,70,229,0.1);}
        .feat-icon{width:56px;height:56px;background:rgba(79,70,229,0.1);color:var(--primary);border-radius:16px;display:flex;align-items:center;justify-content:center;margin-bottom:1.5rem;}
        .feat-card h3{font-size:1.25rem;font-weight:800;margin-bottom:0.75rem;color:var(--text-dark);}
        .feat-card p{font-size:0.95rem;color:var(--text-muted);line-height:1.6;}

        @keyframes fadeUp{from{opacity:0;transform:translateY(40px)}to{opacity:1;transform:translateY(0)}}
        @keyframes float{from{transform:translateY(0)}to{transform:translateY(-20px)}}

        @media(max-width:992px){
            .hero-container{grid-template-columns:1fr;text-align:center;gap:3rem;}
            .hero-content{align-items:center;}
            .hero-desc{margin-left:auto;margin-right:auto;}
            .float-card{display:none;}
            .image-wrapper{transform:none;}
            .image-wrapper:hover{transform:scale(1.02);}
        }
        @media(max-width:768px){
            .nav-links a:not(.btn-nav){display:none;}
            h1{font-size:2.5rem;}
            .cta-group{flex-direction:column;width:100%;}
            .btn-main, .btn-sec{width:100%;justify-content:center;}
        }
    </style>
</head>
<body>

    <nav>
        <a href="/" class="logo">
            <img src="{{ asset('images/logo.png') }}" alt="SICHAMP Logo" style="width: 40px; height: 40px; border-radius: 8px;">
            SICHAMP
        </a>
        <div class="nav-links">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn-nav">Masuk Dashboard &rarr;</a>
                @else
                    <a href="{{ route('login') }}">Login Akun</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-nav">Daftar Sekarang</a>
                    @endif
                @endauth
            @endif
        </div>
    </nav>

    <section class="hero">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        
        <div class="hero-container">
            <div class="hero-content">
                <div class="hero-badge">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Sistem Reservasi Generasi Baru
                </div>
                <h1>Main Lebih Seru.<br>Booking <span>Lebih Cerdas.</span></h1>
                <p class="hero-desc">Tinggalkan cara lama memesan lapangan. Temukan jadwal kosong secara real-time, bayar dengan E-Wallet, dan nikmati kemudahan bermain tanpa repot.</p>
                <div class="cta-group">
                    <a href="{{ route('register') }}" class="btn-main">
                        Mulai Booking
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                    <a href="{{ route('booking.schedule') }}" class="btn-sec">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Cek Jadwal
                    </a>
                </div>
            </div>
            
            <div class="hero-visual">
                <div class="image-wrapper">
                    <img src="{{ asset('images/hero-bg.png') }}" alt="Mini Soccer Field">
                </div>
                
                <div class="float-card fc-1">
                    <div class="fc-icon">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <div class="fc-text">Booking Instan</div>
                        <div class="fc-sub">Tidak perlu tunggu admin</div>
                    </div>
                </div>
                
                <div class="float-card fc-2">
                    <div class="fc-icon cyan">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <div class="fc-text">Bayar Online</div>
                        <div class="fc-sub">QRIS, E-Wallet & Bank</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="features">
        <div class="features-grid">
            <div class="feat-card">
                <div class="feat-icon">
                    <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3>Real-Time Schedule</h3>
                <p>Cek ketersediaan lapangan secara langsung. Kotak hijau berarti kosong, langsung klik dan pesan tanpa harus konfirmasi chat.</p>
            </div>
            <div class="feat-card">
                <div class="feat-icon" style="background:rgba(6,182,212,0.1); color:var(--accent);">
                    <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                </div>
                <h3>E-Wallet Terintegrasi</h3>
                <p>Top up saldo sekali, gunakan untuk berkali-kali booking. Transaksi 1 detik, aman, dan tanpa biaya admin tambahan.</p>
            </div>
            <div class="feat-card">
                <div class="feat-icon" style="background:rgba(245,158,11,0.1); color:#d97706;">
                    <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <h3>Sistem Refund Cerdas</h3>
                <p>Batal main? Tenang. Tersedia sistem pembatalan mandiri dan dana akan dikembalikan penuh ke saldo E-Wallet Anda.</p>
            </div>
        </div>
    </section>

</body>
</html>
