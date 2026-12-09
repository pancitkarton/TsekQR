<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Attributes\On;
use Livewire\Component;

class AdminDashboard extends Component
{
    public string $activeTab = 'overview';
    public string $search = '';
    public string $statusFilter = 'ALL';
    public ?int $reviewingId = null;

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
        $this->records = [
            [
                'id' => 1,
                'owner_name' => 'Juan Dela Cruz',
                'email' => 'juan.delacruz@iskolarngbayan.pup.edu.ph',
                'role' => 'Student',
                'plate_number' => 'ABC 1234',
                'vehicle_type' => 'Motorcycle',
                'or_expiry' => '2027-05-20',
                'account_status' => 'Pending',
                'vehicle_status' => 'INACTIVE',
            ],
            [
                'id' => 2,
                'owner_name' => 'Maria Santos',
                'email' => 'msantos@pup.edu.ph',
                'role' => 'Faculty',
                'plate_number' => 'XYZ 5678',
                'vehicle_type' => 'Sedan',
                'or_expiry' => '2027-08-14',
                'account_status' => 'Active',
                'vehicle_status' => 'ACTIVE',
            ],
            [
                'id' => 3,
                'owner_name' => 'Carlos Reyes',
                'email' => 'carlos.reyes@iskolarngbayan.pup.edu.ph',
                'role' => 'Student',
                'plate_number' => 'DEF 9012',
                'vehicle_type' => 'Motorcycle',
                'or_expiry' => '2027-04-10',
                'account_status' => 'Suspended',
                'vehicle_status' => 'ACTIVE',
            ],
            [
                'id' => 4,
                'owner_name' => 'Elena Gomez',
                'email' => 'egomez@pup.edu.ph',
                'role' => 'Admin Staff',
                'plate_number' => 'GHI 3456',
                'vehicle_type' => 'SUV',
                'or_expiry' => '2027-09-01',
                'account_status' => 'Pending',
                'vehicle_status' => 'INACTIVE',
            ],
        ];

        $this->violations = [
            [
                'id' => 1,
                'record_id' => 3,
                'plate_number' => 'DEF 9012',
                'owner_name' => 'Carlos Reyes',
                'reported_by' => 'Guard R. Mendoza',
                'description' => 'Unauthorized parking in faculty-reserved zone',
                'status' => 'Suspended',
            ],
            [
                'id' => 2,
                'record_id' => 2,
                'plate_number' => 'XYZ 5678',
                'owner_name' => 'Maria Santos',
                'reported_by' => 'Guard L. Bautista',
                'description' => 'Speeding beyond campus 15 km/h limit',
                'status' => 'Pending Review',
            ],
        ];

        $this->accessLogs = [
            [
                'timestamp' => 'Dec 09, 2026 07:45 AM',
                'plate_number' => 'XYZ 5678',
                'owner_name' => 'Maria Santos',
                'role' => 'Faculty',
                'direction' => 'IN',
            ],
            [
                'timestamp' => 'Dec 09, 2026 08:12 AM',
                'plate_number' => 'ABC 1234',
                'owner_name' => 'Juan Dela Cruz',
                'role' => 'Student',
                'direction' => 'IN',
            ],
            [
                'timestamp' => 'Dec 08, 2026 05:30 PM',
                'plate_number' => 'XYZ 5678',
                'owner_name' => 'Maria Santos',
                'role' => 'Faculty',
                'direction' => 'OUT',
            ],
        ];

        $this->visitors = [
            [
                'id' => 1,
                'visitor_name' => 'Engr. Paolo Ramirez',
                'plate_number' => 'VTR 1029',
                'purpose' => 'Physical Plant Inspection',
                'time_in' => '08:30 AM',
                'status' => 'Inside Campus',
            ],
            [
                'id' => 2,
                'visitor_name' => 'LBC Delivery Van',
                'plate_number' => 'NAA 8841',
                'purpose' => 'Admin Office Parcel Drop-off',
                'time_in' => '09:15 AM',
                'status' => 'Exited',
            ],
        ];

        $this->auditLogs = [
            [
                'timestamp' => 'Dec 08, 2026 04:30 PM',
                'admin' => 'Administrator',
                'action' => 'USER_SUSPENDED',
                'target' => 'Carlos Reyes (DEF 9012)',
                'transition' => 'Active -> Suspended',
            ],
        ];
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
    }

    public function closeVerificationModal(): void
    {
        $this->reviewingId = null;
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

    public function approveRegistration(int $id): void
    {
        foreach ($this->records as &$record) {
            if ($record['id'] === $id) {
                $prevAccount = $record['account_status'];
                $prevVehicle = $record['vehicle_status'];

                $record['account_status'] = 'Active';
                $record['vehicle_status'] = 'ACTIVE';

                $this->syncUserModelStatus($record['email'], 'Active');
                $this->addAuditLog('APPROVE_REGISTRATION', "{$record['owner_name']} ({$record['plate_number']})", "{$prevAccount}/{$prevVehicle} -> Active/ACTIVE");
                break;
            }
        }
        unset($record);

        $this->closeVerificationModal();
        session()->flash('message', 'Owner and vehicle registration approved.');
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
