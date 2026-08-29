<?php

namespace App\Repositories;

use App\Models\DealStage;

class DealStageRepository extends BaseRepository
{
    public function __construct(DealStage $model)
    {
        parent::__construct($model);
    }

    public function ordered(): self
    {
        $this->model = $this->model
            ->orderBy('order', 'asc');

        return $this;
    }

    public function default(): ?DealStage
    {
        return $this->model
            ->where('is_default', true)
            ->first();
    }
}
