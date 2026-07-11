<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Booking extends Model
{
    protected $fillable = [
        'user_id', 'field_id', 'start_time', 'end_time',
        'total_price', 'status', 'payment_method', 'payment_status',
        'expires_at', 'payment_code', 'midtrans_order_id', 'midtrans_token',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time'   => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function user()      { return $this->belongsTo(User::class); }
    public function field()     { return $this->belongsTo(Field::class); }
    public function equipment() {
        return $this->belongsToMany(Equipment::class, 'booking_equipment')
                    ->withPivot('quantity', 'subtotal')
                    ->withTimestamps();
    }

    // Apakah booking sudah kadaluarsa?
    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast() && $this->payment_status !== 'paid';
    }

    // Sisa waktu dalam detik
    public function secondsRemaining(): int
    {
        if (!$this->expires_at || $this->payment_status === 'paid') return 0;
        return max(0, now()->diffInSeconds($this->expires_at, false));
    }

    // Status label
    public function statusLabel(): string
    {
        if ($this->payment_status === 'paid') return 'Lunas';
        if ($this->isExpired()) return 'Kedaluwarsa';
        return 'Menunggu Bayar';
    }
}
