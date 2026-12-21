<?php

namespace App\Livewire;

use App\Models\TemporaryVisitor;
use App\Services\SqlCrudService;
use Illuminate\Support\Str;
use Livewire\Component;

class TemporaryVisitorPass extends Component
{
    public string $vehiclePlate = '';
    public string $vehicleType = 'Car';

    public string $customVehicleType = '';
    public string $vehicleMake = '';
    public string $vehicleModel = '';
    public string $vehicleColor = '';
    public string $ownerName = '';
    public string $ownerContact = '';
    public string $reasonForVisit = '';
    public string $durationHours = 'within_day';
    public ?TemporaryVisitor $createdVisitor = null;

    public function createPass(): void
    {
        $data = $this->validate([
            'vehiclePlate' => ['required', 'string', 'max:30'],
            'vehicleType' => ['required', 'string', 'max:50'],
            'customVehicleType' => ['required_if:vehicleType,Other', 'nullable', 'string', 'max:50'],
            'vehicleMake' => ['nullable', 'string', 'max:100'],
            'vehicleModel' => ['nullable', 'string', 'max:100'],
            'vehicleColor' => ['nullable', 'string', 'max:50'],
            'ownerName' => ['required', 'string', 'max:255'],
            'ownerContact' => ['nullable', 'string', 'max:100'],
            'reasonForVisit' => ['required', 'string', 'max:255'],
            'durationHours' => ['required', 'string', 'in:1,4,8,24,48,within_day'],
        ]);

        $now = now();
        $expiresAt = $data['durationHours'] === 'within_day'
            ? $now->copy()->setTime(21, 0, 0)
            : $now->copy()->addHours((int) $data['durationHours']);

        $values = [
            'qr_token' => Str::random(64),
            'vehicle_plate' => strtoupper($data['vehiclePlate']),
            'vehicle_type' => $data['vehicleType'] === 'Other'
                ? $data['customVehicleType']
                : $data['vehicleType'],
            'vehicle_make' => $data['vehicleMake'] ?: null,
            'vehicle_model' => $data['vehicleModel'] ?: null,
            'vehicle_color' => $data['vehicleColor'] ?: null,
            'owner_name' => $data['ownerName'],
            'owner_contact' => $data['ownerContact'] ?: null,
            'reason_for_visit' => $data['reasonForVisit'],
            'issued_by_user_id' => auth()->id(),
            'valid_from' => $now,
            'expires_at' => $expiresAt,
            'status' => 'active',
        ];
        $visitorId = app(SqlCrudService::class)->createTemporaryVisitor($values);
        $this->createdVisitor = $visitorId
            ? TemporaryVisitor::findOrFail($visitorId)
            : TemporaryVisitor::create($values);
    }

    public function render()
    {
        return view('livewire.temporary-visitor-pass');
    }
}
