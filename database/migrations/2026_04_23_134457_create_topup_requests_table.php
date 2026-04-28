<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('topup_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->decimal('amount', 15, 2);
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->string('note')->nullable();           // catatan dari user
            $table->string('admin_note')->nullable();     // catatan dari admin
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });

        // Tambah kolom midtrans ke bookings
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('midtrans_order_id')->nullable()->after('payment_code');
            $table->string('midtrans_token')->nullable()->after('midtrans_order_id');
            $table->string('midtrans_redirect_url')->nullable()->after('midtrans_token');
            // expires_at sekarang 15 menit (sudah ada), ubah default di aplikasi saja
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('topup_requests');
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['midtrans_order_id', 'midtrans_token', 'midtrans_redirect_url']);
        });
    }
};
