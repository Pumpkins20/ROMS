<?php

namespace App\Http\Controllers;

use App\Services\RoastBatchService;
use App\Services\BeanService;
use App\Http\Requests\RoastBatch\StoreRoastBatchRequest;
use App\Http\Requests\RoastBatch\UpdateRoastBatchRequest;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Exception;

class RoastBatchController extends Controller
{
    /**
     * @var RoastBatchService
     */
    protected $roastBatchService;

    /**
     * @var BeanService
     */
    protected $beanService;

    /**
     * RoastBatchController constructor.
     *
     * @param RoastBatchService $roastBatchService
     * @param BeanService $beanService
     */
    public function __construct(RoastBatchService $roastBatchService, BeanService $beanService)
    {
        $this->roastBatchService = $roastBatchService;
        $this->beanService = $beanService;
    }

    /**
     * Display a listing of roast batches.
     *
     * @param Request $request
     * @return Response
     */
    public function index(Request $request): Response
    {
        $filters = [
            'search' => $request->get('search'),
            'status' => $request->get('status'),
            'bean_id' => $request->get('bean_id'),
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'sort_by' => $request->get('sort_by', 'roast_date'),
            'sort_order' => $request->get('sort_order', 'desc'),
        ];

        $roastBatches = $this->roastBatchService->getAllRoastBatches($filters, $request->get('per_page', 15));
        $beans = $this->beanService->getActiveBeans();

        return Inertia::render('Roasts/Index', [
            'roastBatches' => $roastBatches,
            'beans' => $beans,
            'filters' => $filters,
            'statistics' => $this->roastBatchService->getRoastStatistics(),
        ]);
    }

    /**
     * Show the form for creating a new roast batch.
     *
     * @return Response
     */
    public function create(): Response
    {
        $beans = $this->beanService->getActiveBeans();

        return Inertia::render('Roasts/Create', [
            'beans' => $beans,
        ]);
    }

    /**
     * Store a newly created roast batch.
     *
     * @param StoreRoastBatchRequest $request
     * @return RedirectResponse
     */
    public function store(StoreRoastBatchRequest $request): RedirectResponse
    {
        try {
            $this->roastBatchService->createRoastBatch($request->validated());

            return redirect()
                ->route('roasts.index')
                ->with('success', 'Roast batch created successfully.');
        } catch (Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified roast batch.
     *
     * @param int $id
     * @return Response
     */
    public function show(int $id): Response
    {
        $roastBatch = $this->roastBatchService->getRoastBatchById($id);

        if (!$roastBatch) {
            abort(404, 'Roast batch not found.');
        }

        return Inertia::render('Roasts/Show', [
            'roastBatch' => $roastBatch,
        ]);
    }

    /**
     * Show the form for editing the specified roast batch.
     *
     * @param int $id
     * @return Response
     */
    public function edit(int $id): Response
    {
        $roastBatch = $this->roastBatchService->getRoastBatchById($id);

        if (!$roastBatch) {
            abort(404, 'Roast batch not found.');
        }

        $beans = $this->beanService->getActiveBeans();

        return Inertia::render('Roasts/Edit', [
            'roastBatch' => $roastBatch,
            'beans' => $beans,
        ]);
    }

    /**
     * Update the specified roast batch.
     *
     * @param UpdateRoastBatchRequest $request
     * @param int $id
     * @return RedirectResponse
     */
    public function update(UpdateRoastBatchRequest $request, int $id): RedirectResponse
    {
        try {
            $this->roastBatchService->updateRoastBatch($id, $request->validated());

            return redirect()
                ->route('roasts.index')
                ->with('success', 'Roast batch updated successfully.');
        } catch (Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified roast batch.
     *
     * @param int $id
     * @return RedirectResponse
     */
    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->roastBatchService->deleteRoastBatch($id);

            return redirect()
                ->route('roasts.index')
                ->with('success', 'Roast batch deleted successfully.');
        } catch (Exception $e) {
            return redirect()
                ->back()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Start roasting a batch.
     *
     * @param int $id
     * @return RedirectResponse
     */
    public function startRoasting(int $id): RedirectResponse
    {
        try {
            $this->roastBatchService->startRoasting($id);

            return redirect()
                ->back()
                ->with('success', 'Roasting started successfully. Bean stock has been deducted.');
        } catch (Exception $e) {
            return redirect()
                ->back()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Finish roasting a batch.
     *
     * @param Request $request
     * @param int $id
     * @return RedirectResponse
     */
    public function finishRoasting(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'weight_out' => ['required', 'numeric', 'min:0.01'],
            'duration' => ['nullable', 'integer', 'min:1'],
            'temperature_log' => ['nullable', 'array'],
            'first_crack_time' => ['nullable', 'integer', 'min:0'],
            'second_crack_time' => ['nullable', 'integer', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        try {
            $this->roastBatchService->finishRoasting($id, $request->only([
                'weight_out',
                'duration',
                'temperature_log',
                'first_crack_time',
                'second_crack_time',
                'notes',
            ]));

            return redirect()
                ->back()
                ->with('success', 'Roast completed successfully.');
        } catch (Exception $e) {
            return redirect()
                ->back()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Generate roast report.
     *
     * @param int $id
     * @return RedirectResponse
     */
    public function generateReport(int $id): JsonResponse
    {
        try {
            $reportData = $this->roastBatchService->generateReport($id);

            return response()->json([
                'success' => true,
                'message' => 'Report generated successfully',
                'data' => [
                    'report_path' => $reportData['report_path'],
                    'download_url' => route('roasts.download-report', $id),
                    'filename' => $reportData['filename'],
                ],
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Download generated PDF report.
     *
     * @param int $id
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function downloadReport(int $id): BinaryFileResponse
    {
        try {
            $roastBatch = $this->roastBatchService->getRoastBatchById($id);
            
            if (!$roastBatch || !$roastBatch->report_path) {
                abort(404, 'Report not found. Please generate the report first.');
            }

            $filepath = storage_path('app/' . $roastBatch->report_path);
            
            if (!file_exists($filepath)) {
                abort(404, 'Report file not found on server.');
            }

            return response()->download($filepath, basename($roastBatch->report_path), [
                'Content-Type' => 'application/pdf',
            ]);
        } catch (Exception $e) {
            abort(500, 'Failed to download report: ' . $e->getMessage());
        }
    }

    /**
     * Export roast batch data for AI consultation.
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function exportForAI(int $id): \Illuminate\Http\JsonResponse
    {
        try {
            $exportData = $this->roastBatchService->exportForAI($id, 'json');

            return response()->json([
                'success' => true,
                'message' => 'Export generated successfully for AI consultation',
                'data' => [
                    'filename' => $exportData['filename'],
                    'download_url' => $exportData['download_url'],
                    'preview' => $exportData['data'],
                ],
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Download AI export file.
     *
     * @param int $id
     * @param string $filename
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function downloadAIExport(int $id, string $filename): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $filepath = storage_path('app/exports/roasts/' . $filename);

        if (!file_exists($filepath)) {
            abort(404, 'Export file not found');
        }

        return response()->download($filepath, $filename, [
            'Content-Type' => 'application/json',
        ]);
    }
}

