<x-app-layout>
    <div class="page-shell">
        <div style="max-width: 640px; margin: 0 auto;">
            {{-- Success icon --}}
            <div class="fade-up" style="text-align: center; margin-bottom: 2rem;">
                <div style="width: 80px; height: 80px; background: rgba(16,185,129,0.1); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                    <svg width="40" height="40" fill="none" stroke="#10b981" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                <h1 style="font-size: 1.75rem; font-weight: 800; color: #0f172a; margin-bottom: 0.25rem;">Booking Berhasil!</h1>
                <p style="color: #64748b; font-size: 0.95rem;">Reservasi Anda telah dikonfirmasi. Silakan selesaikan pembayaran.</p>
            </div>

            {{-- Booking Details Card --}}
            <div class="card card-lg fade-up fade-up-1" style="margin-bottom: 1.5rem;">
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1.25rem;">
                    <div>
                        <div style="font-size: 0.7rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 1px;">Kode Booking</div>
                        <div style="font-size: 1.25rem; font-weight: 800; color: #10b981; font-family: monospace;">#BKG-{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</div>
                    </div>
                    <span class="badge {{ $booking->status === 'confirmed' ? 'badge-green' : 'badge-yellow' }}">{{ $booking->status }}</span>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div>
                        <div style="font-size: 0.7rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 0.2rem;">Lapangan</div>
                        <div style="font-weight: 600; color: #0f172a;">{{ $booking->field->name }}</div>
                    </div>
                    <div>
                        <div style="font-size: 0.7rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 0.2rem;">Tanggal</div>
                        <div style="font-weight: 600; color: #0f172a;">{{ $booking->start_time->format('d M Y') }}</div>
                    </div>
                    <div>
                        <div style="font-size: 0.7rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 0.2rem;">Jam Main</div>
                        <div style="font-weight: 600; color: #0f172a;">{{ $booking->start_time->format('H:i') }} — {{ $booking->end_time->format('H:i') }}</div>
                    </div>
                    <div>
                        <div style="font-size: 0.7rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 0.2rem;">Total Bayar</div>
                        <div style="font-weight: 800; color: #10b981; font-size: 1.2rem;">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</div>
                    </div>
                </div>

                @if($booking->equipment->count() > 0)
                    <div style="margin-top: 1.25rem; padding-top: 1.25rem; border-top: 1px dashed rgba(16,185,129,0.15);">
                        <div style="font-size: 0.7rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem;">Penyewaan Atribut</div>
                        <div style="display: flex; flex-direction: column; gap: 0.4rem;">
                            @foreach($booking->equipment as $eq)
                                <div style="display: flex; justify-content: space-between; font-size: 0.85rem;">
                                    <span style="color: #94a3b8;">{{ $eq->name }} ({{ $eq->pivot->quantity }}x)</span>
                                    <span style="color: #0f172a; font-weight: 600;">Rp {{ number_format($eq->pivot->subtotal,0,',','.') }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- Payment Instructions --}}
            <div class="card card-lg fade-up fade-up-2" style="margin-bottom: 1.5rem;">
                <h3 style="font-weight: 700; color: #0f172a; font-size: 1rem; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;">
                    @if($booking->payment_method === 'transfer')
                        🏦 Instruksi Transfer
                    @else
                        💵 Pembayaran di Tempat
                    @endif
                </h3>

                @if($booking->payment_method === 'transfer')
                    <div style="background: rgba(96,165,250,0.06); border: 1px solid rgba(96,165,250,0.15); border-radius: 12px; padding: 1.25rem; margin-bottom: 1rem;">
                        <div style="font-size: 0.8rem; color: #64748b; margin-bottom: 0.5rem;">Transfer ke rekening:</div>
                        <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem; background: rgba(16,185,129,0.03); border-radius: 8px;">
                                <div>
                                    <div style="font-size: 0.75rem; color: #64748b;">Bank BCA</div>
                                    <div style="font-weight: 700; color: #0f172a; font-size: 1.1rem; font-family: monospace;">1234 5678 90</div>
                                </div>
                                <div style="font-size: 0.8rem; color: #94a3b8;">a.n Champion Soccer</div>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem; background: rgba(16,185,129,0.03); border-radius: 8px;">
                                <div>
                                    <div style="font-size: 0.75rem; color: #64748b;">Bank Mandiri</div>
                                    <div style="font-weight: 700; color: #0f172a; font-size: 1.1rem; font-family: monospace;">0987 6543 21</div>
                                </div>
                                <div style="font-size: 0.8rem; color: #94a3b8;">a.n Champion Soccer</div>
                            </div>
                        </div>
                    </div>
                    <div style="display: flex; align-items: flex-start; gap: 0.6rem; padding: 0.75rem; background: rgba(250,204,21,0.06); border: 1px solid rgba(250,204,21,0.15); border-radius: 10px;">
                        <span style="font-size: 1rem;">⚠️</span>
                        <div style="font-size: 0.8rem; color: #94a3b8;">
                            Transfer sejumlah <strong style="color: #f59e0b;">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong> 
                            sebelum jadwal dimulai. Konfirmasi akan dilakukan oleh admin setelah pembayaran diverifikasi.
                        </div>
                    </div>
                @else
                    <div style="background: rgba(16,185,129,0.06); border: 1px solid rgba(16,185,129,0.15); border-radius: 12px; padding: 1.25rem;">
                        <div style="display: flex; align-items: flex-start; gap: 0.75rem;">
                            <span style="font-size: 1.5rem;">🧾</span>
                            <div>
                                <div style="font-weight: 600; color: #0f172a; margin-bottom: 0.3rem;">Bayar langsung di lokasi</div>
                                <div style="font-size: 0.85rem; color: #94a3b8; line-height: 1.5;">
                                    Tunjukkan kode booking <strong style="color: #10b981;">#BKG-{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</strong> 
                                    ke kasir Champion Soccer. Pembayaran tunai sebesar 
                                    <strong style="color: #0f172a;">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong> 
                                    dilakukan saat Anda datang ke lapangan.
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Actions --}}
            <div class="fade-up fade-up-3" style="display: flex; gap: 1rem;">
                <a href="{{ route('dashboard') }}" class="btn-primary" style="flex: 1; text-align: center;">
                    ← Ke Dashboard
                </a>
                <a href="{{ route('booking.history') }}" class="btn-outline-sm" style="flex: 1; justify-content: center; padding: 0.75rem;">
                    Lihat Riwayat Pesanan
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
