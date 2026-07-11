<?php

namespace App\Http\Controllers;

use App\Models\Field;
use App\Models\Booking;
use App\Models\Equipment;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function index()
    {
        $fields = Field::all();
        $equipment = Equipment::where('stock', '>', 0)->get();
        return view('booking.index', compact('fields', 'equipment'));
    }

    public function schedule(Request $request)
    {
        $fields = Field::all();
        $selectedFieldId = $request->get('field_id', $fields->first()?->id);
        $month = $request->get('month', date('Y-m'));

        $startOfMonth = Carbon::parse($month . '-01')->startOfMonth();
        $endOfMonth = (clone $startOfMonth)->endOfMonth();

        $bookings = Booking::where('field_id', $selectedFieldId)
            ->where('start_time', '>=', $startOfMonth)
            ->where('end_time', '<=', $endOfMonth->copy()->addDay())
            ->get();

        // Build schedule data: for each day, for hours 6-22, check if booked
        $scheduleData = [];
        $currentDay = $startOfMonth->copy();
        while ($currentDay <= $endOfMonth) {
            $dayKey = $currentDay->format('Y-m-d');
            $scheduleData[$dayKey] = [];
            for ($h = 6; $h <= 22; $h++) {
                $slotStart = Carbon::parse($dayKey . ' ' . $h . ':00:00');
                $slotEnd = (clone $slotStart)->addHour();
                $isBooked = $bookings->first(function ($b) use ($slotStart, $slotEnd) {
                    return $b->start_time < $slotEnd && $b->end_time > $slotStart;
                });
                $scheduleData[$dayKey][$h] = $isBooked ? true : false;
            }
            $currentDay->addDay();
        }

        $prevMonth = $startOfMonth->copy()->subMonth()->format('Y-m');
        $nextMonth = $startOfMonth->copy()->addMonth()->format('Y-m');
        $monthLabel = $startOfMonth->translatedFormat('F Y');

        return view('booking.schedule', compact(
            'fields', 'selectedFieldId', 'month', 'scheduleData',
            'prevMonth', 'nextMonth', 'monthLabel'
        ));
    }

    public function priceList()
    {
        $fields = Field::all();
        $equipment = Equipment::where('stock', '>', 0)->get();
        return view('booking.pricelist', compact('fields', 'equipment'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'field_id'       => 'required|exists:fields,id',
            'date'           => 'required|date|after_or_equal:today',
            'start_hour'     => 'required|integer|min:6|max:22',
            'duration'       => 'required|integer|min:1|max:3',
            'payment_method' => 'required|in:online,wallet',
            'equipment'      => 'nullable|array',
            'equipment.*.id' => 'exists:equipment,id',
            'equipment.*.qty'=> 'integer|min:0',
        ]);

        $user = auth()->user();

        // Limitasi booking aktif
        $activeCount = $user->activeBookingsCount();
        if ($activeCount >= 2) {
            return back()->withInput()->with('error', 'Kamu memiliki ' . $activeCount . ' booking aktif. Selesaikan atau tunggu kedaluwarsa sebelum booking lagi.');
        }

        $field     = Field::find($request->field_id);
        $startHour = (int) $request->start_hour;
        $duration  = (int) $request->duration;
        $startTime = Carbon::parse($request->date . ' ' . str_pad($startHour, 2, '0', STR_PAD_LEFT) . ':00:00');
        $endTime   = (clone $startTime)->addHours($duration);

        // Overlap check (skip expired)
        $conflict = Booking::where('field_id', $request->field_id)
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime)
            ->where(function ($q) {
                $q->where('payment_status', 'paid')
                  ->orWhere(function ($q2) {
                      $q2->where('payment_status', '!=', 'paid')
                         ->where(function ($q3) {
                             $q3->whereNull('expires_at')
                                ->orWhere('expires_at', '>', now());
                         });
                  });
            })
            ->exists();

        if ($conflict) {
            return back()->withInput()->with('error', 'Jadwal sudah terisi! Silakan pilih waktu lain.');
        }

        $basePrice = $field->price_per_hour * $duration;
        $totalEquipmentPrice = 0;
        $selectedEquipment   = [];

        if ($request->has('equipment')) {
            foreach ($request->equipment as $eqId => $eqData) {
                if (isset($eqData['qty']) && $eqData['qty'] > 0) {
                    $item = Equipment::find($eqId);
                    if ($item && $item->stock >= $eqData['qty']) {
                        $subtotal = $item->price_per_unit * $eqData['qty'];
                        $totalEquipmentPrice += $subtotal;
                        $selectedEquipment[$eqId] = ['quantity' => $eqData['qty'], 'subtotal' => $subtotal];
                        $item->decrement('stock', $eqData['qty']);
                    }
                }
            }
        }

        $totalPrice    = $basePrice + $totalEquipmentPrice;
        $paymentMethod = $request->payment_method;
        $expiresMinutes = (int) env('BOOKING_EXPIRES_MINUTES', 10);
        $paymentCode   = 'CS' . strtoupper(substr(md5(uniqid()), 0, 8));

        // Wallet: langsung potong saldo
        if ($paymentMethod === 'wallet') {
            if ((float) $user->balance < $totalPrice) {
                return back()->withInput()->with('error', 'Saldo e-wallet tidak cukup. Saldo Anda: Rp ' . number_format($user->balance, 0, ',', '.'));
            }

            $booking = Booking::create([
                'user_id' => $user->id, 'field_id' => $request->field_id,
                'start_time' => $startTime, 'end_time' => $endTime,
                'total_price' => $totalPrice, 'status' => 'confirmed',
                'payment_method' => 'wallet', 'payment_status' => 'paid',
                'expires_at' => null, 'payment_code' => $paymentCode,
            ]);
            if (!empty($selectedEquipment)) $booking->equipment()->attach($selectedEquipment);
            $user->payFromBalance($totalPrice, $booking);

            return redirect()->route('booking.confirmation', ['code' => $booking->payment_code]);
        }

        // Online (Midtrans): buat booking pending, redirect ke payment
        $booking = Booking::create([
            'user_id' => $user->id, 'field_id' => $request->field_id,
            'start_time' => $startTime, 'end_time' => $endTime,
            'total_price' => $totalPrice, 'status' => 'confirmed',
            'payment_method' => 'online', 'payment_status' => 'pending',
            'expires_at' => now()->addMinutes($expiresMinutes),
            'payment_code' => $paymentCode,
        ]);
        if (!empty($selectedEquipment)) $booking->equipment()->attach($selectedEquipment);

        return redirect()->route('booking.pay', ['code' => $booking->payment_code]);
    }

    public function confirmation(Request $request, $code)
    {
        $booking = Booking::where('payment_code', $code)->firstOrFail();
        if ((int)$booking->user_id !== (int)auth()->id()) {
            return redirect()->route('dashboard')->with('error', 'Akses tidak diizinkan.');
        }
        $booking->load('field', 'equipment');
        return view('booking.confirmation', compact('booking'));
    }

    public function history(Request $request)
    {
        // Auto-cancel booking pending yang sudah melewati expires_at
        Booking::where('user_id', auth()->id())
            ->where('payment_status', 'pending')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->update([
                'payment_status' => 'expired',
                'status'         => 'cancelled',
            ]);

        $query = Booking::with('field', 'equipment')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc');

        $status = $request->query('status');

        if ($status === 'pending') {
            // Hanya tampilkan pending yang belum expired
            $query->where('payment_status', 'pending')
                  ->where(function ($q) {
                      $q->whereNull('expires_at')
                        ->orWhere('expires_at', '>', now());
                  });
        } elseif ($status === 'paid') {
            $query->where('payment_status', 'paid');
        } elseif ($status === 'cancelled') {
            $query->where(function ($q) {
                $q->where('status', 'cancelled')
                  ->orWhereIn('payment_status', ['expired', 'refunded', 'cancelled']);
            });
        }

        $bookings = $query->get();

        return view('booking.history', compact('bookings', 'status'));
    }

    public function detail(Request $request, $code)
    {
        $booking = Booking::where('payment_code', $code)->firstOrFail();
        if ((int)$booking->user_id !== (int)auth()->id()) {
            return redirect()->route('dashboard')->with('error', 'Akses tidak diizinkan.');
        }
        $booking->load('field', 'user', 'equipment');
        return view('booking.detail', compact('booking'));
    }

    public function reports()
    {
        $bookings = Booking::with('user', 'field', 'equipment')->orderBy('created_at', 'desc')->get();
        $totalRevenue = $bookings->where('payment_status', 'paid')->sum('total_price');
        $totalBookings = $bookings->count();

        // Monthly Income
        $monthlyIncome = Booking::where('payment_status', 'paid')
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, SUM(total_price) as income')
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->get();

        // Current month revenue
        $currentMonthRevenue = Booking::where('payment_status', 'paid')
            ->whereRaw('DATE_FORMAT(created_at, "%Y-%m") = ?', [date('Y-m')])
            ->sum('total_price');

        // Pending count
        $pendingCount = Booking::whereIn('payment_status', ['pending', 'unpaid'])->count();

        return view('admin.reports', compact('bookings', 'totalRevenue', 'totalBookings', 'monthlyIncome', 'currentMonthRevenue', 'pendingCount'));
    }

    public function markPaid(Booking $booking)
    {
        $booking->update([
            'payment_status' => 'paid',
            'status' => 'completed',
        ]);

        return redirect()->route('admin.reports')->with('success', 'Pembayaran untuk booking #BKG-' . str_pad($booking->id, 4, '0', STR_PAD_LEFT) . ' berhasil dikonfirmasi!');
    }

    public function monthlyDetail(Request $request)
    {
        $month = $request->query('month', now()->format('Y-m'));
        $bookings = Booking::with('user', 'field', 'equipment')
            ->where('payment_status', 'paid')
            ->whereRaw('DATE_FORMAT(created_at, "%Y-%m") = ?', [$month])
            ->orderBy('created_at', 'desc')
            ->get();

        $totalIncome = $bookings->sum('total_price');
        $monthLabel = Carbon::parse($month . '-01')->translatedFormat('F Y');

        return view('admin.reports-monthly', compact('bookings', 'totalIncome', 'month', 'monthLabel'));
    }

    // ─────────────────────────────────────────────────────
    // USER: Batalkan booking (maks 3 hari sebelum main)
    // ─────────────────────────────────────────────────────
    public function cancel(Request $request)
    {
        $booking = Booking::findOrFail($request->input('booking_id'));
        if ((int)$booking->user_id !== (int)auth()->id()) {
            return redirect()->route('dashboard')->with('error', 'Akses tidak diizinkan.');
        }

        // Hanya booking yang sudah paid yang bisa dibatalkan
        if ($booking->payment_status !== 'paid') {
            return back()->with('error', 'Hanya booking yang sudah dibayar yang dapat dibatalkan.');
        }

        // Sudah dibatalkan sebelumnya
        if ($booking->status === 'cancelled') {
            return back()->with('error', 'Booking ini sudah dibatalkan.');
        }

        // Cek syarat: minimal 3 hari sebelum tanggal main
        $daysUntilPlay = now()->startOfDay()->diffInDays(Carbon::parse($booking->start_time)->startOfDay(), false);
        if ($daysUntilPlay < 3) {
            return back()->with('error', 'Pembatalan hanya bisa dilakukan minimal 3 hari sebelum tanggal main. Sisa waktu: ' . max(0, $daysUntilPlay) . ' hari.');
        }

        // Refund ke e-wallet user
        $refundDesc = 'Refund pembatalan booking #BKG-' . str_pad($booking->id, 4, '0', STR_PAD_LEFT)
            . ' — ' . $booking->field->name
            . ' ' . Carbon::parse($booking->start_time)->format('d M Y');

        $booking->user->topUp((float) $booking->total_price, $refundDesc);

        // Kembalikan stok equipment
        foreach ($booking->equipment as $eq) {
            $eq->increment('stock', $eq->pivot->quantity);
        }

        // Update status booking
        $booking->update([
            'status'         => 'cancelled',
            'payment_status' => 'refunded',
        ]);

        return redirect()->route('booking.history')
            ->with('success', 'Booking berhasil dibatalkan. Refund sebesar Rp ' . number_format($booking->total_price, 0, ',', '.') . ' telah dikreditkan ke E-Wallet Anda.');
    }
}
