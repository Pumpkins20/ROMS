<?php

namespace App\Repositories\Contracts;

use App\Models\RoastBatch;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface RoastBatchRepositoryInterface
{
    /**
     * Get all roast batches with beans and optional filters.
     *
     * @param array $filters
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getAllWithBeans(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    /**
     * Get all roast batches without pagination.
     *
     * @return Collection
     */
    public function getAll(): Collection;

    /**
     * Find a roast batch by ID with bean relationship.
     *
     * @param int $id
     * @return RoastBatch|null
     */
    public function findById(int $id): ?RoastBatch;

    /**
     * Create a new roast batch.
     *
     * @param array $data
     * @return RoastBatch
     */
    public function create(array $data): RoastBatch;

    /**
     * Update an existing roast batch.
     *
     * @param int $id
     * @param array $data
     * @return RoastBatch
     */
    public function update(int $id, array $data): RoastBatch;

    /**
     * Delete a roast batch (soft delete).
     *
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool;

    /**
     * Update roast batch status.
     *
     * @param int $id
     * @param string $status
     * @return RoastBatch
     */
    public function updateStatus(int $id, string $status): RoastBatch;

    /**
     * Get roast batches by status.
     *
     * @param string $status
     * @return Collection
     */
    public function getByStatus(string $status): Collection;

    /**
     * Get recent roast batches.
     *
     * @param int $limit
     * @return Collection
     */
    public function getRecent(int $limit = 10): Collection;

    /**
     * Get roast statistics.
     *
     * @return array
     */
    public function getStatistics(): array;
}
