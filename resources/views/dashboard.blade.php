<x-app-layout>
    <div class="page-shell">

        @if(session('success'))
            <div class="card fade-up" style="border-color: rgba(5,150,105,0.15); margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem;">
                <div style="width: 4px; height: 36px; background: #047857; border-radius: 2px;"></div>
                <span style="font-weight: 600; color: #047857; font-size: 0.88rem;">{{ session('success') }}</span>
            </div>
        @endif

        @if(Auth::user()->isAdmin())
        <div class="page-header fade-up">
            <h1>Dashboard Admin</h1>
            <p>Rekapitulasi data dan visualisasi performa Champion Soccer.</p>
        </div>

        {{-- STAT CARDS --}}
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 0.85rem; margin-bottom: 1.5rem;" class="fade-up fade-up-1">
            <div class="card" style="padding: 1.25rem; border-left: 3px solid #10b981;">
                <div style="font-size: 0.62rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.4rem;">Total Booking</div>
                <div style="font-size: 2rem; font-weight: 900; color: #059669;">{{ $totalBookings }}</div>
                <div style="font-size: 0.72rem; color: #94a3b8; margin-top: 0.2rem;">Hari ini: <strong style="color:#0f172a">{{ $todayBookings }}</strong></div>
            </div>
            <div class="card" style="padding: 1.25rem; border-left: 3px solid #047857;">
                <div style="font-size: 0.62rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.4rem;">Total Pendapatan</div>
                <div style="font-size: 1.35rem; font-weight: 900; color: #047857; letter-spacing: -0.5px;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                <div style="font-size: 0.72rem; color: #94a3b8; margin-top: 0.2rem;">Hari ini: <strong style="color:#0f172a">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</strong></div>
            </div>
            <div class="card" style="padding: 1.25rem; border-left: 3px solid #f59e0b;">
                <div style="font-size: 0.62rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.4rem;">Menunggu Bayar</div>
                <div style="font-size: 2rem; font-weight: 900; color: #f59e0b;">{{ $pendingCount }}</div>
                <div style="font-size: 0.72rem; color: #94a3b8; margin-top: 0.2rem;">Top-up pending: <strong style="color:#0f172a">{{ $pendingTopups->count() }}</strong></div>
            </div>
            <div class="card" style="padding: 1.25rem; border-left: 3px solid #2563eb;">
                <div style="font-size: 0.62rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.4rem;">Total Pengguna</div>
                <div style="font-size: 2rem; font-weight: 900; color: #2563eb;">{{ $totalUsers }}</div>
                <div style="font-size: 0.72rem; color: #94a3b8; margin-top: 0.2rem;">Lapangan: <strong style="color:#0f172a">{{ $totalFields }}</strong> | Atribut: <strong style="color:#0f172a">{{ $totalEquipment }}</strong></div>
            </div>
        </div>

        {{-- CHARTS ROW 1 --}}
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1rem; margin-bottom: 1rem;" class="fade-up fade-up-2">
            <div class="card card-lg">
                <h3 style="font-weight: 700; color: #0f172a; font-size: 0.9rem; margin-bottom: 1rem;">📈 Tren Pendapatan & Booking (6 Bulan)</h3>
                <canvas id="revenueChart" height="100"></canvas>
            </div>
            <div class="card card-lg">
                <h3 style="font-weight: 700; color: #0f172a; font-size: 0.9rem; margin-bottom: 1rem;">📊 Status Pembayaran</h3>
                <canvas id="statusChart" height="180"></canvas>
            </div>
        </div>

        {{-- CHARTS ROW 2 --}}
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;" class="fade-up fade-up-3">
            <div class="card card-lg">
                <h3 style="font-weight: 700; color: #0f172a; font-size: 0.9rem; margin-bottom: 1rem;">💳 Metode Pembayaran</h3>
                <canvas id="paymentChart" height="160"></canvas>
            </div>
            <div class="card card-lg">
                <h3 style="font-weight: 700; color: #0f172a; font-size: 0.9rem; margin-bottom: 1rem;">🏆 Top Lapangan</h3>
                <canvas id="fieldChart" height="160"></canvas>
            </div>
        </div>

        @if($pendingTopups->count() > 0)
        <div class="card card-lg fade-up fade-up-4" style="border-color: rgba(245,158,11,0.15); margin-bottom: 1rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.85rem;">
                <h3 style="font-weight: 700; color: #f59e0b; font-size: 0.9rem;">⚠️ {{ $pendingTopups->count() }} Permintaan Top-up Menunggu</h3>
                <a href="{{ route('admin.wallet.index') }}" class="btn-outline-sm" style="font-size: 0.75rem;">Kelola →</a>
            </div>
            @foreach($pendingTopups->take(3) as $req)
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.7rem 0.85rem; background: #ecfdf5; border: 1px solid rgba(245,158,11,0.1); border-radius: 10px; margin-bottom: 0.4rem;">
                    <div><span style="font-weight: 600; color: #0f172a; font-size: 0.83rem;">{{ $req->user->name }}</span> <span style="color: #94a3b8; font-size: 0.72rem;">{{ $req->created_at->diffForHumans() }}</span></div>
                    <div style="display: flex; align-items: center; gap: 0.65rem;">
                        <span style="font-weight: 800; color: #059669; font-size: 0.88rem;">Rp {{ number_format($req->amount, 0, ',', '.') }}</span>
                        <form action="{{ route('admin.wallet.approve', $req->id) }}" method="POST" style="margin: 0;">@csrf<button type="submit" class="btn-primary" style="padding: 0.3rem 0.75rem; font-size: 0.72rem;">✓ Setujui</button></form>
                    </div>
                </div>
            @endforeach
        </div>
        @endif

        @else
        {{-- USER DASHBOARD --}}
        <div class="card card-lg fade-up" style="position: relative; overflow: hidden; margin-bottom: 2rem; background: linear-gradient(135deg, #f0fdf4, #ecfdf5); border-color: rgba(16,185,129,0.1);">
            <div style="position: relative; z-index: 2;">
                <div style="font-size: 0.68rem; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 0.5rem;">Selamat Datang Kembali</div>
                <h1 style="font-size: 1.85rem; font-weight: 900; color: #0f172a; letter-spacing: -0.5px; margin-bottom: 0.4rem;">Halo, {{ Auth::user()->name }} 👋</h1>
                <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 1.25rem; max-width: 480px; line-height: 1.6;">Siap bermain? Cek jadwal kosong, pesan lapangan, dan nikmati permainan bersama tim Anda.</p>
                <div style="display: inline-flex; align-items: center; gap: 0.75rem; background: #fff; border: 1px solid rgba(16,185,129,0.12); border-radius: 12px; padding: 0.6rem 1rem; margin-bottom: 1.25rem; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">
                    <span style="font-size: 0.72rem; color: #94a3b8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Saldo E-Wallet</span>
                    <span style="font-size: 1.05rem; font-weight: 900; color: #059669;">Rp {{ number_format(Auth::user()->balance, 0, ',', '.') }}</span>
                    <a href="{{ route('wallet.topup') }}" style="font-size: 0.72rem; color: #059669; text-decoration: none; font-weight: 600; border: 1px solid rgba(16,185,129,0.2); padding: 0.2rem 0.6rem; border-radius: 6px;">+ Top Up</a>
                </div>
                <div style="display: flex; gap: 0.6rem; flex-wrap: wrap;">
                    <a href="{{ route('booking.index') }}" class="btn-primary">⚽ Pesan Lapangan</a>
                    <a href="{{ route('booking.schedule') }}" class="btn-outline-sm" style="padding: 0.6rem 1.1rem;">📅 Cek Jadwal</a>
                    <a href="{{ route('wallet.index') }}" class="btn-outline-sm" style="padding: 0.6rem 1.1rem;">💳 E-Wallet</a>
                </div>
            </div>
            <div style="position: absolute; right: -40px; bottom: -40px; width: 200px; height: 200px; background: radial-gradient(circle, rgba(16,185,129,0.08), transparent 70%); border-radius: 50%;"></div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.85rem; margin-bottom: 2rem;" class="fade-up fade-up-1">
            <div class="card" style="text-align: center; padding: 1.25rem; border-top: 3px solid #059669;">
                <div style="font-size: 2rem; font-weight: 900; color: #059669;">{{ $totalBookings }}</div>
                <div style="font-size: 0.72rem; color: #94a3b8; font-weight: 600;">Total Booking</div>
            </div>
            <div class="card" style="text-align: center; padding: 1.25rem; border-top: 3px solid #f59e0b;">
                <div style="font-size: 2rem; font-weight: 900; color: #f59e0b;">{{ $myBookings->whereIn('payment_status',['unpaid','pending'])->count() }}</div>
                <div style="font-size: 0.72rem; color: #94a3b8; font-weight: 600;">Menunggu Bayar</div>
            </div>
            <div class="card" style="text-align: center; padding: 1.25rem; border-top: 3px solid #047857;">
                <div style="font-size: 2rem; font-weight: 900; color: #047857;">{{ $myBookings->where('payment_status','paid')->count() }}</div>
                <div style="font-size: 0.72rem; color: #94a3b8; font-weight: 600;">Sudah Lunas</div>
            </div>
        </div>

        @if(isset($banners) && $banners->count() > 0)
        <div class="fade-up fade-up-2" style="margin-bottom: 2rem;">
            <h2 style="font-size: 1rem; font-weight: 700; color: #0f172a; margin-bottom: 0.85rem;">🔥 Info & Promo</h2>
            <div id="bTrack" style="display:flex;gap:1rem;overflow-x:auto;scroll-behavior:smooth;scrollbar-width:none;padding-bottom:0.25rem;">
                <style>#bTrack::-webkit-scrollbar{display:none}</style>
                @foreach($banners as $banner)
                    <a href="{{ $banner->type === 'pricelist' ? route('booking.pricelist') : route('booking.index') }}" style="display:block;text-decoration:none;min-width:280px;max-width:280px;flex-shrink:0;border-radius:16px;overflow:hidden;border:1px solid rgba(0,0,0,0.06);transition:all 0.3s;background:#fff;" onmouseover="this.style.borderColor='rgba(16,185,129,0.2)';this.style.transform='translateY(-4px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,0.06)'" onmouseout="this.style.borderColor='rgba(0,0,0,0.06)';this.style.transform='translateY(0)';this.style.boxShadow='none'">
                        @if($banner->image)
                            <div style="width:100%;height:140px;overflow:hidden;"><img src="{{ $banner->image }}" alt="{{ $banner->title }}" style="width:100%;height:100%;object-fit:cover;"></div>
                        @else
                            <div style="width:100%;height:140px;background:linear-gradient(135deg,#f0fdf4,#fff3cd);display:flex;align-items:center;justify-content:center;"><span style="font-size:2.5rem;">⚽</span></div>
                        @endif
                        <div style="padding:0.75rem;">
                            <span class="badge badge-yellow" style="margin-bottom:0.3rem;">{{ ucfirst($banner->type) }}</span>
                            <div style="font-weight:700;color:#0f172a;font-size:0.82rem;">{{ $banner->title }}</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
        @endif

        <div class="fade-up fade-up-3">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.85rem;">
                <h2 style="font-size: 1rem; font-weight: 700; color: #0f172a;">Pesanan Terbaru</h2>
                <a href="{{ route('booking.history') }}" style="font-size: 0.78rem; color: #059669; text-decoration: none; font-weight: 600;">Lihat Semua →</a>
            </div>
            @if(isset($myBookings) && $myBookings->count() > 0)
                @foreach($myBookings as $booking)
                    <div class="card" style="padding: 1rem 1.25rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem; margin-bottom: 0.5rem;">
                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                            <div style="width: 38px; height: 38px; background: rgba(16,185,129,0.06); border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">⚽</div>
                            <div>
                                <div style="font-weight: 700; color: #0f172a; font-size: 0.88rem;">{{ $booking->field->name }}</div>
                                <div style="font-size: 0.75rem; color: #94a3b8;">{{ $booking->start_time->format('d M Y') }} • {{ $booking->start_time->format('H:i') }}–{{ $booking->end_time->format('H:i') }}</div>
                            </div>
                        </div>
                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                            <span style="font-weight: 800; color: #059669; font-size: 0.88rem;">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                            @if($booking->payment_status === 'paid')<span class="badge badge-green">Lunas</span>
                            @elseif($booking->payment_status === 'expired')<span class="badge badge-red">Kedaluwarsa</span>
                            @elseif($booking->expires_at && $booking->expires_at->isFuture())<span class="badge badge-yellow" id="cd-{{ $booking->id }}" data-expires="{{ $booking->expires_at->timestamp }}">⏱</span>
                            @else<span class="badge badge-yellow">Belum Bayar</span>@endif
                        </div>
                    </div>
                @endforeach
            @else
                <div class="card" style="text-align: center; padding: 2.5rem;">
                    <p style="color: #94a3b8; font-size: 0.9rem; margin-bottom: 1rem;">Belum ada pesanan.</p>
                    <a href="{{ route('booking.index') }}" class="btn-primary">Pesan Sekarang</a>
                </div>
            @endif
        </div>
        @endif
    </div>

    @if(Auth::user()->isAdmin())
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        Chart.defaults.color = '#94a3b8';
        Chart.defaults.borderColor = 'rgba(0,0,0,0.04)';
        const cd = @json($chartData);
        new Chart(document.getElementById('revenueChart'), { type: 'line', data: { labels: cd.map(d=>d.label), datasets: [
            { label: 'Pendapatan', data: cd.map(d=>d.revenue), borderColor: '#10b981', backgroundColor: 'rgba(16,185,129,0.06)', borderWidth: 2.5, pointRadius: 4, fill: true, tension: 0.4, yAxisID: 'y' },
            { label: 'Booking', data: cd.map(d=>d.count), borderColor: '#2563eb', borderWidth: 2, pointRadius: 3, fill: false, tension: 0.4, yAxisID: 'y1' }
        ]}, options: { responsive: true, interaction: { mode: 'index', intersect: false }, plugins: { legend: { labels: { font: { family: 'Outfit' } } } }, scales: { y: { position: 'left', ticks: { color: '#059669', callback: v=>'Rp'+(v/1000)+'k' } }, y1: { position: 'right', ticks: { color: '#2563eb' }, grid: { drawOnChartArea: false } } } } });

        const sd = @json($statusDist); const sl = { paid:'Lunas', pending:'Pending', unpaid:'Belum Bayar', expired:'Kedaluwarsa' };
        new Chart(document.getElementById('statusChart'), { type: 'doughnut', data: { labels: Object.keys(sd).map(k=>sl[k]??k), datasets: [{ data: Object.values(sd), backgroundColor: ['#047857','#f59e0b','#dc2626','#94a3b8'], borderWidth: 0, hoverOffset: 8 }] }, options: { responsive: true, plugins: { legend: { position: 'bottom', labels: { font: { family: 'Outfit' }, padding: 12 } } }, cutout: '70%' } });

        const pd = @json($paymentDist);
        new Chart(document.getElementById('paymentChart'), { type: 'bar', data: { labels: Object.keys(pd), datasets: [{ data: Object.values(pd), backgroundColor: 'rgba(16,185,129,0.12)', borderColor: '#10b981', borderWidth: 2, borderRadius: 8 }] }, options: { responsive: true, plugins: { legend: { display: false } }, scales: { x: { grid: { display: false } }, y: { beginAtZero: true } } } });

        const tf = @json($topFields);
        new Chart(document.getElementById('fieldChart'), { type: 'bar', data: { labels: tf.map(f=>f.name), datasets: [{ data: tf.map(f=>f.bookings_count), backgroundColor: 'rgba(37,99,235,0.1)', borderColor: '#2563eb', borderWidth: 2, borderRadius: 8 }] }, options: { indexAxis: 'y', responsive: true, plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true } } } });
    </script>
    @else
    <script>
        document.querySelectorAll('[id^="cd-"]').forEach(el => {
            const tick = () => { const diff = parseInt(el.dataset.expires) - Math.floor(Date.now()/1000); if (diff <= 0) { el.textContent = 'Expired'; el.style.color = '#dc2626'; return; } el.textContent = '⏱ ' + String(Math.floor(diff/60)).padStart(2,'0') + ':' + String(diff%60).padStart(2,'0'); };
            tick(); setInterval(tick, 1000);
        });
    </script>
    @endif
</x-app-layout>
