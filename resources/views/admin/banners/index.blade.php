<x-app-layout>
    <div class="page-shell">
        <div class="page-header fade-up" style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h1>Kelola Banner</h1>
                <p>Atur konten promo, event, dan price list di dashboard.</p>
            </div>
            <a href="{{ route('admin.banners.create') }}" class="btn-primary">+ Tambah</a>
        </div>

        @if(session('success'))
            <div class="card fade-up" style="border-color: rgba(5,150,105,0.2); margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.6rem;">
                <div style="width: 4px; height: 32px; background: #059669; border-radius: 2px; flex-shrink: 0;"></div>
                <span style="font-weight: 600; color: #10b981; font-size: 0.85rem;">{{ session('success') }}</span>
            </div>
        @endif

        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1rem;" class="fade-up fade-up-1">
            @forelse($banners as $banner)
                <div class="card" style="overflow: hidden; padding: 0;">
                    @if($banner->image)
                        <div style="width: 100%; height: 160px; overflow: hidden;">
                            <img src="{{ $banner->image }}" alt="{{ $banner->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                    @else
                        <div style="width: 100%; height: 160px; background: rgba(5,150,105,0.05); display: flex; align-items: center; justify-content: center;">
                            <span style="font-size: 2rem;">🖼️</span>
                        </div>
                    @endif
                    <div style="padding: 1rem;">
                        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 0.4rem;">
                            <div>
                                <div style="font-weight: 600; color: #0f172a; font-size: 0.85rem;">{{ $banner->title }}</div>
                                @if($banner->subtitle)
                                    <div style="font-size: 0.72rem; color: #475569;">{{ $banner->subtitle }}</div>
                                @endif
                            </div>
                            <span class="badge {{ $banner->is_active ? 'badge-green' : 'badge-red' }}">{{ $banner->is_active ? 'Aktif' : 'Off' }}</span>
                        </div>
                        <div style="display: flex; gap: 0.4rem; margin-top: 0.6rem;">
                            <span class="badge badge-blue">{{ ucfirst($banner->type) }}</span>
                            <a href="{{ route('admin.banners.edit', $banner->id) }}" class="btn-outline-sm" style="padding: 0.2rem 0.5rem; font-size: 0.65rem;">Edit</a>
                            <form action="{{ route('admin.banners.destroy', $banner->id) }}" method="POST" style="display: inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-outline-sm" style="padding: 0.2rem 0.5rem; font-size: 0.65rem; color: #ef4444; border-color: rgba(248,113,113,0.15);">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="card" style="grid-column: span 2; text-align: center; padding: 3rem;">
                    <p style="color: #94a3b8;">Belum ada banner.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
