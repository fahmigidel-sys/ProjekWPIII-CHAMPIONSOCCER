<x-guest-layout>
    <h3 style="font-size: 1.5rem; font-weight: 800; margin-bottom: 0.25rem;">Buat Akun Baru</h3>
    <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 2rem;">Daftar untuk mulai memesan lapangan.</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="form-group">
            <label for="name">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Masukkan nama lengkap">
            @error('name') <div class="error-text">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="nama@email.com">
            @error('email') <div class="error-text">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Min. 8 karakter">
            @error('password') <div class="error-text">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Konfirmasi Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi password">
        </div>

        <button type="submit" class="btn-submit">Daftar Sekarang</button>

        <div style="text-align: center; margin-top: 1.25rem;">
            <a class="auth-link" href="{{ route('login') }}">Sudah punya akun? <span style="color: #10b981; font-weight: 600;">Masuk</span></a>
        </div>
    </form>
</x-guest-layout>
