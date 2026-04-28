<x-app-layout>
    <div class="page-shell">
        <div class="page-header fade-up">
            <h1>Daftar Harga</h1>
            <p>Harga sewa lapangan dan atribut olahraga.</p>
        </div>

        {{-- Field Prices --}}
        <div class="fade-up fade-up-1" style="margin-bottom: 2rem;">
            <h2 style="font-size: 1rem; font-weight: 700; color: #0f172a; margin-bottom: 1rem;">⚽ Harga Sewa Lapangan</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 1rem;">
                @foreach($fields as $field)
                    <div class="card" style="display: flex; flex-direction: column; gap: 1rem;">
                        <div style="display: flex; justify-content: space-between; align-items: start;">
                            <div>
                                <div style="font-weight: 700; color: #0f172a; font-size: 1.05rem;">{{ $field->name }}</div>
                                <div style="font-size: 0.78rem; color: #475569; margin-top: 0.2rem;">Lapangan Rumput Sintetis</div>
                            </div>
                            <span class="badge badge-green">Tersedia</span>
                        </div>
                        <div style="background: rgba(5,150,105,0.06); border: 1px solid rgba(5,150,105,0.1); border-radius: 8px; padding: 1rem; text-align: center;">
                            <div style="font-size: 1.75rem; font-weight: 900; color: #059669;">
                                Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}
                            </div>
                            <div style="font-size: 0.75rem; color: #475569; font-weight: 500;">per jam</div>
                        </div>
                        <a href="{{ route('booking.index', ['field_id' => $field->id]) }}" class="btn-primary" style="text-align: center; width: 100%;">
                            Pesan Sekarang
                        </a>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Equipment Prices --}}
        @if($equipment->count() > 0)
            <div class="fade-up fade-up-2">
                <h2 style="font-size: 1rem; font-weight: 700; color: #0f172a; margin-bottom: 1rem;">👟 Harga Sewa Atribut</h2>
                <div class="card card-lg" style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="border-bottom: 1px solid rgba(16,185,129,0.03);">
                                <th style="text-align: left; padding: 0.6rem; font-size: 0.65rem; font-weight: 600; color: #10b981; text-transform: uppercase;">Nama Alat</th>
                                <th style="text-align: center; padding: 0.6rem; font-size: 0.65rem; font-weight: 600; color: #10b981; text-transform: uppercase;">Stok</th>
                                <th style="text-align: right; padding: 0.6rem; font-size: 0.65rem; font-weight: 600; color: #10b981; text-transform: uppercase;">Harga / Unit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($equipment as $eq)
                                <tr style="border-bottom: 1px solid rgba(16,185,129,0.03);">
                                    <td style="padding: 0.75rem 0.6rem; font-weight: 600; color: #0f172a; font-size: 0.85rem;">{{ $eq->name }}</td>
                                    <td style="padding: 0.75rem 0.6rem; text-align: center;">
                                        <span class="badge {{ $eq->stock > 0 ? 'badge-green' : 'badge-red' }}">{{ $eq->stock }} unit</span>
                                    </td>
                                    <td style="padding: 0.75rem 0.6rem; text-align: right; font-weight: 700; color: #059669;">
                                        Rp {{ number_format($eq->price_per_unit, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
