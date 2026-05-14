<?php

namespace App\Services;

use App\Models\Bean;
use App\Repositories\Contracts\BeanRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Exception;

class BeanService
{
    /**
     * @var BeanRepositoryInterface
     */
    protected $beanRepository;

    /**
     * BeanService constructor.
     *
     * @param BeanRepositoryInterface $beanRepository
     */
    public function __construct(BeanRepositoryInterface $beanRepository)
    {
        $this->beanRepository = $beanRepository;
    }

    /**
     * Get all beans with filters and pagination.
     *
     * @param array $filters
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getAllBeans(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->beanRepository->getAll($filters, $perPage);
    }

    /**
     * Get all active beans without pagination.
     *
     * @return Collection
     */
    public function getActiveBeans(): Collection
    {
        return $this->beanRepository->getActive();
    }

    /**
     * Get a bean by ID.
     *
     * @param int $id
     * @return Bean|null
     */
    public function getBeanById(int $id): ?Bean
    {
        return $this->beanRepository->findById($id);
    }

    /**
     * Create a new bean.
     *
     * @param array $data
     * @return Bean
     * @throws Exception
     */
    public function createBean(array $data): Bean
    {
        try {
            DB::beginTransaction();

            // Business logic: Set default status if not provided
            $data['status'] = $data['status'] ?? 'active';

            // Business logic: Ensure stock is not negative
            if (isset($data['stock']) && $data['stock'] < 0) {
                throw new Exception('Stock cannot be negative.');
            }

            $bean = $this->beanRepository->create($data);

            DB::commit();

            return $bean;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Update an existing bean.
     *
     * @param int $id
     * @param array $data
     * @return Bean
     * @throws Exception
     */
    public function updateBean(int $id, array $data): Bean
    {
        try {
            DB::beginTransaction();

            $bean = $this->beanRepository->findById($id);

            if (!$bean) {
                throw new Exception('Bean not found.');
            }

            // Business logic: Ensure stock is not negative
            if (isset($data['stock']) && $data['stock'] < 0) {
                throw new Exception('Stock cannot be negative.');
            }

            $bean = $this->beanRepository->update($id, $data);

            DB::commit();

            return $bean;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Delete a bean.
     *
     * @param int $id
     * @return bool
     * @throws Exception
     */
    public function deleteBean(int $id): bool
    {
        try {
            DB::beginTransaction();

            $bean = $this->beanRepository->findById($id);

            if (!$bean) {
                throw new Exception('Bean not found.');
            }

            // Business logic: Check if bean has roasting sessions
            // (This will be implemented later when RoastingSession model exists)
            // if ($bean->roastingSessions()->count() > 0) {
            //     throw new Exception('Cannot delete bean with existing roasting sessions.');
            // }

            $result = $this->beanRepository->delete($id);

            DB::commit();

            return $result;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Update bean stock.
     *
     * @param int $id
     * @param float $amount
     * @param string $operation
     * @return Bean
     * @throws Exception
     */
    public function updateStock(int $id, float $amount, string $operation = 'increase'): Bean
    {
        try {
            DB::beginTransaction();

            $bean = $this->beanRepository->findById($id);

            if (!$bean) {
                throw new Exception('Bean not found.');
            }

            // Business logic: Validate amount
            if ($amount <= 0) {
                throw new Exception('Amount must be positive.');
            }

            // Business logic: Check if decrease would result in negative stock
            if ($operation === 'decrease' && ($bean->stock - $amount) < 0) {
                throw new Exception('Insufficient stock. Current stock: ' . $bean->stock . ' kg');
            }

            $bean = $this->beanRepository->updateStock($id, $amount, $operation);

            DB::commit();

            return $bean;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Get beans with low stock.
     *
     * @param float $threshold
     * @return Collection
     */
    public function getLowStockBeans(float $threshold = 5): Collection
    {
        return $this->beanRepository->getLowStock($threshold);
    }

    /**
     * Get dashboard statistics for beans.
     *
     * @return array
     */
    public function getBeanStatistics(): array
    {
        $allBeans = $this->beanRepository->getAllWithoutPagination();

        return [
            'total_beans' => $allBeans->count(),
            'active_beans' => $allBeans->where('status', 'active')->count(),
            'total_stock' => $allBeans->sum('stock'),
            'low_stock_count' => $this->beanRepository->getLowStock(5)->count(),
            'origins' => $allBeans->pluck('origin')->unique()->values(),
        ];
    }
}
