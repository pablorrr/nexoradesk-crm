<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDealStageRequest;
use App\Http\Requests\UpdateDealStageRequest;
use App\Http\Resources\DealStageResource;
use App\Repositories\DealStageRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DealStageController extends Controller
{
    private DealStageRepository $dealStageRepository;

    public function __construct(DealStageRepository $dealStageRepository)
    {
        $this->dealStageRepository = $dealStageRepository;
    }

    public function index(Request $request): JsonResponse
    {
        $stages = $this->dealStageRepository->ordered()->get();
        return response()->json([
            'data' => DealStageResource::collection($stages),
        ]);
    }

    public function store(StoreDealStageRequest $request): JsonResponse
    {
        $stage = $this->dealStageRepository->create($request->validated());
        return response()->json([
            'data' => DealStageResource::make($stage),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $stage = $this->dealStageRepository->with(['deals'])->find($id);
        if (!$stage) {
            return response()->json(['message' => 'Deal stage not found'], 404);
        }
        return response()->json([
            'data' => DealStageResource::make($stage),
        ]);
    }

    public function update(UpdateDealStageRequest $request, int $id): JsonResponse
    {
        $stage = $this->dealStageRepository->update($id, $request->validated());
        return response()->json([
            'data' => DealStageResource::make($stage),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->dealStageRepository->delete($id);
        if (!$deleted) {
            return response()->json(['message' => 'Deal stage not found'], 404);
        }
        return response()->json(['message' => 'Deal stage deleted successfully']);
    }
}
