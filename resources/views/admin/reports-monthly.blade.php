<x-app-layout>
    <div class="page-shell">
        <a href="{{ route('admin.reports') }}" style="display: inline-flex; align-items: center; gap: 0.3rem; color: #475569; text-decoration: none; font-size: 0.8rem; font-weight: 500; margin-bottom: 1.25rem; transition: color 0.2s;" onmouseover="this.style.color='#059669'" onmouseout="this.style.color='#475569'">
            ← Kembali ke Laporan
        </a>

        <div class="page-header fade-up">
            <h1>Pendapatan {{ $monthLabel }}</h1>
            <p>Detail transaksi lunas bulan ini.</p>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; margin-bottom: 1.5rem;" class="fade-up fade-up-1">
            <div class="card" style="text-align: center; padding: 1.25rem;">
                <div style="font-size: 1.5rem; font-weight: 800; color: #059669;">Rp {{ number_format($totalIncome, 0, ',', '.') }}</div>
                <div style="font-size: 0.7rem; color: #475569;">Total Pendapatan</div>
            </div>
            <div class="card" style="text-align: center; padding: 1.25rem;">
                <div style="font-size: 1.5rem; font-weight: 800; color: #10b981;">{{ $bookings->count() }}</div>
                <div style="font-size: 0.7rem; color: #475569;">Transaksi Lunas</div>
            </div>
        </div>

        <div class="card card-lg fade-up fade-up-2" style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 1px solid rgba(16,185,129,0.03);">
                        <th style="text-align: left; padding: 0.6rem; font-size: 0.6rem; font-weight: 600; color: #10b981; text-transform: uppercase;">#</th>
                        <th style="text-align: left; padding: 0.6rem; font-size: 0.6rem; font-weight: 600; color: #10b981; text-transform: uppercase;">Pelanggan</th>
                        <th style="text-align: left; padding: 0.6rem; font-size: 0.6rem; font-weight: 600; color: #10b981; text-transform: uppercase;">Lapangan</th>
                        <th style="text-align: left; padding: 0.6rem; font-size: 0.6rem; font-weight: 600; color: #10b981; text-transform: uppercase;">Jadwal</th>
                        <th style="text-align: left; padding: 0.6rem; font-size: 0.6rem; font-weight: 600; color: #10b981; text-transform: uppercase;">Rental</th>
                        <th style="text-align: right; padding: 0.6rem; font-size: 0.6rem; font-weight: 600; color: #10b981; text-transform: uppercase;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $i => $b)
                        <tr style="border-bottom: 1px solid rgba(16,185,129,0.03);">
                            <td style="padding: 0.6rem; color: #94a3b8; font-size: 0.75rem;">{{ $i + 1 }}</td>
                            <td style="padding: 0.6rem;">
                                <div style="font-weight: 600; color: #0f172a; font-size: 0.8rem;">{{ $b->user->name }}</div>
                                <div style="font-size: 0.65rem; color: #94a3b8;">{{ $b->created_at->format('d/m/Y H:i') }}</div>
                            </td>
                            <td style="padding: 0.6rem; color: #94a3b8; font-size: 0.8rem;">{{ $b->field->name }}</td>
                            <td style="padding: 0.6rem; font-size: 0.75rem; color: #94a3b8;">
                                {{ $b->start_time->format('d M') }}, {{ $b->start_time->format('H:i') }}—{{ $b->end_time->format('H:i') }}
                            </td>
                            <td style="padding: 0.6rem;">
                                @forelse($b->equipment as $eq)
                                    <div style="font-size: 0.7rem; color: #64748b;">{{ $eq->name }} x{{ $eq->pivot->quantity }}</div>
                                @empty
                                    <span style="font-size: 0.7rem; color: #0f172a;">—</span>
                                @endforelse
                            </td>
                            <td style="padding: 0.6rem; text-align: right; font-weight: 700; color: #059669; font-size: 0.8rem;">Rp {{ number_format($b->total_price,0,',','.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="padding: 2.5rem; text-align: center; color: #94a3b8;">Tidak ada transaksi.</td></tr>
                    @endforelse
                </tbody>
                @if($bookings->count() > 0)
                <tfoot>
                    <tr style="border-top: 1px solid rgba(5,150,105,0.15);">
                        <td colspan="5" style="padding: 0.75rem; text-align: right; font-weight: 600; color: #64748b; font-size: 0.8rem;">TOTAL</td>
                        <td style="padding: 0.75rem; text-align: right; font-weight: 800; color: #059669; font-size: 1rem;">Rp {{ number_format($totalIncome,0,',','.') }}</td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</x-app-layout>
