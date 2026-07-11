<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SICHAMP') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --primary: #4f46e5; --primary-dark: #3730a3; --primary-light: #e0e7ff;
            --accent: #06b6d4; --accent-light: #cffafe;
            --bg: #f4f4f5; --bg-card: rgba(255, 255, 255, 0.85); --bg-soft: #fafafa;
            --text: #18181b; --text-md: #3f3f46; --text-lt: #71717a;
            --border: rgba(79, 70, 229, 0.15); 
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
            --shadow-lg: 0 20px 25px -5px rgba(79, 70, 229, 0.15), 0 8px 10px -6px rgba(79, 70, 229, 0.1);
            --radius: 24px; --radius-sm: 16px;
        }
        *{box-sizing:border-box;margin:0;padding:0}
        body{
            font-family:'Inter',sans-serif!important;
            background: 
                radial-gradient(circle at 10% 20%, rgba(79, 70, 229, 0.1) 0%, transparent 40%), 
                radial-gradient(circle at 90% 80%, rgba(6, 182, 212, 0.1) 0%, transparent 40%),
                #f8fafc!important;
            background-attachment: fixed!important;
            color:var(--text)!important;
            min-height:100vh;
            -webkit-font-smoothing:antialiased;
        }
        .bg-white,.bg-gray-100{background:transparent!important}.text-gray-800,.text-gray-900{color:var(--text)!important}.shadow-sm,.shadow{box-shadow:none!important}

        /* SIDEBAR */
        .sidebar-overlay{position:fixed;inset:0;z-index:90;background:rgba(15, 23, 42, 0.4);backdrop-filter:blur(12px);opacity:0;visibility:hidden;transition:.4s cubic-bezier(.4,0,.2,1)}
        .sidebar-overlay.active{opacity:1;visibility:visible}
        .sidebar{position:fixed;top:0;left:0;bottom:0;width:280px;z-index:100;background:rgba(255,255,255,0.9);backdrop-filter:blur(20px);border-right:1px solid rgba(255,255,255,0.5);box-shadow:var(--shadow-lg);display:flex;flex-direction:column;transform:translateX(-100%);transition:transform .5s cubic-bezier(.4,0,.2,1);overflow-y:auto}
        .sidebar.open{transform:translateX(0)}
        .sidebar-header{padding:1.75rem 1.5rem;border-bottom:1px solid rgba(0,0,0,0.05);display:flex;justify-content:space-between;align-items:center}
        .sidebar-logo{font-weight:900;font-size:1.25rem;letter-spacing:-.5px;text-decoration:none;text-transform:uppercase;color:var(--text);display:flex;align-items:center;gap:.5rem}
        .sidebar-logo span{background:linear-gradient(135deg,var(--primary),var(--accent));-webkit-background-clip:text;-webkit-text-fill-color:transparent;animation: shimmer 3s infinite linear;}
        .sidebar-close{width:36px;height:36px;border-radius:12px;background:var(--bg-soft);border:none;color:var(--text-lt);cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:1.1rem;transition:.3s cubic-bezier(.4,0,.2,1)}
        .sidebar-close:hover{color:#ef4444;background:#fee2e2;transform:rotate(90deg) scale(1.1)}
        .sidebar-section{padding:1.25rem 1rem}
        .sidebar-section-label{font-size:.65rem;font-weight:800;color:var(--primary);text-transform:uppercase;letter-spacing:2px;padding:0 .75rem;margin-bottom:.75rem}
        .sidebar-link{display:flex;align-items:center;gap:.8rem;padding:.75rem 1rem;border-radius:var(--radius-sm);color:var(--text-md);text-decoration:none;font-size:.9rem;font-weight:600;transition:.3s cubic-bezier(.4,0,.2,1);margin-bottom:4px;position:relative;overflow:hidden;z-index:1}
        .sidebar-link::before{content:'';position:absolute;left:0;top:0;width:100%;height:100%;background:linear-gradient(90deg, var(--primary-light), transparent);opacity:0;transition:.3s;z-index:-1;border-radius:var(--radius-sm)}
        .sidebar-link:hover{color:var(--primary-dark);transform:translateX(5px)}
        .sidebar-link:hover::before{opacity:1}
        .sidebar-link.active{color:var(--primary-dark);background:var(--primary-light);font-weight:800;box-shadow: inset 4px 0 0 var(--primary)}
        .sidebar-link svg{flex-shrink:0;transition:.3s}
        .sidebar-link:hover svg{transform:scale(1.1) rotate(-5deg);color:var(--primary)}
        .sidebar-divider{height:1px;background:linear-gradient(90deg,transparent,rgba(0,0,0,0.05),transparent);margin:.5rem 1rem}
        .sidebar-footer{margin-top:auto;padding:1.5rem;border-top:1px solid rgba(0,0,0,0.05);background:rgba(255,255,255,0.5)}
        .sidebar-user{display:flex;align-items:center;gap:.75rem;margin-bottom:1rem}
        .sidebar-avatar{width:42px;height:42px;border-radius:14px;background:linear-gradient(135deg,var(--primary),var(--accent));display:flex;align-items:center;justify-content:center;font-weight:800;font-size:.9rem;color: #ffffff;flex-shrink:0;box-shadow:0 4px 12px rgba(16,185,129,.3)}
        .sidebar-user-info .name{font-weight:800;color:var(--text);font-size:.95rem}
        .sidebar-user-info .role{font-size:.7rem;color:var(--text-lt);font-weight:600;text-transform:uppercase;letter-spacing:1px}
        .sidebar-logout{width:100%;padding:.75rem;background:transparent;border:2px solid #fee2e2;border-radius:var(--radius-sm);color:#ef4444;cursor:pointer;font-family:'Inter',sans-serif;font-size:.85rem;font-weight:700;transition:.3s cubic-bezier(.4,0,.2,1)}
        .sidebar-logout:hover{background:#ef4444;color:#fff;box-shadow:0 4px 12px rgba(239,68,68,.3);transform:translateY(-2px)}

        /* TOPBAR */
        .topbar{position:sticky;top:0;z-index:50;background:rgba(255,255,255,.6);backdrop-filter:blur(24px) saturate(200%);border-bottom:1px solid rgba(255,255,255,0.4);padding:0 2.5rem;height:72px;display:flex;align-items:center;justify-content:space-between;box-shadow:0 1px 2px rgba(0,0,0,0.02)}
        .topbar-left{display:flex;align-items:center;gap:1.25rem}
        .menu-btn{width:46px;height:46px;border-radius:14px;background:rgba(255,255,255,0.8);border:1px solid rgba(0,0,0,0.05);color:var(--text-md);cursor:pointer;display:flex;align-items:center;justify-content:center;transition:.3s cubic-bezier(.4,0,.2,1);box-shadow:var(--shadow)}
        .menu-btn:hover{color:var(--primary);background:#fff;transform:scale(1.08) rotate(5deg);box-shadow:0 8px 16px rgba(16,185,129,.15)}
        .topbar-logo{font-weight:900;font-size:1.2rem;letter-spacing:-.5px;text-decoration:none;text-transform:uppercase;color:var(--text)}
        .topbar-logo span{background:linear-gradient(135deg,var(--primary),var(--accent));-webkit-background-clip:text;-webkit-text-fill-color:transparent}
        .topbar-right{display:flex;align-items:center;gap:1rem}
        .topbar-avatar{width:40px;height:40px;border-radius:14px;background:linear-gradient(135deg,var(--primary),var(--accent));display:flex;align-items:center;justify-content:center;font-weight:800;font-size:.85rem;color: #ffffff;box-shadow:0 4px 12px rgba(16,185,129,.3);transition:.4s cubic-bezier(.4,0,.2,1);cursor:pointer}
        .topbar-avatar:hover{transform:scale(1.15) rotate(10deg);box-shadow:0 8px 24px rgba(16,185,129,.4)}
        .topbar-name{font-size:.9rem;font-weight:700;color:var(--text)}
        .accent-line{height:4px;background:linear-gradient(90deg,var(--primary),var(--accent),#f59e0b,var(--primary));background-size: 200% auto;animation: shimmer 3s linear infinite;opacity:.8}

        /* PAGE */
        .page-shell{max-width:1280px;margin:0 auto;padding:2.5rem 2.5rem 5rem}
        .page-header{margin-bottom:2.5rem}
        .page-header h1{font-size:2.2rem;font-weight:900;letter-spacing:-1px;color:#0f172a;line-height:1.2;background:linear-gradient(to right, #0f172a, #334155);-webkit-background-clip:text;-webkit-text-fill-color:transparent}
        .page-header p{color:#64748b;font-size:1rem;margin-top:.5rem;line-height:1.6;font-weight:500}

        /* CARD */
        .card{background:var(--bg-card);backdrop-filter:blur(16px);border:1px solid rgba(255,255,255,0.6);border-radius:var(--radius);padding:1.75rem;box-shadow:var(--shadow);transition:.4s cubic-bezier(.4,0,.2,1);position:relative;overflow:hidden}
        .card::before{content:'';position:absolute;top:0;left:0;right:0;height:100%;background:linear-gradient(135deg,rgba(255,255,255,0.4) 0%,transparent 100%);pointer-events:none;z-index:0}
        .card > *{position:relative;z-index:1}
        .card:hover{border-color:rgba(16,185,129,.3);box-shadow:var(--shadow-lg);transform:translateY(-4px) scale(1.01)}
        .card-lg{padding:2.5rem;border-radius:32px}

        /* INPUTS */
        .cs-input,.cs-select{width:100%;padding:.85rem 1.25rem;background:rgba(255,255,255,0.8);backdrop-filter:blur(8px);border:2px solid rgba(0,0,0,0.05);border-radius:var(--radius-sm);color:var(--text);font-family:'Inter',sans-serif;font-size:.95rem;font-weight:500;outline:none;transition:.3s cubic-bezier(.4,0,.2,1);-webkit-appearance:none;box-shadow:inset 0 2px 4px rgba(0,0,0,0.02)}
        .cs-input:focus,.cs-select:focus{border-color:var(--primary);box-shadow:0 0 0 4px rgba(79,70,229,.15), inset 0 2px 4px rgba(0,0,0,0.01);background:#fff;transform:translateY(-1px)}
        .cs-input::placeholder{color:#94a3b8}
        .cs-select option{background:#fff;color:var(--text)}
        .cs-label{display:block;font-size:.75rem;font-weight:800;color:var(--text-md);text-transform:uppercase;letter-spacing:1px;margin-bottom:.5rem}

        /* BUTTONS */
        .btn-primary{display:inline-flex;align-items:center;justify-content:center;gap:.5rem;padding:.85rem 1.75rem;background:linear-gradient(135deg,var(--primary),#3730a3);color: #ffffff;border:none;border-radius:var(--radius-sm);font-family:'Inter',sans-serif;font-size:.95rem;font-weight:800;letter-spacing:.5px;cursor:pointer;transition:.4s cubic-bezier(.4,0,.2,1);text-decoration:none;box-shadow:0 4px 15px rgba(79,70,229,.3);position:relative;overflow:hidden;z-index:1}
        .btn-primary::before{content:'';position:absolute;top:0;left:-100%;width:100%;height:100%;background:linear-gradient(90deg,transparent,rgba(255,255,255,0.2),transparent);transition:.5s;z-index:-1}
        .btn-primary:hover::before{left:100%}
        .btn-primary:hover{transform:translateY(-4px) scale(1.02);box-shadow:0 12px 24px rgba(79,70,229,.4)}
        .btn-primary:active{transform:translateY(-1px) scale(0.98)}
        .btn-outline-sm{display:inline-flex;align-items:center;gap:.4rem;padding:.6rem 1.25rem;background:rgba(255,255,255,0.8);backdrop-filter:blur(8px);border:2px solid rgba(0,0,0,0.05);color:var(--text-md);border-radius:var(--radius-sm);font-size:.85rem;font-weight:700;text-decoration:none;cursor:pointer;transition:.3s cubic-bezier(.4,0,.2,1);font-family:'Inter',sans-serif;box-shadow:var(--shadow)}
        .btn-outline-sm:hover{border-color:var(--primary);color:var(--primary);background:#fff;transform:translateY(-2px);box-shadow:0 8px 16px rgba(79,70,229,.15)}

        /* BADGES */
        .badge{display:inline-flex;align-items:center;justify-content:center;padding:.3rem .8rem;border-radius:10px;font-size:.7rem;font-weight:800;text-transform:uppercase;letter-spacing:.5px;box-shadow:0 2px 4px rgba(0,0,0,0.05)}
        .badge-green{background:var(--primary-light);color:var(--primary-dark);border:1px solid rgba(79,70,229,0.2)}
        .badge-yellow{background:#fef3c7;color:#d97706;border:1px solid rgba(245,158,11,0.2)}
        .badge-red{background:#fee2e2;color:#dc2626;border:1px solid rgba(239,68,68,0.2)}
        .badge-blue{background:var(--accent-light);color:var(--accent);border:1px solid rgba(6,182,212,0.2)}

        /* ANIMATIONS */
        @keyframes fadeUp{from{opacity:0;transform:translateY(30px) scale(0.95)}to{opacity:1;transform:translateY(0) scale(1)}}
        @keyframes fadeIn{from{opacity:0}to{opacity:1}}
        @keyframes slideRight{from{opacity:0;transform:translateX(-30px)}to{opacity:1;transform:translateX(0)}}
        @keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-8px)}}
        @keyframes pulse{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.8;transform:scale(1.05)}}
        @keyframes shimmer{0%{background-position:200% center}100%{background-position:-200% center}}
        @keyframes glow{0%,100%{box-shadow:0 0 10px rgba(79,70,229,.2)}50%{box-shadow:0 0 25px rgba(79,70,229,.4)}}
        
        .fade-up{animation:fadeUp .7s cubic-bezier(.22,1,.36,1) both}
        .fade-up-1{animation-delay:.1s}.fade-up-2{animation-delay:.2s}.fade-up-3{animation-delay:.3s}.fade-up-4{animation-delay:.4s}
        .fade-in{animation:fadeIn .6s ease both}.slide-right{animation:slideRight .6s cubic-bezier(.22,1,.36,1) both}
        .float-anim{animation:float 4s ease-in-out infinite}

        /* RESPONSIVE */
        @media(max-width:768px){.topbar{padding:0 1.5rem}.page-shell{padding:1.5rem 1.5rem 4rem}.topbar-name{display:none}.page-header h1{font-size:1.8rem}}
    </style>
</head>
<body>
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="/" class="sidebar-logo">
                <img src="{{ asset('images/logo.png') }}" alt="SICHAMP" style="width:32px; height:32px; margin-right: 0.5rem; border-radius: 6px;">
                SICHAMP
            </a>
            <button class="sidebar-close" onclick="toggleSidebar()">✕</button>
        </div>
        <div class="sidebar-section">
            <div class="sidebar-section-label">Menu Utama</div>
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"><svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0a1 1 0 01-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1"/></svg>Dashboard</a>
            <a href="{{ route('booking.index') }}" class="sidebar-link {{ request()->routeIs('booking.index') ? 'active' : '' }}"><svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>Pesan Lapangan</a>
            <a href="{{ route('booking.schedule') }}" class="sidebar-link {{ request()->routeIs('booking.schedule') ? 'active' : '' }}"><svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>Cek Jadwal</a>
            <a href="{{ route('booking.pricelist') }}" class="sidebar-link {{ request()->routeIs('booking.pricelist') ? 'active' : '' }}"><svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/></svg>Daftar Harga</a>
            <a href="{{ route('booking.history') }}" class="sidebar-link {{ request()->routeIs('booking.history') ? 'active' : '' }}"><svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>Riwayat Pesanan</a>
            <a href="{{ route('wallet.index') }}" class="sidebar-link {{ request()->routeIs('wallet.*') ? 'active' : '' }}"><svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>E-Wallet<span style="margin-left:auto;font-size:.65rem;font-weight:700;color:var(--primary-dark);background:var(--primary-light);padding:.15rem .45rem;border-radius:6px">Rp {{ number_format(Auth::user()->balance, 0, ',', '.') }}</span></a>
        </div>
        @if(Auth::user()->isAdmin())
        <div class="sidebar-divider"></div>
        <div class="sidebar-section">
            <div class="sidebar-section-label">Admin Panel</div>
            <a href="{{ route('admin.fields.index') }}" class="sidebar-link {{ request()->routeIs('admin.fields.*') ? 'active' : '' }}"><svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>Kelola Lapangan</a>
            <a href="{{ route('admin.equipment.index') }}" class="sidebar-link {{ request()->routeIs('admin.equipment.*') ? 'active' : '' }}"><svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>Kelola Atribut</a>
            <a href="{{ route('admin.banners.index') }}" class="sidebar-link {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}"><svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>Kelola Banner</a>
            <a href="{{ route('admin.reports') }}" class="sidebar-link {{ request()->routeIs('admin.reports*') ? 'active' : '' }}"><svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>Laporan</a>
        </div>
        @endif
        <div class="sidebar-divider"></div>
        <div class="sidebar-section" style="padding-top:.5rem;padding-bottom:.5rem">
            <a href="{{ route('profile.edit') }}" class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}"><svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>Profil Saya</a>
        </div>
        <div class="sidebar-footer">
            <div class="sidebar-user">
                @if(Auth::user()->profile_photo)
                    <img src="{{ Auth::user()->profile_photo }}" alt="Foto" style="width:38px;height:38px;border-radius:12px;object-fit:cover;flex-shrink:0;border:2px solid var(--primary-light)">
                @else
                    <div class="sidebar-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                @endif
                <div class="sidebar-user-info"><div class="name">{{ Auth::user()->name }}</div><div class="role">{{ Auth::user()->isAdmin() ? 'Administrator' : 'Pelanggan' }}</div></div>
            </div>
            <form method="POST" action="{{ route('logout') }}" style="margin:0">@csrf<button type="submit" class="sidebar-logout">Keluar dari Akun</button></form>
        </div>
    </aside>

    <div class="topbar">
        <div class="topbar-left">
            <button class="menu-btn" onclick="toggleSidebar()"><svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg></button>
            <a href="/" class="topbar-logo" style="display:flex; align-items:center;">
                <img src="{{ asset('images/logo.png') }}" alt="SICHAMP" style="width:28px; height:28px; margin-right: 0.5rem; border-radius: 4px;">
                SICHAMP
            </a>
        </div>
        <div class="topbar-right">
            <span class="topbar-name">{{ Auth::user()->name }}</span>
            <a href="{{ route('profile.edit') }}" style="text-decoration:none">
                @if(Auth::user()->profile_photo)
                    <img src="{{ Auth::user()->profile_photo }}" alt="Foto" style="width:36px;height:36px;border-radius:12px;object-fit:cover;border:2px solid var(--primary-light);transition:.3s" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                @else
                    <div class="topbar-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                @endif
            </a>
        </div>
    </div>
    <div class="accent-line"></div>
    <main>{{ $slot }}</main>
    <script>function toggleSidebar(){document.getElementById('sidebar').classList.toggle('open');document.getElementById('sidebarOverlay').classList.toggle('active')}</script>
</body>
</html>
