<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\SearchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    private SearchService $searchService;

    public function __construct(SearchService $searchService)
    {
        $this->searchService = $searchService;
    }

    public function search(Request $request): JsonResponse
    {
        // Pobiera z żądania API wartość parametru q i zapisuje ją do zmiennej $term.
        $term = $request->input('q', '');

        $results = $this->searchService->search($term);

        return response()->json([
            'data' => $results,
        ]);
    }
}
