<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ZooHours extends Model
{
    protected $fillable = [
        'opening_days',
        'opens_at',
        'closes_at',
        'last_admission_at',
    ];

    public static function current(): self
    {
        $hours = static::query()->find(1);

        if ($hours !== null) {
            return $hours;
        }

        $hours = new static([
            'opening_days' => 'Tous les jours',
            'opens_at' => '09:00',
            'closes_at' => '18:00',
            'last_admission_at' => '17:00',
        ]);
        $hours->id = 1;

        return $hours;
    }
}
