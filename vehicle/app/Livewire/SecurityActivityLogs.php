<?php

namespace App\Livewire;

use App\Models\AccessLog;
use Livewire\Component;

class SecurityActivityLogs extends Component
{
    public ?array $selectedLog = null;

    public function openLog(int $logId): void
    {
        $log = AccessLog::query()
            ->with(['vehicle', 'driver', 'temporaryVisitor'])
            ->where('scanned_by_user_id', auth()->id())
            ->findOrFail($logId);

        $this->selectedLog = [
            'timestamp' => $log->scanned_at?->format('M d, Y h:i A'),
            'plate' => $log->vehicle?->plate_number ?? $log->temporaryVisitor?->vehicle_plate ?? '—',
            'owner' => $log->driver?->name ?? $log->temporaryVisitor?->owner_name ?? 'Temporary vehicle owner',
            'contact' => $log->driver?->email ?? $log->temporaryVisitor?->owner_contact ?? '—',
            'vehicle' => $log->vehicle ? trim($log->vehicle->make.' '.$log->vehicle->model) : ($log->temporaryVisitor?->vehicle_type ?? 'Temporary pass'),
            'movement' => ucfirst($log->event_type?->value ?? '—'),
            'result' => ucfirst($log->verification_outcome?->value ?? '—'),
            'gate' => $log->gate,
            'reason' => $log->temporaryVisitor?->reason_for_visit,
        ];
    }

    public function closeLog(): void
    {
        $this->selectedLog = null;
    }

    public function render()
    {
        return view('livewire.security-activity-logs', [
            'logs' => AccessLog::query()
                ->with(['vehicle', 'driver', 'temporaryVisitor'])
                ->where('scanned_by_user_id', auth()->id())
                ->latest('scanned_at')
                ->take(50)
                ->get(),
        ]);
    }
}
