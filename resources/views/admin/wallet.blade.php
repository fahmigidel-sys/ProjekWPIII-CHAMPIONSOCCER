<x-app-layout>
    <div class="page-shell">
        <div class="page-header fade-up">
            <h1>Kelola Saldo Pengguna</h1>
            <p>Setujui permintaan top-up dan pantau saldo seluruh pengguna.</p>
        </div>

        @if(session('success'))
            <div class="card fade-up" style="border-color: rgba(16,185,129,0.15); margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.75rem;">
                <div style="width: 4px; height: 36px; background: #10b981; border-radius: 2px;"></div>
                <span style="font-weight: 600; color: #10b981; font-size: 0.88rem;">{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="card fade-up" style="border-color: rgba(248,113,113,0.15); margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.75rem;">
                <div style="width: 4px; height: 36px; background: #ef4444; border-radius: 2px;"></div>
                <span style="font-weight: 600; color: #ef4444; font-size: 0.88rem;">{{ session('error') }}</span>
            </div>
        @endif

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem;">

            {{-- Permintaan Pending --}}
            <div class="card card-lg fade-up fade-up-1">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <h3 style="font-weight: 700; color: #0f172a; font-size: 0.95rem;">
                        ⏳ Menunggu Konfirmasi
                        @if($pendingRequests->count() > 0)
                            <span style="background: rgba(250,204,21,0.12); color: #f59e0b; padding: 0.15rem 0.5rem; border-radius: 6px; font-size: 0.7rem; margin-left: 0.4rem;">{{ $pendingRequests->count() }}</span>
                        @endif
                    </h3>
                </div>

                @if($pendingRequests->count() > 0)
                    <div style="display: flex; flex-direction: column; gap: 0.65rem;">
                        @foreach($pendingRequests as $req)
                            <div style="padding: 1rem; background: rgba(250,204,21,0.03); border: 1px solid rgba(250,204,21,0.08); border-radius: 12px;">
                                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.75rem;">
                                    <div>
                                        <div style="font-weight: 700; color: #0f172a; font-size: 0.9rem;">{{ $req->user->name }}</div>
                                        <div style="font-size: 0.72rem; color: #94a3b8;">{{ $req->user->email }}</div>
                                        <div style="font-size: 0.72rem; color: #94a3b8; margin-top: 0.1rem;">{{ $req->created_at->diffForHumans() }}</div>
                                    </div>
                                    <div style="font-size: 1.2rem; font-weight: 900; color: #f59e0b; letter-spacing: -0.5px;">
                                        Rp {{ number_format($req->amount, 0, ',', '.') }}
                                    </div>
                                </div>
                                @if($req->note && !str_starts_with($req->note, 'TOPUP-'))
                                    <div style="font-size: 0.72rem; color: #475569; margin-bottom: 0.75rem; font-style: italic;">"{{ $req->note }}"</div>
                                @endif
                                {{-- Status pembayaran via Midtrans --}}
                                @if($req->note && str_starts_with($req->note, 'TOPUP-'))
                                    <div style="font-size: 0.72rem; color: #10b981; margin-bottom: 0.75rem;">✅ Pembayaran via gateway — {{ $req->note }}</div>
                                @endif
                                <div style="display: flex; gap: 0.5rem;">
                                    <form action="{{ route('admin.wallet.approve', $req->id) }}" method="POST" style="flex: 1;">
                                        @csrf
                                        <button type="submit" class="btn-primary" style="width: 100%; padding: 0.5rem; font-size: 0.78rem; background: #059669;">
                                            ✓ Setujui
                                        </button>
                                    </form>
                                    <button type="button" onclick="showRejectForm({{ $req->id }})" class="btn-outline-sm" style="flex: 1; justify-content: center; padding: 0.5rem; color: #ef4444; border-color: rgba(248,113,113,0.15);">
                                        ✕ Tolak
                                    </button>
                                </div>
                                {{-- Form tolak (hidden) --}}
                                <form id="reject-form-{{ $req->id }}" action="{{ route('admin.wallet.reject', $req->id) }}" method="POST" style="display: none; margin-top: 0.65rem;">
                                    @csrf
                                    <input type="text" name="admin_note" class="cs-input" placeholder="Alasan penolakan..." style="margin-bottom: 0.5rem; font-size: 0.8rem;">
                                    <button type="submit" class="btn-outline-sm" style="width: 100%; justify-content: center; padding: 0.5rem; color: #ef4444; border-color: rgba(248,113,113,0.15);">Konfirmasi Tolak</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div style="text-align: center; padding: 2.5rem 1rem; color: #0f172a; font-size: 0.85rem;">
                        Tidak ada permintaan top-up yang menunggu.
                    </div>
                @endif
            </div>

            {{-- Top-up Manual oleh Admin --}}
            <div style="display: flex; flex-direction: column; gap: 1.25rem;">
                <div class="card card-lg fade-up fade-up-2">
                    <h3 style="font-weight: 700; color: #0f172a; font-size: 0.95rem; margin-bottom: 1rem;">💳 Top Up Manual</h3>
                    <form action="{{ route('admin.wallet.topup') }}" method="POST">
                        @csrf
                        <div style="margin-bottom: 0.75rem;">
                            <label class="cs-label">Pengguna</label>
                            <select name="user_id" class="cs-select" required>
                                <option value="">-- Pilih Pengguna --</option>
                                @foreach($users as $u)
                                    <option value="{{ $u->id }}">{{ $u->name }} (Rp {{ number_format($u->balance,0,',','.') }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div style="margin-bottom: 0.75rem;">
                            <label class="cs-label">Nominal (Rp)</label>
                            <input type="number" name="amount" class="cs-input" placeholder="Contoh: 100000" min="1000" required>
                        </div>
                        <div style="margin-bottom: 1rem;">
                            <label class="cs-label">Keterangan</label>
                            <input type="text" name="note" class="cs-input" placeholder="Top Up Manual">
                        </div>
                        <button type="submit" class="btn-primary" style="width: 100%;">Tambah Saldo</button>
                    </form>
                </div>

                {{-- Saldo pengguna --}}
                <div class="card card-lg fade-up fade-up-3" style="overflow-x: auto;">
                    <h3 style="font-weight: 700; color: #0f172a; font-size: 0.9rem; margin-bottom: 0.85rem;">👥 Saldo Pengguna</h3>
                    <table style="width: 100%; border-collapse: collapse;">
                        <tbody>
                            @foreach($users->take(10) as $u)
                                <tr style="border-bottom: 1px solid rgba(16,185,129,0.03);">
                                    <td style="padding: 0.55rem 0.5rem;">
                                        <div style="font-weight: 600; color: #0f172a; font-size: 0.8rem;">{{ $u->name }}</div>
                                        <div style="font-size: 0.68rem; color: #94a3b8;">{{ $u->email }}</div>
                                    </td>
                                    <td style="padding: 0.55rem 0.5rem; text-align: right; font-weight: 800; font-size: 0.85rem; color: {{ $u->balance > 0 ? '#10b981' : '#94a3b8' }};">
                                        Rp {{ number_format($u->balance, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Riwayat Semua Top-up --}}
        <div class="card card-lg fade-up" style="margin-top: 1.25rem; overflow-x: auto;">
            <h3 style="font-weight: 700; color: #0f172a; font-size: 0.9rem; margin-bottom: 1rem;">📋 Riwayat Semua Permintaan Top Up</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 1px solid rgba(16,185,129,0.03);">
                        <th style="text-align: left; padding: 0.5rem; font-size: 0.62rem; color: #10b981; text-transform: uppercase; font-weight: 700;">Pengguna</th>
                        <th style="text-align: right; padding: 0.5rem; font-size: 0.62rem; color: #10b981; text-transform: uppercase; font-weight: 700;">Nominal</th>
                        <th style="text-align: center; padding: 0.5rem; font-size: 0.62rem; color: #10b981; text-transform: uppercase; font-weight: 700;">Status</th>
                        <th style="text-align: left; padding: 0.5rem; font-size: 0.62rem; color: #10b981; text-transform: uppercase; font-weight: 700;">Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($allRequests as $req)
                        <tr style="border-bottom: 1px solid rgba(16,185,129,0.03);">
                            <td style="padding: 0.55rem 0.5rem; color: #94a3b8; font-size: 0.8rem;">{{ $req->user->name }}</td>
                            <td style="padding: 0.55rem 0.5rem; text-align: right; font-weight: 700; font-size: 0.82rem; color: #0f172a;">Rp {{ number_format($req->amount, 0, ',', '.') }}</td>
                            <td style="padding: 0.55rem 0.5rem; text-align: center;"><span class="badge {{ $req->badgeClass() }}">{{ $req->statusLabel() }}</span></td>
                            <td style="padding: 0.55rem 0.5rem; font-size: 0.72rem; color: #94a3b8;">{{ $req->created_at->format('d M Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div style="margin-top: 1rem;">{{ $allRequests->links() }}</div>
        </div>
    </div>

    <script>
        function showRejectForm(id) {
            const form = document.getElementById('reject-form-' + id);
            form.style.display = form.style.display === 'none' ? 'block' : 'none';
        }
    </script>
</x-app-layout>
