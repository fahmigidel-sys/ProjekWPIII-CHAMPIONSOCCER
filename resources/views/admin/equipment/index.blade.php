<x-app-layout>
    <div class="page-shell">
        <div class="page-header fade-up" style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h1>Kelola Atribut</h1>
                <p>Tambah dan atur stok alat olahraga untuk disewakan kepada pelanggan.</p>
            </div>
            <a href="{{ route('admin.equipment.create') }}" class="btn-primary">
                + Tambah Alat
            </a>
        </div>

        @if(session('success'))
            <div class="card fade-up" style="border-color: rgba(16,185,129,0.3); margin-bottom: 2rem; display: flex; align-items: center; gap: 0.75rem;">
                <div style="width: 8px; height: 40px; background: #10b981; border-radius: 4px; flex-shrink: 0;"></div>
                <span style="font-weight: 600; color: #10b981;">{{ session('success') }}</span>
            </div>
        @endif

        <div class="card card-lg fade-up fade-up-1" style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 1px solid rgba(16,185,129,0.03);">
                        <th style="text-align: left; padding: 1rem; font-size: 0.7rem; font-weight: 700; color: #10b981; text-transform: uppercase;">Nama Alat</th>
                        <th style="text-align: left; padding: 1rem; font-size: 0.7rem; font-weight: 700; color: #10b981; text-transform: uppercase;">Harga Sewa</th>
                        <th style="text-align: left; padding: 1rem; font-size: 0.7rem; font-weight: 700; color: #10b981; text-transform: uppercase;">Stok</th>
                        <th style="text-align: center; padding: 1rem; font-size: 0.7rem; font-weight: 700; color: #10b981; text-transform: uppercase;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($equipment as $item)
                        <tr style="border-bottom: 1px solid rgba(16,185,129,0.03);">
                            <td style="padding: 1rem;">
                                <div style="font-weight: 600; color: #0f172a; font-size: 0.95rem;">{{ $item->name }}</div>
                                @if($item->description)
                                    <div style="font-size: 0.8rem; color: #64748b;">{{ Str::limit($item->description, 50) }}</div>
                                @endif
                            </td>
                            <td style="padding: 1rem; font-weight: 700; color: #0f172a;">
                                Rp {{ number_format($item->price_per_unit, 0, ',', '.') }}
                            </td>
                            <td style="padding: 1rem;">
                                <span class="badge {{ $item->stock > 5 ? 'badge-green' : ($item->stock > 0 ? 'badge-yellow' : 'badge-red') }}">
                                    {{ $item->stock }} Tersedia
                                </span>
                            </td>
                            <td style="padding: 1rem; text-align: center;">
                                <div style="display: flex; gap: 0.5rem; justify-content: center;">
                                    <a href="{{ route('admin.equipment.edit', $item->id) }}" class="btn-outline-sm" style="padding: 0.4rem 0.8rem;">Edit</a>
                                    <form action="{{ route('admin.equipment.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus alat ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-outline-sm" style="padding: 0.4rem 0.8rem; color: #ef4444; border-color: rgba(248,113,113,0.2);">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="padding: 4rem; text-align: center; color: #475569;">
                                Belum ada atribut. Silakan tambahkan alat peminjaman.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
