<x-app-layout>
    <div class="page-shell">
        <div class="page-header fade-up" style="text-align: center; max-width: 600px; margin: 0 auto 3rem auto;">
            <div style="display: inline-flex; align-items: center; justify-content: center; width: 64px; height: 64px; background: linear-gradient(135deg, rgba(6,182,212,0.1), rgba(79,70,229,0.1)); border-radius: 20px; margin-bottom: 1rem; box-shadow: 0 8px 20px rgba(6,182,212,0.1);">
                <svg width="32" height="32" fill="none" stroke="url(#gradPrice)" viewBox="0 0 24 24" stroke-width="2">
                    <defs>
                        <linearGradient id="gradPrice" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" style="stop-color:#06b6d4;stop-opacity:1" />
                            <stop offset="100%" style="stop-color:#4f46e5;stop-opacity:1" />
                        </linearGradient>
                    </defs>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h1 style="font-size: 2.5rem; letter-spacing: -1px; margin-bottom: 0.75rem;">Daftar Harga & Layanan</h1>
            <p style="font-size: 1.1rem; color: #71717a;">Informasi transparan mengenai tarif sewa lapangan dan kelengkapan bermain.</p>
        </div>

        {{-- Field Prices --}}
        <div class="fade-up fade-up-1" style="margin-bottom: 4rem;">
            <div style="display: flex; align-items: center; justify-content: center; gap: 1rem; margin-bottom: 2rem;">
                <div style="height: 1px; background: linear-gradient(90deg, transparent, rgba(79,70,229,0.2)); width: 50px;"></div>
                <h2 style="font-size: 1.2rem; font-weight: 800; color: #18181b; display: flex; align-items: center; gap: 0.5rem; margin: 0;">
                    <span style="background: rgba(79,70,229,0.1); padding: 0.4rem; border-radius: 8px;">⚽</span> Lapangan Utama
                </h2>
                <div style="height: 1px; background: linear-gradient(270deg, transparent, rgba(79,70,229,0.2)); width: 50px;"></div>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1.5rem; justify-content: center;">
                @foreach($fields as $field)
                    <div class="card" style="display: flex; flex-direction: column; padding: 2rem; border-radius: 24px; position: relative; overflow: hidden; border-top: 4px solid #4f46e5;">
                        <div style="position: absolute; top: -30px; right: -30px; width: 100px; height: 100px; background: rgba(79,70,229,0.05); border-radius: 50%;"></div>
                        
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.5rem; z-index: 1;">
                            <div>
                                <h3 style="font-weight: 900; color: #18181b; font-size: 1.25rem; margin-bottom: 0.2rem;">{{ $field->name }}</h3>
                                <div style="font-size: 0.85rem; color: #71717a;">Premium Mini Soccer</div>
                            </div>
                            <span class="badge badge-green" style="background: #e0e7ff; color: #4f46e5; border-color: rgba(79,70,229,0.2);">Tersedia</span>
                        </div>
                        
                        <div style="background: linear-gradient(135deg, #f8fafc, #f1f5f9); border: 1px solid rgba(0,0,0,0.03); border-radius: 16px; padding: 1.5rem; text-align: center; margin-bottom: 1.5rem; z-index: 1; box-shadow: inset 0 2px 10px rgba(0,0,0,0.02);">
                            <div style="display: flex; justify-content: center; align-items: flex-start;">
                                <span style="font-size: 1rem; font-weight: 700; color: #71717a; margin-top: 0.3rem;">Rp</span>
                                <span style="font-size: 2.5rem; font-weight: 900; color: #4f46e5; line-height: 1; margin: 0 0.2rem;">{{ number_format($field->price_per_hour, 0, ',', '.') }}</span>
                            </div>
                            <div style="font-size: 0.8rem; color: #71717a; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; margin-top: 0.5rem;">Per Jam / Sesi</div>
                        </div>

                        <ul style="list-style: none; padding: 0; margin: 0 0 2rem 0; display: flex; flex-direction: column; gap: 0.75rem; z-index: 1;">
                            <li style="display: flex; align-items: center; gap: 0.75rem; font-size: 0.9rem; color: #3f3f46;">
                                <svg width="18" height="18" fill="none" stroke="#06b6d4" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                Rumput Sintetis Standar FIFA
                            </li>
                            <li style="display: flex; align-items: center; gap: 0.75rem; font-size: 0.9rem; color: #3f3f46;">
                                <svg width="18" height="18" fill="none" stroke="#06b6d4" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                Pencahayaan LED Malam Hari
                            </li>
                            <li style="display: flex; align-items: center; gap: 0.75rem; font-size: 0.9rem; color: #3f3f46;">
                                <svg width="18" height="18" fill="none" stroke="#06b6d4" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                Bench Pemain & Wasit
                            </li>
                        </ul>

                        <div style="margin-top: auto; z-index: 1;">
                            <a href="{{ route('booking.index', ['field_id' => $field->id]) }}" class="btn-primary" style="text-align: center; width: 100%; justify-content: center; padding: 1rem; font-size: 1.05rem; border-radius: 12px;">
                                Pilih Jadwal Sekarang &rarr;
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Equipment Prices --}}
        @if($equipment->count() > 0)
            <div class="fade-up fade-up-2">
                <div style="display: flex; align-items: center; justify-content: center; gap: 1rem; margin-bottom: 1.5rem;">
                    <div style="height: 1px; background: linear-gradient(90deg, transparent, rgba(6,182,212,0.2)); width: 50px;"></div>
                    <h2 style="font-size: 1.2rem; font-weight: 800; color: #18181b; display: flex; align-items: center; gap: 0.5rem; margin: 0;">
                        <span style="background: rgba(6,182,212,0.1); padding: 0.4rem; border-radius: 8px;">👟</span> Harga Atribut Tambahan
                    </h2>
                    <div style="height: 1px; background: linear-gradient(270deg, transparent, rgba(6,182,212,0.2)); width: 50px;"></div>
                </div>

                <div class="card card-lg" style="padding: 1.5rem; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.02);">
                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: separate; border-spacing: 0;">
                            <thead>
                                <tr>
                                    <th style="text-align: left; padding: 1rem; font-size: 0.75rem; font-weight: 800; color: #4f46e5; text-transform: uppercase; letter-spacing: 1px; border-bottom: 2px solid rgba(79,70,229,0.1);">Nama Kelengkapan</th>
                                    <th style="text-align: center; padding: 1rem; font-size: 0.75rem; font-weight: 800; color: #4f46e5; text-transform: uppercase; letter-spacing: 1px; border-bottom: 2px solid rgba(79,70,229,0.1);">Status Stok</th>
                                    <th style="text-align: right; padding: 1rem; font-size: 0.75rem; font-weight: 800; color: #4f46e5; text-transform: uppercase; letter-spacing: 1px; border-bottom: 2px solid rgba(79,70,229,0.1);">Tarif Sewa (Per Sesi)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($equipment as $eq)
                                    <tr style="transition: 0.3s;" onmouseover="this.style.background='rgba(79,70,229,0.02)'" onmouseout="this.style.background='transparent'">
                                        <td style="padding: 1rem; border-bottom: 1px solid rgba(0,0,0,0.04);">
                                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                                <div style="width: 36px; height: 36px; background: rgba(6,182,212,0.1); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1rem;">⚽</div>
                                                <span style="font-weight: 700; color: #18181b; font-size: 0.95rem;">{{ $eq->name }}</span>
                                            </div>
                                        </td>
                                        <td style="padding: 1rem; text-align: center; border-bottom: 1px solid rgba(0,0,0,0.04);">
                                            <span class="badge" style="{{ $eq->stock > 0 ? 'background: #e0e7ff; color: #4f46e5; border: 1px solid rgba(79,70,229,0.2);' : 'background: #fee2e2; color: #ef4444; border: 1px solid rgba(239,68,68,0.2);' }}">
                                                {{ $eq->stock > 0 ? $eq->stock . ' Unit Tersedia' : 'Habis' }}
                                            </span>
                                        </td>
                                        <td style="padding: 1rem; text-align: right; border-bottom: 1px solid rgba(0,0,0,0.04);">
                                            <div style="font-weight: 800; color: #06b6d4; font-size: 1.1rem;">
                                                Rp {{ number_format($eq->price_per_unit, 0, ',', '.') }}
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
