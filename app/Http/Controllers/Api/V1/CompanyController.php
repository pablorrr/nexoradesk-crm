<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCompanyRequest;
use App\Http\Requests\UpdateCompanyRequest;
use App\Http\Resources\ActivityResource;
use App\Http\Resources\CompanyResource;
use App\Services\ActivityService;
use App\Services\CompanyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CompanyController extends Controller
{//todo: spraedz jeszcze raz role userow oraz dostepnosc do zasobow wg roli!!!
    private CompanyService $companyService;

    private ActivityService $activityService;

    public function __construct(
        CompanyService $companyService,
        ActivityService $activityService
    ) {
        $this->companyService = $companyService;
        $this->activityService = $activityService;
    }

    public function index(Request $request): JsonResponse
    {
        $companies = $this->companyService->getAllCompanies(
            $request->all()
        );

        return response()->json([
            'data' => CompanyResource::collection(
                $companies->items()
            ),
            'meta' => [
                'current_page' => $companies->currentPage(),
                'per_page' => $companies->perPage(),
                'total' => $companies->total(),
                'last_page' => $companies->lastPage(),
            ],
        ]);
    }

    public function store(StoreCompanyRequest $request): JsonResponse
    {
        $company = $this->companyService->createCompany(
            $request->validated()
        );

        return response()->json([
            'data' => CompanyResource::make($company),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $company = $this->companyService->getCompanyById(
            $id,
            ['contacts', 'deals']
        );

        if (!$company) {
            return response()->json([
                'message' => 'Company not found',
            ], 404);
        }

        return response()->json([
            'data' => CompanyResource::make($company),
        ]);
    }

    /**
     * Pobiera historię aktywności konkretnej firmy.
     */
    public function activities(int $id): JsonResponse
    {
        $company = $this->companyService->getCompanyById($id);

        if (!$company) {
            return response()->json([
                'message' => 'Company not found',
            ], 404);
        }

        $activities = $this->activityService
            ->getActivitiesForSubject($company);

        return response()->json([
            'data' => ActivityResource::collection($activities),
        ]);
    }

    public function update(
        UpdateCompanyRequest $request,
        int $id
    ): JsonResponse {
        $company = $this->companyService->updateCompany(
            $id,
            $request->validated()
        );

        return response()->json([
            'data' => CompanyResource::make($company),
        ]);
    }

    /**
     * SoftDelete firmy.
     */
    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->companyService->deleteCompany($id);

        if (!$deleted) {
            return response()->json([
                'message' => 'Company not found',
            ], 404);
        }

        return response()->json([
            'message' => 'Company deleted successfully',
        ]);
    }

    /**
     * Lista usuniętych firm zalogowanego użytkownika.
     */
    public function deleted(): JsonResponse
    {
        $companies = $this->companyService->getDeletedCompanies();

        return response()->json([
            'data' => CompanyResource::collection($companies),
        ]);
    }

    /**
     * Masowe SoftDelete firm.
     */
    public function bulkDestroy(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'distinct'],
        ]);

        $deletedCount = $this->companyService->bulkDeleteCompanies(
            $validated['ids']
        );

        return response()->json([
            'message' => "Usunięto {$deletedCount} firm.",
            'deleted_count' => $deletedCount,
        ]);
    }

    /**
     * Przywrócenie usuniętej firmy.
     */
    public function restore(int $id): JsonResponse
    {
        $company = $this->companyService->restoreCompany($id);

        if (!$company) {
            return response()->json([
                'message' => 'Company not found',
            ], 404);
        }

        return response()->json([
            'data' => CompanyResource::make($company),
        ]);
    }
}
