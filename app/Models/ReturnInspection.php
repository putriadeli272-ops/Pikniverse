<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReturnInspection extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'inspector_id',
        'returned_at',
        'late_hours',
        'late_penalty',
        'damage_penalty',
        'condition_notes',
        'deposit_initial',
        'total_penalty',
        'refund_amount',
        'refund_status',
        'refund_destination',
        'refund_proof',
        'refunded_at',
    ];

    protected $casts = [
        'returned_at' => 'datetime',
        'late_hours' => 'integer',
        'late_penalty' => 'decimal:2',
        'damage_penalty' => 'decimal:2',
        'deposit_initial' => 'decimal:2',
        'total_penalty' => 'decimal:2',
        'refund_amount' => 'decimal:2',
        'refunded_at' => 'datetime',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function inspector()
    {
        return $this->belongsTo(User::class, 'inspector_id');
    }
}

