<?php

namespace App\Models;

use App\Models\Concerns\HasArcadiaImage;
use Illuminate\Database\Eloquent\Model;

class HomepageSlide extends Model
{
    use HasArcadiaImage;

    protected $fillable = [
        'title',
        'caption',
        'alt_text',
        'image',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
