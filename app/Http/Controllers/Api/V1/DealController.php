<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\MoveDealStageRequest;
use App\Http\Requests\StoreDealRequest;
use App\Http\Requests\UpdateDealRequest;
use App\Http\Resources\ActivityResource;
use App\Http\Resources\DealResource;
use App\Services\ActivityService;
use App\Services\DealService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DealController extends Controller
{
    private DealService $dealService;

    private ActivityService $activityService;

    public function __construct(
        DealService $dealService,
        ActivityService $activityService
    ) {
        $this->dealService = $dealService;
        $this->activityService = $activityService;
    }

    public function index(Request $request): JsonResponse
    {
        $deals = $this->dealService->getAllDeals($request->all());

        return response()->json([
            'data' => DealResource::collection($deals->items()),
            'meta' => [
                'current_page' => $deals->currentPage(),
                'per_page' => $deals->perPage(),
                'total' => $deals->total(),
                'last_page' => $deals->lastPage(),
            ],
        ]);
    }

    public function store(StoreDealRequest $request): JsonResponse
    {
        $deal = $this->dealService->createDeal($request->validated());

        return response()->json([
            'data' => DealResource::make($deal),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $deal = $this->dealService->getDealById($id);

        if (!$deal) {
            return response()->json([
                'message' => 'Deal not found',
            ], 404);
        }

        return response()->json([
            'data' => DealResource::make($deal),
        ]);
    }

    /**
     * Historia aktywności konkretnego Deala.
     */
    public function activities(int $id): JsonResponse
    {
        $deal = $this->dealService->getDealById($id);

        if (!$deal) {
            return response()->json([
                'message' => 'Deal not found',
            ], 404);
        }

        $activities = $this->activityService->getActivitiesForSubject($deal);

        return response()->json([
            'data' => ActivityResource::collection($activities),
        ]);
    }

    public function update(UpdateDealRequest $request, int $id): JsonResponse
    {
        $deal = $this->dealService->updateDeal(
            $id,
            $request->validated()
        );

        return response()->json([
            'data' => DealResource::make($deal),
        ]);
    }

    public function updateStage(
        MoveDealStageRequest $request,
        int $id
    ): JsonResponse {
        $deal = $this->dealService->updateDealStage(
            $id,
            $request->validated()['stage_id']
        );

        return response()->json([
            'data' => DealResource::make($deal),
        ]);
    }

    /**
     * SoftDelete pojedynczego Deala.
     */
    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->dealService->deleteDeal($id);

        if (!$deleted) {
            return response()->json([
                'message' => 'Deal not found',
            ], 404);
        }

        return response()->json([
            'message' => 'Deal deleted successfully',
        ]);
    }

    /**
     * Lista usuniętych Deals zalogowanego użytkownika.
     */
    public function deleted(): JsonResponse
    {
        try {
            $deals = $this->dealService->getDeletedDeals();

            return response()->json([
                'data' => DealResource::collection($deals),
            ]);
        } catch (\Throwable $e) {
            \Log::error('DELETED DEALS DISPLAY ERROR', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'user_id' => auth()->id(),
                'trace' => $e->getTraceAsString(),
            ]);

            throw $e;
        }
    }

    /**
     * Masowe SoftDelete Deals.
     */
    public function bulkDestroy(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'ids' => ['required', 'array', 'min:1'],
                'ids.*' => ['integer', 'distinct'],
            ]);

            $deletedCount = $this->dealService->bulkDeleteDeals(
                $validated['ids']
            );

            return response()->json([
                'message' => "Usunięto {$deletedCount} deals.",
                'deleted_count' => $deletedCount,
            ]);
        } catch (\Throwable $e) {
            \Log::error('BULK DELETE DEALS ERROR', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'user_id' => auth()->id(),
                'trace' => $e->getTraceAsString(),
            ]);

            throw $e;
        }
    }

    /**
     * Przywrócenie usuniętego Deala.
     */
    public function restore(int $id): JsonResponse
    {
        $deal = $this->dealService->restoreDeal($id);

        if (!$deal) {
            return response()->json([
                'message' => 'Deal not found',
            ], 404);
        }

        return response()->json([
            'data' => DealResource::make($deal),
        ]);
    }
}
