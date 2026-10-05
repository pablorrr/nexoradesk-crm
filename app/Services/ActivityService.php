<?php

namespace App\Services;

use App\Models\Activity;
use App\Repositories\ActivityRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class ActivityService
{
    private ActivityRepository $activityRepository;

    public function __construct(ActivityRepository $activityRepository)
    {
        $this->activityRepository = $activityRepository;
    }

    /**
     * Zapisuje nową aktywność dla rekordu CRM.
     */
    public function log(
        Model $subject,
        string $action,
        ?string $description = null,
        ?string $oldValue = null,
        ?string $newValue = null,
        ?int $userId = null
    ): Activity {
        return $this->activityRepository->create([
            'user_id' => $userId ?? auth()->id(),
            'subject_type' => $subject->getMorphClass(),
            'subject_id' => $subject->getKey(),
            'action' => $action,
            'description' => $description,
            'old_value' => $oldValue,
            'new_value' => $newValue,
        ]);
    }

    /**
     * Pobiera ostatnie aktywności zalogowanego użytkownika.
     */
    public function getRecentActivities(int $limit = 10): Collection
    {
        return $this->activityRepository->recent($limit);
    }

    /**
     * Pobiera aktywności konkretnego rekordu CRM.
     */
    public function getActivitiesForSubject(
        Model $subject
    ): Collection {
        return $this->activityRepository->forSubjectWithUser(
            $subject->getMorphClass(),
            $subject->getKey()
        );
    }
}
