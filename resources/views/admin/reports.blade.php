<x-app-layout>
    <div class="page-shell">
        <div class="page-header fade-up">
            <h1>Laporan & Pendapatan</h1>
            <p>Pantau transaksi dan pendapatan lapangan.</p>
        </div>

        @if(session('success'))
            <div class="card fade-up" style="border-color: rgba(5,150,105,0.2); margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.6rem;">
                <div style="width: 4px; height: 32px; background: #059669; border-radius: 2px; flex-shrink: 0;"></div>
                <span style="font-weight: 600; color: #10b981; font-size: 0.85rem;">{{ session('success') }}</span>
            </div>
        @endif

        {{-- Stats --}}
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 0.75rem; margin-bottom: 1.5rem;" class="fade-up fade-up-1">
            <div class="card" style="text-align: center; padding: 1rem;">
                <div style="font-size: 1.5rem; font-weight: 800; color: #059669;">{{ $totalBookings }}</div>
                <div style="font-size: 0.65rem; color: #475569; font-weight: 500;">Total Booking</div>
            </div>
            <div class="card" style="text-align: center; padding: 1rem;">
                <div style="font-size: 1.5rem; font-weight: 800; color: #10b981;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                <div style="font-size: 0.65rem; color: #475569; font-weight: 500;">Pendapatan Masuk</div>
            </div>
            <div class="card" style="text-align: center; padding: 1rem;">
                <div style="font-size: 1.5rem; font-weight: 800; color: #059669;">Rp {{ number_format($currentMonthRevenue, 0, ',', '.') }}</div>
                <div style="font-size: 0.65rem; color: #475569; font-weight: 500;">Bulan Ini</div>
            </div>
            <div class="card" style="text-align: center; padding: 1rem;">
                <div style="font-size: 1.5rem; font-weight: 800; color: #f59e0b;">{{ $pendingCount }}</div>
                <div style="font-size: 0.65rem; color: #475569; font-weight: 500;">Pending</div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1rem;" class="fade-up fade-up-2">
            {{-- Transactions --}}
            <div class="card card-lg" style="overflow-x: auto;">
                <h3 style="font-weight: 700; color: #0f172a; margin-bottom: 1rem; font-size: 0.95rem;">Semua Transaksi</h3>
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 1px solid rgba(16,185,129,0.03);">
                            <th style="text-align: left; padding: 0.5rem; font-size: 0.6rem; font-weight: 600; color: #10b981; text-transform: uppercase;">Booking</th>
                            <th style="text-align: left; padding: 0.5rem; font-size: 0.6rem; font-weight: 600; color: #10b981; text-transform: uppercase;">Pelanggan</th>
                            <th style="text-align: left; padding: 0.5rem; font-size: 0.6rem; font-weight: 600; color: #10b981; text-transform: uppercase;">Lapangan</th>
                            <th style="text-align: right; padding: 0.5rem; font-size: 0.6rem; font-weight: 600; color: #10b981; text-transform: uppercase;">Total</th>
                            <th style="text-align: center; padding: 0.5rem; font-size: 0.6rem; font-weight: 600; color: #10b981; text-transform: uppercase;">Status</th>
                            <th style="text-align: center; padding: 0.5rem; font-size: 0.6rem; font-weight: 600; color: #10b981; text-transform: uppercase;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                            <tr style="border-bottom: 1px solid rgba(16,185,129,0.03);">
                                <td style="padding: 0.6rem 0.5rem;">
                                    <div style="font-weight: 600; color: #0f172a; font-size: 0.8rem;">#BKG-{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</div>
                                    <div style="font-size: 0.65rem; color: #94a3b8;">{{ $booking->start_time->format('d/m/Y H:i') }}</div>
                                </td>
                                <td style="padding: 0.6rem 0.5rem; color: #94a3b8; font-size: 0.8rem;">{{ $booking->user->name }}</td>
                                <td style="padding: 0.6rem 0.5rem; color: #94a3b8; font-size: 0.8rem;">{{ $booking->field->name }}</td>
                                <td style="padding: 0.6rem 0.5rem; text-align: right; font-weight: 700; color: #059669; font-size: 0.8rem;">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                                <td style="padding: 0.6rem 0.5rem; text-align: center;">
                                    @if($booking->payment_status === 'paid')
                                        <span class="badge badge-green">Lunas</span>
                                    @elseif(in_array($booking->payment_status, ['cancelled', 'expired', 'refunded']) || $booking->status === 'cancelled')
                                        <span class="badge badge-red">Gagal / Batal</span>
                                    @else
                                        <span class="badge badge-yellow">Pending</span>
                                    @endif
                                </td>
                                <td style="padding: 0.6rem 0.5rem; text-align: center;">
                                    @if($booking->payment_status === 'paid' || in_array($booking->payment_status, ['cancelled', 'expired', 'refunded']) || $booking->status === 'cancelled')
                                        <span style="font-size: 0.65rem; color: #94a3b8;">—</span>
                                    @else
                                        <form action="{{ route('admin.booking.markPaid', $booking->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" style="background: #059669; color: #0f172a; border: none; padding: 0.3rem 0.7rem; border-radius: 6px; font-size: 0.7rem; font-weight: 700; cursor: pointer; font-family: 'Outfit', sans-serif; transition: background 0.2s;" onmouseover="this.style.background='#047857'" onmouseout="this.style.background='#059669'">Selesaikan</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" style="padding: 2rem; text-align: center; color: #94a3b8;">Belum ada transaksi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Monthly Sidebar --}}
            <div class="card card-lg">
                <h3 style="font-weight: 700; color: #0f172a; margin-bottom: 1rem; font-size: 0.95rem;">Pendapatan Bulanan</h3>
                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                    @foreach($monthlyIncome as $mi)
                        <a href="{{ route('admin.reports.monthly', ['month' => $mi->month]) }}" style="display: flex; justify-content: space-between; align-items: center; padding: 0.65rem; background: rgba(16,185,129,0.03); border-radius: 8px; border-left: 3px solid #059669; text-decoration: none; transition: all 0.2s;" onmouseover="this.style.background='rgba(5,150,105,0.06)'" onmouseout="this.style.background='rgba(16,185,129,0.03)'">
                            <div>
                                <div style="font-weight: 600; color: #0f172a; font-size: 0.8rem;">{{ \Carbon\Carbon::parse($mi->month)->format('F Y') }}</div>
                                <div style="font-size: 0.65rem; color: #94a3b8;">Klik untuk detail →</div>
                            </div>
                            <div style="font-weight: 700; color: #059669; font-size: 0.82rem;">Rp {{ number_format($mi->income, 0, ',', '.') }}</div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
