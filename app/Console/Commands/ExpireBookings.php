<?php

namespace App\Console\Commands;

use App\Models\Booking;
use Illuminate\Console\Command;

class ExpireBookings extends Command
{
    protected $signature   = 'bookings:expire';
    protected $description = 'Tandai booking kadaluwarsa jika belum dibayar melewati batas waktu.';

    public function handle(): void
    {
        $expired = Booking::where('payment_status', '!=', 'paid')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->get();

        foreach ($expired as $booking) {
            // Kembalikan stok equipment
            foreach ($booking->equipment as $eq) {
                $eq->increment('stock', $eq->pivot->quantity);
            }

            $booking->update([
                'status'         => 'cancelled',
                'payment_status' => 'expired',
            ]);

            $this->info("Booking #{$booking->id} kedaluwarsa dan slot dibuka kembali.");
        }

        $this->info("Selesai: {$expired->count()} booking diproses.");
    }
}
