<?php

namespace App\Repositories;

use App\Models\Bean;
use App\Repositories\Contracts\BeanRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class BeanRepository implements BeanRepositoryInterface
{
    /**
     * @var Bean
     */
    protected $model;

    /**
     * BeanRepository constructor.
     *
     * @param Bean $model
     */
    public function __construct(Bean $model)
    {
        $this->model = $model;
    }

    /**
     * Get all beans with optional filters and pagination.
     *
     * @param array $filters
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->query();

        // Apply filters
        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('origin', 'like', "%{$search}%")
                    ->orWhere('varietas', 'like', "%{$search}%")
                    ->orWhere('supplier', 'like', "%{$search}%");
            });
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['origin'])) {
            $query->where('origin', $filters['origin']);
        }

        if (isset($filters['low_stock']) && $filters['low_stock']) {
            $threshold = $filters['stock_threshold'] ?? 5;
            $query->where('stock', '<', $threshold);
        }

        // Apply sorting
        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortOrder = $filters['sort_order'] ?? 'desc';
        $query->orderBy($sortBy, $sortOrder);

        return $query->paginate($perPage);
    }

    /**
     * Get all beans without pagination.
     *
     * @return Collection
     */
    public function getAllWithoutPagination(): Collection
    {
        return $this->model->active()->orderBy('name')->get();
    }

    /**
     * Find a bean by ID.
     *
     * @param int $id
     * @return Bean|null
     */
    public function findById(int $id): ?Bean
    {
        return $this->model->find($id);
    }

    /**
     * Create a new bean.
     *
     * @param array $data
     * @return Bean
     */
    public function create(array $data): Bean
    {
        return $this->model->create($data);
    }

    /**
     * Update an existing bean.
     *
     * @param int $id
     * @param array $data
     * @return Bean
     */
    public function update(int $id, array $data): Bean
    {
        $bean = $this->findById($id);
        $bean->update($data);
        return $bean->fresh();
    }

    /**
     * Delete a bean (soft delete).
     *
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        $bean = $this->findById($id);
        return $bean ? $bean->delete() : false;
    }

    /**
     * Get active beans.
     *
     * @return Collection
     */
    public function getActive(): Collection
    {
        return $this->model->active()->orderBy('name')->get();
    }

    /**
     * Get beans with low stock.
     *
     * @param float $threshold
     * @return Collection
     */
    public function getLowStock(float $threshold = 5): Collection
    {
        return $this->model->lowStock($threshold)->get();
    }

    /**
     * Update bean stock.
     *
     * @param int $id
     * @param float $amount
     * @param string $operation ('increase' or 'decrease')
     * @return Bean
     */
    public function updateStock(int $id, float $amount, string $operation = 'increase'): Bean
    {
        $bean = $this->findById($id);
        
        if ($operation === 'increase') {
            $bean->increaseStock($amount);
        } else {
            $bean->decreaseStock($amount);
        }

        return $bean->fresh();
    }
}
