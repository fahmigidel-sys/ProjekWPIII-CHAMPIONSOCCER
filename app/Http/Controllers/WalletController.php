<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TopupRequest;
use App\Models\User;

class WalletController extends Controller
{
    // ============================
    // USER
    // ============================

    public function index()
    {
        $user         = Auth::user();
        $transactions = $user->walletTransactions()
            ->with('booking')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $myTopupRequests = TopupRequest::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('wallet.index', compact('user', 'transactions', 'myTopupRequests'));
    }

    public function topupForm()
    {
        return view('wallet.topup', ['user' => Auth::user()]);
    }

    /**
     * User mengajukan permintaan top-up (status PENDING).
     * Admin harus approve sebelum saldo ditambah.
     */
    public function topup(Request $request)
    {
        $request->validate([
            'amount' => 'required|integer|min:10000|max:10000000',
        ]);

        $topup = TopupRequest::create([
            'user_id' => Auth::id(),
            'amount'  => $request->amount,
            'status'  => 'pending',
            'note'    => null, // akan diisi Midtrans order_id nanti
        ]);

        // Simpan ID ke session lalu arahkan ke halaman pembayaran
        session(['topup_pending_id' => $topup->id]);
        return redirect()->route('wallet.pay');
    }

    // ============================
    // ADMIN
    // ============================

    public function adminIndex()
    {
        $pendingRequests = TopupRequest::with('user')
            ->where('status', 'pending')
            ->orderBy('created_at', 'asc')
            ->get();

        $allRequests = TopupRequest::with('user', 'approver')
            ->orderBy('created_at', 'desc')
            ->paginate(30);

        $users = User::where('role', '!=', 'admin')->orderBy('name')->get();

        return view('admin.wallet', compact('pendingRequests', 'allRequests', 'users'));
    }

    /**
     * Admin approve top-up → saldo langsung ditambah + catat riwayat.
     */
    public function adminApprove(TopupRequest $topupRequest)
    {
        if (!$topupRequest->isPending()) {
            return back()->with('error', 'Permintaan ini sudah diproses.');
        }

        $user = $topupRequest->user;
        $user->topUp($topupRequest->amount, 'Top Up disetujui Admin — Rp ' . number_format($topupRequest->amount, 0, ',', '.'));

        $topupRequest->update([
            'status'       => 'approved',
            'approved_by'  => Auth::id(),
            'processed_at' => now(),
        ]);

        return back()->with('success', 'Top up Rp ' . number_format($topupRequest->amount, 0, ',', '.') . ' untuk ' . $user->name . ' berhasil disetujui.');
    }

    /**
     * Admin tolak top-up.
     */
    public function adminReject(Request $request, TopupRequest $topupRequest)
    {
        if (!$topupRequest->isPending()) {
            return back()->with('error', 'Permintaan ini sudah diproses.');
        }

        $topupRequest->update([
            'status'       => 'rejected',
            'approved_by'  => Auth::id(),
            'admin_note'   => $request->admin_note,
            'processed_at' => now(),
        ]);

        return back()->with('success', 'Permintaan top-up ditolak.');
    }

    /**
     * Admin tambah saldo manual langsung (tanpa request).
     */
    public function adminTopup(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount'  => 'required|integer|min:1000',
            'note'    => 'nullable|string|max:100',
        ]);

        $target = User::find($request->user_id);
        $target->topUp($request->amount, $request->note ?? 'Top Up Manual oleh Admin');

        return back()->with('success', 'Saldo ' . $target->name . ' berhasil ditambah Rp ' . number_format($request->amount, 0, ',', '.'));
    }
}
