<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role',
        'profile_photo', 'phone', 'balance',
        'google_id', 'google_avatar',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'balance'           => 'decimal:2',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function walletTransactions()
    {
        return $this->hasMany(WalletTransaction::class);
    }

    public function topupRequests()
    {
        return $this->hasMany(\App\Models\TopupRequest::class);
    }

    // Aktif booking (belum paid, belum expired)
    public function activeBookingsCount(): int
    {
        return $this->bookings()
            ->where('payment_status', '!=', 'paid')
            ->where(function($q) {
                $q->whereNull('expires_at')
                  ->orWhere('expires_at', '>', now());
            })
            ->count();
    }

    // Top-up saldo
    public function topUp(float $amount, string $description = 'Top Up Saldo'): WalletTransaction
    {
        $before = (float) $this->balance;
        $after  = $before + $amount;

        $this->update(['balance' => $after]);

        return $this->walletTransactions()->create([
            'type'           => 'topup',
            'amount'         => $amount,
            'balance_before' => $before,
            'balance_after'  => $after,
            'description'    => $description,
            'status'         => 'success',
        ]);
    }

    // Bayar dari saldo (return false jika saldo tidak cukup)
    public function payFromBalance(float $amount, Booking $booking): bool
    {
        if ((float) $this->balance < $amount) return false;

        $before = (float) $this->balance;
        $after  = $before - $amount;

        $this->update(['balance' => $after]);

        $this->walletTransactions()->create([
            'type'           => 'payment',
            'amount'         => $amount,
            'balance_before' => $before,
            'balance_after'  => $after,
            'description'    => 'Pembayaran Booking #BKG-' . str_pad($booking->id, 4, '0', STR_PAD_LEFT),
            'booking_id'     => $booking->id,
            'status'         => 'success',
        ]);

        return true;
    }
}
