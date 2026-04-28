<x-app-layout>
    <div class="page-shell">
        <div style="max-width: 720px; margin: 0 auto;">
            <div class="page-header fade-up" style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 1rem;">
                <div><h1>E-Wallet Saya</h1><p>Saldo, riwayat transaksi, dan status top-up Anda.</p></div>
                <a href="{{ route('wallet.topup') }}" class="btn-primary">+ Top Up Saldo</a>
            </div>
            @if(session('success'))
                <div class="card fade-up" style="border-color: rgba(5,150,105,0.15); margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.75rem;">
                    <div style="width: 4px; height: 36px; background: #047857; border-radius: 2px;"></div>
                    <span style="font-weight: 600; color: #047857; font-size: 0.88rem;">{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="card fade-up" style="border-color: rgba(220,38,38,0.15); margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.75rem;">
                    <div style="width: 4px; height: 36px; background: #dc2626; border-radius: 2px;"></div>
                    <span style="font-weight: 600; color: #dc2626; font-size: 0.88rem;">{{ session('error') }}</span>
                </div>
            @endif

            <div class="card card-lg fade-up fade-up-1" style="margin-bottom: 1.25rem; position: relative; overflow: hidden; background: linear-gradient(135deg, #f0fdf4, #ecfdf5); border-color: rgba(16,185,129,0.1);">
                <div style="position: relative; z-index: 2; display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 1rem;">
                    <div>
                        <div style="font-size: 0.68rem; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 0.4rem;">Saldo Anda</div>
                        <div style="font-size: 2.75rem; font-weight: 900; color: #059669; letter-spacing: -1.5px; line-height: 1;">Rp {{ number_format($user->balance, 0, ',', '.') }}</div>
                        <div style="font-size: 0.78rem; color: #64748b; margin-top: 0.3rem;">{{ $user->email }}</div>
                    </div>
                    <a href="{{ route('wallet.topup') }}" class="btn-primary" style="padding: 0.65rem 1.2rem; font-size: 0.85rem;">+ Top Up</a>
                </div>
                <div style="position: absolute; right: -30px; top: -30px; width: 160px; height: 160px; background: radial-gradient(circle, rgba(16,185,129,0.06), transparent 70%); border-radius: 50%;"></div>
            </div>

            @if(isset($myTopupRequests) && $myTopupRequests->count() > 0)
            <div class="card card-lg fade-up fade-up-2" style="margin-bottom: 1.25rem;">
                <h3 style="font-weight: 700; color: #0f172a; font-size: 0.9rem; margin-bottom: 0.85rem;">📋 Riwayat Permintaan Top Up</h3>
                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                    @foreach($myTopupRequests as $req)
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.8rem 1rem; background: #f0fdf4; border: 1px solid rgba(0,0,0,0.05); border-radius: 10px; flex-wrap: wrap; gap: 0.75rem;">
                            <div>
                                <div style="font-weight: 700; color: #0f172a; font-size: 0.88rem;">Rp {{ number_format($req->amount, 0, ',', '.') }}</div>
                                <div style="font-size: 0.72rem; color: #94a3b8;">{{ $req->created_at->diffForHumans() }}</div>
                                @if($req->admin_note)<div style="font-size: 0.72rem; color: #64748b; margin-top: 0.2rem;">{{ $req->admin_note }}</div>@endif
                            </div>
                            <div style="display: flex; align-items: center; gap: 0.6rem;">
                                <span class="badge {{ $req->badgeClass() }}">{{ $req->statusLabel() }}</span>
                                @if($req->isPending() && $req->note)
                                    <a href="{{ route('wallet.pay', $req->id) }}" class="btn-primary" style="padding: 0.4rem 0.85rem; font-size: 0.75rem;">Lanjut Bayar</a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="card card-lg fade-up fade-up-3">
                <h3 style="font-weight: 700; color: #0f172a; font-size: 0.9rem; margin-bottom: 0.85rem;">💰 Riwayat Transaksi Saldo</h3>
                @if($transactions->count() > 0)
                    <div style="display: flex; flex-direction: column; gap: 0.45rem;">
                        @foreach($transactions as $tx)
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.8rem 1rem; background: #f0fdf4; border-radius: 10px; border: 1px solid rgba(0,0,0,0.04);">
                                <div style="display: flex; align-items: center; gap: 0.65rem;">
                                    <div style="width: 36px; height: 36px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1rem; flex-shrink: 0;
                                        {{ $tx->type === 'topup' ? 'background: rgba(5,150,105,0.08);' : ($tx->type === 'refund' ? 'background: rgba(37,99,235,0.06);' : 'background: rgba(220,38,38,0.06);') }}">
                                        @if($tx->type === 'topup') 💰 @elseif($tx->type === 'refund') ↩️ @else 💸 @endif
                                    </div>
                                    <div>
                                        <div style="font-weight: 600; color: #0f172a; font-size: 0.83rem;">{{ $tx->description ?? ucfirst($tx->type) }}</div>
                                        <div style="font-size: 0.7rem; color: #94a3b8;">{{ $tx->created_at->format('d M Y • H:i') }}</div>
                                    </div>
                                </div>
                                <div style="text-align: right;">
                                    <div style="font-weight: 800; font-size: 0.88rem; {{ $tx->type !== 'payment' ? 'color: #047857;' : 'color: #dc2626;' }}">
                                        {{ $tx->type === 'payment' ? '-' : '+' }}Rp {{ number_format($tx->amount, 0, ',', '.') }}
                                    </div>
                                    <div style="font-size: 0.68rem; color: #64748b;">Rp {{ number_format($tx->balance_after, 0, ',', '.') }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div style="margin-top: 1rem;">{{ $transactions->links() }}</div>
                @else
                    <div style="text-align: center; padding: 2rem; color: #94a3b8; font-size: 0.85rem;">Belum ada transaksi saldo.</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
