<x-app-layout>
    <div class="page-shell">
        <div style="max-width: 620px; margin: 0 auto;">

            <div class="page-header fade-up">
                <h1>Pengaturan Profil</h1>
                <p>Kelola foto, informasi akun, dan keamanan Anda.</p>
            </div>

            @if(session('success'))
                <div class="card fade-up" style="border-color: rgba(16,185,129,0.15); margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem;">
                    <div style="width: 4px; height: 36px; background: #10b981; border-radius: 2px; flex-shrink: 0;"></div>
                    <span style="font-weight: 600; color: #10b981; font-size: 0.88rem;">{{ session('success') }}</span>
                </div>
            @endif

            {{-- Section 1: Foto Profil --}}
            <div class="card card-lg fade-up fade-up-1" style="margin-bottom: 1.25rem;">
                <h3 style="font-size: 0.9rem; font-weight: 700; color: #0f172a; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.5rem;">
                    <span style="color: #10b981;">📷</span> Foto Profil
                </h3>
                <div style="display: flex; align-items: center; gap: 1.5rem; flex-wrap: wrap; margin-bottom: 1.25rem;">
                    {{-- Avatar --}}
                    @if($user->profile_photo)
                        <img src="{{ $user->profile_photo }}" alt="Foto Profil"
                             style="width: 88px; height: 88px; border-radius: 50%; object-fit: cover; border: 3px solid rgba(16,185,129,0.25); flex-shrink: 0;">
                    @else
                        <div style="width: 88px; height: 88px; border-radius: 50%; background: linear-gradient(135deg, #10b981, #059669); display: flex; align-items: center; justify-content: center; font-size: 2rem; font-weight: 900; color: #f0fdf4; flex-shrink: 0;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif
                    <div>
                        <div style="font-weight: 600; color: #0f172a; font-size: 0.9rem;">{{ $user->name }}</div>
                        <div style="font-size: 0.78rem; color: #94a3b8; margin-top: 0.1rem;">{{ $user->isAdmin() ? 'Administrator' : 'Pelanggan' }}</div>
                    </div>
                </div>
                {{-- Upload --}}
                <form action="{{ route('profile.updatePhoto') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div style="margin-bottom: 0.75rem;">
                        <label class="cs-label">Upload Foto Baru (JPG, PNG, max 2MB)</label>
                        <input type="file" name="photo" accept="image/*" class="cs-input" style="padding: 0.5rem 0.75rem;" required>
                        @error('photo')
                            <span style="color: #ef4444; font-size: 0.75rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                        @enderror
                    </div>
                    <button type="submit" class="btn-primary" style="padding: 0.55rem 1.2rem; font-size: 0.82rem;">Upload Foto</button>
                </form>
                {{-- Hapus --}}
                @if($user->profile_photo)
                    <form action="{{ route('profile.removePhoto') }}" method="POST" style="margin-top: 0.75rem;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-outline-sm" style="font-size: 0.78rem; color: #ef4444; border-color: rgba(248,113,113,0.15);">
                            Hapus Foto
                        </button>
                    </form>
                @endif
            </div>

            {{-- Section 2: Informasi Akun --}}
            <div class="card card-lg fade-up fade-up-2" style="margin-bottom: 1.25rem;">
                <h3 style="font-size: 0.9rem; font-weight: 700; color: #0f172a; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.5rem;">
                    <span style="color: #10b981;">👤</span> Informasi Akun
                </h3>
                <form action="{{ route('profile.updateInfo') }}" method="POST">
                    @csrf @method('PUT')
                    <div style="margin-bottom: 1rem;">
                        <label class="cs-label">Nama Lengkap</label>
                        <input type="text" name="name" class="cs-input" value="{{ old('name', $user->name) }}" placeholder="Nama lengkap Anda" required>
                        @error('name')
                            <span style="color: #ef4444; font-size: 0.75rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <label class="cs-label">Email</label>
                        <input type="email" name="email" class="cs-input" value="{{ old('email', $user->email) }}" placeholder="email@contoh.com" required>
                        @error('email')
                            <span style="color: #ef4444; font-size: 0.75rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div style="margin-bottom: 1.5rem;">
                        <label class="cs-label">No. Telepon <span style="color: #94a3b8; font-weight: 400; text-transform: none; letter-spacing: 0;">(opsional)</span></label>
                        <input type="text" name="phone" class="cs-input" value="{{ old('phone', $user->phone) }}" placeholder="08xxxxxxxxxx">
                        @error('phone')
                            <span style="color: #ef4444; font-size: 0.75rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                        @enderror
                    </div>
                    <button type="submit" class="btn-primary" style="width: 100%;">Simpan Perubahan</button>
                </form>
            </div>

            {{-- Section 3: Ubah Password --}}
            <div class="card card-lg fade-up fade-up-3">
                <h3 style="font-size: 0.9rem; font-weight: 700; color: #0f172a; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.5rem;">
                    <span style="color: #10b981;">🔒</span> Ubah Password
                </h3>
                <form action="{{ route('profile.updatePassword') }}" method="POST">
                    @csrf @method('PUT')
                    <div style="margin-bottom: 1rem;">
                        <label class="cs-label">Password Saat Ini</label>
                        <input type="password" name="current_password" class="cs-input" placeholder="Masukkan password lama" required>
                        @error('current_password')
                            <span style="color: #ef4444; font-size: 0.75rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <label class="cs-label">Password Baru</label>
                        <input type="password" name="password" class="cs-input" placeholder="Minimal 6 karakter" required>
                        @error('password')
                            <span style="color: #ef4444; font-size: 0.75rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div style="margin-bottom: 1.5rem;">
                        <label class="cs-label">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" class="cs-input" placeholder="Ulangi password baru" required>
                    </div>
                    <button type="submit" class="btn-primary" style="width: 100%;">Ubah Password</button>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
