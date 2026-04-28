<x-app-layout>
    <div class="page-shell">
        <div style="max-width: 600px; margin: 0 auto;">
            <div class="page-header fade-up">
                <h1>Tambah Atribut</h1>
                <p>Masukkan detail alat olahraga baru.</p>
            </div>

            <div class="card card-lg fade-up fade-up-1">
                <form action="{{ route('admin.equipment.store') }}" method="POST">
                    @csrf
                    <div style="margin-bottom: 1.25rem;">
                        <label class="cs-label">Nama Alat</label>
                        <input type="text" name="name" class="cs-input" placeholder="Contoh: Sepatu Bola Nike" required>
                    </div>

                    <div style="margin-bottom: 1.25rem;">
                        <label class="cs-label">Harga Sewa (Rp)</label>
                        <input type="number" name="price_per_unit" class="cs-input" placeholder="Contoh: 20000" required>
                    </div>

                    <div style="margin-bottom: 1.25rem;">
                        <label class="cs-label">Jumlah Stok</label>
                        <input type="number" name="stock" class="cs-input" placeholder="Jumlah alat yang tersedia" required>
                    </div>

                    <div style="margin-bottom: 1.5rem;">
                        <label class="cs-label">Deskripsi (Opsional)</label>
                        <textarea name="description" class="cs-input" rows="4" style="padding: 1rem;" placeholder="Detail alat..."></textarea>
                    </div>

                    <div style="display: flex; gap: 1rem;">
                        <a href="{{ route('admin.equipment.index') }}" class="btn-outline" style="flex: 1; text-align: center;">Batal</a>
                        <button type="submit" class="btn-primary" style="flex: 2;">Simpan Alat</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
