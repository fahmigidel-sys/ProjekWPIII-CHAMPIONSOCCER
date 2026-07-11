<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    /**
     * Redirect ke halaman login Google
     */
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle callback dari Google setelah login
     */
    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
        } catch (\Exception $e) {
            Log::error('Google OAuth callback error: ' . $e->getMessage());
            return redirect()->route('login')
                ->with('error', 'Login dengan Google gagal. Silakan coba lagi.');
        }

        // Cari user berdasarkan google_id
        $user = User::where('google_id', $googleUser->getId())->first();

        if (!$user) {
            // Cek apakah email sudah terdaftar (akun manual)
            $user = User::where('email', $googleUser->getEmail())->first();

            if ($user) {
                // Email sudah ada → hubungkan akun Google
                $user->update([
                    'google_id'     => $googleUser->getId(),
                    'google_avatar' => $googleUser->getAvatar(),
                ]);
            } else {
                // Buat akun baru dari Google
                $user = User::create([
                    'name'           => $googleUser->getName(),
                    'email'          => $googleUser->getEmail(),
                    'google_id'      => $googleUser->getId(),
                    'google_avatar'  => $googleUser->getAvatar(),
                    'password'       => null,
                    'role'           => 'user',
                    'balance'        => 0,
                    'email_verified_at' => now(),
                ]);
            }
        } else {
            // Update avatar setiap login (bisa berubah)
            $user->update(['google_avatar' => $googleUser->getAvatar()]);
        }

        Auth::login($user, true);

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Selamat datang, ' . $user->name . '! 👋');
    }
}
