<x-app-layout>
    <div class="page-shell">
        <div style="max-width: 550px; margin: 0 auto;">
            <div class="page-header fade-up">
                <h1>Tambah Banner</h1>
                <p>Upload gambar promo, event, atau price list.</p>
            </div>
            <div class="card card-lg fade-up fade-up-1">
                <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div style="margin-bottom: 1rem;">
                        <label class="cs-label">Judul</label>
                        <input type="text" name="title" class="cs-input" placeholder="Contoh: Promo Akhir Pekan" required>
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <label class="cs-label">Subtitle (Opsional)</label>
                        <input type="text" name="subtitle" class="cs-input" placeholder="Keterangan singkat">
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <label class="cs-label">Tipe</label>
                        <select name="type" class="cs-select" required>
                            <option value="promo">Promo</option>
                            <option value="event">Event</option>
                            <option value="news">Berita</option>
                            <option value="pricelist">Price List</option>
                        </select>
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <label class="cs-label">Gambar Banner</label>
                        <input type="file" name="image" class="cs-input" accept="image/*" style="padding: 0.45rem;">
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <label class="cs-label">Urutan</label>
                        <input type="number" name="sort_order" class="cs-input" value="0" min="0">
                    </div>
                    <div style="margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.4rem;">
                        <input type="checkbox" name="is_active" id="is_active" checked style="accent-color: #059669;">
                        <label for="is_active" style="color: #64748b; font-size: 0.8rem;">Aktifkan banner</label>
                    </div>
                    <div style="display: flex; gap: 0.75rem;">
                        <a href="{{ route('admin.banners.index') }}" class="btn-outline-sm" style="flex: 1; text-align: center; padding: 0.6rem;">Batal</a>
                        <button type="submit" class="btn-primary" style="flex: 2;">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
