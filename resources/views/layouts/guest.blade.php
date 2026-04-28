<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Champion Soccer') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Inter',sans-serif!important;min-height:100vh;display:flex;background:#f0fdf4;color:#0f172a}
        .auth-left{flex:1;background:linear-gradient(135deg,rgba(16,185,129,.08),rgba(99,102,241,.06)),url('/images/hero.png');background-size:cover;background-position:center;display:flex;flex-direction:column;justify-content:flex-end;padding:4rem;position:relative;overflow:hidden}
        .auth-left::before{content:'';position:absolute;bottom:0;left:0;right:0;height:65%;background:linear-gradient(to top,#f0fdf4 0%,transparent 100%);z-index:1}
        .auth-left-content{position:relative;z-index:2;animation:fadeUp .6s cubic-bezier(.22,1,.36,1) both}
        .auth-left-content h2{font-size:3rem;font-weight:900;line-height:1.1;margin-bottom:.75rem;letter-spacing:-1px;color:#0f172a}
        .auth-left-content h2 span{background:linear-gradient(135deg,#10b981,#6366f1);-webkit-background-clip:text;-webkit-text-fill-color:transparent}
        .auth-left-content p{color:#64748b;font-size:1.05rem;line-height:1.6}
        .auth-right{width:480px;min-width:480px;display:flex;flex-direction:column;justify-content:center;padding:3rem;background:#fff;border-left:1px solid rgba(16,185,129,.08);box-shadow:-8px 0 40px rgba(0,0,0,.04);animation:slideIn .5s cubic-bezier(.22,1,.36,1)}
        .brand-logo{font-size:1.4rem;font-weight:900;letter-spacing:-.5px;margin-bottom:2.5rem;font-style:italic;text-transform:uppercase;color:#0f172a}
        .brand-logo span{background:linear-gradient(135deg,#10b981,#6366f1);-webkit-background-clip:text;-webkit-text-fill-color:transparent}
        .form-group{margin-bottom:1.25rem}
        .form-group label{display:block;font-size:.72rem;font-weight:700;color:#059669;text-transform:uppercase;letter-spacing:.5px;margin-bottom:.45rem}
        .form-group input,.form-group select{width:100%;padding:.8rem 1rem;background:#f0fdf4!important;border:1.5px solid rgba(16,185,129,.1)!important;border-radius:12px!important;color:#0f172a!important;font-family:'Inter',sans-serif;font-size:.95rem;outline:none;transition:.3s}
        .form-group input:focus,.form-group select:focus{border-color:#10b981!important;box-shadow:0 0 0 4px rgba(16,185,129,.08);background:#fff!important}
        .form-group input::placeholder{color:#cbd5e1}
        .btn-submit{width:100%;padding:.85rem;background:linear-gradient(135deg,#10b981,#059669);color: #0f172a;border:none;border-radius:12px;font-family:'Inter',sans-serif;font-size:.95rem;font-weight:700;cursor:pointer;transition:.35s;margin-top:.5rem;box-shadow:0 2px 12px rgba(16,185,129,.22)}
        .btn-submit:hover{transform:translateY(-3px);box-shadow:0 8px 28px rgba(16,185,129,.32)}
        .auth-link{color:#94a3b8;font-size:.85rem;text-decoration:none;transition:.2s}.auth-link:hover{color:#10b981}
        .checkbox-wrap{display:flex;align-items:center;gap:.5rem;margin:.75rem 0}
        .checkbox-wrap input[type="checkbox"]{width:16px!important;height:16px;accent-color:#10b981}
        .checkbox-wrap span{color:#64748b;font-size:.85rem}
        .error-text{color:#dc2626;font-size:.78rem;margin-top:.25rem}
        @media(max-width:900px){body{flex-direction:column}.auth-left{min-height:200px;padding:2rem}.auth-left-content h2{font-size:1.8rem}.auth-right{width:100%;min-width:unset}}
        @keyframes slideIn{from{opacity:0;transform:translateX(24px)}to{opacity:1;transform:translateX(0)}}
        @keyframes fadeUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
    </style>
</head>
<body>
    <div class="auth-left"><div class="auth-left-content"><h2>Lapangan<br><span>Mini Soccer</span><br>Premium.</h2><p>Reservasi online, cek jadwal real-time, dan sewa atribut lengkap hanya di Champion Soccer.</p></div></div>
    <div class="auth-right"><div class="brand-logo">CHAMPION<span>SOCCER</span></div>{{ $slot }}</div>
</body>
</html>
