<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'tagline',
        'description',
        'price_per_day',
        'deposit_price',
        'capacity',
        'image_url',
        'is_active',
    ];

    protected $casts = [
        'price_per_day' => 'decimal:2',
        'deposit_price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /**
     * Deposit adalah pembayaran setengah (50%) dari tarif sewa paket
     */
    public function getDepositPriceAttribute($value)
    {
        return round($this->price_per_day * 0.5);
    }

    public function items()
    {
        return $this->belongsToMany(Item::class, 'package_items')->withPivot('quantity')->withTimestamps();
    }

    public function packageItems()
    {
        return $this->hasMany(PackageItem::class);
    }
}

