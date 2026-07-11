<x-app-layout>
    <div class="page-shell">
        <div class="page-header fade-up" style="text-align: center; max-width: 600px; margin: 0 auto 3rem auto;">
            <div style="display: inline-flex; align-items: center; justify-content: center; width: 64px; height: 64px; background: linear-gradient(135deg, rgba(79,70,229,0.1), rgba(6,182,212,0.1)); border-radius: 20px; margin-bottom: 1rem; box-shadow: 0 8px 20px rgba(79,70,229,0.1);">
                <svg width="32" height="32" fill="none" stroke="url(#grad)" viewBox="0 0 24 24" stroke-width="2">
                    <defs>
                        <linearGradient id="grad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" style="stop-color:#4f46e5;stop-opacity:1" />
                            <stop offset="100%" style="stop-color:#06b6d4;stop-opacity:1" />
                        </linearGradient>
                    </defs>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            <h1 style="font-size: 2.5rem; letter-spacing: -1px; margin-bottom: 0.75rem;">Reservasi Lapangan</h1>
            <p style="font-size: 1.1rem; color: #71717a;">Pilih jadwal, tambahkan kelengkapan, dan bayar dengan mudah dalam satu langkah.</p>
        </div>

        @if(session('error'))
            <div class="card fade-up" style="border-left: 4px solid #ef4444; margin-bottom: 2.5rem; display: flex; align-items: center; gap: 1.25rem; padding: 1.25rem 2rem; max-width: 800px; margin-left: auto; margin-right: auto; background: #fef2f2;">
                <div style="width: 40px; height: 40px; background: #fee2e2; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <svg width="24" height="24" fill="none" stroke="#ef4444" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <div style="font-weight: 800; color: #991b1b; font-size: 1rem;">Oops, Pemesanan Gagal</div>
                    <div style="color: #b91c1c; font-size: 0.9rem; margin-top: 0.2rem;">{{ session('error') }}</div>
                </div>
            </div>
        @endif

        <div style="display: grid; grid-template-columns: minmax(0, 1.5fr) minmax(0, 1fr); gap: 2.5rem; align-items: start;" class="fade-up fade-up-1">
            
            {{-- FORM COLUMN --}}
            <div class="card card-lg" style="padding: 3rem 2.5rem; border: none; box-shadow: 0 20px 40px rgba(0,0,0,0.04), 0 1px 3px rgba(0,0,0,0.05); border-radius: 32px;">
                <form action="{{ route('booking.store') }}" method="POST">
                    @csrf
                    
                    {{-- STEP 1: JADWAL & LAPANGAN --}}
                    <div style="margin-bottom: 3rem;">
                        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
                            <div style="width: 32px; height: 32px; background: #4f46e5; color: white; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1rem; box-shadow: 0 4px 10px rgba(79,70,229,0.3);">1</div>
                            <h3 style="font-size: 1.25rem; font-weight: 800; color: #18181b;">Pilih Lapangan & Waktu</h3>
                        </div>
                        
                        <div style="margin-bottom: 1.5rem;">
                            <label class="cs-label" style="color: #4f46e5; font-size: 0.7rem;">Lapangan Tersedia</label>
                            <select name="field_id" class="cs-select" style="font-size: 1.05rem; padding: 1.1rem 1.25rem; font-weight: 600;" required>
                                <option value="">— Pilih Lapangan Bermain —</option>
                                @foreach($fields as $field)
                                    <option value="{{ $field->id }}" {{ request('field_id') == $field->id ? 'selected' : '' }}>
                                        {{ $field->name }} &nbsp;(Rp {{ number_format($field->price_per_hour,0,',','.') }} / jam)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem;">
                            <div>
                                <label class="cs-label" style="color: #4f46e5; font-size: 0.7rem;">Tanggal Main</label>
                                <div style="position: relative;">
                                    <input type="date" name="date" class="cs-input" style="padding-left: 2.8rem; font-weight: 600; font-size: 1rem;" value="{{ request('date', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}" required>
                                    <svg width="20" height="20" fill="none" stroke="#94a3b8" viewBox="0 0 24 24" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%);"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                            </div>
                            <div>
                                <label class="cs-label" style="color: #4f46e5; font-size: 0.7rem;">Jam Mulai</label>
                                <div style="position: relative;">
                                    <select name="start_hour" class="cs-select" style="padding-left: 2.8rem; font-weight: 600; font-size: 1rem;" required>
                                        @for($i = 6; $i <= 22; $i++)
                                            <option value="{{ $i }}" {{ request('hour') == $i ? 'selected' : '' }}>{{ sprintf('%02d:00', $i) }}</option>
                                        @endfor
                                    </select>
                                    <svg width="20" height="20" fill="none" stroke="#94a3b8" viewBox="0 0 24 24" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%);"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                            </div>
                            <div>
                                <label class="cs-label" style="color: #4f46e5; font-size: 0.7rem;">Durasi</label>
                                <div style="position: relative;">
                                    <select name="duration" class="cs-select" style="padding-left: 2.8rem; font-weight: 600; font-size: 1rem;" required>
                                        <option value="1">1 Jam</option><option value="2" selected>2 Jam</option><option value="3">3 Jam</option>
                                    </select>
                                    <svg width="20" height="20" fill="none" stroke="#94a3b8" viewBox="0 0 24 24" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%);"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div style="height: 1px; background: rgba(0,0,0,0.05); margin: 2rem 0;"></div>

                    {{-- STEP 2: ATRIBUT --}}
                    <div style="margin-bottom: 3rem;">
                        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
                            <div style="width: 32px; height: 32px; background: #06b6d4; color: white; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1rem; box-shadow: 0 4px 10px rgba(6,182,212,0.3);">2</div>
                            <div>
                                <h3 style="font-size: 1.25rem; font-weight: 800; color: #18181b;">Sewa Atribut (Opsional)</h3>
                                <p style="font-size: 0.8rem; color: #71717a; margin-top: 0.2rem;">Lengkapi permainan dengan atribut premium kami.</p>
                            </div>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem;">
                            @forelse($equipment as $item)
                                <div style="display: flex; align-items: center; justify-content: space-between; padding: 1.25rem; background: #f8fafc; border: 1px solid rgba(0,0,0,0.03); border-radius: 16px; transition: 0.3s;" onmouseover="this.style.background='#f1f5f9'; this.style.borderColor='rgba(79,70,229,0.1)'" onmouseout="this.style.background='#f8fafc'; this.style.borderColor='rgba(0,0,0,0.03)'">
                                    <div style="display: flex; align-items: center; gap: 1rem;">
                                        <div style="width: 44px; height: 44px; background: #fff; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">⚽</div>
                                        <div>
                                            <div style="font-weight: 800; color: #18181b; font-size: 0.95rem;">{{ $item->name }}</div>
                                            <div style="font-size: 0.8rem; font-weight: 700; color: #4f46e5;">Rp {{ number_format($item->price_per_unit,0,',','.') }}</div>
                                        </div>
                                    </div>
                                    <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 0.2rem;">
                                        <input type="number" name="equipment[{{ $item->id }}][qty]" value="0" min="0" max="{{ $item->stock }}" class="cs-input" style="width: 75px; padding: 0.4rem; text-align: center; border-radius: 10px; font-weight: 800; font-size: 1.1rem; color: #0f172a;">
                                        <span style="font-size: 0.65rem; color: #94a3b8; font-weight: 600;">Sisa: {{ $item->stock }}</span>
                                    </div>
                                </div>
                            @empty
                                <div style="grid-column: span 2; text-align: center; padding: 2rem; border: 2px dashed rgba(0,0,0,0.08); border-radius: 20px;">
                                    <p style="font-size: 0.9rem; color: #a1a1aa; font-weight: 500;">Tidak ada perlengkapan tambahan saat ini.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <div style="height: 1px; background: rgba(0,0,0,0.05); margin: 2rem 0;"></div>

                    {{-- STEP 3: PEMBAYARAN --}}
                    <div style="margin-bottom: 2rem;">
                        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
                            <div style="width: 32px; height: 32px; background: #f59e0b; color: white; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1rem; box-shadow: 0 4px 10px rgba(245,158,11,0.3);">3</div>
                            <h3 style="font-size: 1.25rem; font-weight: 800; color: #18181b;">Metode Pembayaran</h3>
                        </div>

                        <div id="pay-options" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem;">
                            <label style="cursor: pointer; height: 100%;" onclick="selectPayment(this)">
                                <input type="radio" name="payment_method" value="online" checked style="display: none;">
                                <div class="pay-opt" style="position: relative; height: 100%; padding: 1.5rem; border: 2px solid #4f46e5; border-radius: 20px; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); background: rgba(79,70,229,0.04); box-shadow: 0 8px 25px rgba(79,70,229,0.15); overflow: hidden;">
                                    <div style="position: absolute; top: -20px; right: -20px; width: 80px; height: 80px; background: rgba(79,70,229,0.1); border-radius: 50%; filter: blur(20px);"></div>
                                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                                        <div style="width: 48px; height: 48px; background: #fff; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">💳</div>
                                        <div class="check-icon" style="color: #4f46e5;">
                                            <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                                        </div>
                                    </div>
                                    <div style="font-weight: 800; font-size: 1.1rem; color: #18181b; margin-bottom: 0.25rem;">Gateway Otomatis</div>
                                    <div style="font-size: 0.8rem; color: #71717a; line-height: 1.5;">QRIS, Transfer Bank, GoPay, OVO, ShopeePay & lainnya. (Dikonfirmasi Instan)</div>
                                </div>
                            </label>
                            
                            <label style="cursor: pointer; height: 100%;" onclick="selectPayment(this)">
                                <input type="radio" name="payment_method" value="wallet" style="display: none;">
                                <div class="pay-opt" style="position: relative; height: 100%; padding: 1.5rem; border: 2px solid rgba(0,0,0,0.06); border-radius: 20px; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); background: #fff; overflow: hidden;">
                                    <div style="position: absolute; top: -20px; right: -20px; width: 80px; height: 80px; background: rgba(6,182,212,0.1); border-radius: 50%; filter: blur(20px);"></div>
                                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                                        <div style="width: 48px; height: 48px; background: #fff; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid rgba(0,0,0,0.03);">💰</div>
                                        <div class="check-icon" style="color: transparent; transition: 0.3s;">
                                            <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                                        </div>
                                    </div>
                                    <div style="font-weight: 800; font-size: 1.1rem; color: #18181b; margin-bottom: 0.25rem;">E-Wallet Akun</div>
                                    <div style="font-size: 0.8rem; color: #71717a; line-height: 1.5; margin-bottom: 0.75rem;">Potong saldo secara langsung tanpa biaya admin tambahan.</div>
                                    <div style="display: inline-block; padding: 0.35rem 0.75rem; background: #f1f5f9; color: #3f3f46; font-size: 0.8rem; font-weight: 800; border-radius: 8px;">
                                        Sisa: Rp {{ number_format(auth()->user()->balance, 0, ',', '.') }}
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                    
                    <script>
                        function selectPayment(label) {
                            document.querySelectorAll('#pay-options .pay-opt').forEach(el => { 
                                el.style.borderColor = 'rgba(0,0,0,0.06)'; 
                                el.style.background = '#fff'; 
                                el.style.boxShadow = 'none';
                                el.querySelector('.check-icon').style.color = 'transparent';
                            });
                            const opt = label.querySelector('.pay-opt'); 
                            opt.style.borderColor = '#4f46e5'; 
                            opt.style.background = 'rgba(79,70,229,0.04)';
                            opt.style.boxShadow = '0 8px 25px rgba(79,70,229,0.15)';
                            opt.querySelector('.check-icon').style.color = '#4f46e5';
                        }
                    </script>

                    <div style="margin-top: 2.5rem; display: flex; flex-direction: column; gap: 1rem;">
                        <button type="submit" class="btn-primary" style="width: 100%; padding: 1.25rem; font-size: 1.15rem; border-radius: 16px; justify-content: center;">
                            Selesaikan Pemesanan &rarr;
                        </button>
                        <div style="text-align: center; display: flex; align-items: center; justify-content: center; gap: 0.5rem; color: #71717a; font-size: 0.85rem;">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            Pembayaran Aman & Terenkripsi
                        </div>
                    </div>
                </form>
            </div>

            {{-- STICKY RIGHT COLUMN --}}
            <div style="display: flex; flex-direction: column; gap: 2rem; position: sticky; top: 100px;">
                
                {{-- Harga Banner --}}
                <div class="card" style="padding: 2rem; background: linear-gradient(135deg, #1e1b4b, #4f46e5); color: white; border: none; border-radius: 24px; box-shadow: 0 15px 30px rgba(79,70,229,0.3);">
                    <div style="font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; color: #a5b4fc; margin-bottom: 0.5rem;">Harga Mulai Dari</div>
                    <div style="font-size: 2.5rem; font-weight: 900; line-height: 1; margin-bottom: 1.5rem;">
                        @php
                            $minPrice = $fields->min('price_per_hour') ?? 800000;
                        @endphp
                        Rp {{ number_format($minPrice, 0, ',', '.') }}
                        <span style="font-size: 1rem; font-weight: 600; color: #a5b4fc;"> / Jam</span>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                        <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.9rem; color: #e0e7ff;">
                            <svg width="16" height="16" fill="none" stroke="#34d399" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Rumput Sintetis FIFA Quality
                        </div>
                        <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.9rem; color: #e0e7ff;">
                            <svg width="16" height="16" fill="none" stroke="#34d399" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Pencahayaan LED Standar
                        </div>
                        <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.9rem; color: #e0e7ff;">
                            <svg width="16" height="16" fill="none" stroke="#34d399" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Papan Skor Digital
                        </div>
                    </div>
                </div>

                {{-- Ketentuan Card --}}
                <div class="card" style="padding: 2rem; border-radius: 24px; background: #fff; border: 1px solid rgba(0,0,0,0.04); box-shadow: 0 10px 30px rgba(0,0,0,0.03);">
                    <h3 style="font-weight: 800; color: #18181b; margin-bottom: 1.5rem; font-size: 1.15rem; display: flex; align-items: center; gap: 0.5rem;">
                        <span style="background: rgba(245,158,11,0.1); color: #d97706; width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">⚡</span>
                        Aturan Penting
                    </h3>
                    <div style="display: flex; flex-direction: column; gap: 1.25rem;">
                        <div style="display: flex; align-items: flex-start; gap: 1rem;">
                            <div style="width: 40px; height: 40px; background: #f8fafc; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 1.25rem;">⏱</div>
                            <div>
                                <div style="font-weight: 800; font-size: 0.95rem; color: #18181b;">Batas Waktu Bayar</div>
                                <div style="font-size: 0.85rem; color: #71717a; margin-top: 0.2rem; line-height: 1.5;">Hanya diberikan waktu <strong>10 Menit</strong> setelah klik tombol konfirmasi pesanan.</div>
                            </div>
                        </div>
                        <div style="display: flex; align-items: flex-start; gap: 1rem;">
                            <div style="width: 40px; height: 40px; background: #f8fafc; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 1.25rem;">🛡</div>
                            <div>
                                <div style="font-weight: 800; font-size: 0.95rem; color: #18181b;">Kebijakan Refund</div>
                                <div style="font-size: 0.85rem; color: #71717a; margin-top: 0.2rem; line-height: 1.5;">Bisa dibatalkan dengan pengembalian saldo penuh maks <strong>H-3</strong> dari jadwal main.</div>
                            </div>
                        </div>
                        <div style="display: flex; align-items: flex-start; gap: 1rem;">
                            <div style="width: 40px; height: 40px; background: #f8fafc; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 1.25rem;">📅</div>
                            <div>
                                <div style="font-weight: 800; font-size: 0.95rem; color: #18181b;">Cek Jadwal Dulu</div>
                                <div style="font-size: 0.85rem; color: #71717a; margin-top: 0.2rem; line-height: 1.5;">Pastikan jam yang Anda pilih belum dipesan orang lain.</div>
                                <a href="{{ route('booking.schedule') }}" style="display: inline-block; margin-top: 0.5rem; font-size: 0.8rem; font-weight: 700; color: #4f46e5; text-decoration: none;">Lihat Ketersediaan Jadwal &rarr;</a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
