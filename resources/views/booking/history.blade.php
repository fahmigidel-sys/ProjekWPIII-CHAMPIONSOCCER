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

        {{-- Filter Tabs --}}
        <div class="fade-up" style="display: flex; gap: 0.5rem; margin-bottom: 1.5rem; overflow-x: auto; padding-bottom: 0.5rem;">
            <a href="{{ route('booking.history') }}" 
               style="padding: 0.5rem 1rem; border-radius: 50px; font-size: 0.85rem; font-weight: 600; text-decoration: none; transition: all 0.2s; white-space: nowrap; {{ !$status ? 'background: #10b981; color: white; box-shadow: 0 4px 10px rgba(16,185,129,0.2);' : 'background: white; color: #64748b; border: 1px solid #e2e8f0;' }}">
               Semua
            </a>
            <a href="{{ route('booking.history', ['status' => 'pending']) }}" 
               style="padding: 0.5rem 1rem; border-radius: 50px; font-size: 0.85rem; font-weight: 600; text-decoration: none; transition: all 0.2s; white-space: nowrap; {{ $status === 'pending' ? 'background: #f59e0b; color: white; box-shadow: 0 4px 10px rgba(245,158,11,0.2);' : 'background: white; color: #64748b; border: 1px solid #e2e8f0;' }}">
               ⏳ Menunggu Bayar
            </a>
            <a href="{{ route('booking.history', ['status' => 'paid']) }}" 
               style="padding: 0.5rem 1rem; border-radius: 50px; font-size: 0.85rem; font-weight: 600; text-decoration: none; transition: all 0.2s; white-space: nowrap; {{ $status === 'paid' ? 'background: #10b981; color: white; box-shadow: 0 4px 10px rgba(16,185,129,0.2);' : 'background: white; color: #64748b; border: 1px solid #e2e8f0;' }}">
               ✅ Lunas
            </a>
            <a href="{{ route('booking.history', ['status' => 'cancelled']) }}" 
               style="padding: 0.5rem 1rem; border-radius: 50px; font-size: 0.85rem; font-weight: 600; text-decoration: none; transition: all 0.2s; white-space: nowrap; {{ $status === 'cancelled' ? 'background: #ef4444; color: white; box-shadow: 0 4px 10px rgba(239,68,68,0.2);' : 'background: white; color: #64748b; border: 1px solid #e2e8f0;' }}">
               🚫 Dibatalkan
            </a>
        </div>

        @if($bookings->count() > 0)
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); gap: 1rem;">
                @foreach($bookings as $booking)
                    @php
                        $isExpired = $booking->payment_status === 'expired'
                            || ($booking->payment_status === 'pending'
                                && $booking->expires_at
                                && $booking->expires_at->isPast());
                        $isPaid      = $booking->payment_status === 'paid';
                        $isCancelled = $booking->status === 'cancelled' || in_array($booking->payment_status, ['refunded','cancelled']);
                        $isPending   = $booking->payment_status === 'pending' && !$isExpired;

                        $borderColor = $isPaid ? '#10b981' : ($isPending ? '#f59e0b' : ($isExpired ? '#94a3b8' : '#ef4444'));
                        $cardLink    = $isPending
                            ? route('booking.pay', ['code' => $booking->payment_code])
                            : route('booking.detail', ['code' => $booking->payment_code]);
                    @endphp
                    <a href="{{ $cardLink }}" class="card fade-up" style="animation-delay: {{ $loop->index * 0.05 }}s; display: flex; flex-direction: column; text-decoration: none; cursor: pointer; padding: 1.25rem; transition: all 0.3s ease; border-top: 3px solid {{ $borderColor }};" onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 24px rgba(0,0,0,0.06)'" onmouseout="this.style.transform='none';this.style.boxShadow='0 1px 3px rgba(0,0,0,0.04)'">
                        
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                            <div>
                                <div style="font-size: 0.65rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.2rem;">#BKG-{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</div>
                                <div style="font-weight: 800; color: #0f172a; font-size: 1.1rem;">{{ $booking->field->name }}</div>
                            </div>
                            
                            @if($isPaid)
                                <span style="background: rgba(16,185,129,0.1); color: #059669; padding: 0.3rem 0.6rem; border-radius: 6px; font-size: 0.7rem; font-weight: 700; border: 1px solid rgba(16,185,129,0.2);">SUKSES</span>
                            @elseif($isPending)
                                <span style="background: rgba(245,158,11,0.1); color: #d97706; padding: 0.3rem 0.6rem; border-radius: 6px; font-size: 0.7rem; font-weight: 700; border: 1px solid rgba(245,158,11,0.2);">MENUNGGU</span>
                            @elseif($isExpired)
                                <span style="background: rgba(148,163,184,0.15); color: #64748b; padding: 0.3rem 0.6rem; border-radius: 6px; font-size: 0.7rem; font-weight: 700; border: 1px solid rgba(148,163,184,0.25);">KADALUARSA</span>
                            @elseif($isCancelled)
                                <span style="background: rgba(239,68,68,0.1); color: #dc2626; padding: 0.3rem 0.6rem; border-radius: 6px; font-size: 0.7rem; font-weight: 700; border: 1px solid rgba(239,68,68,0.2);">DIBATALKAN</span>
                            @else
                                <span style="background: rgba(148,163,184,0.15); color: #64748b; padding: 0.3rem 0.6rem; border-radius: 6px; font-size: 0.7rem; font-weight: 700; border: 1px solid rgba(148,163,184,0.25);">EXPIRED</span>
                            @endif
                        </div>

                        <div style="background: #f8fafc; border-radius: 8px; padding: 0.85rem; margin-bottom: 1rem; border: 1px solid #f1f5f9;">
                            <div style="display: flex; gap: 0.5rem; align-items: center; font-size: 0.8rem; color: #475569; margin-bottom: 0.3rem;">
                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                {{ $booking->start_time->translatedFormat('d M Y') }}
                            </div>
                            <div style="display: flex; gap: 0.5rem; align-items: center; font-size: 0.8rem; color: #475569;">
                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ $booking->start_time->format('H:i') }} — {{ $booking->end_time->format('H:i') }} WIB
                            </div>
                        </div>

                        <div style="margin-top: auto; display: flex; justify-content: space-between; align-items: flex-end;">
                            <div>
                                <div style="font-size: 0.65rem; font-weight: 600; color: #94a3b8; text-transform: uppercase;">Total Pembayaran</div>
                                <div style="font-weight: 800; color: #0f172a; font-size: 1.1rem;">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</div>
                            </div>
                            <div style="font-size: 0.8rem; font-weight: 600; color: {{ $isPending ? '#f59e0b' : ($isPaid ? '#10b981' : '#94a3b8') }}; display: flex; align-items: center; gap: 0.25rem;">
                                @if($isPending)
                                    Bayar Sekarang &rarr;
                                @elseif($isExpired)
                                    Lihat Detail &rarr;
                                @else
                                    Lihat Detail &rarr;
                                @endif
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="card fade-up" style="text-align: center; padding: 4rem 2rem;">
                <svg style="margin: 0 auto 1rem;" width="64" height="64" fill="none" stroke="#cbd5e1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <h3 style="font-weight: 800; color: #475569; margin-bottom: 0.5rem; font-size: 1.25rem;">Belum Ada Riwayat</h3>
                <p style="color: #64748b; font-size: 0.95rem; margin-bottom: 2rem;">
                    @if($status === 'pending') Anda tidak memiliki tagihan yang menunggu pembayaran.
                    @elseif($status === 'paid') Anda belum memiliki riwayat lapangan yang sudah dilunasi.
                    @elseif($status === 'cancelled') Anda tidak memiliki riwayat booking yang dibatalkan.
                    @else Anda belum pernah memesan lapangan. Ayo pesan sekarang!
                    @endif
                </p>
                <a href="{{ route('booking.index') }}" class="btn-primary" style="padding: 0.75rem 2rem; font-size: 0.95rem;">Pesan Lapangan Sekarang</a>
            </div>
        @endif
    </div>
</x-app-layout>
