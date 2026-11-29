<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Storage;

trait HasArcadiaImage
{
    public function getImageUrlAttribute(): ?string
    {
        $path = $this->image;

        if (!is_string($path) || $path === '') {
            return null;
        }

        return str_starts_with($path, 'uploads/')
            ? Storage::disk('public')->url($path)
            : asset('images/'.$path);
    }

    public function getImageAvailableAttribute(): bool
    {
        $path = $this->image;

        if (!is_string($path) || $path === '' || str_contains($path, '..')) {
            return false;
        }

        if (str_starts_with($path, 'uploads/')) {
            return Storage::disk('public')->exists($path);
        }

        return is_file(public_path('images/'.$path));
    }
}
