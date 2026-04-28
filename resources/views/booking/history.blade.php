<x-app-layout>
    <div class="page-shell">
        <div class="page-header fade-up">
            <h1>Riwayat Pesanan</h1>
            <p>Semua riwayat pemesanan lapangan Anda tercatat di sini.</p>
        </div>

        @if(session('error'))
            <div class="card fade-up" style="border-color: rgba(220,38,38,0.15); margin-bottom: 1rem; display: flex; align-items: center; gap: 0.75rem;">
                <div style="width: 4px; height: 36px; background: #dc2626; border-radius: 2px;"></div>
                <span style="font-weight: 600; color: #dc2626; font-size: 0.88rem;">{{ session('error') }}</span>
            </div>
        @endif
        @if(session('success'))
            <div class="card fade-up" style="border-color: rgba(5,150,105,0.15); margin-bottom: 1rem; display: flex; align-items: center; gap: 0.75rem;">
                <div style="width: 4px; height: 36px; background: #047857; border-radius: 2px;"></div>
                <span style="font-weight: 600; color: #047857; font-size: 0.88rem;">{{ session('success') }}</span>
            </div>
        @endif

        @if($bookings->count() > 0)
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                @foreach($bookings as $booking)
                    <a href="{{ route('booking.detail', $booking->id) }}" class="card fade-up" style="animation-delay: {{ $loop->index * 0.05 }}s; display: block; text-decoration: none; cursor: pointer;" onmouseover="this.style.borderColor='rgba(16,185,129,0.2)';this.style.boxShadow='0 4px 20px rgba(16,185,129,0.06)'" onmouseout="this.style.borderColor='rgba(0,0,0,0.06)';this.style.boxShadow='0 1px 3px rgba(0,0,0,0.04)'">
                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                            <div style="display: flex; align-items: center; gap: 1.25rem;">
                                <div style="width: 48px; height: 48px; background: rgba(16,185,129,0.06); border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    <svg width="22" height="22" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                                <div>
                                    <div style="font-weight: 700; color: #0f172a; font-size: 1rem;">{{ $booking->field->name }}</div>
                                    <div style="display: flex; gap: 1rem; margin-top: 0.2rem;">
                                        <span style="font-size: 0.8rem; color: #64748b;">{{ $booking->start_time->format('d M Y') }}</span>
                                        <span style="font-size: 0.8rem; color: #94a3b8;">{{ $booking->start_time->format('H:i') }} — {{ $booking->end_time->format('H:i') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div style="display: flex; align-items: center; gap: 1rem;">
                                <div style="text-align: right;">
                                    <div style="font-weight: 800; color: #059669;">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</div>
                                    <div style="font-size: 0.75rem; color: #94a3b8; margin-top: 0.1rem;">
                                        {{ $booking->payment_method === 'wallet' ? 'E-Wallet' : ($booking->payment_method === 'online' ? 'Online' : ucfirst($booking->payment_method)) }}
                                    </div>
                                </div>
                                @if($booking->payment_status === 'paid')<span class="badge badge-green">Sukses</span>
                                @elseif($booking->payment_status === 'pending')<span class="badge badge-yellow">Pending</span>
                                @elseif($booking->payment_status === 'expired')<span class="badge badge-red">Expired</span>
                                @else<span class="badge badge-red">Belum Bayar</span>@endif
                                <span style="color: #059669; font-size: 0.8rem; font-weight: 600;">Detail →</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="card fade-up" style="text-align: center; padding: 4rem 2rem;">
                <svg style="margin: 0 auto 1rem;" width="48" height="48" fill="none" stroke="#94a3b8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <h3 style="font-weight: 700; color: #64748b; margin-bottom: 0.5rem;">Belum Ada Pesanan</h3>
                <p style="color: #94a3b8; font-size: 0.9rem; margin-bottom: 1.5rem;">Anda belum pernah memesan lapangan.</p>
                <a href="{{ route('booking.index') }}" class="btn-primary">Pesan Lapangan Sekarang</a>
            </div>
        @endif
    </div>
</x-app-layout>
