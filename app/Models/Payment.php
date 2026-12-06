<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'payment_method',
        'payment_reference',
        'amount',
        'status',
        'proof_image',
        'paid_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function getMethodNameAttribute(): string
    {
        return match ($this->payment_method) {
            'qris' => 'QRIS (Gopay, OVO, ShopeePay, Dana)',
            'bca_va' => 'BCA Virtual Account',
            'mandiri_va' => 'Mandiri Virtual Account',
            'bri_va' => 'BRI Virtual Account',
            'bank_transfer' => 'Transfer Bank Manual',
            default => strtoupper($this->payment_method),
        };
    }
}

