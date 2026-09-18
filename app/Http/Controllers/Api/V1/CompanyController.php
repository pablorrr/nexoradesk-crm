<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCompanyRequest;
use App\Http\Requests\UpdateCompanyRequest;
use App\Http\Resources\CompanyResource;
use App\Services\CompanyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CompanyController extends Controller
{//todo:dodoaj funkcje usuwania rekordow
    private CompanyService $companyService;

    public function __construct(CompanyService $companyService)
    {
        $this->companyService = $companyService;
    }

    public function index(Request $request): JsonResponse
    {
        $companies = $this->companyService->getAllCompanies($request->all());
        return response()->json([
            'data' => CompanyResource::collection($companies->items()),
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
        $company = $this->companyService->createCompany($request->validated());
        return response()->json([
            'data' => CompanyResource::make($company),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $company = $this->companyService->getCompanyById($id, ['contacts', 'deals']);
        if (!$company) {
            return response()->json(['message' => 'Company not found'], 404);
        }
        return response()->json([
            'data' => CompanyResource::make($company),
        ]);
    }

    public function update(UpdateCompanyRequest $request, int $id): JsonResponse
    {
        $company = $this->companyService->updateCompany($id, $request->validated());
        return response()->json([
            'data' => CompanyResource::make($company),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->companyService->deleteCompany($id);
        if (!$deleted) {
            return response()->json(['message' => 'Company not found'], 404);
        }
        return response()->json(['message' => 'Company deleted successfully']);
    }
}
