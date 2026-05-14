<?php

namespace App\Repositories\Contracts;

use Illuminate\Support\Collection;

interface DashboardRepositoryInterface
{
    /**
     * Get total number of beans.
     *
     * @return int
     */
    public function getTotalBeans(): int;

    /**
     * Get total number of roast batches.
     *
     * @return int
     */
    public function getTotalBatches(): int;

    /**
     * Get average weight loss percentage.
     *
     * @return float
     */
    public function getAverageWeightLoss(): float;

    /**
     * Get average roasting duration in minutes.
     *
     * @return float
     */
    public function getAverageDuration(): float;

    /**
     * Get roast trend data (daily/weekly).
     *
     * @param int $days
     * @return Collection
     */
    public function getRoastTrend(int $days = 30): Collection;

    /**
     * Get weight loss distribution by bean.
     *
     * @return Collection
     */
    public function getLossDistributionByBean(): Collection;

    /**
     * Get roast level distribution (light, medium, dark).
     *
     * @return Collection
     */
    public function getRoastLevelDistribution(): Collection;

    /**
     * Get recent roast batches.
     *
     * @param int $limit
     * @return Collection
     */
    public function getRecentBatches(int $limit = 5): Collection;

    /**
     * Get average density by supplier.
     *
     * @return Collection
     */
    public function getAverageDensityBySupplier(): Collection;
}
