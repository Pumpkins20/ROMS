<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use App\Models\Bean;
use App\Models\RoastBatch;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * @var DashboardService
     */
    protected $dashboardService;

    /**
     * DashboardController constructor.
     *
     * @param DashboardService $dashboardService
     */
    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    /**
     * Display the dashboard with analytics data
     */
    public function index(Request $request): Response
    {
        $trendDays = $request->get('trend_days', 30);
        $recentLimit = $request->get('recent_limit', 5);

        // Get data from DashboardService
        $dashboardData = $this->dashboardService->getDashboardData($trendDays, $recentLimit);

        // Keep legacy data for backward compatibility
        $legacyData = $this->getLegacyData();

        return Inertia::render('Dashboard/Index', array_merge($dashboardData, $legacyData));
    }

    /**
     * Get legacy dashboard data for backward compatibility
     */
    private function getLegacyData(): array
    {
        // Overview Statistics
        $totalBeans = Bean::count();
        $totalStock = Bean::sum('stock');
        $lowStockCount = Bean::where('stock', '<', 5)->count();
        
        $totalRoasts = RoastBatch::count();
        $completedRoasts = RoastBatch::where('status', 'done')->count();
        $activeRoasts = RoastBatch::where('status', 'roasting')->count();
        
        // Average weight loss (calculated from weight_in and weight_out for completed roasts)
        $completedRoastsWithWeights = RoastBatch::where('status', 'done')
            ->whereNotNull('weight_out')
            ->whereNotNull('weight_in')
            ->where('weight_in', '>', 0)
            ->get();
        
        $avgWeightLoss = 0;
        if ($completedRoastsWithWeights->count() > 0) {
            $totalWeightLoss = $completedRoastsWithWeights->sum(function ($roast) {
                return (($roast->weight_in - $roast->weight_out) / $roast->weight_in) * 100;
            });
            $avgWeightLoss = $totalWeightLoss / $completedRoastsWithWeights->count();
        }

        // Monthly Roast Trends (last 6 months)
        $monthlyTrends = RoastBatch::select(
                DB::raw("DATE_FORMAT(roast_date, '%Y-%m') as month"),
                DB::raw('COUNT(*) as total'),
                DB::raw("SUM(CASE WHEN status = 'done' THEN 1 ELSE 0 END) as completed"),
                DB::raw("SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending")
            )
            ->where('roast_date', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get();

        // Bean Usage Distribution (by origin)
        $beanUsage = Bean::select('origin', DB::raw('SUM(stock) as total_stock'))
            ->groupBy('origin')
            ->orderByDesc('total_stock')
            ->limit(8)
            ->get()
            ->map(function ($bean) {
                return [
                    'origin' => $bean->origin,
                    'stock' => $bean->total_stock,
                ];
            });

        // Weight Loss Distribution (grouped by ranges)
        $completedRoastsForDistribution = RoastBatch::where('status', 'done')
            ->whereNotNull('weight_out')
            ->whereNotNull('weight_in')
            ->where('weight_in', '>', 0)
            ->get();
        
        $weightLossDistribution = $completedRoastsForDistribution
            ->map(function ($roast) {
                // Calculate weight loss percentage
                $weightLoss = (($roast->weight_in - $roast->weight_out) / $roast->weight_in) * 100;
                return round($weightLoss, 2);
            })
            ->groupBy(function ($loss) {
                if ($loss < 10) return '0-10%';
                if ($loss < 15) return '10-15%';
                if ($loss < 20) return '15-20%';
                if ($loss < 25) return '20-25%';
                return '25%+';
            })
            ->map(function ($group) {
                return $group->count();
            })
            ->sortKeys();

        // Recent Activity (last 10 items - beans and roasts combined)
        $recentBeans = Bean::select('id', 'name', 'created_at', DB::raw("'bean' as type"))
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recentRoasts = RoastBatch::with('bean')
            ->select('id', 'batch_code', 'bean_id', 'status', 'created_at', DB::raw("'roast' as type"))
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recentActivity = $recentBeans->merge($recentRoasts)
            ->sortByDesc('created_at')
            ->take(10)
            ->values();

        return [
            'statistics' => [
                'total_beans' => $totalBeans,
                'total_stock' => round($totalStock, 2),
                'low_stock_count' => $lowStockCount,
                'total_roasts' => $totalRoasts,
                'completed_roasts' => $completedRoasts,
                'active_roasts' => $activeRoasts,
                'avg_weight_loss' => $avgWeightLoss ? round($avgWeightLoss, 2) : 0,
            ],
            'monthlyTrends' => $monthlyTrends,
            'beanUsage' => $beanUsage,
            'weightLossDistribution' => $weightLossDistribution,
            'legacyRecentActivity' => $recentActivity,
        ];
    }
}
