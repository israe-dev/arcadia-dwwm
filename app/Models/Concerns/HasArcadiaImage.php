<?php

namespace App\Models\Concerns;

trait HasArcadiaImage
{
    public function getImageUrlAttribute(): ?string
    {
        $path = $this->image;

        if (!is_string($path) || $path === '') {
            return null;
        }

        return asset('images/'.$path);
    }

    public function getImageAvailableAttribute(): bool
    {
        $path = $this->image;

        if (!is_string($path) || $path === '' || str_contains($path, '..')) {
            return false;
        }

        return is_file(public_path('images/'.$path));
    }
}
