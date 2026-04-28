<x-app-layout>
    <div class="page-shell">
        <div class="page-header fade-up">
            <h1>Pesan Lapangan</h1>
            <p>Pilih lapangan, waktu, dan metode pembayaran untuk menyelesaikan reservasi.</p>
        </div>

        @if(session('error'))
            <div class="card fade-up" style="border-color: rgba(220,38,38,0.15); margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem;">
                <div style="width: 8px; height: 40px; background: #dc2626; border-radius: 4px; flex-shrink: 0;"></div>
                <div>
                    <div style="font-weight: 700; color: #dc2626; font-size: 0.9rem;">Gagal Booking</div>
                    <div style="color: #64748b; font-size: 0.85rem;">{{ session('error') }}</div>
                </div>
            </div>
        @endif

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;" class="fade-up fade-up-1">
            <div class="card card-lg">
                <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.5rem;">
                    <div style="width: 40px; height: 40px; background: rgba(16,185,129,0.08); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                        <svg width="20" height="20" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <h3 style="font-size: 1.1rem; font-weight: 700; color: #0f172a;">Form Reservasi</h3>
                        <p style="font-size: 0.8rem; color: #94a3b8; margin: 0;">Isi detail pemesanan</p>
                    </div>
                </div>

                <form action="{{ route('booking.store') }}" method="POST">
                    @csrf
                    <div style="margin-bottom: 1rem;">
                        <label class="cs-label">Pilih Lapangan</label>
                        <select name="field_id" class="cs-select" required>
                            <option value="">— Pilih lapangan —</option>
                            @foreach($fields as $field)
                                <option value="{{ $field->id }}" {{ request('field_id') == $field->id ? 'selected' : '' }}>{{ $field->name }} — Rp {{ number_format($field->price_per_hour,0,',','.') }}/jam</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <label class="cs-label">Tanggal Main</label>
                        <input type="date" name="date" class="cs-input" value="{{ request('date', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}" required>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                        <div>
                            <label class="cs-label">Jam Mulai</label>
                            <select name="start_hour" class="cs-select" required>
                                @for($i = 6; $i <= 22; $i++)<option value="{{ $i }}" {{ request('hour') == $i ? 'selected' : '' }}>{{ sprintf('%02d:00', $i) }}</option>@endfor
                            </select>
                        </div>
                        <div>
                            <label class="cs-label">Durasi</label>
                            <select name="duration" class="cs-select" required>
                                <option value="1">1 Jam</option><option value="2" selected>2 Jam</option><option value="3">3 Jam</option>
                            </select>
                        </div>
                    </div>
                    <div style="margin-bottom: 1.5rem;">
                        <label class="cs-label">Penyewaan Atribut (Opsional)</label>
                        <div style="display: grid; gap: 0.75rem;">
                            @forelse($equipment as $item)
                                <div class="card" style="padding: 0.75rem; display: flex; justify-content: space-between; align-items: center;">
                                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                                        <div style="width: 32px; height: 32px; background: rgba(16,185,129,0.06); border-radius: 8px; display: flex; align-items: center; justify-content: center;">👟</div>
                                        <div>
                                            <div style="font-weight: 600; color: #0f172a; font-size: 0.85rem;">{{ $item->name }}</div>
                                            <div style="font-size: 0.75rem; color: #059669;">Rp {{ number_format($item->price_per_unit,0,',','.') }}</div>
                                        </div>
                                    </div>
                                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                                        <input type="number" name="equipment[{{ $item->id }}][qty]" value="0" min="0" max="{{ $item->stock }}" class="cs-input" style="width: 60px; padding: 0.3rem; text-align: center;">
                                        <span style="font-size: 0.7rem; color: #94a3b8;">Stok: {{ $item->stock }}</span>
                                    </div>
                                </div>
                            @empty
                                <p style="font-size: 0.8rem; color: #94a3b8; font-style: italic;">Tidak ada atribut tersedia.</p>
                            @endforelse
                        </div>
                    </div>

                    <div style="margin-bottom: 1.5rem;">
                        <label class="cs-label">Metode Pembayaran</label>
                        <div id="pay-options" style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.65rem; margin-top: 0.25rem;">
                            <label style="cursor: pointer;" onclick="selectPayment(this)">
                                <input type="radio" name="payment_method" value="online" checked style="display: none;">
                                <div class="pay-opt" style="padding: 0.85rem; border: 2px solid #10b981; border-radius: 14px; text-align: center; transition: all 0.3s; background: rgba(16,185,129,0.04);">
                                    <div style="font-size: 1.4rem; margin-bottom: 0.2rem;">💳</div>
                                    <div style="font-weight: 700; font-size: 0.8rem; color: #0f172a;">Bayar Online</div>
                                    <div style="font-size: 0.68rem; color: #94a3b8;">QRIS • GoPay • ShopeePay • DANA • VA</div>
                                </div>
                            </label>
                            <label style="cursor: pointer;" onclick="selectPayment(this)">
                                <input type="radio" name="payment_method" value="wallet" style="display: none;">
                                <div class="pay-opt" style="padding: 0.85rem; border: 2px solid rgba(0,0,0,0.06); border-radius: 14px; text-align: center; transition: all 0.3s;">
                                    <div style="font-size: 1.4rem; margin-bottom: 0.2rem;">💰</div>
                                    <div style="font-weight: 700; font-size: 0.8rem; color: #0f172a;">E-Wallet Saldo</div>
                                    <div style="font-size: 0.68rem; color: #059669; font-weight: 600;">Saldo: Rp {{ number_format(auth()->user()->balance, 0, ',', '.') }}</div>
                                </div>
                            </label>
                        </div>
                        <div style="margin-top: 0.5rem; padding: 0.55rem 0.75rem; background: #ecfdf5; border: 1px solid rgba(245,158,11,0.12); border-radius: 10px; display: flex; align-items: center; gap: 0.5rem;">
                            <span style="font-size: 0.82rem;">⏱</span>
                            <span style="font-size: 0.75rem; color: #064e3b; font-weight: 600;">Batas waktu pembayaran: 10 menit. Lewat waktu = booking batal otomatis.</span>
                        </div>
                    </div>
                    <script>
                        function selectPayment(label) {
                            document.querySelectorAll('#pay-options .pay-opt').forEach(el => { el.style.borderColor = 'rgba(0,0,0,0.06)'; el.style.background = 'transparent'; });
                            const opt = label.querySelector('.pay-opt'); opt.style.borderColor = '#10b981'; opt.style.background = 'rgba(16,185,129,0.04)';
                        }
                    </script>
                    <button type="submit" class="btn-primary" style="width: 100%; padding: 0.9rem; font-size: 1rem;">Lanjutkan ke Pembayaran →</button>
                </form>
            </div>

            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                <div class="card card-lg" style="background: linear-gradient(135deg, #f0fdf4, #ecfdf5); border-color: rgba(16,185,129,0.1);">
                    <h3 style="font-weight: 700; color: #059669; margin-bottom: 1rem; font-size: 1rem;">ℹ️ Informasi</h3>
                    <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                        @foreach(['Lapangan buka setiap hari pukul <strong style="color:#0f172a;">06:00 — 23:00</strong>', 'Minimal booking <strong style="color:#0f172a;">1 jam</strong>, maksimal <strong style="color:#0f172a;">3 jam</strong>', 'Pembayaran online otomatis terverifikasi'] as $info)
                        <div style="display: flex; align-items: flex-start; gap: 0.6rem;">
                            <div style="width: 6px; height: 6px; background: #10b981; border-radius: 50%; margin-top: 6px; flex-shrink: 0;"></div>
                            <span style="font-size: 0.85rem; color: #64748b;">{!! $info !!}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="card card-lg">
                    <h3 style="font-weight: 700; color: #0f172a; margin-bottom: 1rem; font-size: 1rem;">Daftar Lapangan</h3>
                    @forelse($fields as $field)
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0; {{ !$loop->last ? 'border-bottom: 1px solid rgba(0,0,0,0.04);' : '' }}">
                            <div>
                                <div style="font-weight: 600; color: #0f172a; font-size: 0.9rem;">{{ $field->name }}</div>
                                @if($field->description)<div style="font-size: 0.8rem; color: #94a3b8;">{{ Str::limit($field->description, 40) }}</div>@endif
                            </div>
                            <div style="font-weight: 700; color: #059669; font-size: 0.9rem;">Rp {{ number_format($field->price_per_hour,0,',','.') }}</div>
                        </div>
                    @empty
                        <p style="color: #94a3b8; text-align: center; padding: 2rem 0;">Belum ada lapangan.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
