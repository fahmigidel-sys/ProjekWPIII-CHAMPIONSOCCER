<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FieldController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\Auth\GoogleAuthController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () { return view('welcome'); });

// ── Google OAuth ───────────────────────────────────────────────────────
Route::get('/auth/google',          [GoogleAuthController::class, 'redirect'])->name('google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('google.callback');


// ── Dashboard ──────────────────────────────────────────────────────────
Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->isAdmin()) {
        $totalBookings  = \App\Models\Booking::count();
        $totalRevenue   = (float) \App\Models\Booking::where('payment_status','paid')->sum('total_price');
        $pendingCount   = \App\Models\Booking::whereIn('payment_status',['pending','unpaid'])
                            ->where(function($q){ $q->whereNull('expires_at')->orWhere('expires_at','>',now()); })->count();
        $totalUsers     = \App\Models\User::where('role','!=','admin')->count();
        $totalFields    = \App\Models\Field::count();
        $totalEquipment = \App\Models\Equipment::count();
        $todayRevenue   = (float) \App\Models\Booking::where('payment_status','paid')
                            ->whereDate('created_at', today())->sum('total_price');
        $todayBookings  = \App\Models\Booking::whereDate('created_at', today())->count();

        // Chart 6 bulan — pendapatan & jumlah booking
        $chartData = collect(range(5, 0))->map(function ($i) {
            $m = now()->subMonths($i);
            return [
                'label'   => $m->translatedFormat('M'),
                'revenue' => (float) \App\Models\Booking::where('payment_status','paid')
                                ->whereYear('created_at',$m->year)->whereMonth('created_at',$m->month)
                                ->sum('total_price'),
                'count'   => (int) \App\Models\Booking::whereYear('created_at',$m->year)
                                ->whereMonth('created_at',$m->month)->count(),
            ];
        });

        // Distribusi metode pembayaran
        $paymentDist = \App\Models\Booking::where('payment_status','paid')
            ->selectRaw('payment_method, COUNT(*) as total')
            ->groupBy('payment_method')->pluck('total','payment_method');

        // Status distribusi
        $statusDist = \App\Models\Booking::selectRaw('payment_status, COUNT(*) as total')
            ->groupBy('payment_status')->pluck('total','payment_status');

        // Top lapangan
        $topFields = \App\Models\Field::withCount('bookings')
            ->orderByDesc('bookings_count')->take(5)->get();


        return view('dashboard', compact(
            'totalBookings','totalRevenue','pendingCount','totalUsers',
            'totalFields','totalEquipment','todayRevenue','todayBookings',
            'chartData','paymentDist','statusDist','topFields'
        ));
    }

    // User
    $myBookings   = \App\Models\Booking::with('field')->where('user_id',$user->id)
                        ->orderBy('created_at','desc')->take(5)->get();
    $totalBookings = \App\Models\Booking::where('user_id',$user->id)->count();
    $banners       = \App\Models\Banner::where('is_active',true)->orderBy('sort_order')->get();

    return view('dashboard', compact('myBookings','totalBookings','banners'));
})->middleware(['auth','verified'])->name('dashboard');

// ── User routes ────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    // Booking
    Route::get('/booking',                 [BookingController::class, 'index'])->name('booking.index');
    Route::post('/booking',                [BookingController::class, 'store'])->name('booking.store');
    Route::get('/konfirmasi/{code}',          [BookingController::class, 'confirmation'])->name('booking.confirmation');
    Route::get('/lanjut/{code}',               [MidtransController::class, 'bookingPay'])->name('booking.pay');
    Route::get('/lanjut-sukses/{code}',        [MidtransController::class, 'bookingPaySuccess'])->name('booking.paySuccess');
    Route::get('/detail-booking/{code}',       [BookingController::class, 'detail'])->name('booking.detail');
    Route::get('/jadwal',                       [BookingController::class, 'schedule'])->name('booking.schedule');
    Route::get('/harga',                        [BookingController::class, 'priceList'])->name('booking.pricelist');
    Route::get('/riwayat',                      [BookingController::class, 'history'])->name('booking.history');
    Route::post('/batal-booking',               [BookingController::class, 'cancel'])->name('booking.cancel');

    // Profil
    Route::get('/profil',           [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil/info',      [ProfileController::class, 'updateInfo'])->name('profile.updateInfo');
    Route::put('/profil/password',  [ProfileController::class, 'updatePassword'])->name('profile.updatePassword');
    Route::post('/profil/foto',     [ProfileController::class, 'updatePhoto'])->name('profile.updatePhoto');
    Route::delete('/profil/foto',   [ProfileController::class, 'removePhoto'])->name('profile.removePhoto');

    // E-Wallet
    Route::get('/wallet',              [WalletController::class, 'index'])->name('wallet.index');
    Route::get('/wallet/topup',        [WalletController::class, 'topupForm'])->name('wallet.topup');
    Route::post('/wallet/topup',       [WalletController::class, 'topup'])->name('wallet.topupPost');
    Route::get('/topup-lanjut',        [MidtransController::class, 'topupPay'])->name('wallet.pay');
    Route::get('/topup-sukses',        [MidtransController::class, 'topupSuccess'])->name('wallet.success');
});

// ── Midtrans Webhook (no CSRF) ─────────────────────────────────────────
Route::post('/midtrans/webhook', [MidtransController::class, 'webhook'])->name('midtrans.webhook');
Route::get('/midtrans/embed/{token}', [MidtransController::class, 'embedProxy'])->name('midtrans.embedProxy');

// ── Admin routes ───────────────────────────────────────────────────────
Route::middleware(['auth','admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('fields',    FieldController::class);
    Route::resource('equipment', EquipmentController::class);
    Route::resource('banners',   BannerController::class);
    Route::get('/reports',                          [BookingController::class, 'reports'])->name('reports');
    Route::get('/reports/monthly',                [BookingController::class, 'monthlyDetail'])->name('reports.monthly');
    Route::post('/booking/{booking}/mark-paid',     [BookingController::class, 'markPaid'])->name('booking.markPaid');
    // Admin wallet routes removed — payment fully automated via Midtrans
});

require __DIR__.'/auth.php';
