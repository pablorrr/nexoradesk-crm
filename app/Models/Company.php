<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Company extends Model
{ //todo: dprawdz poprawny zapis   wszytskich table z poziomu fornt end fiorlmulraz i wi ch wwyswietlanie front end, badaj roznice dla roznych userow , maja widziec rozne wartoci.
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'website',
        'industry',
        'phone',
        'email',
        'address',
        'city',
        'state',
        'country',
        'postal_code',
        'notes',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class);
    }

    public function deals(): HasMany
    {
        return $this->hasMany(Deal::class);
    }
}
