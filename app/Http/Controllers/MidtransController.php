<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\TopupRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class MidtransController extends Controller
{
    // ─────────────────────────────────────────────────────
    // TOP-UP: Buat Snap Token untuk top-up saldo
    // ─────────────────────────────────────────────────────
    public function topupPay(TopupRequest $topup)
    {
        if ($topup->user_id !== Auth::id()) abort(403);

        if (!$topup->isPending()) {
            return redirect()->route('wallet.index')
                ->with('info', 'Permintaan top-up ini sudah diproses.');
        }

        $orderId = 'TOPUP-' . $topup->id . '-' . time();

        $params = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => (int) $topup->amount,
            ],
            'customer_details' => [
                'first_name' => Auth::user()->name,
                'email'      => Auth::user()->email,
                'phone'      => Auth::user()->phone ?? '08000000000',
            ],
            'item_details' => [[
                'id'       => 'topup-' . $topup->id,
                'price'    => (int) $topup->amount,
                'quantity' => 1,
                'name'     => 'Top Up E-Wallet Champion Soccer',
            ]],
            'expiry' => ['unit' => 'minutes', 'duration' => 60],
            'enabled_payments' => [
                'qris', 'gopay', 'shopeepay', 'dana',
                'bca_va', 'bni_va', 'bri_va', 'permata_va', 'other_va',
            ],
            'callbacks' => [
                'finish' => route('wallet.success', $topup->id),
            ],
        ];

        try {
            $result = $this->callSnapApi($params);

            if (!$result || !isset($result['token'])) {
                Log::error('Midtrans Snap: response invalid', ['response' => $result]);
                return redirect()->route('wallet.index')
                    ->with('error', 'Response dari payment gateway tidak valid. Coba lagi.');
            }

            $topup->update(['note' => $orderId]);

            return view('wallet.pay', [
                'topup'     => $topup,
                'snapToken' => $result['token'],
                'clientKey' => config('midtrans.client_key'),
                'snapUrl'   => config('midtrans.snap_url'),
            ]);
        } catch (\Exception $e) {
            Log::error('Midtrans topup error: ' . $e->getMessage());
            return redirect()->route('wallet.index')
                ->with('error', 'Gagal menghubungi payment gateway: ' . $e->getMessage());
        }
    }

    // ─────────────────────────────────────────────────────
    // BOOKING: Buat Snap Token untuk pembayaran booking
    // ─────────────────────────────────────────────────────
    public function bookingPay(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) abort(403);

        if ($booking->payment_status === 'paid') {
            return redirect()->route('booking.confirmation', $booking->id)
                ->with('info', 'Booking ini sudah dibayar.');
        }

        // Cek expired
        if ($booking->expires_at && $booking->expires_at->isPast()) {
            return redirect()->route('booking.history')
                ->with('error', 'Waktu pembayaran sudah habis. Booking dibatalkan.');
        }

        $orderId = 'CS-' . $booking->id . '-' . time();
        $expiresMinutes = $booking->expires_at
            ? max(1, (int) now()->diffInMinutes($booking->expires_at, false))
            : 10;

        $items = [[
            'id'       => 'field-' . $booking->field_id,
            'price'    => (int) ($booking->field->price_per_hour * $booking->start_time->diffInHours($booking->end_time)),
            'quantity' => 1,
            'name'     => substr($booking->field->name . ' (' . $booking->start_time->format('H:i') . '-' . $booking->end_time->format('H:i') . ')', 0, 50),
        ]];

        // Equipment items
        foreach ($booking->equipment as $eq) {
            $items[] = [
                'id'       => 'eq-' . $eq->id,
                'price'    => (int) $eq->pivot->subtotal,
                'quantity' => 1,
                'name'     => substr($eq->name . ' x' . $eq->pivot->quantity, 0, 50),
            ];
        }

        $params = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => (int) $booking->total_price,
            ],
            'customer_details' => [
                'first_name' => Auth::user()->name,
                'email'      => Auth::user()->email,
                'phone'      => Auth::user()->phone ?? '08000000000',
            ],
            'item_details' => $items,
            'expiry' => ['unit' => 'minutes', 'duration' => $expiresMinutes],
            'enabled_payments' => [
                'qris', 'gopay', 'shopeepay', 'dana',
                'bca_va', 'bni_va', 'bri_va', 'permata_va', 'other_va',
            ],
            'callbacks' => [
                'finish' => route('booking.paySuccess', $booking->id),
            ],
        ];

        try {
            $result = $this->callSnapApi($params);

            if (!$result || !isset($result['token'])) {
                Log::error('Midtrans Booking Snap: response invalid', ['response' => $result]);
                return redirect()->route('booking.history')
                    ->with('error', 'Gagal menghubungi payment gateway. Coba lagi.');
            }

            $booking->update(['midtrans_order_id' => $orderId, 'midtrans_token' => $result['token']]);

            return view('booking.pay', [
                'booking'   => $booking->load('field', 'equipment'),
                'snapToken' => $result['token'],
                'clientKey' => config('midtrans.client_key'),
                'snapUrl'   => config('midtrans.snap_url'),
            ]);
        } catch (\Exception $e) {
            Log::error('Midtrans booking error: ' . $e->getMessage());
            return redirect()->route('booking.history')
                ->with('error', 'Gagal menghubungi payment gateway: ' . $e->getMessage());
        }
    }

    public function bookingPaySuccess(Booking $booking)
    {
        return redirect()->route('booking.confirmation', $booking->id)
            ->with('success', 'Pembayaran sedang diverifikasi. Status akan otomatis diperbarui.');
    }

    // ─────────────────────────────────────────────────────
    // WEBHOOK dari Midtrans
    // ─────────────────────────────────────────────────────
    public function webhook(Request $request)
    {
        $payload = $request->all();
        $orderId     = $payload['order_id'] ?? '';
        $transStatus = $payload['transaction_status'] ?? '';
        $fraudStatus = $payload['fraud_status'] ?? null;

        // Verifikasi signature
        $serverKey  = config('midtrans.server_key');
        $signatureKey = $payload['signature_key'] ?? '';
        $statusCode   = $payload['status_code'] ?? '';
        $grossAmount  = $payload['gross_amount'] ?? '';
        $expectedSig  = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        if ($signatureKey !== $expectedSig) {
            Log::warning('Midtrans webhook: invalid signature', ['order_id' => $orderId]);
            return response()->json(['status' => 'invalid signature'], 403);
        }

        Log::info('Midtrans Webhook OK', ['order_id' => $orderId, 'status' => $transStatus]);

        if (str_starts_with($orderId, 'TOPUP-')) {
            $this->handleTopupWebhook($orderId, $transStatus, $fraudStatus);
        } elseif (str_starts_with($orderId, 'CS-')) {
            $this->handleBookingWebhook($orderId, $transStatus, $fraudStatus, $payload['payment_type'] ?? '');
        }

        return response()->json(['status' => 'ok']);
    }

    // ─────────────────────────────────────────────────────
    // Panggil Midtrans Snap API langsung pakai HTTP client
    // (bypass library yang bermasalah SSL di Windows)
    // ─────────────────────────────────────────────────────
    private function callSnapApi(array $params): ?array
    {
        $isProduction = config('midtrans.is_production');
        $serverKey    = config('midtrans.server_key');

        $url = $isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $response = Http::withoutVerifying()
            ->withHeaders([
                'Content-Type'  => 'application/json',
                'Accept'        => 'application/json',
                'Authorization' => 'Basic ' . base64_encode($serverKey . ':'),
            ])
            ->timeout(30)
            ->post($url, $params);

        if ($response->successful()) {
            return $response->json();
        }

        Log::error('Midtrans API Error', [
            'status' => $response->status(),
            'body'   => $response->body(),
        ]);

        throw new \Exception('Midtrans API: ' . $response->status() . ' - ' . $response->body());
    }

    // ─────────────────────────────────────────────────────
    private function handleTopupWebhook(string $orderId, string $transStatus, ?string $fraudStatus): void
    {
        $topup = TopupRequest::where('note', $orderId)->first();
        if (!$topup || !$topup->isPending()) return;

        $isPaid = ($transStatus === 'settlement')
            || ($transStatus === 'capture' && $fraudStatus === 'accept');

        if ($isPaid) {
            $topup->user->topUp(
                (float) $topup->amount,
                'Top Up via Midtrans — Rp ' . number_format($topup->amount, 0, ',', '.') . ' (Auto)'
            );
            $topup->update([
                'status'       => 'approved',
                'approved_by'  => null,
                'admin_note'   => 'Otomatis disetujui via Payment Gateway (' . $orderId . ')',
                'processed_at' => now(),
            ]);
            Log::info('Topup approved via webhook', ['topup_id' => $topup->id]);
        } elseif (in_array($transStatus, ['cancel', 'deny', 'expire'])) {
            $topup->update([
                'status'       => 'rejected',
                'admin_note'   => 'Otomatis ditolak: transaksi ' . $transStatus,
                'processed_at' => now(),
            ]);
        }
    }

    private function handleBookingWebhook(string $orderId, string $transStatus, ?string $fraudStatus, string $paymentType): void
    {
        $booking = Booking::where('midtrans_order_id', $orderId)->first();
        if (!$booking) return;

        $isPaid = ($transStatus === 'settlement')
            || ($transStatus === 'capture' && $fraudStatus === 'accept');

        if ($isPaid && $booking->payment_status !== 'paid') {
            $booking->update([
                'payment_status' => 'paid',
                'status'         => 'confirmed',
                'payment_method' => $paymentType,
                'expires_at'     => null,
            ]);
        } elseif (in_array($transStatus, ['cancel', 'deny', 'expire']) && $booking->payment_status !== 'paid') {
            foreach ($booking->equipment as $eq) {
                $eq->increment('stock', $eq->pivot->quantity);
            }
            $booking->update(['status' => 'cancelled', 'payment_status' => 'expired']);
        }
    }
}
