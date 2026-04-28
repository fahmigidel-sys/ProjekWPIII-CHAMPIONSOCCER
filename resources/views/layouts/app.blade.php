<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Champion Soccer') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --primary: #10b981; --primary-dark: #059669; --primary-light: #d1fae5;
            --accent: #6366f1; --accent-light: #e0e7ff;
            --bg: #f0fdf4; --bg-card: #ffffff; --bg-soft: #f8faf9;
            --text: #0f172a; --text-md: #475569; --text-lt: #94a3b8;
            --border: rgba(16,185,129,0.08); --shadow: 0 1px 3px rgba(0,0,0,0.04), 0 4px 16px rgba(16,185,129,0.04);
            --radius: 16px; --radius-sm: 12px;
        }
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Inter',sans-serif!important;background:var(--bg)!important;color:var(--text)!important;min-height:100vh;-webkit-font-smoothing:antialiased}
        .bg-white,.bg-gray-100{background:transparent!important}.text-gray-800,.text-gray-900{color:var(--text)!important}.shadow-sm,.shadow{box-shadow:none!important}

        /* SIDEBAR */
        .sidebar-overlay{position:fixed;inset:0;z-index:90;background:rgba(0,0,0,0.2);backdrop-filter:blur(8px);opacity:0;visibility:hidden;transition:.35s}
        .sidebar-overlay.active{opacity:1;visibility:visible}
        .sidebar{position:fixed;top:0;left:0;bottom:0;width:272px;z-index:100;background:var(--bg-card);border-right:1px solid var(--border);box-shadow:8px 0 40px rgba(0,0,0,0.06);display:flex;flex-direction:column;transform:translateX(-100%);transition:transform .4s cubic-bezier(.22,1,.36,1);overflow-y:auto}
        .sidebar.open{transform:translateX(0)}
        .sidebar-header{padding:1.5rem 1.25rem;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center}
        .sidebar-logo{font-weight:900;font-size:1.15rem;letter-spacing:-.5px;text-decoration:none;text-transform:uppercase;color:var(--text);display:flex;align-items:center;gap:.4rem}
        .sidebar-logo span{background:linear-gradient(135deg,var(--primary),var(--accent));-webkit-background-clip:text;-webkit-text-fill-color:transparent}
        .sidebar-close{width:32px;height:32px;border-radius:10px;background:var(--bg);border:1px solid var(--border);color:var(--text-lt);cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:1rem;transition:.25s}
        .sidebar-close:hover{border-color:#ef4444;color:#ef4444;background:#fef2f2}
        .sidebar-section{padding:1rem .75rem}
        .sidebar-section-label{font-size:.6rem;font-weight:800;color:var(--primary);text-transform:uppercase;letter-spacing:1.5px;padding:0 .5rem;margin-bottom:.5rem}
        .sidebar-link{display:flex;align-items:center;gap:.7rem;padding:.65rem .85rem;border-radius:var(--radius-sm);color:var(--text-md);text-decoration:none;font-size:.85rem;font-weight:500;transition:.25s;margin-bottom:2px;position:relative;overflow:hidden}
        .sidebar-link::before{content:'';position:absolute;left:0;top:50%;transform:translateY(-50%);width:3px;height:0;background:linear-gradient(180deg,var(--primary),var(--accent));border-radius:2px;transition:.25s}
        .sidebar-link:hover{color:var(--text);background:var(--primary-light)}
        .sidebar-link.active{color:var(--primary-dark);background:var(--primary-light);font-weight:700}
        .sidebar-link.active::before{height:60%}
        .sidebar-link svg{flex-shrink:0}
        .sidebar-divider{height:1px;background:var(--border);margin:.25rem .75rem}
        .sidebar-footer{margin-top:auto;padding:1.25rem;border-top:1px solid var(--border)}
        .sidebar-user{display:flex;align-items:center;gap:.65rem;margin-bottom:.75rem}
        .sidebar-avatar{width:38px;height:38px;border-radius:12px;background:linear-gradient(135deg,var(--primary),var(--accent));display:flex;align-items:center;justify-content:center;font-weight:800;font-size:.78rem;color: #0f172a;flex-shrink:0;box-shadow:0 2px 8px rgba(16,185,129,.2)}
        .sidebar-user-info .name{font-weight:700;color:var(--text);font-size:.85rem}
        .sidebar-user-info .role{font-size:.68rem;color:var(--text-lt)}
        .sidebar-logout{width:100%;padding:.6rem;background:var(--bg);border:1px solid var(--border);border-radius:var(--radius-sm);color:var(--text-md);cursor:pointer;font-family:'Inter',sans-serif;font-size:.78rem;font-weight:600;transition:.25s}
        .sidebar-logout:hover{border-color:#ef4444;color:#ef4444;background:#fef2f2}

        /* TOPBAR */
        .topbar{position:sticky;top:0;z-index:50;background:rgba(255,255,255,.78);backdrop-filter:blur(20px) saturate(180%);border-bottom:1px solid var(--border);padding:0 2rem;height:62px;display:flex;align-items:center;justify-content:space-between}
        .topbar-left{display:flex;align-items:center;gap:1rem}
        .menu-btn{width:42px;height:42px;border-radius:var(--radius-sm);background:var(--bg-card);border:1px solid var(--border);color:var(--text-md);cursor:pointer;display:flex;align-items:center;justify-content:center;transition:.3s;box-shadow:var(--shadow)}
        .menu-btn:hover{border-color:var(--primary);color:var(--primary);background:var(--primary-light);transform:scale(1.05)}
        .topbar-logo{font-weight:900;font-size:1.05rem;letter-spacing:-.5px;text-decoration:none;text-transform:uppercase;color:var(--text)}
        .topbar-logo span{background:linear-gradient(135deg,var(--primary),var(--accent));-webkit-background-clip:text;-webkit-text-fill-color:transparent}
        .topbar-right{display:flex;align-items:center;gap:.75rem}
        .topbar-avatar{width:36px;height:36px;border-radius:12px;background:linear-gradient(135deg,var(--primary),var(--accent));display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.72rem;color: #0f172a;box-shadow:0 2px 8px rgba(16,185,129,.18);transition:.3s;cursor:pointer}
        .topbar-avatar:hover{transform:scale(1.12);box-shadow:0 4px 16px rgba(16,185,129,.28)}
        .topbar-name{font-size:.82rem;font-weight:600;color:var(--text-md)}
        .accent-line{height:3px;background:linear-gradient(90deg,var(--primary),var(--accent),#f59e0b,transparent 70%);opacity:.6}

        /* PAGE */
        .page-shell{max-width:1200px;margin:0 auto;padding:2rem 2rem 4rem}
        .page-header{margin-bottom:2rem}
        .page-header h1{font-size:1.85rem;font-weight:900;letter-spacing:-.5px;color:#0f172a;line-height:1.2}
        .page-header p{color:#64748b;font-size:.9rem;margin-top:.35rem;line-height:1.5}

        /* CARD */
        .card{background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);padding:1.5rem;box-shadow:var(--shadow);transition:.35s cubic-bezier(.22,1,.36,1)}
        .card:hover{border-color:rgba(16,185,129,.15);box-shadow:0 8px 32px rgba(16,185,129,.06);transform:translateY(-2px)}
        .card-lg{padding:2rem;border-radius:20px}

        /* INPUTS */
        .cs-input,.cs-select{width:100%;padding:.78rem 1rem;background:var(--bg);border:1.5px solid rgba(16,185,129,.1);border-radius:var(--radius-sm);color:var(--text);font-family:'Inter',sans-serif;font-size:.9rem;outline:none;transition:.3s;-webkit-appearance:none}
        .cs-input:focus,.cs-select:focus{border-color:var(--primary);box-shadow:0 0 0 4px rgba(16,185,129,.08);background:#fff}
        .cs-input::placeholder{color:#cbd5e1}
        .cs-select option{background:#fff;color:var(--text)}
        .cs-label{display:block;font-size:.72rem;font-weight:700;color:var(--primary-dark);text-transform:uppercase;letter-spacing:.5px;margin-bottom:.4rem}

        /* BUTTONS */
        .btn-primary{display:inline-flex;align-items:center;justify-content:center;gap:.5rem;padding:.72rem 1.5rem;background:linear-gradient(135deg,var(--primary),var(--primary-dark));color: #0f172a;border:none;border-radius:var(--radius-sm);font-family:'Inter',sans-serif;font-size:.88rem;font-weight:700;cursor:pointer;transition:.35s;text-decoration:none;box-shadow:0 2px 12px rgba(16,185,129,.22);position:relative;overflow:hidden}
        .btn-primary::after{content:'';position:absolute;inset:0;background:linear-gradient(135deg,transparent,rgba(255,255,255,.15));opacity:0;transition:.3s}
        .btn-primary:hover{transform:translateY(-3px);box-shadow:0 8px 28px rgba(16,185,129,.32)}
        .btn-primary:hover::after{opacity:1}
        .btn-primary:active{transform:translateY(-1px)}
        .btn-outline-sm{display:inline-flex;align-items:center;gap:.35rem;padding:.5rem 1rem;background:var(--bg-card);border:1.5px solid var(--border);color:var(--text-md);border-radius:var(--radius-sm);font-size:.8rem;font-weight:600;text-decoration:none;cursor:pointer;transition:.3s;font-family:'Inter',sans-serif;box-shadow:var(--shadow)}
        .btn-outline-sm:hover{border-color:var(--primary);color:var(--primary-dark);background:var(--primary-light);transform:translateY(-1px)}

        /* BADGES */
        .badge{display:inline-block;padding:.22rem .65rem;border-radius:8px;font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.3px}
        .badge-green{background:var(--primary-light);color:var(--primary-dark)}
        .badge-yellow{background:#fef3c7;color:#064e3b}
        .badge-red{background:#fef2f2;color:#dc2626}
        .badge-blue{background:var(--accent-light);color:var(--accent)}

        /* ANIMATIONS */
        @keyframes fadeUp{from{opacity:0;transform:translateY(28px)}to{opacity:1;transform:translateY(0)}}
        @keyframes fadeIn{from{opacity:0}to{opacity:1}}
        @keyframes slideRight{from{opacity:0;transform:translateX(-20px)}to{opacity:1;transform:translateX(0)}}
        @keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-6px)}}
        @keyframes pulse{0%,100%{opacity:1}50%{opacity:.6}}
        @keyframes shimmer{0%{background-position:-200% 0}100%{background-position:200% 0}}
        @keyframes glow{0%,100%{box-shadow:0 0 8px rgba(16,185,129,.15)}50%{box-shadow:0 0 20px rgba(16,185,129,.25)}}
        .fade-up{animation:fadeUp .6s cubic-bezier(.22,1,.36,1) both}
        .fade-up-1{animation-delay:.08s}.fade-up-2{animation-delay:.16s}.fade-up-3{animation-delay:.24s}.fade-up-4{animation-delay:.32s}
        .fade-in{animation:fadeIn .5s ease both}.slide-right{animation:slideRight .5s ease both}

        /* RESPONSIVE */
        @media(max-width:768px){.topbar{padding:0 1rem}.page-shell{padding:1.25rem 1.25rem 3rem}.topbar-name{display:none}.page-header h1{font-size:1.4rem}}
    </style>
</head>
<body>
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="/" class="sidebar-logo">CHAMPION<span>SOCCER</span></a>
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
            <a href="{{ route('admin.wallet.index') }}" class="sidebar-link {{ request()->routeIs('admin.wallet.*') ? 'active' : '' }}"><svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>Kelola Saldo</a>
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
            <a href="/" class="topbar-logo">CHAMPION<span>SOCCER</span></a>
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
