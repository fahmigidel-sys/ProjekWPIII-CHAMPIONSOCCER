<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\TopupRequest;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransController extends Controller
{
    protected $midtransService;

    public function __construct(MidtransService $midtransService)
    {
        $this->midtransService = $midtransService;
    }

    public function bookingPay(Request $request, $code)
    {
        $booking = Booking::where('payment_code', $code)->firstOrFail();

        if ((int)auth()->id() !== (int)$booking->user_id) {
            return redirect()->route('dashboard')->with('error', 'Akses tidak diizinkan.');
        }

        if ($booking->payment_status !== 'pending') {
            return redirect()->route('booking.detail', ['code' => $booking->payment_code])
                ->with('error', 'Booking ini sudah dibayar atau dibatalkan.');
        }

        // Cek expired
        if ($booking->expires_at && $booking->expires_at->isPast()) {
            $booking->update(['payment_status' => 'cancelled', 'status' => 'cancelled']);
            return redirect()->route('booking.index')
                ->with('error', 'Waktu pembayaran telah habis. Booking dibatalkan.');
        }

        $orderId = 'BKG-' . $booking->id . '-' . time();

        $customerDetails = [
            'first_name' => explode(' ', $booking->user->name)[0],
            'last_name'  => count(explode(' ', $booking->user->name)) > 1 ? explode(' ', $booking->user->name)[1] : '-',
            'email'      => $booking->user->email,
            'phone'      => '08000000000',
        ];

        $itemDetails = [[
            'id'       => 'LAPANGAN-' . $booking->field_id,
            'price'    => (int) $booking->total_price,
            'quantity' => 1,
            'name'     => 'Sewa Lapangan ' . $booking->field->name,
        ]];

        $snapToken = $this->midtransService->createSnapToken(
            $orderId, (int) $booking->total_price, $customerDetails, $itemDetails
        );

        if (!$snapToken) {
            Log::error('MidtransController: Gagal buat snap token untuk booking #' . $booking->id);
            return redirect()->route('booking.index')
                ->with('error', 'Gagal menghubungi sistem pembayaran. Coba lagi beberapa saat.');
        }

        $booking->update(['midtrans_order_id' => $orderId, 'midtrans_token' => $snapToken]);

        $clientKey = config('midtrans.client_key');
        $snapUrl   = config('midtrans.snap_url');

        return view('booking.pay', compact('booking', 'clientKey', 'snapUrl'));
    }

    public function bookingPaySuccess(Request $request, $code)
    {
        $booking = Booking::where('payment_code', $code)->firstOrFail();
        $this->midtransService->syncBookingStatus($booking);
        return redirect()->route('booking.detail', ['code' => $booking->payment_code])
            ->with('success', 'Pembayaran berhasil diproses! Silakan cek detail booking Anda.');
    }

    public function topupPay(Request $request)
    {
        $id = session('topup_pending_id');
        if (!$id) {
            return redirect()->route('wallet.index')->with('error', 'Sesi top up tidak ditemukan. Silakan ulangi.');
        }

        $topup = TopupRequest::findOrFail($id);

        if ((int)auth()->id() !== (int)$topup->user_id) {
            return redirect()->route('dashboard')->with('error', 'Akses tidak diizinkan.');
        }

        if ($topup->status !== 'pending') {
            return redirect()->route('wallet.index')->with('error', 'Top up ini sudah diproses.');
        }

        $orderId = 'TPX-' . $topup->id . '-' . time();

        $customerDetails = [
            'first_name' => explode(' ', $topup->user->name)[0],
            'last_name'  => count(explode(' ', $topup->user->name)) > 1 ? explode(' ', $topup->user->name)[1] : '-',
            'email'      => $topup->user->email,
            'phone'      => '08000000000',
        ];

        $itemDetails = [[
            'id'       => 'TOPUP-' . $topup->id,
            'price'    => (int) $topup->amount,
            'quantity' => 1,
            'name'     => 'Top Up Saldo E-Wallet SICHAMP',
        ]];

        $snapToken = $this->midtransService->createSnapToken(
            $orderId, (int) $topup->amount, $customerDetails, $itemDetails
        );

        if (!$snapToken) {
            return redirect()->route('wallet.index')
                ->with('error', 'Gagal menghubungi sistem pembayaran. Coba lagi.');
        }

        $topup->update(['midtrans_order_id' => $orderId, 'midtrans_token' => $snapToken]);

        // Simpan ID di session untuk halaman sukses
        session(['topup_paying_id' => $topup->id]);

        $clientKey = config('midtrans.client_key');
        $snapUrl   = config('midtrans.snap_url');

        return view('wallet.pay', compact('topup', 'clientKey', 'snapUrl'));
    }

    public function topupSuccess(Request $request)
    {
        $id = session('topup_paying_id') ?? session('topup_pending_id');
        if (!$id) {
            return redirect()->route('wallet.index')->with('info', 'Top up sedang diproses.');
        }
        $topup = TopupRequest::findOrFail($id);
        $this->midtransService->syncTopupStatus($topup);
        session()->forget(['topup_paying_id', 'topup_pending_id']);
        return redirect()->route('wallet.index')
            ->with('success', 'Top up berhasil diproses! Saldo akan segera ditambahkan.');
    }

    public function webhook(Request $request)
    {
        $result = $this->midtransService->handleWebhook($request->getContent());
        return response()->json(['success' => $result]);
    }

    public function embedProxy($token)
    {
        $clientKey = config('midtrans.client_key');
        $snapUrl   = config('midtrans.snap_url');
        return view('midtrans.embed', compact('token', 'clientKey', 'snapUrl'));
    }
}
