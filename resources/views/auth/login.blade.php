<x-guest-layout>
    <div style="animation: fadeUp 0.6s cubic-bezier(0.22, 1, 0.36, 1) 0.1s both;">
        <h3 style="font-size: 1.75rem; font-weight: 900; margin-bottom: 0.5rem; color: #18181b;">Selamat Datang Kembali 👋</h3>
        <p style="color: #64748b; font-size: 0.95rem; margin-bottom: 1.5rem;">Silakan masuk menggunakan email atau akun Google Anda.</p>

        <x-auth-session-status class="mb-4" :status="session('status')" />

        @if(session('success'))
            <div style="background:#dcfce7;border:1px solid #bbf7d0;color:#166534;border-radius:12px;padding:.85rem 1rem;margin-bottom:1.25rem;font-size:.9rem;font-weight:600;">
                ✅ {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div style="background:#fee2e2;border:1px solid #fecaca;color:#991b1b;border-radius:12px;padding:.85rem 1rem;margin-bottom:1.25rem;font-size:.9rem;font-weight:600;">
                ❌ {{ session('error') }}
            </div>
        @endif

        {{-- Tombol Login Google --}}
        <a href="{{ route('google.redirect') }}" id="btn-google-login"
           style="display:flex;align-items:center;justify-content:center;gap:.75rem;width:100%;padding:.9rem 1.5rem;background:#fff;border:2px solid #e2e8f0;border-radius:14px;font-family:'Plus Jakarta Sans',sans-serif;font-size:.95rem;font-weight:700;color:#1e293b;text-decoration:none;transition:all .2s ease;box-shadow:0 2px 8px rgba(0,0,0,0.06);margin-bottom:1.5rem;"
           onmouseover="this.style.borderColor='#4285F4';this.style.boxShadow='0 4px 16px rgba(66,133,244,0.2)';this.style.transform='translateY(-1px)'"
           onmouseout="this.style.borderColor='#e2e8f0';this.style.boxShadow='0 2px 8px rgba(0,0,0,0.06)';this.style.transform='none'">
            <svg width="20" height="20" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
            </svg>
            Lanjutkan dengan Google
        </a>

        {{-- Divider --}}
        <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.5rem;">
            <div style="flex:1;height:1px;background:#e2e8f0;"></div>
            <span style="color:#94a3b8;font-size:.8rem;font-weight:600;white-space:nowrap;">atau masuk dengan email</span>
            <div style="flex:1;height:1px;background:#e2e8f0;"></div>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label for="email">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/></svg>
                    Alamat Email
                </label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@email.com">
                @error('email') 
                    <div class="error-text">
                        <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ $message }}
                    </div> 
                @enderror
            </div>

            <div class="form-group">
                <label for="password">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    Password
                </label>
                <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••">
                @error('password') 
                    <div class="error-text">
                        <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ $message }}
                    </div> 
                @enderror
            </div>

            {{-- CAPTCHA SECTION --}}
            <div class="form-group" style="margin-top: 1.5rem;">
                <label for="captcha">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    Verifikasi Keamanan
                </label>
                <div class="captcha-box">
                    <div style="display: flex; flex-direction: column; gap: 0.2rem;">
                        <span style="font-size: 0.75rem; color: #64748b; font-weight: 700; text-transform: uppercase;">Selesaikan Penjumlahan</span>
                        <div class="captcha-math">{{ isset($num1) ? $num1 : rand(1,9) }} + {{ isset($num2) ? $num2 : rand(1,9) }} = ?</div>
                    </div>
                    <input id="captcha" type="number" name="captcha" required placeholder="Hasil" style="width: 100px; padding: 0.75rem; text-align: center; border: 2px solid rgba(0,0,0,0.05); border-radius: 10px; font-weight: 800; font-size: 1.25rem; font-family: 'Plus Jakarta Sans', sans-serif; outline: none; background: #fff;" onfocus="this.style.borderColor='#0891b2'" onblur="this.style.borderColor='rgba(0,0,0,0.05)'">
                </div>
                @error('captcha') 
                    <div class="error-text">
                        <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ $message }}
                    </div> 
                @enderror
            </div>

            <div class="checkbox-wrap">
                <input id="remember_me" type="checkbox" name="remember">
                <span for="remember_me">Ingat saya di perangkat ini</span>
            </div>

            <button type="submit" class="btn-submit">
                Masuk ke Dashboard
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </button>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid rgba(0,0,0,0.05);">
                @if (Route::has('password.request'))
                    <a class="auth-link" href="{{ route('password.request') }}">Lupa password?</a>
                @endif
                <a class="auth-link" href="{{ route('register') }}">Belum punya akun? <span style="color: #4f46e5; font-weight: 800;">Daftar Disini</span></a>
            </div>
        </form>
    </div>
</x-guest-layout>
