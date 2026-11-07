<?php

namespace App\Repositories;

use App\Models\Deal;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class DealRepository extends BaseRepository
{
    public function __construct(Deal $model)
    {
        parent::__construct($model);
    }

    /**
     * Buduje zapytanie o transakcje dostępne dla zalogowanego użytkownika.
     *
     * Admin: wszystkie transakcje.
     * Manager: własne transakcje i transakcje przypisanych Employee.
     * Employee: wyłącznie własne transakcje.
     */
    private function accessibleDeals(bool $withTrashed = false): Builder
    {
        $user = auth()->user();

        abort_unless($user, 401);

        $query = $withTrashed
            ? Deal::onlyTrashed()
            : Deal::query();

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
     * Transakcje na wskazanym etapie.
     */
    public function byStage(int $stageId): Collection
    {
        return $this->accessibleDeals()
            ->where('deal_stage_id', $stageId)
            ->get();
    }

    /**
     * Transakcje powiązane z kontaktem.
     */
    public function byContact(int $contactId): Collection
    {
        return $this->accessibleDeals()
            ->where('contact_id', $contactId)
            ->get();
    }

    /**
     * Transakcje powiązane z firmą.
     */
    public function byCompany(int $companyId): Collection
    {
        return $this->accessibleDeals()
            ->where('company_id', $companyId)
            ->get();
    }

    /**
     * Zapytanie o transakcje dostępne dla użytkownika.
     */
    public function forCurrentUser(): self
    {
        $this->model = $this->accessibleDeals();

        return $this;
    }

    /**
     * Znajduje transakcje o podanych ID dostępne dla użytkownika.
     */
    public function findForCurrentUserByIds(array $ids): Collection
    {
        return $this->accessibleDeals()
            ->whereIn('id', $ids)
            ->get();
    }

    /**
     * Znajduje transakcję, do której użytkownik ma dostęp.
     */
    public function findForCurrentUser(int $id): ?Deal
    {
        return $this->accessibleDeals()->find($id);
    }

    /**
     * Aktualizuje dostępną transakcję.
     */
    public function updateForCurrentUser(int $id, array $data): Deal
    {
        $deal = $this->findForCurrentUser($id);

        if (!$deal) {
            throw (new ModelNotFoundException())
                ->setModel(Deal::class, [$id]);
        }

        unset($data['user_id']);

        $deal->update($data);

        return $deal->fresh();
    }

    /**
     * Usuwa dostępną transakcję.
     */
    public function deleteForCurrentUser(int $id): bool
    {
        $deal = $this->findForCurrentUser($id);

        if (!$deal) {
            return false;
        }

        return (bool) $deal->delete();
    }

    /**
     * Tworzy transakcję przypisaną do zalogowanego użytkownika.
     */
    public function createForCurrentUser(array $data): Deal
    {
        $user = auth()->user();

        abort_unless($user, 401);

        unset($data['user_id']);

        $data['user_id'] = $user->id;

        return Deal::create($data);
    }

    /**
     * Dołącza kontakt, firmę i etap do transakcji.
     */
    public function withRelations(): self
    {
        $this->model = $this->accessibleDeals()
            ->with(['contact', 'company', 'stage']);

        return $this;
    }

    /**
     * Aktywne transakcje.
     */
    public function active(): self
    {
        $this->model = $this->model
            ->where('is_won', false)
            ->where('is_lost', false);

        return $this;
    }

    /**
     * Wygrane transakcje.
     */
    public function won(): self
    {
        $this->model = $this->model
            ->where('is_won', true);

        return $this;
    }

    /**
     * Przegrane transakcje.
     */
    public function lost(): self
    {
        $this->model = $this->model
            ->where('is_lost', true);

        return $this;
    }

    /**
     * Lista usuniętych transakcji dostępnych dla użytkownika.
     */
    public function getDeletedForCurrentUser(): Collection
    {
        return $this->accessibleDeals(true)
            ->with(['contact', 'company', 'stage'])
            ->orderBy('deleted_at', 'desc')
            ->get();
    }

    /**
     * Masowe usuwanie dostępnych transakcji.
     */
    public function bulkDeleteForCurrentUser(array $ids): int
    {
        $deals = $this->accessibleDeals()
            ->whereIn('id', $ids)
            ->get();

        foreach ($deals as $deal) {
            $deal->delete();
        }

        return $deals->count();
    }

    /**
     * Przywraca usuniętą transakcję dostępną dla użytkownika.
     */
    public function restoreForCurrentUser(int $id): ?Deal
    {
        $deal = $this->accessibleDeals(true)->find($id);

        if (!$deal) {
            return null;
        }

        $deal->restore();

        return $deal->fresh();
    }
}
