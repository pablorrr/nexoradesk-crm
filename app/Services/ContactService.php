<?php

namespace App\Services;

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
            $query->search($filters['search'], ['first_name', 'last_name', 'email']);
        }

        if (isset($filters['company_id'])) {
            $query->where('company_id', $filters['company_id']);
        }

        if (isset($filters['with'])) {
            $query->with($filters['with']);
        }

        return $query->paginate($filters['per_page'] ?? 15);
    }

    public function getContactById(int $id, array $with = []): ?\App\Models\Contact
    {
        if (!empty($with)) {
            $this->contactRepository->with($with);
        }

        return $this->contactRepository->find($id);
    }

    public function createContact(array $data): \App\Models\Contact
    {
        if (isset($data['company_id'])) {
            $company = $this->companyRepository->find($data['company_id']);

            if (!$company) {
                throw new \Exception('Company not found');
            }
        }

        // Przypisanie kontaktu do aktualnie zalogowanego użytkownika.
        $data['user_id'] = auth()->id();

        return $this->contactRepository->create($data);
    }

    public function updateContact(int $id, array $data): \App\Models\Contact
    {
        if (isset($data['company_id'])) {
            $company = $this->companyRepository->find($data['company_id']);

            if (!$company) {
                throw new \Exception('Company not found');
            }
        }

        return $this->contactRepository->update($id, $data);
    }

    public function deleteContact(int $id): bool
    {
        return $this->contactRepository->delete($id);
    }

    public function searchContacts(string $term): Collection
    {
        return $this->contactRepository->searchByName($term);
    }
}
