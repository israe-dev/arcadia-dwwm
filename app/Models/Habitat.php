<?php

namespace App\Models;

use App\Models\Concerns\HasArcadiaImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Habitat extends Model
{
    use HasArcadiaImage;

    protected $fillable = [
        'name',
        'description',
        'image',
        'vet_comment',
    ];

    public function animals(): HasMany
    {
        return $this->hasMany(Animal::class);
    }
}