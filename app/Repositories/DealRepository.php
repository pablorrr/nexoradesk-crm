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
     * Get all deals assigned to a specific stage
     * and belonging to the current user.
     */
    public function byStage(int $stageId): Collection
    {
        return $this->model
            ->where('user_id', auth()->id())
            ->where('deal_stage_id', $stageId)
            ->get();
    }

    /**
     * Get all deals belonging to a specific contact
     * and the current user.
     */
    public function byContact(int $contactId): Collection
    {
        return $this->model
            ->where('user_id', auth()->id())
            ->where('contact_id', $contactId)
            ->get();
    }

    /**
     * Get all deals belonging to a specific company
     * and the current user.
     */
    public function byCompany(int $companyId): Collection
    {
        return $this->model
            ->where('user_id', auth()->id())
            ->where('company_id', $companyId)
            ->get();
    }

    /**
     * Start a query limited to deals belonging
     * to the currently authenticated user.
     */
    public function forCurrentUser(): self
    {
        $this->model = $this->model
            ->where('user_id', auth()->id());

        return $this;
    }

    /**
     * Find a deal belonging to the current user.
     */
    public function findForCurrentUser(int $id): ?Deal
    {
        return $this->model
            ->where('user_id', auth()->id())
            ->find($id);
    }

    /**
     * Update a deal belonging to the current user.
     */
    public function updateForCurrentUser(int $id, array $data): Deal
    {
        $deal = $this->findForCurrentUser($id);

        if (!$deal) {
            throw new \Illuminate\Database\Eloquent\ModelNotFoundException();
        }

        $deal->update($data);

        return $deal->fresh();
    }

    /**
     * Delete a deal belonging to the current user.
     */
    public function deleteForCurrentUser(int $id): bool
    {
        $deal = $this->findForCurrentUser($id);

        if (!$deal) {
            return false;
        }

        return $deal->delete();
    }

    /**
     * Create a deal assigned to the currently authenticated user.
     *
     * user_id is always taken from the authenticated user.
     */
    public function createForCurrentUser(array $data): Deal
    {
        $data['user_id'] = auth()->id();

        return $this->getModel()->create($data);
    }

    /**
     * Load the contact, company and deal stage relationships.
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

    /**
     * Get deleted deals belonging to the current user.
     */
    public function getDeletedForCurrentUser(): Collection
    {
        return $this->model
            ->onlyTrashed()
            ->where('user_id', auth()->id())
            ->with([
                'contact',
                'company',
                'stage',
            ])
            ->orderBy('deleted_at', 'desc')
            ->get();
    }

    /**
     * SoftDelete multiple deals belonging to the current user.
     */
    public function bulkDeleteForCurrentUser(array $ids): int
    {
        $deals = $this->model
            ->where('user_id', auth()->id())
            ->whereIn('id', $ids)
            ->get();

        foreach ($deals as $deal) {
            $deal->delete();
        }

        return $deals->count();
    }

    /**
     * Restore a deleted deal belonging to the current user.
     */
    public function restoreForCurrentUser(int $id): ?Deal
    {
        $deal = $this->model
            ->onlyTrashed()
            ->where('user_id', auth()->id())
            ->find($id);

        if (!$deal) {
            return null;
        }

        $deal->restore();

        return $deal->fresh();
    }
}
