<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TopupRequest extends Model
{
    protected $fillable = [
        'user_id', 'amount', 'status', 'note', 'admin_note',
        'approved_by', 'processed_at', 'midtrans_order_id', 'midtrans_token',
    ];

    protected $casts = [
        'processed_at' => 'datetime',
        'amount'       => 'decimal:2',
    ];

    public function user()     { return $this->belongsTo(User::class); }
    public function approver() { return $this->belongsTo(User::class, 'approved_by'); }

    public function isPending()  { return $this->status === 'pending'; }
    public function isApproved() { return $this->status === 'approved'; }
    public function isRejected() { return $this->status === 'rejected'; }

    public function badgeClass(): string
    {
        return match($this->status) {
            'approved' => 'badge-green',
            'rejected' => 'badge-red',
            default    => 'badge-yellow',
        };
    }

    public function statusLabel(): string
    {
        return match($this->status) {
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            default    => 'Menunggu',
        };
    }
}
