<?php

namespace App\Services;

use App\Models\RoastBatch;
use App\Repositories\Contracts\RoastBatchRepositoryInterface;
use App\Repositories\Contracts\BeanRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Exception;

class RoastBatchService
{
    /**
     * @var RoastBatchRepositoryInterface
     */
    protected $roastBatchRepository;

    /**
     * @var BeanRepositoryInterface
     */
    protected $beanRepository;

    /**
     * RoastBatchService constructor.
     *
     * @param RoastBatchRepositoryInterface $roastBatchRepository
     * @param BeanRepositoryInterface $beanRepository
     */
    public function __construct(
        RoastBatchRepositoryInterface $roastBatchRepository,
        BeanRepositoryInterface $beanRepository
    ) {
        $this->roastBatchRepository = $roastBatchRepository;
        $this->beanRepository = $beanRepository;
    }

    /**
     * Get all roast batches with filters and pagination.
     *
     * @param array $filters
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getAllRoastBatches(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->roastBatchRepository->getAllWithBeans($filters, $perPage);
    }

    /**
     * Get all roast batches without pagination.
     *
     * @return Collection
     */
    public function getAllRoasts(): Collection
    {
        return $this->roastBatchRepository->getAll();
    }

    /**
     * Get a roast batch by ID.
     *
     * @param int $id
     * @return RoastBatch|null
     */
    public function getRoastBatchById(int $id): ?RoastBatch
    {
        return $this->roastBatchRepository->findById($id);
    }

    /**
     * Create a new roast batch.
     *
     * @param array $data
     * @return RoastBatch
     * @throws Exception
     */
    public function createRoastBatch(array $data): RoastBatch
    {
        try {
            DB::beginTransaction();

            // Validate bean exists and has sufficient stock
            $bean = $this->beanRepository->findById($data['bean_id']);
            
            if (!$bean) {
                throw new Exception('Bean not found.');
            }

            if (!$bean->isInStock()) {
                throw new Exception('Bean is out of stock.');
            }

            if ($bean->stock < $data['weight_in']) {
                throw new Exception("Insufficient bean stock. Available: {$bean->stock} kg, Required: {$data['weight_in']} kg");
            }

            // Generate batch code if not provided
            if (!isset($data['batch_code'])) {
                $data['batch_code'] = RoastBatch::generateBatchCode();
            }

            // Set default roast date to today if not provided
            if (!isset($data['roast_date'])) {
                $data['roast_date'] = now()->format('Y-m-d');
            }

            // Create roast batch
            $roastBatch = $this->roastBatchRepository->create($data);

            // Decrease bean stock if status is 'roasting' or 'done'
            if (isset($data['status']) && in_array($data['status'], ['roasting', 'done'])) {
                $this->beanRepository->updateStock($data['bean_id'], $data['weight_in'], 'decrease');
            }

            DB::commit();

            return $roastBatch->load('bean');
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Update an existing roast batch.
     *
     * @param int $id
     * @param array $data
     * @return RoastBatch
     * @throws Exception
     */
    public function updateRoastBatch(int $id, array $data): RoastBatch
    {
        try {
            DB::beginTransaction();

            $roastBatch = $this->roastBatchRepository->findById($id);

            if (!$roastBatch) {
                throw new Exception('Roast batch not found.');
            }

            // If changing bean or weight_in, validate stock
            if (isset($data['bean_id']) && $data['bean_id'] != $roastBatch->bean_id) {
                $bean = $this->beanRepository->findById($data['bean_id']);
                
                if (!$bean) {
                    throw new Exception('Bean not found.');
                }

                $weightIn = $data['weight_in'] ?? $roastBatch->weight_in;
                
                if ($bean->stock < $weightIn) {
                    throw new Exception("Insufficient bean stock. Available: {$bean->stock} kg");
                }

                // Return stock to old bean if it was already deducted
                if (in_array($roastBatch->status, ['roasting', 'done'])) {
                    $this->beanRepository->updateStock($roastBatch->bean_id, $roastBatch->weight_in, 'increase');
                    $this->beanRepository->updateStock($data['bean_id'], $weightIn, 'decrease');
                }
            }

            $roastBatch = $this->roastBatchRepository->update($id, $data);

            DB::commit();

            return $roastBatch;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Delete a roast batch.
     *
     * @param int $id
     * @return bool
     * @throws Exception
     */
    public function deleteRoastBatch(int $id): bool
    {
        try {
            DB::beginTransaction();

            $roastBatch = $this->roastBatchRepository->findById($id);

            if (!$roastBatch) {
                throw new Exception('Roast batch not found.');
            }

            // Return stock if it was deducted
            if (in_array($roastBatch->status, ['roasting', 'done'])) {
                $this->beanRepository->updateStock($roastBatch->bean_id, $roastBatch->weight_in, 'increase');
            }

            $result = $this->roastBatchRepository->delete($id);

            DB::commit();

            return $result;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Start roasting a batch.
     *
     * @param int $id
     * @return RoastBatch
     * @throws Exception
     */
    public function startRoasting(int $id): RoastBatch
    {
        try {
            DB::beginTransaction();

            $roastBatch = $this->roastBatchRepository->findById($id);

            if (!$roastBatch) {
                throw new Exception('Roast batch not found.');
            }

            if ($roastBatch->status !== 'pending') {
                throw new Exception('Only pending roasts can be started.');
            }

            // Validate bean stock
            $bean = $this->beanRepository->findById($roastBatch->bean_id);
            
            if ($bean->stock < $roastBatch->weight_in) {
                throw new Exception("Insufficient bean stock. Available: {$bean->stock} kg");
            }

            // Update status to roasting
            $roastBatch = $this->roastBatchRepository->updateStatus($id, 'roasting');

            // Decrease bean stock
            $this->beanRepository->updateStock($roastBatch->bean_id, $roastBatch->weight_in, 'decrease');

            DB::commit();

            return $roastBatch;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Finish roasting a batch.
     *
     * @param int $id
     * @param array $data
     * @return RoastBatch
     * @throws Exception
     */
    public function finishRoasting(int $id, array $data = []): RoastBatch
    {
        try {
            DB::beginTransaction();

            $roastBatch = $this->roastBatchRepository->findById($id);

            if (!$roastBatch) {
                throw new Exception('Roast batch not found.');
            }

            if ($roastBatch->status === 'done') {
                throw new Exception('Roast is already completed.');
            }

            // Update with completion data
            $updateData = array_merge($data, ['status' => 'done']);
            
            // Validate weight_out if provided
            if (isset($updateData['weight_out'])) {
                if ($updateData['weight_out'] > $roastBatch->weight_in) {
                    throw new Exception('Weight out cannot exceed weight in.');
                }
                
                if ($updateData['weight_out'] <= 0) {
                    throw new Exception('Weight out must be greater than zero.');
                }
            }

            $roastBatch = $this->roastBatchRepository->update($id, $updateData);

            DB::commit();

            return $roastBatch;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Get roast batches by status.
     *
     * @param string $status
     * @return Collection
     */
    public function getRoastBatchesByStatus(string $status): Collection
    {
        return $this->roastBatchRepository->getByStatus($status);
    }

    /**
     * Get recent roast batches.
     *
     * @param int $limit
     * @return Collection
     */
    public function getRecentRoastBatches(int $limit = 10): Collection
    {
        return $this->roastBatchRepository->getRecent($limit);
    }

    /**
     * Get roast statistics.
     *
     * @return array
     */
    public function getRoastStatistics(): array
    {
        return $this->roastBatchRepository->getStatistics();
    }

    /**
     * Generate roast report (placeholder for PDF generation).
     *
     * @param int $id
     * @return string
     * @throws Exception
     */
    public function generateReport(int $id): array
    {
        try {
            $roastBatch = $this->roastBatchRepository->findById($id);

            if (!$roastBatch) {
                throw new Exception('Roast batch not found.');
            }

            if ($roastBatch->status !== 'done') {
                throw new Exception('Can only generate reports for completed roasts.');
            }

            // Load bean relationship
            $roastBatch->load('bean');

            // Generate filename
            $filename = "roast-{$roastBatch->batch_code}.pdf";
            $reportPath = "reports/{$filename}";
            $fullPath = storage_path('app/' . $reportPath);

            // Ensure reports directory exists
            $reportsDir = storage_path('app/reports');
            if (!file_exists($reportsDir)) {
                mkdir($reportsDir, 0755, true);
            }

            // TODO: Implement real PDF generation using DOMPDF or Snappy
            // For now, create a placeholder PDF with basic content
            $pdfContent = $this->generatePlaceholderPDF($roastBatch);
            file_put_contents($fullPath, $pdfContent);

            // Update roast batch with report path
            $this->roastBatchRepository->update($id, ['report_path' => $reportPath]);

            return [
                'report_path' => $reportPath,
                'filename' => $filename,
                'full_path' => $fullPath,
            ];
        } catch (Exception $e) {
            throw $e;
        }
    }

    /**
     * Generate placeholder PDF content.
     * TODO: Replace with proper PDF library (DOMPDF/Snappy).
     *
     * @param RoastBatch $roastBatch
     * @return string
     */
    private function generatePlaceholderPDF($roastBatch): string
    {
        // Create a simple PDF-like content (placeholder)
        // In production, use: $pdf = PDF::loadView('reports.roast', compact('roastBatch'));
        
        $content = "%PDF-1.4\n";
        $content .= "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n";
        $content .= "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n";
        $content .= "3 0 obj\n<< /Type /Page /Parent 2 0 R /Resources 4 0 R /MediaBox [0 0 612 792] /Contents 5 0 R >>\nendobj\n";
        $content .= "4 0 obj\n<< /Font << /F1 << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> >> >>\nendobj\n";
        $content .= "5 0 obj\n<< /Length 200 >>\nstream\n";
        $content .= "BT\n/F1 24 Tf\n100 700 Td\n(Roast Report - {$roastBatch->batch_code}) Tj\n";
        $content .= "0 -30 Td\n/F1 12 Tf\n(Bean: {$roastBatch->bean->name}) Tj\n";
        $content .= "0 -20 Td\n(Weight In: {$roastBatch->weight_in}g) Tj\n";
        $content .= "0 -20 Td\n(Weight Out: " . ($roastBatch->weight_out ?? 'N/A') . "g) Tj\n";
        $content .= "0 -20 Td\n(Duration: " . ($roastBatch->duration ?? 'N/A') . " min) Tj\n";
        $content .= "0 -20 Td\n(Status: {$roastBatch->status}) Tj\n";
        $content .= "0 -40 Td\n(Generated: " . now()->format('Y-m-d H:i:s') . ") Tj\n";
        $content .= "ET\nendstream\nendobj\n";
        $content .= "xref\n0 6\n0000000000 65535 f\n0000000009 00000 n\n0000000056 00000 n\n0000000115 00000 n\n0000000214 00000 n\n0000000293 00000 n\n";
        $content .= "trailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n500\n%%EOF";
        
        return $content;
    }

    /**
     * Export roast batch data for AI consultation (ChatGPT).
     *
     * @param int $id
     * @param string $format
     * @return array Returns array with 'path' and 'data' keys
     * @throws Exception
     */
    public function exportForAI(int $id, string $format = 'json'): array
    {
        try {
            $roastBatch = $this->roastBatchRepository->findById($id);

            if (!$roastBatch) {
                throw new Exception('Roast batch not found.');
            }

            // Load bean relationship
            $roastBatch->load('bean');

            // Parse temperature profile (use temperature_log)
            $temperatureProfile = [];
            if ($roastBatch->temperature_log) {
                $temperatureProfile = is_string($roastBatch->temperature_log) 
                    ? json_decode($roastBatch->temperature_log, true) 
                    : $roastBatch->temperature_log;
            }

            // Calculate weight loss percentage
            $weightLoss = 0;
            if ($roastBatch->weight_in > 0 && $roastBatch->weight_out) {
                $weightLoss = (($roastBatch->weight_in - $roastBatch->weight_out) / $roastBatch->weight_in) * 100;
            }

            // Determine roast level based on duration and notes
            $roastLevel = 'medium'; // default
            if ($roastBatch->notes) {
                if (stripos($roastBatch->notes, 'light') !== false) $roastLevel = 'light';
                if (stripos($roastBatch->notes, 'dark') !== false) $roastLevel = 'dark';
            }

            // Format data for AI
            $aiData = [
                'batch_info' => [
                    'batch_code' => $roastBatch->batch_code,
                    'roast_date' => $roastBatch->roast_date,
                    'roast_level' => $roastLevel,
                    'status' => $roastBatch->status,
                ],
                'bean' => [
                    'name' => $roastBatch->bean->name ?? 'Unknown',
                    'origin' => $roastBatch->bean->origin ?? 'Unknown',
                    'varietas' => $roastBatch->bean->varietas ?? 'Unknown',
                    'process' => $roastBatch->bean->process ?? 'Unknown',
                    'density' => $roastBatch->bean->density ?? null,
                    'moisture' => $roastBatch->bean->moisture ?? null,
                ],
                'roast_metrics' => [
                    'weight_in' => (float) $roastBatch->weight_in,
                    'weight_out' => (float) ($roastBatch->weight_out ?? 0),
                    'weight_loss_percent' => round($weightLoss, 2),
                    'roast_duration' => $roastBatch->duration,
                ],
                'crack_events' => [
                    'first_crack_time' => $roastBatch->first_crack_time,
                    'second_crack_time' => $roastBatch->second_crack_time,
                ],
                'temperature_profile' => $temperatureProfile,
                'roaster_notes' => $roastBatch->notes,
                'metadata' => [
                    'created_at' => $roastBatch->created_at->toIso8601String(),
                    'updated_at' => $roastBatch->updated_at->toIso8601String(),
                    'export_date' => now()->toIso8601String(),
                    'system' => 'ROMS v1.0 - Kopi Parang Roastery',
                ],
            ];

            if ($format === 'json') {
                // Create exports directory if it doesn't exist
                $exportDir = storage_path('app/exports/roasts');
                if (!file_exists($exportDir)) {
                    mkdir($exportDir, 0755, true);
                }

                // Generate filename
                $filename = "roast-{$roastBatch->batch_code}-ai-export-" . now()->format('Y-m-d-His') . ".json";
                $filepath = $exportDir . '/' . $filename;

                // Write JSON file
                file_put_contents($filepath, json_encode($aiData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

                return [
                    'path' => $filepath,
                    'filename' => $filename,
                    'data' => $aiData,
                    'download_url' => route('roasts.download-ai-export', ['id' => $id, 'filename' => $filename]),
                ];
            }

            return [
                'data' => $aiData,
            ];
        } catch (Exception $e) {
            throw $e;
        }
    }
}

