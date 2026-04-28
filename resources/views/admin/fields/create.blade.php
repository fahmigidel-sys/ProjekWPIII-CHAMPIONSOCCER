<x-app-layout>
    <div class="page-shell">
        <div class="page-header fade-up">
            <h1>Tambah Lapangan Baru</h1>
            <p>Isi informasi lapangan yang akan didaftarkan.</p>
        </div>

        <div class="card card-lg fade-up fade-up-1" style="max-width: 600px;">
            <form action="{{ route('admin.fields.store') }}" method="POST">
                @csrf
                <div style="margin-bottom: 1.25rem;">
                    <label class="cs-label">Nama Lapangan</label>
                    <input type="text" name="name" class="cs-input" required placeholder="Contoh: Lapangan A (Sintetis)">
                </div>
                <div style="margin-bottom: 1.25rem;">
                    <label class="cs-label">Harga Sewa / Jam (Rp)</label>
                    <input type="number" name="price_per_hour" class="cs-input" required placeholder="150000">
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label class="cs-label">Deskripsi</label>
                    <input type="text" name="description" class="cs-input" placeholder="Rumput sintetis, lampu penerangan malam...">
                </div>
                <div style="display: flex; gap: 0.75rem;">
                    <button type="submit" class="btn-primary">Simpan Lapangan</button>
                    <a href="{{ route('admin.fields.index') }}" class="btn-outline-sm" style="padding: 0.65rem 1.2rem;">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
