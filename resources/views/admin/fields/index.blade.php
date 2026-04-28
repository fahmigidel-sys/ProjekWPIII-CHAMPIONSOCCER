<x-app-layout>
    <div class="page-shell">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;" class="fade-up">
            <div class="page-header" style="margin-bottom: 0;">
                <h1>Kelola Lapangan</h1>
                <p>Tambah, lihat, dan hapus daftar lapangan yang tersedia.</p>
            </div>
            <a href="{{ route('admin.fields.create') }}" class="btn-primary">+ Tambah Lapangan</a>
        </div>

        @if(session('success'))
            <div class="card fade-up" style="border-color: rgba(16,185,129,0.3); margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem;">
                <div style="width: 8px; height: 40px; background: #10b981; border-radius: 4px; flex-shrink: 0;"></div>
                <span style="font-weight: 600; color: #10b981;">{{ session('success') }}</span>
            </div>
        @endif

        @if($fields->count() > 0)
            <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                @foreach($fields as $field)
                    <div class="card fade-up" style="display: flex; justify-content: space-between; align-items: center; animation-delay: {{ $loop->index * 0.05 }}s;">
                        <div style="display: flex; align-items: center; gap: 1rem;">
                            <div style="width: 48px; height: 48px; background: rgba(16,185,129,0.08); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                <span style="font-size: 1.3rem;">🏟️</span>
                            </div>
                            <div>
                                <div style="font-weight: 700; color: #0f172a; font-size: 1rem;">{{ $field->name }}</div>
                                <div style="font-size: 0.8rem; color: #64748b;">{{ $field->description ?? 'Tidak ada deskripsi' }}</div>
                            </div>
                        </div>
                        <div style="display: flex; align-items: center; gap: 1.5rem;">
                            <div style="text-align: right;">
                                <div style="font-weight: 800; color: #10b981;">Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}</div>
                                <div style="font-size: 0.75rem; color: #64748b;">per jam</div>
                            </div>
                            <form action="{{ route('admin.fields.destroy', $field) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus lapangan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-outline-sm" style="border-color: rgba(248,113,113,0.3); color: #ef4444;">Hapus</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="card fade-up" style="text-align: center; padding: 4rem;">
                <p style="color: #475569; margin-bottom: 1rem;">Belum ada lapangan yang terdaftar.</p>
                <a href="{{ route('admin.fields.create') }}" class="btn-primary">+ Tambah Lapangan Pertama</a>
            </div>
        @endif
    </div>
</x-app-layout>
