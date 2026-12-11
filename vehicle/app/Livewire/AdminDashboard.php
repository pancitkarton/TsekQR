<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Attributes\On;
use Livewire\Component;
use App\Enums\RegistrationStatus;
use App\Enums\VehicleStatus;
use App\Models\Vehicle;
use App\Notifications\AccountActivationNotification;
use App\Services\QrCodeService;

class AdminDashboard extends Component
{
    public string $activeTab = 'overview';
    public string $search = '';
    public string $statusFilter = 'ALL';
    public ?int $reviewingId = null;
    public string $rejectionReason = '';

    // Academic cutoff controls
    public string $semesterCutoff = '2027-02-15';
    public string $schoolYearCutoff = '2027-07-31';

    // Registered Owner & Vehicle records
    public array $records = [];
    public array $violations = [];
    public array $accessLogs = [];
    public array $visitors = [];
    public array $auditLogs = [];

    public function mount(): void
    {
        $this->records = Vehicle::with('driver')
    ->where('registration_status', RegistrationStatus::Pending)
    ->get()
    ->map(function (Vehicle $vehicle): array {
        return [
            'id' => $vehicle->id,
            'owner_name' => $vehicle->driver?->name ?? 'Unknown',
            'email' => $vehicle->driver?->email ?? '',
            'role' => $vehicle->driver?->affiliation?->value ?? '',
            'plate_number' => $vehicle->plate_number,
            'vehicle_type' => $vehicle->vehicle_type,
            'or_expiry' => $vehicle->or_expiry_date?->format('Y-m-d'),
            // The dashboard UI uses title/uppercase labels for filtering and badges.
            'account_status' => ucfirst($vehicle->driver?->account_status?->value ?? 'pending'),
            'vehicle_status' => strtoupper($vehicle->status?->value ?? 'inactive'),
        ];
    })
    ->toArray();
    }

    #[On('switch-tab')]
    public function switchTab(string $tab): void
    {
        $this->activeTab = $tab;
        $this->dispatch('section-changed', section: $tab);
    }

    public function openVerificationModal(int $id): void
    {
        $this->reviewingId = $id;
        $this->rejectionReason = '';
    }

    public function closeVerificationModal(): void
    {
        $this->reviewingId = null;
        $this->rejectionReason = '';
    }

    public function getReviewingRecordProperty(): ?array
    {
        if ($this->reviewingId === null) {
            return null;
        }

        foreach ($this->records as $record) {
            if ($record['id'] === $this->reviewingId) {
                return $record;
            }
        }

        return null;
    }

    public function getReviewingVehicleProperty(): ?Vehicle
    {
        if ($this->reviewingId === null) {
            return null;
        }

        return Vehicle::with(['documents', 'driver.documents'])->find($this->reviewingId);
    }

public function approveRegistration(int $id, QrCodeService $qrCodeService): void
{
    $vehicle = Vehicle::with('driver')->findOrFail($id);

    $vehicle->update([
        'registration_status' => RegistrationStatus::Approved,
        'status' => VehicleStatus::Active,
        'driver_authorization_status' => 'active',
        'driver_authorization_active' => true,
        'driver_authorized_from' => now()->toDateString(),
        'approved_by_user_id' => auth()->id(),
        'approved_at' => now(),
    ]);

    $qrCodeService->issue($vehicle->fresh());

    $user = $vehicle->driver;

    if ($user) {
        $user->notify(new AccountActivationNotification());
    }

    $this->closeVerificationModal();
    $this->records = array_values(array_filter(
        $this->records,
        fn (array $record): bool => $record['id'] !== $id
    ));

    session()->flash(
        'message',
        'Vehicle approved. An activation email was sent to the registered user.'
    );
}

    public function declineRegistration(int $id): void
    {
        $this->validate([
            'rejectionReason' => ['required', 'string', 'max:1000'],
        ], [
            'rejectionReason.required' => 'Please provide a reason for declining this registration.',
        ]);

        $vehicle = Vehicle::findOrFail($id);

        $vehicle->update([
            'registration_status' => RegistrationStatus::Rejected,
            'status' => VehicleStatus::Inactive,
            'rejection_reason' => trim($this->rejectionReason),
        ]);

        $this->records = array_values(array_filter(
            $this->records,
            fn (array $record): bool => $record['id'] !== $id
        ));

        $this->closeVerificationModal();

        session()->flash('message', 'Vehicle registration declined and the reason was recorded.');
    }

    public function updateRuleBasedVehicleStatus(int $id, string $newStatus): void
    {
        $newStatus = strtoupper($newStatus);

        if (!in_array($newStatus, ['ACTIVE', 'INACTIVE'], true)) {
            return;
        }

        foreach ($this->records as &$record) {
            if ($record['id'] === $id) {
                $previous = $record['vehicle_status'];
                if ($previous === $newStatus) {
                    return;
                }

                $record['vehicle_status'] = $newStatus;
                $this->addAuditLog('RULE_BASED_VEHICLE_STATUS', $record['plate_number'], "{$previous} -> {$newStatus}");
                break;
            }
        }
        unset($record);

        session()->flash('message', "Vehicle status updated to {$newStatus}.");
    }

    public function approveViolationAndSuspendUser(int $violationId): void
    {
        foreach ($this->violations as &$violation) {
            if ($violation['id'] === $violationId) {
                $violation['status'] = 'Suspended';

                foreach ($this->records as &$record) {
                    if ($record['id'] === $violation['record_id']) {
                        $prevAccount = $record['account_status'];
                        $record['account_status'] = 'Suspended';

                        $this->syncUserModelStatus($record['email'], 'Suspended');
                        $this->addAuditLog('USER_SUSPENDED', "{$record['owner_name']} ({$record['plate_number']})", "{$prevAccount} -> Suspended");
                        break;
                    }
                }
                unset($record);
                break;
            }
        }
        unset($violation);

        session()->flash('message', 'Violation confirmed and user account suspended.');
    }

    public function liftUserSuspension(int $recordId): void
    {
        foreach ($this->records as &$record) {
            if ($record['id'] === $recordId) {
                $prevAccount = $record['account_status'];
                $record['account_status'] = 'Active';

                $this->syncUserModelStatus($record['email'], 'Active');
                $this->addAuditLog('USER_SUSPENSION_LIFTED', "{$record['owner_name']} ({$record['plate_number']})", "{$prevAccount} -> Active");
                break;
            }
        }
        unset($record);

        foreach ($this->violations as &$violation) {
            if ($violation['record_id'] === $recordId && $violation['status'] === 'Suspended') {
                $violation['status'] = 'Resolved';
            }
        }
        unset($violation);

        session()->flash('message', 'User account suspension lifted.');
    }

    public function saveCutoffs(): void
    {
        $this->addAuditLog('ACADEMIC_CUTOFFS_UPDATED', 'Semester & School Year', "Sem: {$this->semesterCutoff}, SY: {$this->schoolYearCutoff}");
        session()->flash('message', 'Academic validity cutoffs updated.');
    }

    public function getTrafficForecastProperty(): array
    {
        $alpha = 0.3;
        $monthlyData = [
            ['month' => 'Aug (Baseline)', 'actual' => 420],
            ['month' => 'Sep (Baseline)', 'actual' => 460],
            ['month' => 'Oct (Baseline)', 'actual' => 450],
            ['month' => 'Nov (Baseline)', 'actual' => 430],
            ['month' => 'Dec (Baseline)', 'actual' => 210],
        ];

        $series = [];
        $forecast = (float) $monthlyData[0]['actual'];

        foreach ($monthlyData as $row) {
            $actual = (float) $row['actual'];
            $series[] = [
                'month' => $row['month'],
                'actual' => (int) $actual,
                'forecast' => round($forecast, 1),
            ];
            $forecast = ($alpha * $actual) + ((1 - $alpha) * $forecast);
        }

        $nextPrediction = (int) round($forecast);
        $average = array_sum(array_column($monthlyData, 'actual')) / count($monthlyData);

        if ($nextPrediction < ($average * 0.7)) {
            $advisory = 'Low campus vehicle traffic projected: Suitable window for facility maintenance or campus events.';
        } elseif ($nextPrediction > ($average * 1.15)) {
            $advisory = 'High campus vehicle traffic projected: Recommend assigning extra security personnel at the gate.';
        } else {
            $advisory = 'Normal campus vehicle volume projected: Standard gate monitoring operations are sufficient.';
        }

        return [
            'series' => $series,
            'next_prediction' => $nextPrediction,
            'alpha' => $alpha,
            'chart_max' => max(array_map(
                fn (array $point): float => max($point['actual'], $point['forecast']),
                $series,
            )),
            'advisory' => $advisory,
        ];
    }

    protected function syncUserModelStatus(string $email, string $status): void
    {
        try {
            User::where('email', $email)->update(['account_status' => $status]);
        } catch (\Throwable $e) {
            // Safe fallback when running UI-only without migrated database columns
        }
    }

    protected function addAuditLog(string $action, string $target, string $transition): void
    {
        array_unshift($this->auditLogs, [
            'timestamp' => now()->format('M d, Y h:i A'),
            'admin' => 'Administrator',
            'action' => $action,
            'target' => $target,
            'transition' => $transition,
        ]);
    }

    public function render()
    {
        $filteredRecords = array_filter($this->records, function (array $item) {
            $matchesSearch = $this->search === ''
                || stripos($item['plate_number'], $this->search) !== false
                || stripos($item['owner_name'], $this->search) !== false;

            $matchesStatus = $this->statusFilter === 'ALL'
                || $item['vehicle_status'] === $this->statusFilter;

            return $matchesSearch && $matchesStatus;
        });

        $pendingRecords = array_filter($this->records, fn ($r) => $r['account_status'] === 'Pending');

        $kpis = [
            'active_vehicles' => count(array_filter($this->records, fn ($r) => $r['vehicle_status'] === 'ACTIVE')),
            'pending_approvals' => count($pendingRecords),
            'suspended_users' => count(array_filter($this->records, fn ($r) => $r['account_status'] === 'Suspended')),
            'visitors_inside' => count(array_filter($this->visitors, fn ($v) => $v['status'] === 'Inside Campus')),
        ];

        return view('livewire.admin-dashboard', [
            'filteredRecords' => $filteredRecords,
            'pendingRecords' => $pendingRecords,
            'kpis' => $kpis,
            'forecastData' => $this->trafficForecast,
        ]);
    }
}
