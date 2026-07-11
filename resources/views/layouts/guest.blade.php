<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SICHAMP') }} - Autentikasi</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Plus Jakarta Sans',sans-serif!important;min-height:100vh;display:flex;background:#f8fafc;color:#0f172a}
        
        .auth-left{flex:1;background:linear-gradient(135deg,rgba(79,70,229,.05),rgba(6,182,212,.05));display:flex;flex-direction:column;justify-content:center;align-items:center;padding:4rem;position:relative;overflow:hidden}
        .auth-left::before{content:'';position:absolute;width:600px;height:600px;background:radial-gradient(circle, rgba(79,70,229,0.1), transparent 70%);top:-100px;left:-100px;border-radius:50%;}
        .auth-left::after{content:'';position:absolute;width:500px;height:500px;background:radial-gradient(circle, rgba(6,182,212,0.1), transparent 70%);bottom:-100px;right:-100px;border-radius:50%;}
        
        .auth-left-content{position:relative;z-index:2;max-width:480px;animation:fadeUp .6s cubic-bezier(.22,1,.36,1) both}
        
        .image-card{background:white;padding:1rem;border-radius:24px;box-shadow:0 20px 40px rgba(79,70,229,0.1);margin-bottom:2rem;transform:rotate(-2deg);transition:0.5s;border:1px solid rgba(0,0,0,0.03)}
        .image-card:hover{transform:rotate(0deg) scale(1.02);box-shadow:0 25px 50px rgba(79,70,229,0.15)}
        .image-card img{width:100%;height:auto;border-radius:16px;}

        .auth-left-content h2{font-size:2.5rem;font-weight:900;line-height:1.2;margin-bottom:1rem;letter-spacing:-1px;color:#0f172a}
        .auth-left-content h2 span{background:linear-gradient(135deg,#4f46e5,#06b6d4);-webkit-background-clip:text;-webkit-text-fill-color:transparent}
        .auth-left-content p{color:#64748b;font-size:1.05rem;line-height:1.6;font-weight:500;}
        
        .auth-right{width:500px;min-width:500px;display:flex;flex-direction:column;justify-content:center;padding:4rem;background:#fff;border-left:1px solid rgba(0,0,0,0.04);box-shadow:-10px 0 40px rgba(0,0,0,.03);animation:slideIn .5s cubic-bezier(.22,1,.36,1);z-index:10;}
        
        .brand-logo{font-size:1.3rem;font-weight:900;letter-spacing:-.5px;margin-bottom:3rem;text-transform:uppercase;color:#0f172a;display:flex;align-items:center;gap:0.5rem;}
        .brand-logo .icon-box{background:linear-gradient(135deg,#4f46e5,#06b6d4);width:32px;height:32px;border-radius:8px;display:flex;align-items:center;justify-content:center;color:white;box-shadow:0 4px 10px rgba(79,70,229,0.3);}
        
        .form-group{margin-bottom:1.25rem}
        .form-group label{display:flex;align-items:center;gap:0.3rem;font-size:.75rem;font-weight:800;color:#4f46e5;text-transform:uppercase;letter-spacing:.5px;margin-bottom:.5rem}
        .form-group input,.form-group select{width:100%;padding:1rem 1.25rem;background:#f8fafc!important;border:2px solid rgba(0,0,0,0.05)!important;border-radius:14px!important;color:#0f172a!important;font-family:'Plus Jakarta Sans',sans-serif;font-weight:600;font-size:1rem;outline:none;transition:.3s}
        .form-group input:focus,.form-group select:focus{border-color:#4f46e5!important;box-shadow:0 0 0 4px rgba(79,70,229,.1);background:#fff!important}
        .form-group input::placeholder{color:#cbd5e1;font-weight:500;}
        
        .btn-submit{width:100%;padding:1rem;background:linear-gradient(135deg,#4f46e5,#3730a3);color:#ffffff;border:none;border-radius:14px;font-family:'Plus Jakarta Sans',sans-serif;font-size:1.05rem;font-weight:800;cursor:pointer;transition:.35s;margin-top:1rem;box-shadow:0 8px 20px rgba(79,70,229,.25);display:flex;justify-content:center;align-items:center;gap:0.5rem;}
        .btn-submit:hover{transform:translateY(-3px);box-shadow:0 12px 25px rgba(79,70,229,.35);background:linear-gradient(135deg,#6366f1,#4f46e5);}
        
        .auth-link{color:#94a3b8;font-size:.85rem;font-weight:600;text-decoration:none;transition:.2s}
        .auth-link:hover{color:#4f46e5}
        
        .checkbox-wrap{display:flex;align-items:center;gap:.6rem;margin:1rem 0}
        .checkbox-wrap input[type="checkbox"]{width:18px!important;height:18px;accent-color:#4f46e5;border-radius:4px;}
        .checkbox-wrap span{color:#64748b;font-size:.9rem;font-weight:500;}
        .error-text{color:#ef4444;font-size:.8rem;font-weight:600;margin-top:.4rem;display:flex;align-items:center;gap:0.3rem;}
        
        .captcha-box{background:rgba(6,182,212,0.05);border:1px solid rgba(6,182,212,0.2);padding:1rem;border-radius:14px;display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;}
        .captcha-math{font-size:1.25rem;font-weight:900;color:#0891b2;letter-spacing:2px;}

        @media(max-width:900px){body{flex-direction:column}.auth-left{display:none;}.auth-right{width:100%;min-width:unset;padding:2rem}}
        @keyframes slideIn{from{opacity:0;transform:translateX(24px)}to{opacity:1;transform:translateX(0)}}
        @keyframes fadeUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
    </style>
</head>
<body>
    <div class="auth-left">
        <div class="auth-left-content">
            <div class="image-card">
                <img src="{{ asset('images/hero-bg.png') }}" alt="Mini Soccer">
            </div>
            <h2>Pesan Lapangan<br>Lebih <span>Modern & Cerdas.</span></h2>
            <p>Bergabunglah dengan platform reservasi minisoccer terdepan. Cek jadwal, bayar instan, dan siap bermain di SICHAMP!</p>
        </div>
    </div>
    <div class="auth-right">
        <a href="/" style="text-decoration: none;">
            <div class="brand-logo">
                <img src="{{ asset('images/logo.png') }}" alt="SICHAMP Logo" style="width: 40px; height: 40px; border-radius: 8px;">
                SICHAMP
            </div>
        </a>
        {{ $slot }}
    </div>
</body>
</html>
