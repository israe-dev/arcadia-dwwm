<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class AnimalViewCounterService
{
    private string $storagePath = 'nosql/animal_views.json';

    // Incrémente le compteur de consultation d'un animal dans le stockage JSON local
    public function incrementView(int $animalId, string $animalName): int
    {
        $data = $this->readAll();
        $key = (string) $animalId;

        if (!isset($data[$key])) {
            $data[$key] = [
                'animal_id' => $animalId,
                'name' => $animalName,
                'views_count' => 0,
            ];
        }

        $data[$key]['name'] = $animalName;
        $data[$key]['views_count'] = (int) $data[$key]['views_count'] + 1;

        $this->writeAll($data);

        return $data[$key]['views_count'];
    }

    // Retourne les statistiques triées par nombre de vues décroissant
    public function getAllStats(): array
    {
        $data = array_values($this->readAll());

        usort($data, fn ($a, $b) => ($b['views_count'] ?? 0) <=> ($a['views_count'] ?? 0));

        return $data;
    }

    private function readAll(): array
    {
        if (!Storage::disk('local')->exists($this->storagePath)) {
            return [];
        }

        $content = Storage::disk('local')->get($this->storagePath);
        $decoded = json_decode($content, true);

        return is_array($decoded) ? $decoded : [];
    }

    private function writeAll(array $data): void
    {
        Storage::disk('local')->put(
            $this->storagePath,
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }
}