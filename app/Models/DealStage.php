<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;


class DealStage extends Model
{

    protected $fillable = [
        'name',
        'order',
        'color',
        'is_default',
    ];

    protected $casts = [
        'order' => 'integer',
        'is_default' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function deals(): HasMany
    {
        return $this->hasMany(Deal::class, 'deal_stage_id');
    }
}
