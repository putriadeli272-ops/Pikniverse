<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code',
        'user_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_id_card',
        'start_date',
        'end_date',
        'duration_days',
        'pickup_method',
        'pickup_latitude',
        'pickup_longitude',
        'delivery_address',
        'delivery_latitude',
        'delivery_longitude',
        'delivery_distance',
        'subtotal_rent',
        'total_deposit',
        'delivery_fee',
        'grand_total',
        'reward_points_earned',
        'points_redeemed',
        'points_discount',
        'redeemed_reward_name',
        'status',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'duration_days' => 'integer',
        'subtotal_rent' => 'decimal:2',
        'total_deposit' => 'decimal:2',
        'delivery_distance' => 'decimal:2',
        'delivery_fee' => 'decimal:2',
        'grand_total' => 'decimal:2',
        'reward_points_earned' => 'integer',
        'points_redeemed' => 'integer',
        'points_discount' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(BookingItem::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function inspection()
    {
        return $this->hasOne(ReturnInspection::class);
    }

    public function getRemainingBalanceAttribute(): float
    {
        $paidAmount = ($this->payment && $this->payment->status === 'success') ? (float)$this->payment->amount : (float)$this->total_deposit;
        return max(0, (float)$this->grand_total - $paidAmount);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending_payment' => 'Menunggu Pembayaran',
            'paid' => 'Sudah Dibayar / Siap Diambil',
            'ready_for_pickup' => 'Siap Diambil / Dikirim',
            'active' => 'Sedang Digunakan',
            'returned' => 'Telah Dikembalikan',
            'completed' => 'Selesai (Barang Kembali Lengkap)',
            'cancelled' => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'pending_payment' => 'bg-amber-100 text-amber-800 border-amber-300',
            'paid', 'ready_for_pickup' => 'bg-blue-100 text-blue-800 border-blue-300',
            'active' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
            'returned' => 'bg-purple-100 text-purple-800 border-purple-300',
            'completed' => 'bg-teal-100 text-teal-800 border-teal-300',
            'cancelled' => 'bg-rose-100 text-rose-800 border-rose-300',
            default => 'bg-gray-100 text-gray-800 border-gray-300',
        };
    }
}

