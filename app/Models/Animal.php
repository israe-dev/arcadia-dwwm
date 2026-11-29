<?php

namespace App\Models;

use App\Models\Concerns\HasArcadiaImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Animal extends Model
{
    use HasArcadiaImage;

    protected $fillable = [
        'habitat_id',
        'name',
        'breed',
        'health_state',
        'image',
    ];

    public function habitat(): BelongsTo
    {
        return $this->belongsTo(Habitat::class);
    }

    public function veterinaryReports(): HasMany
    {
        return $this->hasMany(VeterinaryReport::class);
    }

    public function foodConsumptions(): HasMany
    {
        return $this->hasMany(FoodConsumption::class);
    }
}