<x-app-layout>
    <div class="page-shell">
        <div style="max-width: 900px; margin: 0 auto;">
            <div class="page-header fade-up" style="text-align: center;">
                <h1>Pembayaran Top Up</h1>
                <p>Pilih metode pembayaran dan selesaikan transaksi Anda.</p>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1.6fr; gap: 1.25rem; align-items: start;" class="fade-up fade-up-1">
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    <div class="card card-lg" style="position: relative; overflow: hidden; border-top: 3px solid #10b981;">
                        <div style="font-size: 0.65rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 0.5rem;">Total Pembayaran</div>
                        <div style="font-size: 2.5rem; font-weight: 900; color: #059669; letter-spacing: -2px; line-height: 1; margin-bottom: 0.5rem;">Rp {{ number_format($topup->amount, 0, ',', '.') }}</div>
                        <div style="font-size: 0.75rem; color: #64748b; margin-bottom: 0.75rem;">Top Up E-Wallet</div>
                        <div style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem 0.65rem; background: #ecfdf5; border: 1px solid rgba(245,158,11,0.12); border-radius: 8px;">
                            <span style="font-size: 0.85rem;">⏱</span>
                            <span id="countdown-timer" style="font-size: 0.78rem; font-weight: 700; color: #059669;">59:59</span>
                            <span style="font-size: 0.7rem; color: #064e3b;">tersisa</span>
                        </div>
                    </div>
                    <div class="card" style="padding: 0.85rem 1rem;">
                        <div style="font-size: 0.72rem; font-weight: 700; color: #059669; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.6rem;">Metode Tersedia</div>
                        <div style="display: flex; flex-wrap: wrap; gap: 0.35rem;">
                            @foreach(['QRIS','GoPay','ShopeePay','DANA','BCA VA','BNI VA','BRI VA'] as $m)
                                <span style="padding: 0.2rem 0.5rem; background: #f0fdf4; border: 1px solid rgba(0,0,0,0.04); border-radius: 5px; font-size: 0.68rem; font-weight: 600; color: #64748b;">{{ $m }}</span>
                            @endforeach
                        </div>
                    </div>
                    <div class="card" style="padding: 0.85rem 1rem;">
                        <div style="font-size: 0.75rem; color: #64748b; line-height: 1.6;">💡 Saldo akan <strong style="color: #047857;">otomatis masuk</strong> ke akun Anda setelah pembayaran berhasil dikonfirmasi sistem.</div>
                    </div>
                    <a href="{{ route('wallet.index') }}" class="btn-outline-sm" style="justify-content: center; padding: 0.65rem;">← Kembali ke Wallet</a>
                </div>
                <div class="card card-lg" style="padding: 0; overflow: hidden; min-height: 460px; position: relative;">
                    <div id="snap-container" style="width: 100%; min-height: 460px;"></div>
                    <div id="snap-loading" style="position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 1rem; background: #fff;">
                        <div style="width: 40px; height: 40px; border: 3px solid rgba(16,185,129,0.12); border-top-color: #10b981; border-radius: 50%; animation: spin 1s linear infinite;"></div>
                        <span style="font-size: 0.85rem; color: #94a3b8; font-weight: 600;">Memuat metode pembayaran...</span>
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
            onSuccess: function(r) { window.location.href = '{{ route("wallet.success", $topup->id) }}'; },
            onPending: function(r) { window.location.href = '{{ route("wallet.success", $topup->id) }}'; },
            onError: function(r) { alert('Pembayaran gagal.'); window.location.href = '{{ route("wallet.index") }}'; },
            onClose: function() {}
        });
        setTimeout(() => { const l = document.getElementById('snap-loading'); if (l) l.style.display = 'none'; }, 2500);
        let remaining = 3600; const timerEl = document.getElementById('countdown-timer');
        setInterval(() => { remaining--; if (remaining <= 0) { timerEl.textContent = 'Kedaluwarsa'; timerEl.style.color = '#dc2626'; return; } timerEl.textContent = String(Math.floor(remaining/60)).padStart(2,'0')+':'+String(remaining%60).padStart(2,'0'); }, 1000);
    </script>
</x-app-layout>
