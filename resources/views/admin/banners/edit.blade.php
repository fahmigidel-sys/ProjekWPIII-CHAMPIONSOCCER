<x-app-layout>
    <div class="page-shell">
        <div style="max-width: 550px; margin: 0 auto;">
            <div class="page-header fade-up">
                <h1>Edit Banner</h1>
                <p>Perbarui informasi banner.</p>
            </div>
            <div class="card card-lg fade-up fade-up-1">
                @if($banner->image)
                    <div style="margin-bottom: 1rem; border-radius: 8px; overflow: hidden;">
                        <img src="{{ $banner->image }}" alt="{{ $banner->title }}" style="width: 100%; height: 160px; object-fit: cover;">
                    </div>
                @endif
                <form action="{{ route('admin.banners.update', $banner->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div style="margin-bottom: 1rem;">
                        <label class="cs-label">Judul</label>
                        <input type="text" name="title" class="cs-input" value="{{ $banner->title }}" required>
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <label class="cs-label">Subtitle</label>
                        <input type="text" name="subtitle" class="cs-input" value="{{ $banner->subtitle }}">
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <label class="cs-label">Tipe</label>
                        <select name="type" class="cs-select" required>
                            <option value="promo" {{ $banner->type === 'promo' ? 'selected' : '' }}>Promo</option>
                            <option value="event" {{ $banner->type === 'event' ? 'selected' : '' }}>Event</option>
                            <option value="news" {{ $banner->type === 'news' ? 'selected' : '' }}>Berita</option>
                            <option value="pricelist" {{ $banner->type === 'pricelist' ? 'selected' : '' }}>Price List</option>
                        </select>
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <label class="cs-label">Ganti Gambar (Opsional)</label>
                        <input type="file" name="image" class="cs-input" accept="image/*" style="padding: 0.45rem;">
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <label class="cs-label">Urutan</label>
                        <input type="number" name="sort_order" class="cs-input" value="{{ $banner->sort_order }}" min="0">
                    </div>
                    <div style="margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.4rem;">
                        <input type="checkbox" name="is_active" id="is_active" {{ $banner->is_active ? 'checked' : '' }} style="accent-color: #059669;">
                        <label for="is_active" style="color: #64748b; font-size: 0.8rem;">Aktifkan banner</label>
                    </div>
                    <div style="display: flex; gap: 0.75rem;">
                        <a href="{{ route('admin.banners.index') }}" class="btn-outline-sm" style="flex: 1; text-align: center; padding: 0.6rem;">Batal</a>
                        <button type="submit" class="btn-primary" style="flex: 2;">Perbarui</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
