<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'dimension',
        'material',
        'rent_price_per_day',
        'deposit_price',
        'total_stock',
        'condition',
        'image_url',
        'is_active',
    ];

    protected $casts = [
        'rent_price_per_day' => 'decimal:2',
        'deposit_price' => 'decimal:2',
        'total_stock' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Deposit adalah pembayaran setengah (50%) dari harga sewa harian
     */
    public function getDepositPriceAttribute($value)
    {
        return round($this->rent_price_per_day * 0.5);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function packages()
    {
        return $this->belongsToMany(Package::class, 'package_items')->withPivot('quantity')->withTimestamps();
    }

    public function bookingItems()
    {
        return $this->hasMany(BookingItem::class);
    }

    /**
     * Hitung sisa stok yang tersedia untuk rentang tanggal tertentu
     */
    public function getAvailableStockForDates($startDate, $endDate)
    {
        // Hitung total unit yang sedang disewa dalam booking berstatus aktif/paid pada rentang tanggal tersebut
        $bookedUnits = BookingItem::where('item_id', $this->id)
            ->whereHas('booking', function ($query) use ($startDate, $endDate) {
                $query->whereIn('status', ['paid', 'ready_for_pickup', 'active'])
                    ->where(function ($q) use ($startDate, $endDate) {
                        $q->whereBetween('start_date', [$startDate, $endDate])
                          ->orWhereBetween('end_date', [$startDate, $endDate])
                          ->orWhere(function ($sub) use ($startDate, $endDate) {
                              $sub->where('start_date', '<=', $startDate)
                                  ->where('end_date', '>=', $endDate);
                          });
                    });
            })
            ->sum('quantity');

        $available = $this->total_stock - $bookedUnits;
        return max(0, $available);
    }
}

