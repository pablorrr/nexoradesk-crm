<?php

namespace App\Repositories;

use App\Models\Activity;
use Illuminate\Database\Eloquent\Collection;

class ActivityRepository extends BaseRepository
{
    public function __construct(Activity $model)
    {
        parent::__construct($model);
    }

    /**
     * Pobiera aktywności konkretnego użytkownika.
     */
    public function forUser(int $userId): self
    {
        $this->model = $this->model
            ->where('user_id', $userId);

        return $this;
    }

    /**
     * Pobiera aktywności konkretnego rekordu CRM.
     */
    public function forSubject(
        string $subjectType,
        int $subjectId
    ): self {
        $this->model = $this->model
            ->where('subject_type', $subjectType)
            ->where('subject_id', $subjectId);

        return $this;
    }

    /**
     * Pobiera ostatnie aktywności użytkownika.
     */
    public function recent(int $limit = 10): Collection
    {
        return $this->model
            ->where('user_id', auth()->id())
            ->with('user', 'subject')
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * Pobiera aktywności konkretnego rekordu.
     */
    public function forSubjectWithUser(
        string $subjectType,
        int $subjectId
    ): Collection {
        return $this->model
            ->where('user_id', auth()->id())
            ->where('subject_type', $subjectType)
            ->where('subject_id', $subjectId)
            ->with('user')
            ->latest()
            ->get();
    }
}
