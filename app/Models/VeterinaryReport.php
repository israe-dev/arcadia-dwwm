<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VeterinaryReport extends Model
{
    protected $fillable = [
        'animal_id',
        'user_id',
        'visit_date',
        'animal_state',
        'proposed_food',
        'food_grams',
        'details',
    ];

    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
            'food_grams' => 'integer',
        ];
    }

    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class);
    }

    public function veterinarian(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
