<?php

namespace App\Repositories\Contracts;

use App\Models\Bean;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface BeanRepositoryInterface
{
    /**
     * Get all beans with optional filters and pagination.
     *
     * @param array $filters
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    /**
     * Get all beans without pagination.
     *
     * @return Collection
     */
    public function getAllWithoutPagination(): Collection;

    /**
     * Find a bean by ID.
     *
     * @param int $id
     * @return Bean|null
     */
    public function findById(int $id): ?Bean;

    /**
     * Create a new bean.
     *
     * @param array $data
     * @return Bean
     */
    public function create(array $data): Bean;

    /**
     * Update an existing bean.
     *
     * @param int $id
     * @param array $data
     * @return Bean
     */
    public function update(int $id, array $data): Bean;

    /**
     * Delete a bean (soft delete).
     *
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool;

    /**
     * Get active beans.
     *
     * @return Collection
     */
    public function getActive(): Collection;

    /**
     * Get beans with low stock.
     *
     * @param float $threshold
     * @return Collection
     */
    public function getLowStock(float $threshold = 5): Collection;

    /**
     * Update bean stock.
     *
     * @param int $id
     * @param float $amount
     * @param string $operation ('increase' or 'decrease')
     * @return Bean
     */
    public function updateStock(int $id, float $amount, string $operation = 'increase'): Bean;
}
