<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'subject_type',
        'subject_id',
        'action',
        'description',
        'old_value',
        'new_value',
    ];

    /**
     * User who performed the activity.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Polymorphic relationship to the CRM record.
     *
     * "Morphing" allows one Activity to belong to
     * different CRM models, for example:
     *
     * Activity -> Company
     * Activity -> Contact
     * Activity -> Deal
     * Activity -> Task
     *
     * Laravel uses subject_type and subject_id to determine
     * which model and record the activity belongs to.
     */
    public function subject(): MorphTo
    {
        return $this->morphTo();
    }
}
