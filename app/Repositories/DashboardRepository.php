<?php

namespace App\Repositories;

use App\Models\Bean;
use App\Models\RoastBatch;
use App\Repositories\Contracts\DashboardRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DashboardRepository implements DashboardRepositoryInterface
{
    /**
     * Get total number of beans.
     *
     * @return int
     */
    public function getTotalBeans(): int
    {
        return Bean::count();
    }

    /**
     * Get total number of roast batches.
     *
     * @return int
     */
    public function getTotalBatches(): int
    {
        return RoastBatch::count();
    }

    /**
     * Get average weight loss percentage.
     *
     * @return float
     */
    public function getAverageWeightLoss(): float
    {
        $batches = RoastBatch::whereNotNull('weight_in')
            ->whereNotNull('weight_out')
            ->where('weight_in', '>', 0)
            ->get();

        if ($batches->isEmpty()) {
            return 0;
        }

        $totalLoss = $batches->sum(function ($batch) {
            return (($batch->weight_in - $batch->weight_out) / $batch->weight_in) * 100;
        });

        return round($totalLoss / $batches->count(), 2);
    }

    /**
     * Get average roasting duration in minutes.
     *
     * @return float
     */
    public function getAverageDuration(): float
    {
        $avg = RoastBatch::whereNotNull('duration')
            ->where('duration', '>', 0)
            ->avg('duration');

        return round($avg ?? 0, 2);
    }

    /**
     * Get roast trend data (daily/weekly).
     *
     * @param int $days
     * @return Collection
     */
    public function getRoastTrend(int $days = 30): Collection
    {
        return RoastBatch::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays($days))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get()
            ->map(function ($item) {
                return [
                    'date' => $item->date,
                    'count' => $item->count,
                ];
            });
    }

    /**
     * Get weight loss distribution by bean.
     *
     * @return Collection
     */
    public function getLossDistributionByBean(): Collection
    {
        return RoastBatch::with('bean:id,name')
            ->selectRaw('bean_id, AVG(((weight_in - weight_out) / weight_in) * 100) as avg_loss, COUNT(*) as batch_count')
            ->whereNotNull('weight_in')
            ->whereNotNull('weight_out')
            ->where('weight_in', '>', 0)
            ->groupBy('bean_id')
            ->having('batch_count', '>', 0)
            ->orderBy('avg_loss', 'desc')
            ->get()
            ->map(function ($item) {
                return [
                    'bean_name' => $item->bean->name ?? 'Unknown',
                    'avg_loss' => round($item->avg_loss, 2),
                    'batch_count' => $item->batch_count,
                ];
            });
    }

    /**
     * Get roast level distribution (light, medium, dark).
     * Note: Since roast_level column doesn't exist, we derive it from duration.
     *
     * @return Collection
     */
    public function getRoastLevelDistribution(): Collection
    {
        // Get all completed roasts and categorize by duration
        $roasts = RoastBatch::where('status', 'done')
            ->whereNotNull('duration')
            ->select('duration')
            ->get();

        // Categorize based on duration (typical roast times)
        // Light: < 12 min, Medium: 12-15 min, Dark: > 15 min
        $distribution = [
            'Light' => 0,
            'Medium' => 0,
            'Dark' => 0,
        ];

        foreach ($roasts as $roast) {
            if ($roast->duration < 12) {
                $distribution['Light']++;
            } elseif ($roast->duration <= 15) {
                $distribution['Medium']++;
            } else {
                $distribution['Dark']++;
            }
        }

        return collect($distribution)
            ->map(function ($count, $level) {
                return [
                    'level' => $level,
                    'count' => $count,
                ];
            })
            ->filter(fn($item) => $item['count'] > 0)
            ->values();
    }

    /**
     * Get recent roast batches.
     *
     * @param int $limit
     * @return Collection
     */
    public function getRecentBatches(int $limit = 5): Collection
    {
        return RoastBatch::with('bean:id,name,origin')
            ->select('id', 'batch_code', 'bean_id', 'status', 'weight_in', 'weight_out', 'duration', 'created_at')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get()
            ->map(function ($batch) {
                $weightLoss = 0;
                if ($batch->weight_in > 0 && $batch->weight_out) {
                    $weightLoss = (($batch->weight_in - $batch->weight_out) / $batch->weight_in) * 100;
                }

                // Derive roast level from duration
                $roastLevel = 'Medium';
                if ($batch->duration) {
                    if ($batch->duration < 12) {
                        $roastLevel = 'Light';
                    } elseif ($batch->duration > 15) {
                        $roastLevel = 'Dark';
                    }
                }

                return [
                    'id' => $batch->id,
                    'batch_code' => $batch->batch_code,
                    'bean_name' => $batch->bean->name ?? 'Unknown',
                    'bean_origin' => $batch->bean->origin ?? 'Unknown',
                    'roast_level' => $roastLevel,
                    'status' => $batch->status,
                    'weight_loss' => round($weightLoss, 2),
                    'created_at' => $batch->created_at->format('M d, Y H:i'),
                ];
            });
    }

    /**
     * Get average density by supplier.
     *
     * @return Collection
     */
    public function getAverageDensityBySupplier(): Collection
    {
        return Bean::selectRaw('supplier, AVG(density) as avg_density, COUNT(*) as bean_count')
            ->whereNotNull('supplier')
            ->whereNotNull('density')
            ->where('density', '>', 0)
            ->groupBy('supplier')
            ->orderBy('avg_density', 'desc')
            ->get()
            ->map(function ($item) {
                return [
                    'supplier' => $item->supplier,
                    'avg_density' => round($item->avg_density, 3),
                    'bean_count' => $item->bean_count,
                ];
            });
    }
}
