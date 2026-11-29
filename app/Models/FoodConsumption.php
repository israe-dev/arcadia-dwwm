<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FoodConsumption extends Model
{
    protected $fillable = [
        'animal_id',
        'user_id',
        'consumed_at',
        'food_name',
        'quantity_grams',
    ];

    protected function casts(): array
    {
        return [
            'consumed_at' => 'datetime',
            'quantity_grams' => 'integer',
        ];
    }

    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}