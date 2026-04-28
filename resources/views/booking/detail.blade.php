<x-app-layout>
    <div class="page-shell">
        <div style="max-width: 560px; margin: 0 auto;">

            {{-- Back button --}}
            <a href="{{ route('booking.history') }}" style="display: inline-flex; align-items: center; gap: 0.4rem; color: #64748b; text-decoration: none; font-size: 0.85rem; font-weight: 500; margin-bottom: 1.5rem; transition: color 0.2s;" onmouseover="this.style.color='#10b981'" onmouseout="this.style.color='#64748b'">
                ← Kembali ke Riwayat
            </a>

            {{-- Receipt Card --}}
            <div class="card card-lg fade-up" style="position: relative; overflow: hidden;">

                {{-- Header --}}
                <div style="text-align: center; padding-bottom: 1.5rem; border-bottom: 1px dashed rgba(0,0,0,0.06); margin-bottom: 1.5rem;">
                    <div style="font-weight: 900; font-size: 1.3rem; font-style: italic; letter-spacing: -1px; margin-bottom: 0.25rem;">CHAMPION<span style="color: #10b981;">SOCCER</span></div>
                    <div style="font-size: 0.75rem; color: #64748b;">Bukti Pemesanan Lapangan</div>
                </div>

                {{-- Status Badge --}}
                <div style="text-align: center; margin-bottom: 1.5rem;">
                    @if($booking->payment_status === 'paid')
                        <div style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1.25rem; background: rgba(16,185,129,0.1); border: 1px solid rgba(16,185,129,0.3); border-radius: 50px;">
                            <svg width="18" height="18" fill="none" stroke="#10b981" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <span style="font-weight: 700; color: #10b981; font-size: 0.9rem;">PEMBAYARAN SUKSES</span>
                        </div>
                    @elseif($booking->payment_status === 'pending')
                        <div style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1.25rem; background: rgba(250,204,21,0.1); border: 1px solid rgba(250,204,21,0.3); border-radius: 50px;">
                            <span style="font-weight: 700; color: #f59e0b; font-size: 0.9rem;">⏳ MENUNGGU PEMBAYARAN</span>
                        </div>
                    @else
                        <div style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1.25rem; background: rgba(248,113,113,0.1); border: 1px solid rgba(248,113,113,0.3); border-radius: 50px;">
                            <span style="font-weight: 700; color: #ef4444; font-size: 0.9rem;">BELUM BAYAR</span>
                        </div>
                    @endif
                </div>

                {{-- Booking Code --}}
                <div style="text-align: center; margin-bottom: 1.5rem;">
                    <div style="font-size: 0.7rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 1px;">Kode Booking</div>
                    <div style="font-size: 2rem; font-weight: 900; color: #10b981; font-family: monospace; letter-spacing: 2px;">#BKG-{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</div>
                </div>

                {{-- Detail Grid --}}
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; padding: 1.5rem 0; border-top: 1px solid rgba(16,185,129,0.03); border-bottom: 1px solid rgba(16,185,129,0.03);">
                    <div>
                        <div style="font-size: 0.65rem; font-weight: 600; color: #475569; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 0.2rem;">Nama Pemesan</div>
                        <div style="font-weight: 700; color: #0f172a; font-size: 0.95rem;">{{ $booking->user->name }}</div>
                    </div>
                    <div>
                        <div style="font-size: 0.65rem; font-weight: 600; color: #475569; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 0.2rem;">Lapangan</div>
                        <div style="font-weight: 700; color: #0f172a; font-size: 0.95rem;">{{ $booking->field->name }}</div>
                    </div>
                    <div>
                        <div style="font-size: 0.65rem; font-weight: 600; color: #475569; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 0.2rem;">Tanggal Main</div>
                        <div style="font-weight: 700; color: #0f172a; font-size: 0.95rem;">{{ $booking->start_time->format('d M Y') }}</div>
                    </div>
                    <div>
                        <div style="font-size: 0.65rem; font-weight: 600; color: #475569; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 0.2rem;">Jam Main</div>
                        <div style="font-weight: 700; color: #0f172a; font-size: 0.95rem;">{{ $booking->start_time->format('H:i') }} — {{ $booking->end_time->format('H:i') }}</div>
                    </div>
                    <div>
                        <div style="font-size: 0.65rem; font-weight: 600; color: #475569; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 0.2rem;">Metode Pembayaran</div>
                        <div style="font-weight: 700; color: #0f172a; font-size: 0.95rem;">{{ $booking->payment_method === 'transfer' ? 'Transfer Bank' : 'Bayar di Tempat' }}</div>
                    </div>
                    <div>
                        <div style="font-size: 0.65rem; font-weight: 600; color: #475569; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 0.2rem;">Total Bayar</div>
                        <div style="font-weight: 900; color: #10b981; font-size: 1.2rem;">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</div>
                    </div>
                </div>

                @if($booking->equipment->count() > 0)
                    <div style="padding: 1.25rem 0; border-bottom: 1px solid rgba(16,185,129,0.03);">
                        <div style="font-size: 0.7rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.75rem;">Atribut yang Disewa</div>
                        @foreach($booking->equipment as $eq)
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                                <div style="display: flex; align-items: center; gap: 0.5rem;">
                                    <span style="font-size: 0.85rem; color: #0f172a;">{{ $eq->name }}</span>
                                    <span style="font-size: 0.75rem; color: #64748b;">x{{ $eq->pivot->quantity }}</span>
                                </div>
                                <div style="font-size: 0.85rem; color: #0f172a; font-weight: 600;">Rp {{ number_format($eq->pivot->subtotal, 0, ',', '.') }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- QR Code Section --}}
                @if($booking->payment_status === 'paid')
                    <div style="text-align: center; padding-top: 1.5rem;">
                        <div style="font-size: 0.7rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 1rem;">Tunjukkan QR Code ini di lapangan</div>
                        <div style="display: inline-block; padding: 1rem; background: #fff; border-radius: 16px;">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode('CHAMPION-SOCCER|BKG-' . str_pad($booking->id, 4, '0', STR_PAD_LEFT) . '|' . $booking->user->name . '|' . $booking->field->name . '|' . $booking->start_time->format('d-M-Y H:i') . '|PAID') }}" 
                                 alt="QR Code Booking" 
                                 style="width: 200px; height: 200px; display: block;">
                        </div>
                        <div style="margin-top: 0.75rem; font-size: 0.75rem; color: #475569;">Scan untuk verifikasi pemesanan</div>
                    </div>
                @else
                    <div style="text-align: center; padding: 2rem 1rem; margin-top: 1.5rem; background: rgba(16,185,129,0.03); border-radius: 12px; border: 1px dashed rgba(0,0,0,0.06);">
                        <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">🔒</div>
                        <div style="font-weight: 700; color: #94a3b8; font-size: 0.9rem; margin-bottom: 0.25rem;">QR Code Belum Tersedia</div>
                        <div style="font-size: 0.8rem; color: #475569;">QR Code akan muncul setelah pembayaran dikonfirmasi oleh admin.</div>
                    </div>
                @endif

                {{-- Footer --}}
                <div style="text-align: center; padding-top: 1.5rem; margin-top: 1.5rem; border-top: 1px dashed rgba(0,0,0,0.06);">
                    <div style="font-size: 0.7rem; color: #475569;">Dipesan pada {{ $booking->created_at->format('d M Y, H:i') }}</div>
                    <div style="font-size: 0.7rem; color: #94a3b8; margin-top: 0.25rem;">CV. Champion Soccer • Mini Soccer</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
