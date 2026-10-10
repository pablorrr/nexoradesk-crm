<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactRequest;
use App\Http\Requests\UpdateContactRequest;
use App\Http\Resources\ActivityResource;
use App\Http\Resources\ContactResource;
use App\Services\ActivityService;
use App\Services\ContactService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    private ContactService $contactService;

    private ActivityService $activityService;

    public function __construct(
        ContactService $contactService,
        ActivityService $activityService
    ) {
        $this->contactService = $contactService;
        $this->activityService = $activityService;
    }

    public function index(Request $request): JsonResponse
    {
        $contacts = $this->contactService->getAllContacts($request->all());

        return response()->json([
            'data' => ContactResource::collection($contacts->items()),
            'meta' => [
                'current_page' => $contacts->currentPage(),
                'per_page' => $contacts->perPage(),
                'total' => $contacts->total(),
                'last_page' => $contacts->lastPage(),
            ],
        ]);
    }

    public function store(StoreContactRequest $request): JsonResponse
    {
        $contact = $this->contactService->createContact($request->validated());

        return response()->json([
            'data' => ContactResource::make($contact),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $contact = $this->contactService->getContactById($id, ['company']);

        if (!$contact) {
            return response()->json([
                'message' => 'Contact not found',
            ], 404);
        }

        return response()->json([
            'data' => ContactResource::make($contact),
        ]);
    }

    /**
     * Historia aktywności konkretnego kontaktu.
     */
    public function activities(int $id): JsonResponse
    {
        $contact = $this->contactService->getContactById($id);

        if (!$contact) {
            return response()->json([
                'message' => 'Contact not found',
            ], 404);
        }

        $activities = $this->activityService->getActivitiesForSubject($contact);

        return response()->json([
            'data' => ActivityResource::collection($activities),
        ]);
    }

    public function update(UpdateContactRequest $request, int $id): JsonResponse
    {
        $contact = $this->contactService->updateContact(
            $id,
            $request->validated()
        );

        return response()->json([
            'data' => ContactResource::make($contact),
        ]);
    }

    /**
     * SoftDelete pojedynczego kontaktu.
     */
    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->contactService->deleteContact($id);

        if (!$deleted) {
            return response()->json([
                'message' => 'Contact not found',
            ], 404);
        }

        return response()->json([
            'message' => 'Contact deleted successfully',
        ]);
    }

    /**
     * Lista usuniętych kontaktów zalogowanego użytkownika.
     */
    public function deleted(): JsonResponse
    {
        $contacts = $this->contactService->getDeletedContacts();

        return response()->json([
            'data' => ContactResource::collection($contacts),
        ]);
    }

    /**
     * Masowe SoftDelete kontaktów.
     */
    public function bulkDestroy(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'distinct'],
        ]);

        $deletedCount = $this->contactService->bulkDeleteContacts(
            $validated['ids']
        );

        return response()->json([
            'message' => "Usunięto {$deletedCount} kontaktów.",
            'deleted_count' => $deletedCount,
        ]);
    }

    /**
     * Przywrócenie usuniętego kontaktu.
     */
    public function restore(int $id): JsonResponse
    {
        $contact = $this->contactService->restoreContact($id);

        if (!$contact) {
            return response()->json([
                'message' => 'Contact not found',
            ], 404);
        }

        return response()->json([
            'data' => ContactResource::make($contact),
        ]);
    }
}
