<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Contact;

use App\Repositories\CompanyRepository;
use App\Repositories\ContactRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class ContactService
{
    private ActivityService $activityService;

    public function __construct(
        private ContactRepository $contactRepository,
        private CompanyRepository $companyRepository,
        ActivityService $activityService
    ) {
        $this->activityService = $activityService;
    }

    /**
     * Kontakty dostępne dla zalogowanego użytkownika.
     *
     * Admin: wszystkie kontakty.
     * Manager: własne kontakty i kontakty przypisanych Employee.
     * Employee: wyłącznie własne kontakty.
     */
    private function accessibleContacts(bool $withTrashed = false): Builder
    {
        $user = auth()->user();

        abort_unless($user, 401);

        $query = $withTrashed
            ? Contact::onlyTrashed()
            : Contact::query();

        if ($user->isAdmin()) {
            return $query;
        }

        if ($user->isManager()) {
            $employeeIds = $user->employees()
                ->where('role', 'employee')
                ->select('id');

            return $query->where(function (Builder $query) use ($user, $employeeIds) {
                $query->where('user_id', $user->id)
                    ->orWhereIn('user_id', $employeeIds);
            });
        }

        return $query->where('user_id', $user->id);
    }

    /**
     * Firmy, które użytkownik może przypisać do kontaktu.
     */
    private function accessibleCompanies(): Builder
    {
        $user = auth()->user();

        abort_unless($user, 401);

        $query = Company::query();

        if ($user->isAdmin()) {
            return $query;
        }

        if ($user->isManager()) {
            $employeeIds = $user->employees()
                ->where('role', 'employee')
                ->select('id');

            return $query->where(function (Builder $query) use ($user, $employeeIds) {
                $query->where('user_id', $user->id)
                    ->orWhereIn('user_id', $employeeIds);
            });
        }

        return $query->where('user_id', $user->id);
    }

    /**
     * Lista kontaktów z obsługą wyszukiwania i paginacji.
     */
    public function getAllContacts(array $filters = []): LengthAwarePaginator
    {
        $query = $this->accessibleContacts();

        if (isset($filters['search'])) {
            $term = $filters['search'];

            $query->where(function (Builder $query) use ($term) {
                $query->where('first_name', 'like', "%{$term}%")
                    ->orWhere('last_name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%");
            });
        }

        if (isset($filters['company_id'])) {
            $query->where('company_id', $filters['company_id']);
        }

        if (isset($filters['with'])) {
            $query->with($filters['with']);
        }

        return $query->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Pobranie pojedynczego kontaktu.
     */
    public function getContactById(
        int $id,
        array $with = []
    ): ?Contact {
        return $this->accessibleContacts()
            ->with($with)
            ->find($id);
    }

    /**
     * Utworzenie kontaktu.
     */
    public function createContact(array $data): Contact
    {
        if (!empty($data['company_id'])) {
            $company = $this->accessibleCompanies()
                ->find($data['company_id']);

            if (!$company) {
                throw new \Exception('Company not found');
            }
        }

        // Nowy kontakt zawsze należy do aktualnie zalogowanego użytkownika.
        $data['user_id'] = auth()->id();

        $contact = Contact::create($data);

        $this->activityService->log(
            $contact,
            'created',
            "Contact {$contact->first_name} {$contact->last_name} was created."
        );

        return $contact;
    }

    /**
     * Aktualizacja kontaktu.
     */
    public function updateContact(int $id, array $data): Contact
    {
        $contact = $this->accessibleContacts()->find($id);

        if (!$contact) {
            abort(404);
        }

        if (!empty($data['company_id'])) {
            $company = $this->accessibleCompanies()
                ->find($data['company_id']);

            if (!$company) {
                throw new \Exception('Company not found');
            }
        }

        // Nie pozwalamy zmienić właściciela kontaktu przez przesłane dane.
        unset($data['user_id']);

        $oldValues = $contact->only(array_keys($data));

        $contact->update($data);
        $contact->refresh();

        $this->activityService->log(
            $contact,
            'updated',
            "Contact {$contact->first_name} {$contact->last_name} was updated.",
            json_encode($oldValues),
            json_encode($data)
        );

        return $contact;
    }

    /**
     * SoftDelete pojedynczego kontaktu.
     */
    public function deleteContact(int $id): bool
    {
        $contact = $this->accessibleContacts()->find($id);

        if (!$contact) {
            return false;
        }

        $deleted = $contact->delete();

        if ($deleted) {
            $this->activityService->log(
                $contact,
                'deleted',
                "Contact {$contact->first_name} {$contact->last_name} was deleted."
            );
        }

        return $deleted;
    }

    /**
     * Lista usuniętych kontaktów dostępnych dla użytkownika.
     */
    public function getDeletedContacts(): Collection
    {
        return $this->accessibleContacts(true)
            ->with('company')
            ->orderBy('deleted_at', 'desc')
            ->get();
    }

    /**
     * Masowe usuwanie dostępnych kontaktów.
     */
    public function bulkDeleteContacts(array $ids): int
    {
        $contacts = $this->accessibleContacts()
            ->whereIn('id', $ids)
            ->get();

        foreach ($contacts as $contact) {
            $contact->delete();

            $this->activityService->log(
                $contact,
                'deleted',
                "Contact {$contact->first_name} {$contact->last_name} was deleted."
            );
        }

        return $contacts->count();
    }

    /**
     * Przywrócenie usuniętego kontaktu.
     */
    public function restoreContact(int $id): ?Contact
    {
        $contact = $this->accessibleContacts(true)->find($id);

        if (!$contact) {
            return null;
        }

        $contact->restore();
        $contact->refresh();

        $this->activityService->log(
            $contact,
            'restored',
            "Contact {$contact->first_name} {$contact->last_name} was restored."
        );

        return $contact;
    }

    /**
     * Wyszukiwanie kontaktów.
     */
    public function searchContacts(string $term): Collection
    {
        return $this->accessibleContacts()
            ->where(function (Builder $query) use ($term) {
                $query->where('first_name', 'like', "%{$term}%")
                    ->orWhere('last_name', 'like', "%{$term}%")
                    ->orWhereRaw(
                        "CONCAT(first_name, ' ', last_name) LIKE ?",
                        ["%{$term}%"]
                    );
            })
            ->get();
    }
}
