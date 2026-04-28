<x-app-layout>
    <div class="page-shell">
        <div style="max-width: 920px; margin: 0 auto;">
            <div class="page-header fade-up" style="text-align: center;">
                <h1>Pembayaran Booking</h1>
                <p>Pilih metode pembayaran dan selesaikan transaksi dalam waktu yang ditentukan.</p>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1.6fr; gap: 1.25rem; align-items: start;" class="fade-up fade-up-1">
                <div style="display: flex; flex-direction: column; gap: 0.85rem;">
                    <div class="card card-lg" style="position: relative; overflow: hidden; border-top: 3px solid #10b981;">
                        <div style="font-size: 0.62rem; font-weight: 700; color: #059669; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 0.75rem;">Detail Reservasi</div>
                        <div style="font-size: 1.1rem; font-weight: 800; color: #0f172a; margin-bottom: 0.35rem;">{{ $booking->field->name }}</div>
                        <div style="display: flex; flex-direction: column; gap: 0.35rem; font-size: 0.8rem; color: #64748b;">
                            <div>📅 {{ $booking->start_time->translatedFormat('l, d F Y') }}</div>
                            <div>⏰ {{ $booking->start_time->format('H:i') }} – {{ $booking->end_time->format('H:i') }} WIB</div>
                            <div>⏱ {{ $booking->start_time->diffInHours($booking->end_time) }} Jam</div>
                        </div>
                    </div>
                    <div class="card" style="padding: 1rem;">
                        <div style="font-size: 0.62rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.6rem;">Rincian Biaya</div>
                        <div style="display: flex; flex-direction: column; gap: 0.35rem;">
                            <div style="display: flex; justify-content: space-between; font-size: 0.8rem;">
                                <span style="color: #64748b;">Sewa Lapangan</span>
                                <span style="color: #0f172a; font-weight: 600;">Rp {{ number_format($booking->field->price_per_hour * $booking->start_time->diffInHours($booking->end_time), 0, ',', '.') }}</span>
                            </div>
                            @foreach($booking->equipment as $eq)
                            <div style="display: flex; justify-content: space-between; font-size: 0.8rem;">
                                <span style="color: #64748b;">{{ $eq->name }} ×{{ $eq->pivot->quantity }}</span>
                                <span style="color: #0f172a; font-weight: 600;">Rp {{ number_format($eq->pivot->subtotal, 0, ',', '.') }}</span>
                            </div>
                            @endforeach
                            <div style="border-top: 1px solid rgba(0,0,0,0.05); margin: 0.35rem 0; padding-top: 0.45rem; display: flex; justify-content: space-between;">
                                <span style="font-weight: 800; color: #0f172a; font-size: 0.85rem;">Total</span>
                                <span style="font-weight: 900; color: #059669; font-size: 1.1rem;">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="card" style="padding: 0.85rem 1rem; text-align: center; background: #ecfdf5; border-color: rgba(245,158,11,0.12);">
                        <div style="font-size: 0.62rem; font-weight: 700; color: #dc2626; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.4rem;">Batas Waktu Pembayaran</div>
                        <div id="countdown-timer" style="font-size: 1.8rem; font-weight: 900; color: #059669; letter-spacing: 2px;">10:00</div>
                        <div style="font-size: 0.72rem; color: #064e3b; margin-top: 0.2rem;">Setelah waktu habis, booking otomatis dibatalkan</div>
                    </div>
                    <a href="{{ route('booking.history') }}" class="btn-outline-sm" style="justify-content: center; padding: 0.6rem;">← Kembali ke Riwayat</a>
                </div>
                <div class="card card-lg" style="padding: 0; overflow: hidden; min-height: 480px; position: relative;">
                    <div id="snap-container" style="width: 100%; min-height: 480px;"></div>
                    <div id="snap-loading" style="position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 1rem; background: #fff;">
                        <div style="width: 44px; height: 44px; border: 3px solid rgba(16,185,129,0.12); border-top-color: #10b981; border-radius: 50%; animation: spin 1s linear infinite;"></div>
                        <span style="font-size: 0.88rem; color: #94a3b8; font-weight: 600;">Memuat metode pembayaran...</span>
                    </div>
                    <style>@keyframes spin { to { transform: rotate(360deg); } }</style>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ $snapUrl }}" data-client-key="{{ $clientKey }}"></script>
    <script>
        window.snap.embed('{{ $snapToken }}', {
            embedId: 'snap-container',
            onSuccess: function(r) { window.location.href = '{{ route("booking.paySuccess", $booking->id) }}'; },
            onPending: function(r) { window.location.href = '{{ route("booking.paySuccess", $booking->id) }}'; },
            onError: function(r) { alert('Pembayaran gagal.'); window.location.href = '{{ route("booking.history") }}'; },
            onClose: function() {}
        });
        setTimeout(() => { const l = document.getElementById('snap-loading'); if (l) l.style.display = 'none'; }, 2500);
        @if($booking->expires_at)
        let remaining = Math.max(0, Math.floor(({{ $booking->expires_at->timestamp }} - Date.now() / 1000)));
        @else
        let remaining = 600;
        @endif
        const timerEl = document.getElementById('countdown-timer');
        const tick = () => { if (remaining <= 0) { timerEl.textContent = 'EXPIRED'; timerEl.style.color = '#dc2626'; setTimeout(()=>window.location.href='{{ route("booking.history") }}',2000); return; } remaining--; timerEl.textContent = String(Math.floor(remaining/60)).padStart(2,'0')+':'+String(remaining%60).padStart(2,'0'); if (remaining < 60) timerEl.style.color = '#dc2626'; };
        tick(); setInterval(tick, 1000);
    </script>
</x-app-layout>
