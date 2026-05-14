<?php

namespace App\Repositories;

use App\Models\RoastBatch;
use App\Repositories\Contracts\RoastBatchRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class RoastBatchRepository implements RoastBatchRepositoryInterface
{
    /**
     * @var RoastBatch
     */
    protected $model;

    /**
     * RoastBatchRepository constructor.
     *
     * @param RoastBatch $model
     */
    public function __construct(RoastBatch $model)
    {
        $this->model = $model;
    }

    /**
     * Get all roast batches with beans and optional filters.
     *
     * @param array $filters
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getAllWithBeans(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->with('bean');

        // Apply filters
        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('batch_code', 'like', "%{$search}%")
                    ->orWhere('notes', 'like', "%{$search}%")
                    ->orWhereHas('bean', function ($beanQuery) use ($search) {
                        $beanQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['bean_id'])) {
            $query->where('bean_id', $filters['bean_id']);
        }

        if (isset($filters['start_date']) && isset($filters['end_date'])) {
            $query->whereBetween('roast_date', [$filters['start_date'], $filters['end_date']]);
        }

        // Apply sorting
        $sortBy = $filters['sort_by'] ?? 'roast_date';
        $sortOrder = $filters['sort_order'] ?? 'desc';
        $query->orderBy($sortBy, $sortOrder);

        return $query->paginate($perPage);
    }

    /**
     * Get all roast batches without pagination.
     *
     * @return Collection
     */
    public function getAll(): Collection
    {
        return $this->model->with('bean')->orderBy('roast_date', 'desc')->get();
    }

    /**
     * Find a roast batch by ID with bean relationship.
     *
     * @param int $id
     * @return RoastBatch|null
     */
    public function findById(int $id): ?RoastBatch
    {
        return $this->model->with('bean')->find($id);
    }

    /**
     * Create a new roast batch.
     *
     * @param array $data
     * @return RoastBatch
     */
    public function create(array $data): RoastBatch
    {
        return $this->model->create($data);
    }

    /**
     * Update an existing roast batch.
     *
     * @param int $id
     * @param array $data
     * @return RoastBatch
     */
    public function update(int $id, array $data): RoastBatch
    {
        $roastBatch = $this->findById($id);
        $roastBatch->update($data);
        return $roastBatch->fresh(['bean']);
    }

    /**
     * Delete a roast batch (soft delete).
     *
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        $roastBatch = $this->findById($id);
        return $roastBatch ? $roastBatch->delete() : false;
    }

    /**
     * Update roast batch status.
     *
     * @param int $id
     * @param string $status
     * @return RoastBatch
     */
    public function updateStatus(int $id, string $status): RoastBatch
    {
        $roastBatch = $this->findById($id);
        $roastBatch->status = $status;
        $roastBatch->save();
        return $roastBatch->fresh(['bean']);
    }

    /**
     * Get roast batches by status.
     *
     * @param string $status
     * @return Collection
     */
    public function getByStatus(string $status): Collection
    {
        return $this->model->with('bean')
            ->where('status', $status)
            ->orderBy('roast_date', 'desc')
            ->get();
    }

    /**
     * Get recent roast batches.
     *
     * @param int $limit
     * @return Collection
     */
    public function getRecent(int $limit = 10): Collection
    {
        return $this->model->with('bean')
            ->orderBy('roast_date', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get roast statistics.
     *
     * @return array
     */
    public function getStatistics(): array
    {
        $totalRoasts = $this->model->count();
        $completedRoasts = $this->model->where('status', 'done')->count();
        $activeRoasts = $this->model->where('status', 'roasting')->count();
        $pendingRoasts = $this->model->where('status', 'pending')->count();

        $totalWeightIn = $this->model->sum('weight_in');
        $totalWeightOut = $this->model->whereNotNull('weight_out')->sum('weight_out');

        // Calculate average weight loss for completed roasts
        $completedBatches = $this->model->where('status', 'done')
            ->whereNotNull('weight_out')
            ->get();

        $avgWeightLoss = 0;
        if ($completedBatches->count() > 0) {
            $totalWeightLoss = $completedBatches->sum(function ($batch) {
                return $batch->weight_loss_percent ?? 0;
            });
            $avgWeightLoss = round($totalWeightLoss / $completedBatches->count(), 2);
        }

        return [
            'total_roasts' => $totalRoasts,
            'completed_roasts' => $completedRoasts,
            'active_roasts' => $activeRoasts,
            'pending_roasts' => $pendingRoasts,
            'total_weight_in' => round($totalWeightIn, 2),
            'total_weight_out' => round($totalWeightOut, 2),
            'avg_weight_loss' => $avgWeightLoss,
        ];
    }
}
