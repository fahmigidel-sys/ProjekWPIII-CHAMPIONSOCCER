<x-app-layout>
    <div class="page-shell">
        <div style="max-width: 550px; margin: 0 auto;">
            
            <div class="page-header fade-up" style="text-align: center; margin-bottom: 2.5rem;">
                <div style="display: inline-flex; align-items: center; justify-content: center; width: 64px; height: 64px; background: linear-gradient(135deg, rgba(79,70,229,0.1), rgba(6,182,212,0.1)); border-radius: 20px; margin-bottom: 1.25rem; box-shadow: 0 8px 20px rgba(79,70,229,0.1);">
                    <svg width="32" height="32" fill="none" stroke="url(#gradWallet)" viewBox="0 0 24 24" stroke-width="2">
                        <defs>
                            <linearGradient id="gradWallet" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#4f46e5;stop-opacity:1" />
                                <stop offset="100%" style="stop-color:#06b6d4;stop-opacity:1" />
                            </linearGradient>
                        </defs>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                </div>
                <h1 style="font-size: 2.2rem; letter-spacing: -1px; margin-bottom: 0.5rem; color: #18181b;">Top Up Saldo</h1>
                <p style="color: #71717a; font-size: 1.05rem;">Isi saldo E-Wallet secara instan via QRIS, GoPay, atau Virtual Account.</p>
            </div>

            @if(session('error'))
                <div class="card fade-up" style="border-left: 4px solid #ef4444; margin-bottom: 2rem; display: flex; align-items: center; gap: 1rem; padding: 1rem 1.5rem; background: #fef2f2;">
                    <div style="width: 32px; height: 32px; background: rgba(239,68,68,0.15); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <svg width="20" height="20" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </div>
                    <span style="font-weight: 700; color: #991b1b; font-size: 0.95rem;">{{ session('error') }}</span>
                </div>
            @endif

            <div class="card fade-up fade-up-1" style="margin-bottom: 2rem; text-align: center; background: linear-gradient(135deg, #1e1b4b, #4f46e5); color: white; border: none; padding: 2rem; border-radius: 24px; box-shadow: 0 15px 35px rgba(79,70,229,0.3); position: relative; overflow: hidden;">
                <div style="position: absolute; right: -50px; top: -50px; width: 150px; height: 150px; background: radial-gradient(circle, rgba(255,255,255,0.1), transparent 70%); border-radius: 50%;"></div>
                
                <div style="font-size: 0.8rem; font-weight: 700; color: #a5b4fc; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 0.5rem; position: relative; z-index: 1;">Saldo Saat Ini</div>
                <div style="font-size: 3rem; font-weight: 900; color: #fff; letter-spacing: -1.5px; line-height: 1; position: relative; z-index: 1;">
                    <span style="font-size: 1.5rem; color: #818cf8; vertical-align: top; line-height: 1.5; margin-right: 0.2rem;">Rp</span>{{ number_format($user->balance, 0, ',', '.') }}
                </div>
            </div>

            <div class="card card-lg fade-up fade-up-2" style="padding: 2.5rem; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.02);">
                <h3 style="font-weight: 800; color: #18181b; font-size: 1.15rem; margin-bottom: 1.5rem;">Pilih Nominal Top Up</h3>
                
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.75rem; margin-bottom: 2rem;">
                    @foreach([50000, 100000, 150000, 200000, 300000, 500000] as $nominal)
                        <button type="button" onclick="setNominal({{ $nominal }})" class="nominal-btn"
                            style="padding: 1rem 0.5rem; border: 2px solid rgba(0,0,0,0.05); background: #f8fafc; border-radius: 16px; color: #71717a; cursor: pointer; font-family: 'Inter', sans-serif; font-size: 0.95rem; font-weight: 800; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);"
                            onmouseover="this.style.borderColor='#4f46e5';this.style.color='#3730a3';this.style.transform='translateY(-2px)';"
                            onmouseout="if(!this.classList.contains('selected')){this.style.borderColor='rgba(0,0,0,0.05)';this.style.color='#71717a';this.style.transform='translateY(0)';} else {this.style.transform='translateY(0)';}">
                            Rp {{ number_format($nominal, 0, ',', '.') }}
                        </button>
                    @endforeach
                </div>

                <form id="topup-form" action="{{ route('wallet.topupPost') }}" method="POST">
                    @csrf
                    <div style="margin-bottom: 2rem;">
                        <label class="cs-label" style="color: #4f46e5; margin-bottom: 0.75rem;">Atau Masukkan Nominal Lain</label>
                        <div style="position: relative;">
                            <span style="position: absolute; left: 1.25rem; top: 50%; transform: translateY(-50%); font-weight: 800; color: #a1a1aa; font-size: 1.1rem;">Rp</span>
                            <input type="number" id="amount-input" name="amount" class="cs-input" placeholder="Minimal 10.000" min="10000" max="10000000" required style="padding-left: 3rem; font-size: 1.15rem; font-weight: 800; height: 3.5rem;">
                        </div>
                        @error('amount')<span style="color: #ef4444; font-size: 0.8rem; font-weight: 600; display: block; margin-top: 0.5rem;">{{ $message }}</span>@enderror
                    </div>

                    <div style="background: rgba(6,182,212,0.05); border: 1px solid rgba(6,182,212,0.15); border-radius: 16px; padding: 1.25rem; margin-bottom: 2rem;">
                        <div style="font-size: 0.75rem; font-weight: 800; color: #0891b2; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.85rem; display: flex; align-items: center; gap: 0.5rem;">
                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            Diproses Instan Melalui
                        </div>
                        <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                            @foreach(['QRIS','ShopeePay','GoPay','DANA','BCA VA','BNI VA','BRI VA','Alfamart'] as $m)
                                <span style="padding: 0.35rem 0.75rem; background: #fff; border: 1px solid rgba(0,0,0,0.05); border-radius: 8px; font-size: 0.75rem; color: #3f3f46; font-weight: 700; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">{{ $m }}</span>
                            @endforeach
                        </div>
                    </div>

                    <button type="submit" class="btn-primary" style="width: 100%; padding: 1.1rem; font-size: 1.1rem; justify-content: center; border-radius: 14px;">
                        Lanjutkan Pembayaran &rarr;
                    </button>
                </form>
                
                <a href="{{ route('wallet.index') }}" class="btn-outline-sm" style="display: flex; justify-content: center; width: 100%; margin-top: 1rem; padding: 1rem; border-radius: 14px; background: transparent; border: 1px solid transparent; box-shadow: none;">
                    &larr; Kembali ke Dompet
                </a>
            </div>
        </div>
    </div>
    
    <script>
        function setNominal(val) {
            document.getElementById('amount-input').value = val;
            document.querySelectorAll('.nominal-btn').forEach(b => { 
                b.classList.remove('selected'); 
                b.style.borderColor = 'rgba(0,0,0,0.05)'; 
                b.style.color = '#71717a'; 
                b.style.background = '#f8fafc'; 
                b.style.boxShadow = 'none';
            });
            event.target.closest('.nominal-btn').classList.add('selected');
            event.target.closest('.nominal-btn').style.borderColor = '#4f46e5';
            event.target.closest('.nominal-btn').style.color = '#4f46e5';
            event.target.closest('.nominal-btn').style.background = 'rgba(79,70,229,0.05)';
            event.target.closest('.nominal-btn').style.boxShadow = '0 4px 15px rgba(79,70,229,0.15)';
        }
    </script>
</x-app-layout>
