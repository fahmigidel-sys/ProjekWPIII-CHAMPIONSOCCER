<x-app-layout>
    <div class="page-shell">
        <div style="max-width: 500px; margin: 0 auto;">
            <div class="page-header fade-up">
                <h1>Top Up E-Wallet</h1>
                <p>Isi saldo dan langsung bayar via QRIS, ShopeePay, DANA, atau Virtual Account.</p>
            </div>
            @if(session('error'))
                <div class="card fade-up" style="border-color: rgba(220,38,38,0.15); margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.75rem;">
                    <div style="width: 4px; height: 36px; background: #dc2626; border-radius: 2px;"></div>
                    <span style="font-weight: 600; color: #dc2626; font-size: 0.88rem;">{{ session('error') }}</span>
                </div>
            @endif
            <div class="card card-lg fade-up fade-up-1" style="margin-bottom: 1.25rem; text-align: center; background: linear-gradient(135deg, #f0fdf4, #ecfdf5); border-color: rgba(16,185,129,0.1);">
                <div style="font-size: 0.68rem; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 0.4rem;">Saldo Saat Ini</div>
                <div style="font-size: 2.5rem; font-weight: 900; color: #059669; letter-spacing: -1.5px; line-height: 1;">Rp {{ number_format($user->balance, 0, ',', '.') }}</div>
            </div>
            <div class="card card-lg fade-up fade-up-2">
                <h3 style="font-weight: 700; color: #0f172a; font-size: 0.95rem; margin-bottom: 1rem;">Pilih Nominal</h3>
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.5rem; margin-bottom: 1rem;">
                    @foreach([50000, 100000, 150000, 200000, 300000, 500000] as $nominal)
                        <button type="button" onclick="setNominal({{ $nominal }})" class="nominal-btn"
                            style="padding: 0.6rem 0.25rem; border: 1.5px solid rgba(0,0,0,0.06); background: #f0fdf4; border-radius: 12px; color: #64748b; cursor: pointer; font-family: 'Outfit', sans-serif; font-size: 0.78rem; font-weight: 600; transition: all 0.25s;"
                            onmouseover="this.style.borderColor='#10b981';this.style.color='#059669'"
                            onmouseout="if(!this.classList.contains('selected')){this.style.borderColor='rgba(0,0,0,0.06)';this.style.color='#64748b';}">
                            Rp {{ number_format($nominal, 0, ',', '.') }}
                        </button>
                    @endforeach
                </div>
                <form id="topup-form" action="{{ route('wallet.topupPost') }}" method="POST">
                    @csrf
                    <div style="margin-bottom: 1rem;">
                        <label class="cs-label">Nominal Lain (Rp)</label>
                        <input type="number" id="amount-input" name="amount" class="cs-input" placeholder="Minimal Rp 10.000" min="10000" max="10000000" required>
                        @error('amount')<span style="color: #dc2626; font-size: 0.75rem; display: block; margin-top: 0.25rem;">{{ $message }}</span>@enderror
                    </div>
                    <div style="background: rgba(16,185,129,0.04); border: 1px solid rgba(16,185,129,0.1); border-radius: 12px; padding: 0.85rem; margin-bottom: 1.25rem;">
                        <div style="font-size: 0.68rem; font-weight: 700; color: #059669; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.6rem;">Pembayaran Real-time via</div>
                        <div style="display: flex; flex-wrap: wrap; gap: 0.4rem;">
                            @foreach(['QRIS','ShopeePay','GoPay','DANA','BCA VA','BNI VA','BRI VA','Alfamart'] as $m)
                                <span style="padding: 0.25rem 0.5rem; background: #f0fdf4; border: 1px solid rgba(0,0,0,0.04); border-radius: 6px; font-size: 0.7rem; color: #64748b; font-weight: 600;">{{ $m }}</span>
                            @endforeach
                        </div>
                    </div>
                    <button type="submit" class="btn-primary" style="width: 100%; padding: 0.9rem; font-size: 0.95rem;">Lanjut ke Pembayaran →</button>
                </form>
                <a href="{{ route('wallet.index') }}" class="btn-outline-sm" style="display: block; text-align: center; margin-top: 0.65rem; padding: 0.6rem;">Batal</a>
            </div>
        </div>
    </div>
    <script>
        function setNominal(val) {
            document.getElementById('amount-input').value = val;
            document.querySelectorAll('.nominal-btn').forEach(b => { b.classList.remove('selected'); b.style.borderColor = 'rgba(0,0,0,0.06)'; b.style.color = '#64748b'; b.style.background = '#f0fdf4'; });
            event.target.closest('.nominal-btn').classList.add('selected');
            event.target.closest('.nominal-btn').style.borderColor = '#10b981';
            event.target.closest('.nominal-btn').style.color = '#059669';
            event.target.closest('.nominal-btn').style.background = 'rgba(16,185,129,0.06)';
        }
    </script>
</x-app-layout>
