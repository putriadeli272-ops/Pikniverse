<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'item_id',
        'package_id',
        'item_type',
        'name',
        'price_per_day',
        'deposit_price',
        'quantity',
        'subtotal_rent',
        'subtotal_deposit',
    ];

    protected $casts = [
        'price_per_day' => 'decimal:2',
        'deposit_price' => 'decimal:2',
        'quantity' => 'integer',
        'subtotal_rent' => 'decimal:2',
        'subtotal_deposit' => 'decimal:2',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }
}

