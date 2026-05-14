<?php

namespace App\Services;

use App\Repositories\Contracts\DashboardRepositoryInterface;
use Illuminate\Support\Collection;

class DashboardService
{
    /**
     * @var DashboardRepositoryInterface
     */
    protected $dashboardRepository;

    /**
     * DashboardService constructor.
     *
     * @param DashboardRepositoryInterface $dashboardRepository
     */
    public function __construct(DashboardRepositoryInterface $dashboardRepository)
    {
        $this->dashboardRepository = $dashboardRepository;
    }

    /**
     * Get dashboard summary data.
     *
     * @return array
     */
    public function getSummary(): array
    {
        return [
            'total_beans' => $this->dashboardRepository->getTotalBeans(),
            'total_batches' => $this->dashboardRepository->getTotalBatches(),
            'avg_loss' => $this->dashboardRepository->getAverageWeightLoss(),
            'avg_duration' => $this->dashboardRepository->getAverageDuration(),
        ];
    }

    /**
     * Get all chart data for dashboard.
     *
     * @param int $trendDays
     * @return array
     */
    public function getCharts(int $trendDays = 30): array
    {
        return [
            'roast_trend' => $this->dashboardRepository->getRoastTrend($trendDays),
            'loss_distribution' => $this->dashboardRepository->getLossDistributionByBean(),
            'roast_level_ratio' => $this->dashboardRepository->getRoastLevelDistribution(),
            'density_by_supplier' => $this->dashboardRepository->getAverageDensityBySupplier(),
        ];
    }

    /**
     * Get recent activity.
     *
     * @param int $limit
     * @return Collection
     */
    public function getRecentActivity(int $limit = 5): Collection
    {
        return $this->dashboardRepository->getRecentBatches($limit);
    }

    /**
     * Get complete dashboard data.
     *
     * @param int $trendDays
     * @param int $recentLimit
     * @return array
     */
    public function getDashboardData(int $trendDays = 30, int $recentLimit = 5): array
    {
        return [
            'summary' => $this->getSummary(),
            'charts' => $this->getCharts($trendDays),
            'recent_activity' => $this->getRecentActivity($recentLimit),
        ];
    }
}
