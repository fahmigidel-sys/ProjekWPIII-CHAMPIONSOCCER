<x-app-layout>
    <div class="page-shell">

        @if(session('success'))
            <div class="card fade-up" style="border-left: 4px solid #4f46e5; margin-bottom: 2rem; display: flex; align-items: center; gap: 1rem; padding: 1rem 1.5rem;">
                <div style="width: 32px; height: 32px; background: rgba(79,70,229,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <svg width="20" height="20" fill="none" stroke="#4f46e5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                </div>
                <span style="font-weight: 700; color: #3730a3; font-size: 0.95rem;">{{ session('success') }}</span>
            </div>
        @endif

        @if(Auth::user()->isAdmin())
        {{-- ============================== --}}
        {{-- ADMIN DASHBOARD                --}}
        {{-- ============================== --}}
        <div class="page-header fade-up">
            <div style="display: inline-block; padding: 0.4rem 1rem; background: rgba(79,70,229,0.1); border-radius: 50px; color: #3730a3; font-weight: 800; font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 1rem; border: 1px solid rgba(79,70,229,0.2);">Overview</div>
            <h1 style="font-size: 2.5rem; letter-spacing: -1px; background: linear-gradient(135deg, #18181b, #4f46e5); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Dashboard Admin</h1>
            <p>Rekapitulasi data dan visualisasi performa SICHAMP.</p>
        </div>

        {{-- STAT CARDS --}}
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.25rem; margin-bottom: 2rem;" class="fade-up fade-up-1">
            <div class="card" style="padding: 1.5rem; border-top: 4px solid #4f46e5; background: linear-gradient(180deg, rgba(79,70,229,0.03) 0%, transparent 100%);">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div>
                        <div style="font-size: 0.7rem; font-weight: 800; color: #71717a; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem;">Total Booking</div>
                        <div style="font-size: 2.5rem; font-weight: 900; color: #3730a3; line-height: 1;">{{ $totalBookings }}</div>
                    </div>
                    <div style="width: 48px; height: 48px; background: rgba(79,70,229,0.1); border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                        <span style="font-size: 1.5rem;">📅</span>
                    </div>
                </div>
                <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px dashed rgba(0,0,0,0.05); font-size: 0.8rem; color: #71717a; display: flex; justify-content: space-between;">
                    <span>Booking hari ini</span>
                    <strong style="color: #18181b; background: rgba(0,0,0,0.05); padding: 0.1rem 0.5rem; border-radius: 4px;">{{ $todayBookings }}</strong>
                </div>
            </div>

            <div class="card" style="padding: 1.5rem; border-top: 4px solid #06b6d4; background: linear-gradient(180deg, rgba(6,182,212,0.03) 0%, transparent 100%);">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div>
                        <div style="font-size: 0.7rem; font-weight: 800; color: #71717a; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem;">Pendapatan</div>
                        <div style="font-size: 1.5rem; font-weight: 900; color: #0891b2; line-height: 1.1; margin-top: 0.5rem;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                    </div>
                    <div style="width: 48px; height: 48px; background: rgba(6,182,212,0.1); border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                        <span style="font-size: 1.5rem;">💰</span>
                    </div>
                </div>
                <div style="margin-top: 1.25rem; padding-top: 1rem; border-top: 1px dashed rgba(0,0,0,0.05); font-size: 0.8rem; color: #71717a; display: flex; justify-content: space-between;">
                    <span>Hari ini</span>
                    <strong style="color: #18181b;">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="card" style="padding: 1.5rem; border-top: 4px solid #f59e0b; background: linear-gradient(180deg, rgba(245,158,11,0.03) 0%, transparent 100%);">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div>
                        <div style="font-size: 0.7rem; font-weight: 800; color: #71717a; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem;">Menunggu Bayar</div>
                        <div style="font-size: 2.5rem; font-weight: 900; color: #d97706; line-height: 1;">{{ $pendingCount }}</div>
                    </div>
                    <div style="width: 48px; height: 48px; background: rgba(245,158,11,0.1); border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                        <span style="font-size: 1.5rem;">⏳</span>
                    </div>
                </div>
                <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px dashed rgba(0,0,0,0.05); font-size: 0.8rem; color: #71717a;">
                    Transaksi belum dilunasi
                </div>
            </div>

            <div class="card" style="padding: 1.5rem; border-top: 4px solid #8b5cf6; background: linear-gradient(180deg, rgba(139,92,246,0.03) 0%, transparent 100%);">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div>
                        <div style="font-size: 0.7rem; font-weight: 800; color: #71717a; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem;">Pengguna Aktif</div>
                        <div style="font-size: 2.5rem; font-weight: 900; color: #7c3aed; line-height: 1;">{{ $totalUsers }}</div>
                    </div>
                    <div style="width: 48px; height: 48px; background: rgba(139,92,246,0.1); border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                        <span style="font-size: 1.5rem;">👥</span>
                    </div>
                </div>
                <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px dashed rgba(0,0,0,0.05); font-size: 0.8rem; color: #71717a; display: flex; justify-content: space-between;">
                    <span>Lapangan: <strong style="color: #18181b;">{{ $totalFields }}</strong></span>
                    <span>Atribut: <strong style="color: #18181b;">{{ $totalEquipment }}</strong></span>
                </div>
            </div>
        </div>

        {{-- CHARTS ROW 1 --}}
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;" class="fade-up fade-up-2">
            <div class="card card-lg" style="padding: 2rem;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                    <h3 style="font-weight: 800; color: #18181b; font-size: 1.1rem; display: flex; align-items: center; gap: 0.5rem;">
                        <span style="background: rgba(79,70,229,0.1); padding: 0.4rem; border-radius: 8px;">📈</span> Tren (6 Bulan Terakhir)
                    </h3>
                </div>
                <div style="height: 300px; width: 100%;">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
            <div class="card card-lg" style="padding: 2rem; display: flex; flex-direction: column;">
                <h3 style="font-weight: 800; color: #18181b; font-size: 1.1rem; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                    <span style="background: rgba(6,182,212,0.1); padding: 0.4rem; border-radius: 8px;">📊</span> Status Pembayaran
                </h3>
                <div style="flex: 1; display: flex; align-items: center; justify-content: center; min-height: 250px;">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>

        {{-- CHARTS ROW 2 --}}
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;" class="fade-up fade-up-3">
            <div class="card card-lg" style="padding: 2rem;">
                <h3 style="font-weight: 800; color: #18181b; font-size: 1.1rem; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                    <span style="background: rgba(139,92,246,0.1); padding: 0.4rem; border-radius: 8px;">💳</span> Metode Pembayaran
                </h3>
                <div style="height: 250px; width: 100%;">
                    <canvas id="paymentChart"></canvas>
                </div>
            </div>
            <div class="card card-lg" style="padding: 2rem;">
                <h3 style="font-weight: 800; color: #18181b; font-size: 1.1rem; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                    <span style="background: rgba(245,158,11,0.1); padding: 0.4rem; border-radius: 8px;">🏆</span> Top Lapangan Favorit
                </h3>
                <div style="height: 250px; width: 100%;">
                    <canvas id="fieldChart"></canvas>
                </div>
            </div>
        </div>


        @else
        {{-- ============================== --}}
        {{-- USER DASHBOARD                 --}}
        {{-- ============================== --}}

        {{-- Hero Header --}}
        <div class="card card-lg fade-up" style="position: relative; overflow: hidden; margin-bottom: 2.5rem; background: linear-gradient(135deg, #09090b 0%, #18181b 100%); border: none; padding: 3rem; color: white; box-shadow: 0 20px 40px rgba(9,9,11,0.3);">
            <div style="position: relative; z-index: 2; max-width: 600px;">
                <div style="display: inline-block; padding: 0.4rem 1rem; background: rgba(255,255,255,0.1); border-radius: 50px; color: #e0e7ff; font-weight: 700; font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 1rem; backdrop-filter: blur(4px);">Welcome Back</div>
                <h1 style="font-size: 2.8rem; font-weight: 900; letter-spacing: -1px; margin-bottom: 0.5rem; line-height: 1.2;">Halo, {{ explode(' ', Auth::user()->name)[0] }} 👋</h1>
                <p style="color: #a1a1aa; font-size: 1.05rem; margin-bottom: 2rem; line-height: 1.6;">Siap untuk bermain? Pesan lapangan dengan cepat, kumpulkan tim Anda, dan tunjukkan aksi terbaik di SICHAMP.</p>
                
                <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                    <a href="{{ route('booking.index') }}" class="btn-primary" style="background: linear-gradient(135deg, #4f46e5, #3730a3); color: white; border: none; padding: 1rem 2rem; font-size: 1rem; box-shadow: 0 10px 25px rgba(79,70,229,0.4);">
                        ⚽ Pesan Lapangan Sekarang
                    </a>
                    <a href="{{ route('booking.schedule') }}" class="btn-outline-sm" style="background: rgba(255,255,255,0.05); color: white; border: 1px solid rgba(255,255,255,0.1); padding: 1rem 1.5rem; font-size: 1rem;" onmouseover="this.style.background='rgba(255,255,255,0.1)'" onmouseout="this.style.background='rgba(255,255,255,0.05)'">
                        📅 Cek Jadwal Kosong
                    </a>
                </div>
            </div>

            {{-- Decorative Elements --}}
            <div style="position: absolute; right: 5%; top: 50%; transform: translateY(-50%); width: 300px; height: 300px; background: radial-gradient(circle, rgba(79,70,229,0.4) 0%, transparent 70%); border-radius: 50%; filter: blur(20px); z-index: 0; animation: pulse 4s infinite alternate;"></div>
            <div style="position: absolute; right: -50px; bottom: -50px; font-size: 18rem; opacity: 0.03; z-index: 1; transform: rotate(-15deg); user-select: none;">⚽</div>
        </div>

        {{-- Quick Stats Row --}}
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem; margin-bottom: 2.5rem;" class="fade-up fade-up-1">
            {{-- Wallet Card --}}
            <div class="card" style="padding: 1.5rem; display: flex; align-items: center; justify-content: space-between; background: linear-gradient(135deg, #fff, #f4f4f5); border: 2px solid rgba(79,70,229,0.2);">
                <div>
                    <div style="font-size: 0.75rem; font-weight: 800; color: #4f46e5; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.4rem;">Saldo E-Wallet</div>
                    <div style="font-size: 1.8rem; font-weight: 900; color: #18181b; letter-spacing: -0.5px;">Rp {{ number_format(Auth::user()->balance, 0, ',', '.') }}</div>
                </div>
                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                    <a href="{{ route('wallet.topup') }}" style="background: #4f46e5; color: white; text-decoration: none; padding: 0.5rem 1rem; border-radius: 8px; font-size: 0.8rem; font-weight: 700; text-align: center; box-shadow: 0 4px 10px rgba(79,70,229,0.2); transition: 0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='none'">+ Top Up</a>
                    <a href="{{ route('wallet.index') }}" style="color: #71717a; font-size: 0.75rem; text-align: center; text-decoration: underline; font-weight: 600;">Riwayat Saldo</a>
                </div>
            </div>

            {{-- Stat 1 --}}
            <div class="card" style="padding: 1.5rem; display: flex; align-items: center; gap: 1.25rem;">
                <div style="width: 56px; height: 56px; border-radius: 16px; background: rgba(6,182,212,0.1); display: flex; align-items: center; justify-content: center; font-size: 1.8rem;">🔥</div>
                <div>
                    <div style="font-size: 2.2rem; font-weight: 900; color: #18181b; line-height: 1;">{{ $myBookings->where('payment_status','paid')->count() }}</div>
                    <div style="font-size: 0.8rem; font-weight: 700; color: #71717a; text-transform: uppercase; letter-spacing: 1px; margin-top: 0.2rem;">Sesi Bermain Sukses</div>
                </div>
            </div>

            {{-- Stat 2 --}}
            <div class="card" style="padding: 1.5rem; display: flex; align-items: center; gap: 1.25rem;">
                <div style="width: 56px; height: 56px; border-radius: 16px; background: rgba(245,158,11,0.1); display: flex; align-items: center; justify-content: center; font-size: 1.8rem;">⏳</div>
                <div>
                    <div style="font-size: 2.2rem; font-weight: 900; color: #d97706; line-height: 1;">{{ $myBookings->whereIn('payment_status',['unpaid','pending'])->count() }}</div>
                    <div style="font-size: 0.8rem; font-weight: 700; color: #71717a; text-transform: uppercase; letter-spacing: 1px; margin-top: 0.2rem;">Menunggu Pembayaran</div>
                </div>
            </div>
        </div>

        {{-- Banners Carousel --}}
        @if(isset($banners) && $banners->count() > 0)
        <div class="fade-up fade-up-2" style="margin-bottom: 3rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <h2 style="font-size: 1.25rem; font-weight: 800; color: #18181b; display: flex; align-items: center; gap: 0.5rem;">
                    <span style="background: rgba(239,68,68,0.1); padding: 0.3rem; border-radius: 8px;">🔥</span> Promo & Informasi
                </h2>
            </div>
            
            <div id="bTrack" style="display:flex;gap:1.25rem;overflow-x:auto;scroll-behavior:smooth;scrollbar-width:none;padding: 0.5rem 0.5rem 1.5rem 0.5rem; margin: -0.5rem;">
                <style>#bTrack::-webkit-scrollbar{display:none}</style>
                @foreach($banners as $banner)
                    <a href="{{ $banner->type === 'pricelist' ? route('booking.pricelist') : route('booking.index') }}" style="display:block;text-decoration:none;min-width:320px;max-width:320px;flex-shrink:0;border-radius:20px;overflow:hidden;border:1px solid rgba(0,0,0,0.05);transition:all 0.3s cubic-bezier(0.4,0,0.2,1);background:#fff;box-shadow: 0 4px 6px rgba(0,0,0,0.02);" onmouseover="this.style.borderColor='rgba(79,70,229,0.3)';this.style.transform='translateY(-6px)';this.style.boxShadow='0 12px 30px rgba(79,70,229,0.15)'" onmouseout="this.style.borderColor='rgba(0,0,0,0.05)';this.style.transform='translateY(0)';this.style.boxShadow='0 4px 6px rgba(0,0,0,0.02)'">
                        @if($banner->image)
                            <div style="width:100%;height:160px;overflow:hidden;"><img src="{{ $banner->image }}" alt="{{ $banner->title }}" style="width:100%;height:100%;object-fit:cover;transition: transform 0.5s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'"></div>
                        @else
                            <div style="width:100%;height:160px;background:linear-gradient(135deg,#e0e7ff,#fef3c7);display:flex;align-items:center;justify-content:center;font-size:4rem;">🎉</div>
                        @endif
                        <div style="padding:1.25rem;">
                            <span class="badge {{ $banner->type === 'pricelist' ? 'badge-blue' : 'badge-yellow' }}" style="margin-bottom:0.5rem;">{{ ucfirst($banner->type) }}</span>
                            <div style="font-weight:800;color:#18181b;font-size:1rem;line-height:1.4;">{{ $banner->title }}</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Recent Bookings --}}
        <div class="fade-up fade-up-3">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem;">
                <h2 style="font-size: 1.25rem; font-weight: 800; color: #18181b; display: flex; align-items: center; gap: 0.5rem;">
                    <span style="background: rgba(79,70,229,0.1); padding: 0.3rem; border-radius: 8px;">⏱</span> Aktivitas Terakhir
                </h2>
                <a href="{{ route('booking.history') }}" style="font-size: 0.85rem; color: #4f46e5; text-decoration: none; font-weight: 700; background: rgba(79,70,229,0.1); padding: 0.4rem 1rem; border-radius: 50px; transition: 0.2s;" onmouseover="this.style.background='rgba(79,70,229,0.2)'" onmouseout="this.style.background='rgba(79,70,229,0.1)'">Lihat Semua Riwayat &rarr;</a>
            </div>

            @if(isset($myBookings) && $myBookings->count() > 0)
                <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                    @foreach($myBookings as $booking)
                        <a href="{{ $booking->payment_status === 'pending' ? route('booking.pay', ['code' => $booking->payment_code]) : route('booking.detail', ['code' => $booking->payment_code]) }}" class="card" style="padding: 1.25rem 1.5rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; text-decoration: none; border-left: 4px solid {{ $booking->payment_status === 'paid' ? '#4f46e5' : ($booking->payment_status === 'pending' ? '#f59e0b' : '#ef4444') }};" onmouseover="this.style.transform='translateX(6px)'" onmouseout="this.style.transform='none'">
                            <div style="display: flex; align-items: center; gap: 1.25rem;">
                                <div style="width: 48px; height: 48px; background: {{ $booking->payment_status === 'paid' ? 'rgba(79,70,229,0.1)' : 'rgba(245,158,11,0.1)' }}; border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 1.5rem;">⚽</div>
                                <div>
                                    <div style="font-weight: 800; color: #18181b; font-size: 1rem;">{{ $booking->field->name }}</div>
                                    <div style="font-size: 0.8rem; color: #71717a; margin-top: 0.2rem; display: flex; gap: 0.75rem; align-items: center;">
                                        <span style="display: flex; align-items: center; gap: 0.25rem;"><svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg> {{ $booking->start_time->format('d M Y') }}</span>
                                        <span style="display: flex; align-items: center; gap: 0.25rem;"><svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> {{ $booking->start_time->format('H:i') }}–{{ $booking->end_time->format('H:i') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div style="display: flex; align-items: center; gap: 1.5rem;">
                                <div style="text-align: right;">
                                    <div style="font-weight: 900; color: #18181b; font-size: 1.1rem;">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</div>
                                    <div style="font-size: 0.7rem; font-weight: 700; color: #71717a; text-transform: uppercase; margin-top: 0.1rem;">Total</div>
                                </div>
                                <div style="width: 100px; text-align: right;">
                                    @if($booking->payment_status === 'paid')<span class="badge badge-green">Lunas</span>
                                    @elseif($booking->payment_status === 'expired')<span class="badge badge-red">Expired</span>
                                    @elseif($booking->status === 'cancelled' || $booking->payment_status === 'refunded')<span class="badge badge-red">Dibatalkan</span>
                                    @elseif($booking->expires_at && $booking->expires_at->isFuture())
                                        <span class="badge badge-yellow" style="font-family: monospace; letter-spacing: 1px;" id="cd-{{ $booking->id }}" data-expires="{{ $booking->expires_at->timestamp }}">⏱</span>
                                    @else<span class="badge badge-yellow">Belum Bayar</span>@endif
                                </div>
                                <div style="color: #cbd5e1;">
                                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="card" style="text-align: center; padding: 4rem 2rem; border: 2px dashed rgba(0,0,0,0.05); background: transparent;">
                    <div style="font-size: 4rem; opacity: 0.5; margin-bottom: 1rem;">🍃</div>
                    <h3 style="font-weight: 800; color: #3f3f46; margin-bottom: 0.5rem; font-size: 1.25rem;">Belum ada pesanan</h3>
                    <p style="color: #71717a; font-size: 0.95rem; margin-bottom: 2rem;">Ayo buat pesanan pertamamu sekarang!</p>
                    <a href="{{ route('booking.index') }}" class="btn-primary" style="padding: 0.75rem 2rem;">Pesan Lapangan Sekarang</a>
                </div>
            @endif
        </div>
        @endif
    </div>

    @if(Auth::user()->isAdmin())
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        Chart.defaults.color = '#71717a';
        Chart.defaults.font.family = 'Inter';
        Chart.defaults.borderColor = 'rgba(0,0,0,0.05)';
        
        const cd = @json($chartData);
        new Chart(document.getElementById('revenueChart'), { 
            type: 'line', 
            data: { 
                labels: cd.map(d=>d.label), 
                datasets: [
                    { 
                        label: 'Pendapatan (Rp)', 
                        data: cd.map(d=>d.revenue), 
                        borderColor: '#06b6d4', 
                        backgroundColor: 'rgba(6,182,212,0.1)', 
                        borderWidth: 3, 
                        pointRadius: 4, 
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#06b6d4',
                        pointBorderWidth: 2,
                        fill: true, 
                        tension: 0.4, 
                        yAxisID: 'y' 
                    },
                    { 
                        label: 'Total Booking', 
                        data: cd.map(d=>d.count), 
                        borderColor: '#4f46e5', 
                        borderWidth: 3, 
                        borderDash: [5, 5],
                        pointRadius: 4,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#4f46e5',
                        pointBorderWidth: 2,
                        fill: false, 
                        tension: 0.4, 
                        yAxisID: 'y1' 
                    }
                ]
            }, 
            options: { 
                responsive: true, 
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false }, 
                plugins: { 
                    legend: { position: 'top', labels: { usePointStyle: true, boxWidth: 8, font: { weight: '600' } } },
                    tooltip: { backgroundColor: 'rgba(24, 24, 27, 0.9)', titleFont: { size: 13 }, bodyFont: { size: 14, weight: 'bold' }, padding: 12, cornerRadius: 8 }
                }, 
                scales: { 
                    y: { position: 'left', beginAtZero: true, ticks: { callback: v=>'Rp '+(v/1000)+'k', font: { weight: '600' } } }, 
                    y1: { position: 'right', beginAtZero: true, grid: { drawOnChartArea: false }, ticks: { font: { weight: '600' } } } 
                } 
            } 
        });

        const sd = @json($statusDist); 
        const sl = { paid:'Lunas', pending:'Menunggu', unpaid:'Belum Bayar', expired:'Kedaluwarsa', cancelled:'Dibatalkan', refunded:'Di-refund' };
        new Chart(document.getElementById('statusChart'), { 
            type: 'doughnut', 
            data: { 
                labels: Object.keys(sd).map(k=>sl[k]??k), 
                datasets: [{ 
                    data: Object.values(sd), 
                    backgroundColor: ['#4f46e5','#f59e0b','#ef4444','#94a3b8','#ef4444','#0ea5e9'], 
                    borderWidth: 0, 
                    hoverOffset: 10 
                }] 
            }, 
            options: { 
                responsive: true, 
                maintainAspectRatio: false,
                plugins: { 
                    legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, padding: 20, font: { weight: '600' } } },
                    tooltip: { backgroundColor: 'rgba(24, 24, 27, 0.9)', bodyFont: { size: 14, weight: 'bold' }, padding: 12, cornerRadius: 8 }
                }, 
                cutout: '75%',
                animation: { animateScale: true, animateRotate: true }
            } 
        });

        const pd = @json($paymentDist);
        new Chart(document.getElementById('paymentChart'), { 
            type: 'bar', 
            data: { 
                labels: Object.keys(pd).map(k => k === 'online' ? 'Midtrans' : (k === 'wallet' ? 'E-Wallet' : k.toUpperCase())), 
                datasets: [{ 
                    data: Object.values(pd), 
                    backgroundColor: 'rgba(139,92,246,0.15)', 
                    borderColor: '#8b5cf6', 
                    borderWidth: 2, 
                    borderRadius: 8,
                    hoverBackgroundColor: 'rgba(139,92,246,0.25)'
                }] 
            }, 
            options: { 
                responsive: true, 
                maintainAspectRatio: false,
                plugins: { 
                    legend: { display: false },
                    tooltip: { backgroundColor: 'rgba(24, 24, 27, 0.9)', bodyFont: { size: 14, weight: 'bold' }, padding: 12, cornerRadius: 8 }
                }, 
                scales: { 
                    x: { grid: { display: false }, ticks: { font: { weight: '600' } } }, 
                    y: { beginAtZero: true, ticks: { font: { weight: '600' }, stepSize: 1 } } 
                } 
            } 
        });

        const tf = @json($topFields);
        new Chart(document.getElementById('fieldChart'), { 
            type: 'bar', 
            data: { 
                labels: tf.map(f=>f.name), 
                datasets: [{ 
                    data: tf.map(f=>f.bookings_count), 
                    backgroundColor: 'rgba(245,158,11,0.15)', 
                    borderColor: '#f59e0b', 
                    borderWidth: 2, 
                    borderRadius: 8,
                    hoverBackgroundColor: 'rgba(245,158,11,0.25)'
                }] 
            }, 
            options: { 
                indexAxis: 'y', 
                responsive: true, 
                maintainAspectRatio: false,
                plugins: { 
                    legend: { display: false },
                    tooltip: { backgroundColor: 'rgba(24, 24, 27, 0.9)', bodyFont: { size: 14, weight: 'bold' }, padding: 12, cornerRadius: 8 }
                }, 
                scales: { 
                    x: { beginAtZero: true, ticks: { font: { weight: '600' }, stepSize: 1 } },
                    y: { grid: { display: false }, ticks: { font: { weight: '600' } } }
                } 
            } 
        });
    </script>
    @else
    <script>
        document.querySelectorAll('[id^="cd-"]').forEach(el => {
            const tick = () => { 
                const diff = parseInt(el.dataset.expires) - Math.floor(Date.now()/1000); 
                if (diff <= 0) { 
                    el.textContent = 'EXPIRED'; 
                    el.style.color = '#dc2626'; 
                    el.style.background = 'rgba(239,68,68,0.1)';
                    el.style.border = '1px solid rgba(239,68,68,0.2)';
                    return; 
                } 
                el.textContent = '⏱ ' + String(Math.floor(diff/60)).padStart(2,'0') + ':' + String(diff%60).padStart(2,'0'); 
            };
            tick(); 
            setInterval(tick, 1000);
        });
    </script>
    @endif
</x-app-layout>
