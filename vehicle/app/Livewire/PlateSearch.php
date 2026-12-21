<?php

namespace App\Livewire;

use App\Services\PlateSearchService;
use Livewire\Component;

class PlateSearch extends Component
{
    public string $plateLookup = '';
    public array $plateResults = [];
    public int $plateLimit = 5;
    public bool $plateHasMore = false;
    public bool $navigateToScanner = false;

    public function mount(bool $navigateToScanner = false): void
    {
        $this->navigateToScanner = $navigateToScanner;
    }

    public function updatedPlateLookup(): void
    {
        $this->plateLimit = 5;
        $this->runPlateSearch();
    }

    public function findPlate(): void
    {
        $this->plateLimit = 5;
        $this->runPlateSearch();
    }

    public function seeMorePlateResults(): void
    {
        $this->plateLimit += 5;
        $this->runPlateSearch();
    }

    public function selectPlate(int $vehicleId): void
    {
        if ($this->navigateToScanner) {
            $this->dispatch('plate-vehicle-selected', vehicleId: $vehicleId);
            $this->dispatch('section-changed', section: 'scan');
            return;
        }

        $this->dispatch('plate-vehicle-selected', vehicleId: $vehicleId);
    }

    public function render()
    {
        return view('livewire.plate-search');
    }

    private function runPlateSearch(): void
    {
        $lookup = trim($this->plateLookup);

        if ($lookup === '') {
            $this->plateResults = [];
            $this->plateHasMore = false;
            return;
        }

        $service = app(PlateSearchService::class);
        $vehicles = $service->search($lookup, $this->plateLimit + 1);

        $this->plateHasMore = $vehicles->count() > $this->plateLimit;
        $this->plateResults = $vehicles
            ->take($this->plateLimit)
            ->map(fn ($vehicle): array => [
                'id' => $vehicle->id,
                'plate_number' => $vehicle->plate_number,
                'description' => trim($vehicle->make.' '.$vehicle->model).' · '.($vehicle->driver?->name ?? 'Registered vehicle'),
            ])
            ->values()
            ->all();
    }
}
