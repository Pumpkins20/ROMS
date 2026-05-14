<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;

class RoastBatch extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'bean_id',
        'batch_code',
        'roast_date',
        'weight_in',
        'weight_out',
        'duration',
        'temperature_log',
        'first_crack_time',
        'second_crack_time',
        'status',
        'notes',
        'report_path',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'roast_date' => 'date',
        'weight_in' => 'decimal:2',
        'weight_out' => 'decimal:2',
        'temperature_log' => 'array',
        'duration' => 'integer',
        'first_crack_time' => 'integer',
        'second_crack_time' => 'integer',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'weight_loss_percent',
    ];

    /**
     * Get the bean that this roast batch belongs to.
     */
    public function bean()
    {
        return $this->belongsTo(Bean::class);
    }

    /**
     * Calculate weight loss percentage.
     *
     * @return Attribute
     */
    protected function weightLossPercent(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (!$this->weight_out || !$this->weight_in) {
                    return null;
                }
                
                return round((($this->weight_in - $this->weight_out) / $this->weight_in) * 100, 2);
            }
        );
    }

    /**
     * Scope a query to only include roasts with a specific status.
     */
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to only include completed roasts.
     */
    public function scopeDone($query)
    {
        return $query->where('status', 'done');
    }

    /**
     * Scope a query to only include active roasts (roasting).
     */
    public function scopeRoasting($query)
    {
        return $query->where('status', 'roasting');
    }

    /**
     * Scope a query to filter by date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('roast_date', [$startDate, $endDate]);
    }

    /**
     * Check if roast is completed.
     */
    public function isCompleted(): bool
    {
        return $this->status === 'done';
    }

    /**
     * Check if roast is in progress.
     */
    public function isRoasting(): bool
    {
        return $this->status === 'roasting';
    }

    /**
     * Generate a unique batch code.
     */
    public static function generateBatchCode(): string
    {
        $date = now()->format('Ymd');
        $count = static::whereDate('created_at', now())->count() + 1;
        
        return sprintf('RB-%s-%04d', $date, $count);
    }
}
