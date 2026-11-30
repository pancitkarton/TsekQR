<?php

namespace App\Livewire;

use Livewire\Attributes\On;
use Livewire\Component;

class AdminDashboard extends Component
{
    public string $activeTab = 'overview';

    public string $search = '';

    public string $statusFilter = 'all';

    // Modal state for LTO License & Document Verification
    public ?int $inspectingRegistrationId = null;

    public string $decisionReason = '';

    // Modal state for Enforcing / Lifting Driver Suspension
    public ?int $reviewingViolationId = null;

    public string $suspensionJustification = '';

    // Expandable co-driver drawer state
    public ?int $expandedVehicleId = null;

    #[On('switch-tab')]
    public function switchTab(string $tab): void
    {
        $this->activeTab = $tab;
        $this->reset(['search', 'statusFilter']);
        $this->dispatch('section-changed', section: $tab);
    }

    public function toggleVehicleDrivers(int $vehicleId): void
    {
        $this->expandedVehicleId = $this->expandedVehicleId === $vehicleId ? null : $vehicleId;
    }

    public function openRegistrationModal(int $registrationId): void
    {
        $this->inspectingRegistrationId = $registrationId;
        $this->decisionReason = '';
    }

    public function closeRegistrationModal(): void
    {
        $this->inspectingRegistrationId = null;
        $this->decisionReason = '';
    }

    public function openViolationModal(int $violationId): void
    {
        $this->reviewingViolationId = $violationId;
        $this->suspensionJustification = '';
    }

    public function closeViolationModal(): void
    {
        $this->reviewingViolationId = null;
        $this->suspensionJustification = '';
    }

    public function render()
    {
        // Placeholder datasets structured around TsekQR's Two-Layer FSM.
        // Replace these arrays with calls to your team's backend services/models.
        $stats = [
            'active_vehicles' => 142,
            'inactive_vehicles' => 28,
            'suspended_drivers' => 4,
            'pending_registrations' => 5,
            'pending_violations' => 3,
            'todays_scans' => 318,
        ];

        $pendingRegistrations = [
            [
                'id' => 101,
                'plate_number' => 'ABC-1234',
                'vehicle_type' => 'Motorcycle (2-Wheel)',
                'required_lto_code' => 'A / A1',
                'applicant_name' => 'Maria Clara Santos',
                'role' => 'Student (BSIT 3-1)',
                'driver_type' => 'Main Driver',
                'submitted_at' => 'Nov 30, 2026 • 09:15 AM',
            ],
            [
                'id' => 102,
                'plate_number' => 'XYZ-9876',
                'vehicle_type' => 'Sedan (4-Wheel)',
                'required_lto_code' => 'B / B1',
                'applicant_name' => 'Carlos Mendoza',
                'role' => 'Faculty',
                'driver_type' => 'Authorized Co-Driver',
                'submitted_at' => 'Nov 30, 2026 • 10:42 AM',
            ],
        ];

        $vehicles = [
            [
                'id' => 1,
                'plate_number' => 'ABC-1234',
                'vehicle_type' => 'Sedan',
                'qr_token' => 'TQ-9F8A-221B',
                'paperwork_status' => 'Active', // Strictly Active or Inactive
                'or_expiry' => 'Aug 15, 2027',
                'drivers' => [
                    ['name' => 'Rafael Reyes', 'role' => 'Main Driver • Student', 'status' => 'Active'],
                    ['name' => 'Angela Reyes', 'role' => 'Co-Driver • Student', 'status' => 'Suspended'],
                ],
            ],
            [
                'id' => 2,
                'plate_number' => 'NGA-4510',
                'vehicle_type' => 'Motorcycle',
                'qr_token' => 'TQ-3C1D-774E',
                'paperwork_status' => 'Inactive', // Expired semester renewal
                'or_expiry' => 'Oct 01, 2026',
                'drivers' => [
                    ['name' => 'Joshua Lim', 'role' => 'Main Driver • Student', 'status' => 'Inactive'],
                ],
            ],
        ];

        $pendingViolations = [
            [
                'id' => 501,
                'plate_number' => 'ABC-1234',
                'offending_driver' => 'Angela Reyes (Co-Driver)',
                'violation_type' => 'Unauthorized Parking Zone',
                'reported_by' => 'Guard Pedro Penduko',
                'reported_at' => 'Nov 30, 2026 • 08:50 AM',
            ],
        ];

        $recentGateLogs = [
            ['plate' => 'ABC-1234', 'driver' => 'Rafael Reyes', 'type' => 'ENTRY', 'result' => 'Allowed', 'time' => '10:58 AM'],
            ['plate' => 'ABC-1234', 'driver' => 'Angela Reyes', 'type' => 'ENTRY', 'result' => 'Denied: Driver Suspended', 'time' => '10:31 AM'],
            ['plate' => 'NGA-4510', 'driver' => 'Joshua Lim', 'type' => 'ENTRY', 'result' => 'Denied: Vehicle Inactive', 'time' => '09:45 AM'],
            ['plate' => 'KLM-7721', 'driver' => 'Prof. Elena Cruz', 'type' => 'EXIT', 'result' => 'Allowed', 'time' => '09:12 AM'],
        ];

        $recentAlerts = [
            ['title' => 'Co-Driver Suspended (Vehicle Remained Active)', 'detail' => 'Driver Angela Reyes suspended on ABC-1234; Main Driver Rafael Reyes unaffected.', 'time' => '18m ago', 'tone' => 'rose'],
            ['title' => 'Temporary Visitor Record Edited by Security', 'detail' => 'Guard updated plate typo on Visitor Pass #VP-019 (logged in Audit Trail).', 'time' => '1h ago', 'tone' => 'amber'],
            ['title' => 'Registration Approved after LTO Code Check', 'detail' => 'Verified Restriction Code B on back of license for plate XYZ-9876.', 'time' => '3h ago', 'tone' => 'emerald'],
        ];

        $inspectingRegistration = collect($pendingRegistrations)->firstWhere('id', $this->inspectingRegistrationId);
        $reviewingViolation = collect($pendingViolations)->firstWhere('id', $this->reviewingViolationId);

        return view('livewire.admin-dashboard', compact(
            'stats',
            'pendingRegistrations',
            'vehicles',
            'pendingViolations',
            'recentGateLogs',
            'recentAlerts',
            'inspectingRegistration',
            'reviewingViolation'
        ));
    }
}
