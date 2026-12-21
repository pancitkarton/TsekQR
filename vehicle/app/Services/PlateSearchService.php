<?php

namespace App\Services;

use App\Models\Vehicle;
use Illuminate\Support\Collection;

class PlateSearchService
{
    public function search(string $input, int $limit = 5): Collection
    {
        $normalized = $this->normalize($input);

        if ($normalized === '') {
            return collect();
        }

        return Vehicle::query()
            ->with('driver')
            ->whereRaw(
                "UPPER(REPLACE(REPLACE(REPLACE(plate_number, ' ', ''), '-', ''), '_', '')) LIKE ?",
                ['%'.$normalized.'%'],
            )
            ->orderByRaw(
                "CASE WHEN UPPER(REPLACE(REPLACE(REPLACE(plate_number, ' ', ''), '-', ''), '_', '')) LIKE ? THEN 0 ELSE 1 END",
                [$normalized.'%'],
            )
            ->orderBy('plate_number')
            ->limit($limit)
            ->get();
    }

    public function normalize(string $input): string
    {
        return strtoupper(preg_replace('/[\s\-_.]+/', '', trim($input)) ?? '');
    }
}
