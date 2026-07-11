<x-app-layout>
    <div class="page-shell">
        <div style="max-width: 800px; margin: 0 auto;">
            <div class="page-header fade-up" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 2rem;">
                <div>
                    <h1 style="display: flex; align-items: center; gap: 0.75rem; font-size: 2rem;">
                        <span style="background: rgba(79,70,229,0.1); padding: 0.5rem; border-radius: 12px; display: inline-flex;">
                            <svg width="24" height="24" fill="none" stroke="#4f46e5" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </span>
                        E-Wallet
                    </h1>
                    <p style="margin-top: 0.25rem;">Saldo, riwayat transaksi, dan status top-up Anda.</p>
                </div>
            </div>

            @if(session('success'))
                <div class="card fade-up" style="border-left: 4px solid #10b981; margin-bottom: 2rem; display: flex; align-items: center; gap: 1rem; padding: 1rem 1.5rem; background: #ecfdf5;">
                    <div style="width: 32px; height: 32px; background: rgba(16,185,129,0.15); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <svg width="20" height="20" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <span style="font-weight: 700; color: #047857; font-size: 0.95rem;">{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="card fade-up" style="border-left: 4px solid #ef4444; margin-bottom: 2rem; display: flex; align-items: center; gap: 1rem; padding: 1rem 1.5rem; background: #fef2f2;">
                    <div style="width: 32px; height: 32px; background: rgba(239,68,68,0.15); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <svg width="20" height="20" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </div>
                    <span style="font-weight: 700; color: #991b1b; font-size: 0.95rem;">{{ session('error') }}</span>
                </div>
            @endif

            {{-- Main Balance Card --}}
            <div class="card fade-up fade-up-1" style="margin-bottom: 2.5rem; position: relative; overflow: hidden; background: linear-gradient(135deg, #4f46e5, #3730a3); color: white; border: none; padding: 2.5rem; border-radius: 24px; box-shadow: 0 15px 35px rgba(79,70,229,0.3);">
                <div style="position: absolute; right: -50px; top: -50px; width: 200px; height: 200px; background: radial-gradient(circle, rgba(255,255,255,0.1), transparent 70%); border-radius: 50%;"></div>
                <div style="position: absolute; left: -20px; bottom: -20px; width: 150px; height: 150px; background: radial-gradient(circle, rgba(6,182,212,0.2), transparent 70%); border-radius: 50%;"></div>
                
                <div style="position: relative; z-index: 2; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 2rem;">
                    <div>
                        <div style="font-size: 0.8rem; font-weight: 700; color: #c7d2fe; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg> Saldo Aktif
                        </div>
                        <div style="display: flex; align-items: flex-start;">
                            <span style="font-size: 1.5rem; font-weight: 700; color: #a5b4fc; margin-top: 0.5rem; margin-right: 0.5rem;">Rp</span>
                            <span style="font-size: 3.5rem; font-weight: 900; letter-spacing: -1.5px; line-height: 1;">{{ number_format($user->balance, 0, ',', '.') }}</span>
                        </div>
                        <div style="font-size: 0.85rem; color: #e0e7ff; margin-top: 1rem; font-weight: 500; opacity: 0.8;">{{ $user->email }}</div>
                    </div>
                    
                    <a href="{{ route('wallet.topup') }}" class="btn-primary" style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); backdrop-filter: blur(10px); padding: 1rem 2rem; font-size: 1.05rem; box-shadow: none;">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg> Top Up Saldo
                    </a>
                </div>
            </div>

            @if(isset($myTopupRequests) && $myTopupRequests->count() > 0)
            <div class="card card-lg fade-up fade-up-2" style="margin-bottom: 2.5rem; padding: 2rem;">
                <h3 style="font-weight: 800; color: #18181b; font-size: 1.1rem; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.5rem;">
                    <span style="background: rgba(245,158,11,0.1); color: #d97706; padding: 0.4rem; border-radius: 8px;">⏳</span> Riwayat Permintaan Top Up
                </h3>
                <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                    @foreach($myTopupRequests as $req)
                        @php
                            // Anggap expired jika pending lebih dari 1 jam
                            $topupExpired = $req->isPending()
                                && $req->created_at->diffInMinutes(now()) > 65;
                        @endphp
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 1.25rem; background: #fff; border: 1px solid rgba(0,0,0,0.05); border-radius: 16px; flex-wrap: wrap; gap: 1rem; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
                            <div style="display: flex; align-items: center; gap: 1rem;">
                                <div style="width: 44px; height: 44px; background: rgba(245,158,11,0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #d97706;">
                                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                </div>
                                <div>
                                    <div style="font-weight: 800; color: #18181b; font-size: 1rem;">Rp {{ number_format($req->amount, 0, ',', '.') }}</div>
                                    <div style="font-size: 0.75rem; color: #71717a; margin-top: 0.1rem;">Dibuat {{ $req->created_at->diffForHumans() }}</div>
                                    @if($req->admin_note)<div style="font-size: 0.75rem; color: #b45309; margin-top: 0.25rem; font-weight: 600;">Catatan: {{ $req->admin_note }}</div>@endif
                                </div>
                            </div>
                            <div style="display: flex; align-items: center; gap: 1rem;">
                                @if($topupExpired)
                                    <span style="background: rgba(148,163,184,0.15); color: #64748b; padding: 0.35rem 0.75rem; border-radius: 8px; font-size: 0.7rem; font-weight: 700;">KADALUARSA</span>
                                @elseif($req->isApproved())
                                    <span style="background: rgba(16,185,129,0.1); color: #059669; padding: 0.35rem 0.75rem; border-radius: 8px; font-size: 0.7rem; font-weight: 700;">BERHASIL</span>
                                @elseif($req->isRejected())
                                    <span style="background: rgba(239,68,68,0.1); color: #dc2626; padding: 0.35rem 0.75rem; border-radius: 8px; font-size: 0.7rem; font-weight: 700;">DITOLAK</span>
                                @else
                                    <span style="background: rgba(245,158,11,0.1); color: #d97706; padding: 0.35rem 0.75rem; border-radius: 8px; font-size: 0.7rem; font-weight: 700;">MENUNGGU</span>
                                @endif
                                {{-- Tombol lanjutkan hanya jika masih pending, ada token, dan belum expired --}}
                                @if($req->isPending() && $req->midtrans_token && !$topupExpired)
                                    <a href="{{ route('wallet.pay') }}" class="btn-primary" style="padding: 0.5rem 1rem; font-size: 0.85rem; border-radius: 10px;">Lanjutkan Pembayaran</a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="card card-lg fade-up fade-up-3" style="padding: 2rem;">
                <h3 style="font-weight: 800; color: #18181b; font-size: 1.1rem; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                    <span style="background: rgba(79,70,229,0.1); color: #4f46e5; padding: 0.4rem; border-radius: 8px;">📊</span> Riwayat Transaksi
                </h3>
                @if($transactions->count() > 0)
                    <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                        @foreach($transactions as $tx)
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 1.25rem; background: #fff; border-radius: 16px; border: 1px solid rgba(0,0,0,0.04); transition: 0.3s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='#fff'">
                                <div style="display: flex; align-items: center; gap: 1rem;">
                                    <div style="width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;
                                        {{ $tx->type === 'topup' ? 'background: rgba(16,185,129,0.1); color: #059669;' : ($tx->type === 'refund' ? 'background: rgba(6,182,212,0.1); color: #0891b2;' : 'background: rgba(239,68,68,0.1); color: #dc2626;') }}">
                                        @if($tx->type === 'topup')
                                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                        @elseif($tx->type === 'refund')
                                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                                        @else
                                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4m8-8l-8 8 8 8"/></svg>
                                        @endif
                                    </div>
                                    <div>
                                        <div style="font-weight: 800; color: #18181b; font-size: 0.95rem;">{{ $tx->description ?? ucfirst($tx->type) }}</div>
                                        <div style="font-size: 0.75rem; color: #71717a; margin-top: 0.15rem;">{{ $tx->created_at->format('d M Y • H:i') }}</div>
                                    </div>
                                </div>
                                <div style="text-align: right;">
                                    <div style="font-weight: 900; font-size: 1.05rem; {{ $tx->type !== 'payment' ? 'color: #10b981;' : 'color: #18181b;' }}">
                                        {{ $tx->type === 'payment' ? '-' : '+' }} Rp {{ number_format($tx->amount, 0, ',', '.') }}
                                    </div>
                                    <div style="font-size: 0.75rem; color: #a1a1aa; font-weight: 600; margin-top: 0.2rem;">Saldo akhir: Rp {{ number_format($tx->balance_after, 0, ',', '.') }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div style="margin-top: 1.5rem;">{{ $transactions->links() }}</div>
                @else
                    <div style="text-align: center; padding: 3rem 1rem; border: 2px dashed rgba(0,0,0,0.06); border-radius: 16px;">
                        <svg width="48" height="48" fill="none" stroke="#d4d4d8" viewBox="0 0 24 24" stroke-width="1.5" style="margin: 0 auto 1rem auto; display: block;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <p style="color: #71717a; font-size: 0.9rem;">Belum ada aktivitas transaksi saldo.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
