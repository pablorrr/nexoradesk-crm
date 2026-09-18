<?php

namespace App\Repositories;

use App\Models\Contact;
use Illuminate\Database\Eloquent\Collection;

class ContactRepository extends BaseRepository
{
    public function __construct(Contact $model)
    {
        parent::__construct($model);
    }

    public function searchByCompany(int $companyId): Collection
    {
        return $this->model
            ->where('user_id', auth()->id())
            ->where('company_id', $companyId)
            ->get();
    }

    public function searchByName(string $name): Collection
    {
        return $this->model
            ->where('user_id', auth()->id())
            ->where(function ($query) use ($name) {
                $query->where('first_name', 'like', "%{$name}%")
                    ->orWhere('last_name', 'like', "%{$name}%");
            })
            ->get();
    }

    public function searchByEmail(string $email): ?Contact
    {
        return $this->model
            ->where('user_id', auth()->id())
            ->where('email', $email)
            ->first();
    }
}
