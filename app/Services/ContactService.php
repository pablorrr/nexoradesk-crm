<?php

namespace App\Services;

use App\Models\Contact;
use App\Repositories\ContactRepository;
use App\Repositories\CompanyRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ContactService
{
    private ContactRepository $contactRepository;
    private CompanyRepository $companyRepository;

    public function __construct(
        ContactRepository $contactRepository,
        CompanyRepository $companyRepository
    ) {
        $this->contactRepository = $contactRepository;
        $this->companyRepository = $companyRepository;
    }

    public function getAllContacts(array $filters = []): LengthAwarePaginator
    {
        $query = $this->contactRepository;

        $query->where('user_id', '=', auth()->id());

        if (isset($filters['search'])) {
            $query->search(
                $filters['search'],
                ['first_name', 'last_name', 'email']
            );
        }

        if (isset($filters['company_id'])) {
            $query->where('company_id', $filters['company_id']);
        }

        if (isset($filters['with'])) {
            $query->with($filters['with']);
        }

        return $query->paginate($filters['per_page'] ?? 15);
    }

    public function getContactById(
        int $id,
        array $with = []
    ): ?Contact {
        if (!empty($with)) {
            $this->contactRepository->with($with);
        }

        return $this->contactRepository
            ->where('user_id', '=', auth()->id())
            ->find($id);
    }

    public function createContact(array $data): Contact
    {
        if (isset($data['company_id'])) {
            $company = $this->companyRepository
                ->where('user_id', '=', auth()->id())
                ->find($data['company_id']);

            if (!$company) {
                throw new \Exception('Company not found');
            }
        }

        // Przypisanie kontaktu do aktualnie zalogowanego użytkownika.
        $data['user_id'] = auth()->id();

        return $this->contactRepository->create($data);
    }

    public function updateContact(int $id, array $data): Contact
    {
        if (isset($data['company_id'])) {
            $company = $this->companyRepository
                ->where('user_id', '=', auth()->id())
                ->find($data['company_id']);

            if (!$company) {
                throw new \Exception('Company not found');
            }
        }

        return $this->contactRepository
            ->where('user_id', '=', auth()->id())
            ->update($id, $data);
    }

    /**
     * SoftDelete pojedynczego kontaktu.
     */
    public function deleteContact(int $id): bool
    {
        return $this->contactRepository
            ->where('user_id', '=', auth()->id())
            ->delete($id);
    }

    /**
     * Lista usuniętych kontaktów zalogowanego użytkownika.
     */
    public function getDeletedContacts(): Collection
    {
        return Contact::onlyTrashed()
            ->where('user_id', '=', auth()->id())
            ->with('company')
            ->orderBy('deleted_at', 'desc')
            ->get();
    }

    /**
     * Masowe SoftDelete kontaktów należących do zalogowanego użytkownika.
     */
    public function bulkDeleteContacts(array $ids): int
    {
        $contacts = Contact::query()
            ->where('user_id', '=', auth()->id())
            ->whereIn('id', $ids)
            ->get();

        foreach ($contacts as $contact) {
            $contact->delete();
        }

        return $contacts->count();
    }

    /**
     * Przywrócenie usuniętego kontaktu.
     */
    public function restoreContact(int $id): ?Contact
    {
        $contact = Contact::onlyTrashed()
            ->where('user_id', '=', auth()->id())
            ->find($id);

        if (!$contact) {
            return null;
        }

        $contact->restore();

        return $contact->fresh();
    }

    public function searchContacts(string $term): Collection
    {
        return $this->contactRepository->searchByName($term);
    }
}
