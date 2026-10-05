<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ActivityResource;
use App\Models\Activity;
use App\Services\ActivityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    private ActivityService $activityService;

    public function __construct(ActivityService $activityService)
    {
        $this->activityService = $activityService;
    }

    /**
     * Lista ostatnich aktywności zalogowanego użytkownika.
     */
    public function index(Request $request): JsonResponse
    {
        $limit = min(
            (int) $request->get('limit', 10),
            50
        );

        $activities = $this->activityService
            ->getRecentActivities($limit);

        return response()->json([
            'data' => ActivityResource::collection($activities),
        ]);
    }

    /**
     * Pokazuje pojedynczą aktywność.
     */
    public function show(int $id): JsonResponse
    {
        $activity = Activity::query()
            ->where('user_id', auth()->id())
            ->with('user', 'subject')
            ->find($id);

        if (!$activity) {
            return response()->json([
                'message' => 'Activity not found',
            ], 404);
        }

        return response()->json([
            'data' => new ActivityResource($activity),
        ]);
    }
}
