<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bean extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'origin',
        'varietas',
        'process',
        'density',
        'moisture',
        'stock',
        'supplier',
        'notes',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'density' => 'decimal:2',
        'moisture' => 'decimal:2',
        'stock' => 'decimal:2',
    ];

    /**
     * Get the roast batches for this bean.
     */
    public function roastBatches()
    {
        return $this->hasMany(RoastBatch::class);
    }

    /**
     * Scope a query to only include active beans.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope a query to filter beans with low stock.
     */
    public function scopeLowStock($query, $threshold = 5)
    {
        return $query->where('stock', '<', $threshold);
    }

    /**
     * Check if bean is in stock.
     */
    public function isInStock(): bool
    {
        return $this->stock > 0;
    }

    /**
     * Decrease stock after roasting.
     */
    public function decreaseStock(float $amount): void
    {
        $this->stock -= $amount;
        $this->save();
    }

    /**
     * Increase stock when adding inventory.
     */
    public function increaseStock(float $amount): void
    {
        $this->stock += $amount;
        $this->save();
    }
}
