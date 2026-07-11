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
                    <div style="font-weight: 900; font-size: 1.3rem; font-style: italic; letter-spacing: -1px; margin-bottom: 0.25rem;">SICHAMP</div>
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
                        <div style="font-weight: 700; color: #0f172a; font-size: 0.95rem;">
                            @if($booking->payment_method === 'online') Midtrans Online
                            @elseif($booking->payment_method === 'wallet') E-Wallet Saldo
                            @else {{ ucfirst($booking->payment_method) }}
                            @endif
                        </div>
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
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode('SICHAMP|BKG-' . str_pad($booking->id, 4, '0', STR_PAD_LEFT) . '|' . $booking->user->name . '|' . $booking->field->name . '|' . $booking->start_time->format('d-M-Y H:i') . '|PAID') }}" 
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

                {{-- Tombol Batalkan Booking --}}
                @if($booking->payment_status === 'paid' && $booking->status !== 'cancelled')
                    @php
                        $daysLeft = now()->startOfDay()->diffInDays(\Carbon\Carbon::parse($booking->start_time)->startOfDay(), false);
                        $canCancel = $daysLeft >= 3;
                    @endphp
                    <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px dashed rgba(0,0,0,0.06);">
                        @if($canCancel)
                            <div style="background: rgba(239,68,68,0.03); border: 1px solid rgba(239,68,68,0.1); border-radius: 12px; padding: 1rem; margin-bottom: 0.75rem;">
                                <div style="font-size: 0.78rem; color: #64748b; line-height: 1.6;">
                                    ℹ️ Pembatalan tersedia hingga <strong style="color: #dc2626;">{{ \Carbon\Carbon::parse($booking->start_time)->subDays(3)->format('d M Y') }}</strong>.
                                    Refund <strong style="color: #059669;">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong> akan masuk ke E-Wallet Anda otomatis.
                                </div>
                            </div>
                            <button onclick="document.getElementById('cancel-modal').style.display='flex'"
                                style="width: 100%; padding: 0.8rem; background: transparent; border: 1.5px solid rgba(239,68,68,0.3); border-radius: 12px; color: #dc2626; font-family: 'Inter', sans-serif; font-weight: 700; font-size: 0.85rem; cursor: pointer; transition: all .25s;" onmouseover="this.style.background='rgba(239,68,68,0.05)'" onmouseout="this.style.background='transparent'">
                                🚫 Batalkan Booking
                            </button>
                        @else
                            <div style="background: rgba(239,68,68,0.04); border: 1px solid rgba(239,68,68,0.1); border-radius: 12px; padding: 1rem; text-align: center;">
                                <div style="font-size: 0.78rem; color: #94a3b8;">⚠️ Pembatalan tidak tersedia — kurang dari 3 hari sebelum tanggal main (sisa {{ max(0, $daysLeft) }} hari).</div>
                            </div>
                        @endif
                    </div>

                    {{-- Modal Konfirmasi --}}
                    <div id="cancel-modal" style="display: none; position: fixed; inset: 0; z-index: 999; align-items: center; justify-content: center; background: rgba(0,0,0,0.4); backdrop-filter: blur(6px);">
                        <div style="background: #fff; border-radius: 20px; padding: 2rem; max-width: 400px; width: 90%; box-shadow: 0 20px 60px rgba(0,0,0,0.15); animation: fadeUp .3s ease;">
                            <div style="text-align: center; margin-bottom: 1.25rem;">
                                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">⚠️</div>
                                <h3 style="font-weight: 800; color: #0f172a; font-size: 1.1rem; margin-bottom: 0.4rem;">Yakin Batalkan Booking?</h3>
                                <p style="font-size: 0.85rem; color: #64748b; line-height: 1.6;">
                                    Booking <strong>#BKG-{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</strong> akan dibatalkan dan
                                    <strong style="color: #059669;">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong>
                                    dikembalikan ke E-Wallet Anda.
                                </p>
                            </div>
                            <div style="display: flex; gap: 0.75rem;">
                                <button onclick="document.getElementById('cancel-modal').style.display='none'"
                                    style="flex: 1; padding: 0.75rem; background: #f1f5f9; border: none; border-radius: 12px; font-family: 'Inter', sans-serif; font-weight: 600; color: #64748b; cursor: pointer; transition: .2s;" onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f5f9'">
                                    Batal
                                </button>
                                <form action="{{ route('booking.cancel') }}" method="POST" style="flex: 1;">
                                    @csrf
                                    <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                                    <button type="submit" style="width: 100%; padding: 0.75rem; background: linear-gradient(135deg,#ef4444,#dc2626); border: none; border-radius: 12px; font-family: 'Inter', sans-serif; font-weight: 700; color: #fff; cursor: pointer; transition: .2s; box-shadow: 0 2px 10px rgba(220,38,38,.2);" onmouseover="this.style.transform='translateY(-1px)'" onmouseout="this.style.transform='none'">
                                        Ya, Batalkan
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @elseif($booking->status === 'cancelled')
                    <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px dashed rgba(0,0,0,0.06); text-align: center;">
                        <div style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.6rem 1.25rem; background: rgba(239,68,68,0.06); border: 1px solid rgba(239,68,68,0.15); border-radius: 50px;">
                            <span style="font-weight: 700; color: #dc2626; font-size: 0.85rem;">🚫 Booking Dibatalkan — Refund ke E-Wallet</span>
                        </div>
                    </div>
                @endif

                {{-- Footer --}}
                <div style="text-align: center; padding-top: 1.5rem; margin-top: 1.5rem; border-top: 1px dashed rgba(0,0,0,0.06);">
                    <div style="font-size: 0.7rem; color: #475569;">Dipesan pada {{ $booking->created_at->format('d M Y, H:i') }}</div>
                    <div style="font-size: 0.7rem; color: #94a3b8; margin-top: 0.25rem;">CV. SICHAMP • Mini Soccer</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
