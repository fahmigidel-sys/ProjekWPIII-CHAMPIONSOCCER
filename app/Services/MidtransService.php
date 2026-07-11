<?php

namespace App\Services;

use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;
use Illuminate\Support\Facades\Log;
use App\Models\Booking;
use App\Models\TopupRequest;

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

    public function createSnapToken($orderId, $grossAmount, $customerDetails, $itemDetails = [])
    {
        $params = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => $grossAmount,
            ],
            'customer_details' => $customerDetails,
            'custom_expiry' => [
                'start_time' => date("Y-m-d H:i:s O", time()),
                'unit'       => 'minute',
                'duration'   => 60,
            ],
        ];

        if (!empty($itemDetails)) {
            $params['item_details'] = $itemDetails;
        }

        try {
            return Snap::getSnapToken($params);
        } catch (\Exception $e) {
            Log::error('Midtrans createSnapToken error: ' . $e->getMessage());
            return null;
        }
    }

    public function handleWebhook($json)
    {
        try {
            $notif = new Notification();

            $transactionStatus = $notif->transaction_status;
            $fraudStatus       = $notif->fraud_status ?? null;
            $orderId           = $notif->order_id;

            Log::info("Midtrans Webhook: order_id=$orderId status=$transactionStatus");

            $isPaid = ($transactionStatus === 'settlement')
                   || ($transactionStatus === 'capture' && $fraudStatus === 'accept');

            if (! $isPaid) {
                return true;
            }

            // ── Booking payment ───────────────────────────────────────────
            if (str_starts_with($orderId, 'BKG-')) {
                $booking = Booking::where('midtrans_order_id', $orderId)->first();
                if ($booking && $booking->payment_status === 'pending') {
                    $booking->update([
                        'payment_status' => 'paid',
                        'status'         => 'confirmed',
                    ]);
                    Log::info("Booking #{$booking->id} marked PAID via webhook.");
                }

            // ── Topup payment ─────────────────────────────────────────────
            } elseif (str_starts_with($orderId, 'TPX-')) {
                $topup = TopupRequest::where('midtrans_order_id', $orderId)->first();
                if ($topup && $topup->status === 'pending') {
                    $this->approveTopup($topup);
                }
            }

            return true;
        } catch (\Exception $e) {
            Log::error('Midtrans webhook error: ' . $e->getMessage());
            return false;
        }
    }

    public function syncBookingStatus(Booking $booking)
    {
        if ($booking->payment_status !== 'pending' || ! $booking->midtrans_order_id) {
            return;
        }

        try {
            $status = \Midtrans\Transaction::status($booking->midtrans_order_id);
            if ($status && in_array($status->transaction_status, ['capture', 'settlement'])) {
                $booking->update(['payment_status' => 'paid', 'status' => 'confirmed']);
            }
        } catch (\Exception $e) {
            Log::error('Midtrans syncBookingStatus error: ' . $e->getMessage());
        }
    }

    public function syncTopupStatus(TopupRequest $topup)
    {
        if ($topup->status !== 'pending' || ! $topup->midtrans_order_id) {
            return;
        }

        try {
            $status = \Midtrans\Transaction::status($topup->midtrans_order_id);
            if ($status && in_array($status->transaction_status, ['capture', 'settlement'])) {
                $this->approveTopup($topup);
            }
        } catch (\Exception $e) {
            Log::error('Midtrans syncTopupStatus error: ' . $e->getMessage());
        }
    }

    /**
     * Approve sebuah TopupRequest:
     * - tambah saldo user (sekaligus catat WalletTransaction)
     * - update status topup_request menjadi 'approved'
     */
    private function approveTopup(TopupRequest $topup): void
    {
        // Reload fresh untuk pastikan status masih pending
        $topup->refresh();
        if ($topup->status !== 'pending') {
            return;
        }

        // Tambah saldo & catat riwayat wallet
        $topup->user->topUp(
            (float) $topup->amount,
            'Top Up Saldo via Midtrans — Ref #' . $topup->midtrans_order_id
        );

        $topup->update([
            'status'       => 'approved',
            'admin_note'   => 'Dibayar otomatis via Midtrans',
            'processed_at' => now(),
        ]);

        Log::info("TopupRequest #{$topup->id} approved. Amount: {$topup->amount}");
    }
}
