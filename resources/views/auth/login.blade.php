<x-guest-layout>
    <h3 style="font-size: 1.5rem; font-weight: 800; margin-bottom: 0.25rem;">Masuk ke Akun</h3>
    <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 2rem;">Masukkan email dan password Anda untuk melanjutkan.</p>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@email.com">
            @error('email') <div class="error-text">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••">
            @error('password') <div class="error-text">{{ $message }}</div> @enderror
        </div>

        <div class="checkbox-wrap">
            <input id="remember_me" type="checkbox" name="remember">
            <span>Ingat saya</span>
        </div>

        <button type="submit" class="btn-submit">Masuk</button>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1.25rem;">
            @if (Route::has('password.request'))
                <a class="auth-link" href="{{ route('password.request') }}">Lupa password?</a>
            @endif
            <a class="auth-link" href="{{ route('register') }}">Belum punya akun? <span style="color: #10b981; font-weight: 600;">Daftar</span></a>
        </div>
    </form>
</x-guest-layout>
