<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - SICHAMP</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Outfit', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #312e81 100%);
            color: #f8fafc;
        }

        .navbar {
            background: rgba(15,23,42,0.85);
            backdrop-filter: blur(16px);
            padding: 1rem 2rem;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex; align-items: center; justify-content: space-between;
        }
        .brand { font-size:1.4rem; font-weight:900; color:#fff; text-decoration:none; display:flex; align-items:center; gap:.6rem; }
        .brand img { height:34px; border-radius:8px; }
        .nav-back { color:#94a3b8; text-decoration:none; font-weight:600; font-size:.95rem; }
        .nav-back:hover { color:#fff; }

        .container {
            max-width: 1100px;
            margin: 2.5rem auto;
            padding: 0 1.5rem;
            display: grid;
            grid-template-columns: 400px 1fr;
            gap: 2rem;
            align-items: start;
        }
        @media (max-width: 900px) { .container { grid-template-columns: 1fr; } }

        /* ── LEFT: Detail ── */
        .detail-card {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 24px; padding: 2rem;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            animation: fadeUp .5s ease-out forwards;
        }
        .detail-label {
            display:flex; align-items:center; gap:.5rem; margin-bottom:1.25rem;
            color:#c7d2fe; text-transform:uppercase; letter-spacing:1px; font-size:.75rem; font-weight:800;
        }
        .amount-box {
            background: linear-gradient(135deg, #4f46e5, #06b6d4);
            border-radius:18px; padding:1.75rem; margin-bottom:1.5rem;
            text-align:center; position:relative; overflow:hidden;
            box-shadow: 0 12px 28px rgba(79,70,229,.35);
        }
        .amount-box::before {
            content:''; position:absolute; right:-30px; top:-30px;
            width:140px; height:140px; background:rgba(255,255,255,.08); border-radius:50%;
        }
        .amount-label { font-size:.85rem; color:#c7d2fe; margin-bottom:.5rem; }
        .amount-value { font-size:2.75rem; font-weight:900; color:#fff; letter-spacing:-1px; }
        .amount-value span { font-size:1.2rem; color:#a5b4fc; vertical-align:super; margin-right:3px; }

        .info-row {
            display:flex; justify-content:space-between; align-items:center;
            padding:.8rem 0; border-bottom:1px dashed rgba(255,255,255,.08);
        }
        .info-row:last-of-type { border:none; }
        .info-label { font-size:.85rem; color:#94a3b8; }
        .info-value { font-size:.9rem; color:#f1f5f9; font-weight:700; text-align:right; }

        .timer-box {
            background:rgba(239,68,68,.1); border:1px solid rgba(239,68,68,.2);
            border-radius:12px; padding:.9rem; margin-top:1.25rem;
            display:flex; align-items:center; justify-content:center; gap:.5rem;
            color:#fca5a5; font-weight:600;
        }
        #timerDisplay { color:#ef4444; font-weight:800; font-size:1.1rem; min-width:50px; display:inline-block; }
        .back-link { display:block; margin-top:1.25rem; text-align:center; color:#64748b; text-decoration:none; font-size:.875rem; }
        .back-link:hover { color:#fff; }

        /* ── RIGHT: Midtrans Snap Embed ── */
        .snap-wrapper {
            background: #fff;
            border-radius: 24px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.4);
            min-height: 600px;
            position: relative;
            /* Jangan overflow hidden agar popup bank dari midtrans tidak terpotong */
        }
        
        #snap-container {
            width: 100%;
            min-height: 600px;
            border-radius: 24px;
        }

        .snap-loading {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            background: #fff;
            border-radius: 24px;
            color: #64748b;
            font-family: 'Outfit', sans-serif;
            font-size: .95rem;
            font-weight: 600;
            z-index: 1;
        }
        .snap-loading-spinner {
            width: 44px; height: 44px;
            border: 4px solid #e2e8f0;
            border-top-color: #4f46e5;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes fadeUp { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:translateY(0)} }
        @keyframes spin { to{transform:rotate(360deg)} }
    </style>
</head>
<body>

<nav class="navbar">
    <a href="{{ url('/') }}" class="brand">
        <img src="{{ asset('images/logo.png') }}" alt="SICHAMP" onerror="this.style.display='none'">
        SICHAMP
    </a>
    <a href="{{ route('booking.detail', ['code' => $booking->payment_code]) }}" class="nav-back">← Kembali</a>
</nav>

<div class="container">

    <!-- KIRI: Rincian Pesanan -->
    <div class="detail-card">
        <div class="detail-label">
            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Rincian Pesanan
        </div>

        <div class="amount-box">
            <div class="amount-label">Total Pembayaran</div>
            <div class="amount-value">
                <span>Rp</span>{{ number_format($booking->total_price, 0, ',', '.') }}
            </div>
        </div>

        <div class="info-row">
            <span class="info-label">No. Booking</span>
            <span class="info-value" style="color:#818cf8">#BKG-{{ str_pad($booking->id,4,'0',STR_PAD_LEFT) }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Lapangan</span>
            <span class="info-value">{{ $booking->field->name }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Tanggal</span>
            <span class="info-value">{{ $booking->start_time->format('d M Y') }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Waktu</span>
            <span class="info-value">{{ $booking->start_time->format('H:i') }} – {{ $booking->end_time->format('H:i') }}</span>
        </div>

        <div class="timer-box">
            <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Waktu tersisa &nbsp;<span id="timerDisplay">10:00</span>
        </div>

        <a href="{{ route('booking.detail', ['code' => $booking->payment_code]) }}" class="back-link">Batalkan &amp; Kembali</a>
    </div>

    <!-- KANAN: Midtrans Asli Langsung Muncul -->
    <div class="snap-wrapper">
        <div class="snap-loading" id="snapLoading">
            <div class="snap-loading-spinner"></div>
            Memuat sistem pembayaran Midtrans...
        </div>
        <!-- Di sinilah UI Asli Midtrans akan dirender -->
        <div id="snap-container"></div>
    </div>
</div>

<script src="{{ config('midtrans.snap_url') }}" data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
    const SNAP_TOKEN  = '{{ $booking->midtrans_token }}';
    const SUCCESS_URL = '{{ route("booking.paySuccess", ['code' => $booking->payment_code]) }}';
    const CANCEL_URL  = '{{ route("booking.index") }}';
    let secondsLeft   = {{ $booking->secondsRemaining() }};

    // Timer
    const iv = setInterval(() => {
        secondsLeft--;
        if (secondsLeft <= 0) {
            clearInterval(iv);
            document.getElementById('timerDisplay').textContent = '00:00';
            alert('Waktu habis.');
            window.location.href = CANCEL_URL;
            return;
        }
        const m = String(Math.floor(secondsLeft / 60)).padStart(2,'0');
        const s = String(secondsLeft % 60).padStart(2,'0');
        document.getElementById('timerDisplay').textContent = m + ':' + s;
    }, 1000);

    // Render Midtrans UI Asli ke dalam div
    function embedMidtrans() {
        if (typeof window.snap !== 'undefined' && typeof window.snap.embed === 'function') {
            document.getElementById('snapLoading').style.display = 'none';

            window.snap.embed(SNAP_TOKEN, {
                embedId: 'snap-container',
                onSuccess: function (result) {
                    window.location.href = SUCCESS_URL;
                },
                onPending: function (result) {
                    window.location.href = SUCCESS_URL;
                },
                onError: function (result) {
                    console.error('Midtrans error:', result);
                    alert('Terjadi kesalahan pada pembayaran');
                }
            });
        } else {
            setTimeout(embedMidtrans, 100);
        }
    }

    // Jalankan
    document.addEventListener('DOMContentLoaded', embedMidtrans);
</script>
</body>
</html>
