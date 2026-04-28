<?php

namespace App\Services;

use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;
use App\Models\Booking;
use Carbon\Carbon;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey    = config('midtrans.server_key');
        Config::$clientKey    = config('midtrans.client_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized  = true;
        Config::$is3ds        = true;
    }

    /**
     * Buat Snap Token untuk booking.
     */
    public function createSnapToken(Booking $booking): array
    {
        $booking->load('user', 'field');

        $orderId = 'CS-' . $booking->id . '-' . time();

        $params = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => (int) $booking->total_price,
            ],
            'customer_details' => [
                'first_name' => $booking->user->name,
                'email'      => $booking->user->email,
                'phone'      => $booking->user->phone ?? '08000000000',
            ],
            'item_details' => [
                [
                    'id'       => 'field-' . $booking->field_id,
                    'price'    => (int) $booking->total_price,
                    'quantity' => 1,
                    'name'     => 'Sewa Lapangan ' . $booking->field->name . ' - ' . $booking->start_time->format('d/m/Y H:i'),
                ],
            ],
            'expiry' => [
                'unit'     => 'minutes',
                'duration' => (int) env('BOOKING_EXPIRES_MINUTES', 15),
            ],
            'enabled_payments' => [
                'qris', 'gopay', 'shopeepay', 'dana',
                'bca_va', 'bni_va', 'bri_va', 'permata_va',
                'other_va', 'indomaret', 'alfamart',
            ],
        ];

        $snapToken   = Snap::getSnapToken($params);
        $redirectUrl = Snap::createTransaction($params)->redirect_url ?? null;

        // Simpan ke booking
        $booking->update([
            'midtrans_order_id'    => $orderId,
            'midtrans_token'       => $snapToken,
            'midtrans_redirect_url'=> $redirectUrl,
            'expires_at'           => Carbon::now()->addMinutes((int) env('BOOKING_EXPIRES_MINUTES', 15)),
        ]);

        return [
            'snap_token'   => $snapToken,
            'redirect_url' => $redirectUrl,
            'order_id'     => $orderId,
        ];
    }

    /**
     * Handle webhook/notification dari Midtrans.
     */
    public function handleNotification(): array
    {
        $notif         = new Notification();
        $orderId       = $notif->order_id;
        $transStatus   = $notif->transaction_status;
        $fraudStatus   = $notif->fraud_status;
        $paymentType   = $notif->payment_type;

        // Cari booking berdasarkan midtrans_order_id
        $booking = Booking::where('midtrans_order_id', $orderId)->first();

        if (!$booking) {
            return ['status' => 'error', 'message' => 'Booking not found'];
        }

        // Tentukan status
        if ($transStatus === 'capture') {
            if ($fraudStatus === 'challenge') {
                $booking->update(['payment_status' => 'pending']);
            } elseif ($fraudStatus === 'accept') {
                $this->markPaid($booking, $paymentType);
            }
        } elseif ($transStatus === 'settlement') {
            $this->markPaid($booking, $paymentType);
        } elseif (in_array($transStatus, ['cancel', 'deny', 'expire'])) {
            $this->markExpired($booking);
        } elseif ($transStatus === 'pending') {
            $booking->update(['payment_status' => 'pending']);
        }

        return ['status' => 'ok', 'booking_id' => $booking->id, 'transaction_status' => $transStatus];
    }

    private function markPaid(Booking $booking, string $paymentType): void
    {
        $booking->update([
            'payment_status' => 'paid',
            'status'         => 'confirmed',
            'payment_method' => $paymentType,
            'expires_at'     => null,
        ]);
    }

    private function markExpired(Booking $booking): void
    {
        if ($booking->payment_status === 'paid') return;

        // Kembalikan stok equipment
        foreach ($booking->equipment as $eq) {
            $eq->increment('stock', $eq->pivot->quantity);
        }

        $booking->update([
            'status'         => 'cancelled',
            'payment_status' => 'expired',
        ]);
    }
}
