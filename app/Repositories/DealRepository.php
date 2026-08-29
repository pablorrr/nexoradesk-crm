<?php

namespace App\Repositories;

use App\Models\Deal;
use Illuminate\Database\Eloquent\Collection;

class DealRepository extends BaseRepository
{
    public function __construct(Deal $model)
    {
        parent::__construct($model);
    }

    /**
     * Get all deals assigned to a specific stage.
     * One stage can contain many deals.
     */
    public function byStage(int $stageId): Collection
    {
        return $this->model
            ->where('deal_stage_id', $stageId)
            ->get();
    }

    /**
     * Get all deals belonging to a specific contact.
     * One contact can have many deals.
     */
    public function byContact(int $contactId): Collection
    {
        return $this->model
            ->where('contact_id', $contactId)
            ->get();
    }

    /**
     * Get all deals belonging to a specific company.
     * One company can have many deals.
     */
    public function byCompany(int $companyId): Collection
    {
        return $this->model
            ->where('company_id', $companyId)
            ->get();
    }

    /**
     * Load the contact, company and deal stage relationships.
     * Prevents additional queries when accessing related data.
     */
    public function withRelations(): self
    {
        $this->model = $this->model->with([
            'contact',
            'company',
            'stage',
        ]);

        return $this;
    }

    /**
     * Get only active deals.
     * Active means the deal is neither won nor lost.
     */
    public function active(): self
    {
        $this->model = $this->model
            ->where('is_won', false)
            ->where('is_lost', false);

        return $this;
    }

    /**
     * Get only won deals.
     */
    public function won(): self
    {
        $this->model = $this->model
            ->where('is_won', true);

        return $this;
    }

    /**
     * Get only lost deals.
     */
    public function lost(): self
    {
        $this->model = $this->model
            ->where('is_lost', true);

        return $this;
    }
}
