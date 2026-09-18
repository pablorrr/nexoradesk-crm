<?php

namespace App\Repositories;

use App\Models\Company;
use Illuminate\Database\Eloquent\Collection;

class CompanyRepository extends BaseRepository
{
    public function __construct(Company $model)
    {
        parent::__construct($model);
    }

    public function searchByName(string $name): Collection
    {
        return $this->model
            ->where('user_id', auth()->id())
            ->where('name', 'like', "%{$name}%")
            ->get();
    }

    public function withContacts(): self
    {
        $this->model = $this->model->with('contacts');
        return $this;
    }

    public function withDeals(): self
    {
        $this->model = $this->model->with('deals');
        return $this;
    }
}
