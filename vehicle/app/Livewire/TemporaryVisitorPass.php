<?php

namespace App\Livewire;

use App\Models\TemporaryVisitor;
use Illuminate\Support\Str;
use Livewire\Component;

class TemporaryVisitorPass extends Component
{
    public string $vehiclePlate = '';
    public string $vehicleType = 'Car';
    public string $vehicleMake = '';
    public string $vehicleModel = '';
    public string $vehicleColor = '';
    public string $ownerName = '';
    public string $ownerContact = '';
    public string $reasonForVisit = '';
    public int $durationHours = 4;
    public ?TemporaryVisitor $createdVisitor = null;

    public function createPass(): void
    {
        $data = $this->validate([
            'vehiclePlate' => ['required', 'string', 'max:30'],
            'vehicleType' => ['required', 'string', 'max:50'],
            'vehicleMake' => ['nullable', 'string', 'max:100'],
            'vehicleModel' => ['nullable', 'string', 'max:100'],
            'vehicleColor' => ['nullable', 'string', 'max:50'],
            'ownerName' => ['required', 'string', 'max:255'],
            'ownerContact' => ['nullable', 'string', 'max:100'],
            'reasonForVisit' => ['required', 'string', 'max:255'],
            'durationHours' => ['required', 'integer', 'in:1,4,8,24,48'],
        ]);

        $now = now();
        $this->createdVisitor = TemporaryVisitor::create([
            'qr_token' => Str::random(64),
            'vehicle_plate' => strtoupper($data['vehiclePlate']),
            'vehicle_type' => $data['vehicleType'],
            'vehicle_make' => $data['vehicleMake'] ?: null,
            'vehicle_model' => $data['vehicleModel'] ?: null,
            'vehicle_color' => $data['vehicleColor'] ?: null,
            'owner_name' => $data['ownerName'],
            'owner_contact' => $data['ownerContact'] ?: null,
            'reason_for_visit' => $data['reasonForVisit'],
            'issued_by_user_id' => auth()->id(),
            'valid_from' => $now,
            'expires_at' => $now->copy()->addHours((int) $data['durationHours']),
            'status' => 'active',
        ]);
    }

    public function render()
    {
        return view('livewire.temporary-visitor-pass');
    }
}
