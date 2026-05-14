<?php

namespace App\Http\Controllers;

use App\Services\BeanService;
use App\Http\Requests\Bean\StoreBeanRequest;
use App\Http\Requests\Bean\UpdateBeanRequest;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;
use Exception;

class BeanController extends Controller
{
    /**
     * @var BeanService
     */
    protected $beanService;

    /**
     * BeanController constructor.
     *
     * @param BeanService $beanService
     */
    public function __construct(BeanService $beanService)
    {
        $this->beanService = $beanService;
    }

    /**
     * Display a listing of beans.
     *
     * @param Request $request
     * @return Response
     */
    public function index(Request $request): Response
    {
        $filters = [
            'search' => $request->get('search'),
            'status' => $request->get('status'),
            'origin' => $request->get('origin'),
            'low_stock' => $request->boolean('low_stock'),
            'sort_by' => $request->get('sort_by', 'created_at'),
            'sort_order' => $request->get('sort_order', 'desc'),
        ];

        $beans = $this->beanService->getAllBeans($filters, $request->get('per_page', 15));

        return Inertia::render('Beans/Index', [
            'beans' => $beans,
            'filters' => $filters,
            'statistics' => $this->beanService->getBeanStatistics(),
        ]);
    }

    /**
     * Show the form for creating a new bean.
     *
     * @return Response
     */
    public function create(): Response
    {
        return Inertia::render('Beans/Create');
    }

    /**
     * Store a newly created bean.
     *
     * @param StoreBeanRequest $request
     * @return RedirectResponse
     */
    public function store(StoreBeanRequest $request): RedirectResponse
    {
        try {
            $this->beanService->createBean($request->validated());

            return redirect()
                ->route('beans.index')
                ->with('success', 'Bean created successfully.');
        } catch (Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified bean.
     *
     * @param int $id
     * @return Response
     */
    public function show(int $id): Response
    {
        $bean = $this->beanService->getBeanById($id);

        if (!$bean) {
            abort(404, 'Bean not found.');
        }

        return Inertia::render('Beans/Show', [
            'bean' => $bean,
        ]);
    }

    /**
     * Show the form for editing the specified bean.
     *
     * @param int $id
     * @return Response
     */
    public function edit(int $id): Response
    {
        $bean = $this->beanService->getBeanById($id);

        if (!$bean) {
            abort(404, 'Bean not found.');
        }

        return Inertia::render('Beans/Edit', [
            'bean' => $bean,
        ]);
    }

    /**
     * Update the specified bean.
     *
     * @param UpdateBeanRequest $request
     * @param int $id
     * @return RedirectResponse
     */
    public function update(UpdateBeanRequest $request, int $id): RedirectResponse
    {
        try {
            $this->beanService->updateBean($id, $request->validated());

            return redirect()
                ->route('beans.index')
                ->with('success', 'Bean updated successfully.');
        } catch (Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified bean.
     *
     * @param int $id
     * @return RedirectResponse
     */
    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->beanService->deleteBean($id);

            return redirect()
                ->route('beans.index')
                ->with('success', 'Bean deleted successfully.');
        } catch (Exception $e) {
            return redirect()
                ->back()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Update bean stock.
     *
     * @param Request $request
     * @param int $id
     * @return RedirectResponse
     */
    public function updateStock(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'operation' => ['required', 'in:increase,decrease'],
        ]);

        try {
            $this->beanService->updateStock(
                $id,
                $request->amount,
                $request->operation
            );

            return redirect()
                ->back()
                ->with('success', 'Stock updated successfully.');
        } catch (Exception $e) {
            return redirect()
                ->back()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }
}
