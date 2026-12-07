<?php

namespace App\Livewire;

use Livewire\Attributes\On;
use Livewire\Component;

class AdminDashboard extends Component
{
    public string $activeTab = 'overview';

    // Modal & search states
    public ?array $selectedRegistration = null;
    public ?array $selectedViolation = null;
    public string $actionRemarks = '';
    public string $searchQuery = '';

    // D. Vehicle and driver status controls
    public string $statusCategory = 'vehicle';
    public string $selectedEntityId = 'VH-0841';
    public string $targetTransition = 'ACTIVE → INACTIVE';
    public string $transitionReason = '';
    public string $renewalDeadline = '2026-12-15';
    public string $statusNotice = '';

    // I. Reports & Analytics Generator state
    public string $reportType = '1. Vehicle Registration Report';
    public string $reportDateFrom = '2026-11-01';
    public string $reportDateTo = '2026-12-01';

    public array $statusHistory = [
        [
            'timestamp' => 'Nov 30, 2026 • 10:14 AM',
            'entity' => 'Driver: Angela Reyes (ABC-1234)',
            'from' => 'Active',
            'to' => 'Suspended',
            'reason' => 'Repeated unauthorized parking in Faculty Reserved Zone B (Vehicle kept Active)',
            'actor' => 'Juan Dela Cruz',
        ],
        [
            'timestamp' => 'Nov 29, 2026 • 04:30 PM',
            'entity' => 'VH-0774 (MNO 5521)',
            'from' => 'Active',
            'to' => 'Inactive',
            'reason' => 'LTO OR/CR renewal grace period lapsed',
            'actor' => 'System Auto-Policy',
        ],
        [
            'timestamp' => 'Nov 28, 2026 • 09:22 AM',
            'entity' => 'VH-0841 (NBC 4821)',
            'from' => 'Pending',
            'to' => 'Active',
            'reason' => 'Verified Student COR & LTO OR/CR documents',
            'actor' => 'Juan Dela Cruz',
        ],
    ];

    public function switchTab(string $tab): void
    {
        $this->activeTab = $tab;
        $this->statusNotice = '';
        $this->dispatch('section-changed', section: $tab);
    }

    #[On('switch-tab')]
    public function syncSection(string $tab): void
    {
        $this->activeTab = $tab;
        $this->statusNotice = '';
    }
    public function updatedStatusCategory(string $value): void
    {
        if ($value === 'vehicle') {
            $this->selectedEntityId = 'VH-0841';
            $this->targetTransition = 'ACTIVE → INACTIVE';
        } else {
            $this->selectedEntityId = 'DR-204';
            $this->targetTransition = 'ACTIVE → SUSPENDED';
        }
    }

    public function saveStatusChange(): void
    {
        if (trim($this->transitionReason) === '') {
            $this->statusNotice = 'Error: A reason is required before saving a status change.';
            return;
        }

        [$from, $to] = array_map('trim', explode('→', $this->targetTransition));

        array_unshift($this->statusHistory, [
            'timestamp' => 'Dec 01, 2026 • Just now',
            'entity' => $this->selectedEntityId,
            'from' => ucfirst(strtolower($from)),
            'to' => ucfirst(strtolower($to)),
            'reason' => $this->transitionReason,
            'actor' => 'Juan Dela Cruz',
        ]);

        $this->transitionReason = '';
        $this->statusNotice = 'Status change recorded in the audit history.';
    }

    public function inspectRegistration(array $item): void
    {
        $this->selectedRegistration = $item;
        $this->actionRemarks = '';
    }

    public function closeRegistrationModal(): void
    {
        $this->selectedRegistration = null;
        $this->actionRemarks = '';
    }

    public function inspectViolation(array $item): void
    {
        $this->selectedViolation = $item;
        $this->actionRemarks = '';
    }

    public function closeViolationModal(): void
    {
        $this->selectedViolation = null;
        $this->actionRemarks = '';
    }

    public function render()
    {
        $stats = [
            'active_vehicles' => 142,
            'inactive_vehicles' => 28,
            'suspended_drivers' => 4,
            'pending_registrations' => 5,
            'pending_violations' => 3,
        ];

        $hourlyTraffic = [
            ['label' => '7AM', 'in' => 88, 'out' => 18],
            ['label' => '9AM', 'in' => 72, 'out' => 28],
            ['label' => '11AM', 'in' => 48, 'out' => 54],
            ['label' => '1PM', 'in' => 76, 'out' => 42],
            ['label' => '3PM', 'in' => 38, 'out' => 78],
            ['label' => '5PM', 'in' => 24, 'out' => 92],
            ['label' => '7PM', 'in' => 12, 'out' => 60],
        ];

        $stakeholderStats = [
            ['role' => 'Students', 'count' => 148, 'pct' => 69, 'color' => 'bg-teal-600'],
            ['role' => 'Faculty', 'count' => 42, 'pct' => 20, 'color' => 'bg-blue-600'],
            ['role' => 'Non-Teaching Staff', 'count' => 24, 'pct' => 11, 'color' => 'bg-slate-600'],
        ];

        $registrationTrend = [
            ['month' => 'Jul', 'val' => 40, 'count' => 24],
            ['month' => 'Aug', 'val' => 95, 'count' => 68],
            ['month' => 'Sep', 'val' => 70, 'count' => 46],
            ['month' => 'Oct', 'val' => 45, 'count' => 20],
            ['month' => 'Nov', 'val' => 30, 'count' => 12],
        ];

        $recentGateLogs = [
            ['plate' => 'ABC-1234', 'driver' => 'Rafael Reyes', 'type' => 'ENTRY', 'result' => 'Allowed', 'time' => '10:58 AM'],
            ['plate' => 'ABC-1234', 'driver' => 'Rafael Reyes', 'type' => 'ENTRY', 'result' => 'Denied: Driver Suspended', 'time' => '10:31 AM'],
            ['plate' => 'NGA-4510', 'driver' => 'Joshua Lim', 'type' => 'ENTRY', 'result' => 'Denied: Vehicle Inactive', 'time' => '09:45 AM'],
            ['plate' => 'KLM-7721', 'driver' => 'Prof. Elena Cruz', 'type' => 'EXIT', 'result' => 'Allowed', 'time' => '09:12 AM'],
        ];

        $recentAlerts = [
            ['title' => 'Driver Status Updated', 'detail' => 'A driver status was changed for vehicle ABC-1234.', 'time' => '18m ago'],
            ['title' => 'Temporary Visitor Record Edited by Security', 'detail' => 'Guard updated plate typo on Visitor Pass #VP-019 (logged in Audit Trail).', 'time' => '1h ago'],
            ['title' => 'Registration Approved after LTO Code Check', 'detail' => 'Verified Restriction Code B on back of license for plate XYZ-9876.', 'time' => '3h ago'],
        ];

        $pendingRegistrations = [
            ['id' => 101, 'plate' => 'ABC-1234', 'applicant' => 'Maria Clara Santos', 'role' => 'Registered Driver • Student (BSIT 3-1)', 'vehicle_type' => 'Motorcycle (2-Wheel)', 'lto_code' => 'A / A1', 'submitted' => 'Nov 30, 2026 • 09:15 AM'],
            ['id' => 102, 'plate' => 'XYZ-9876', 'applicant' => 'Carlos Mendoza', 'role' => 'Registered Driver • Faculty', 'vehicle_type' => 'Sedan (4-Wheel)', 'lto_code' => 'B / B1', 'submitted' => 'Nov 30, 2026 • 10:42 AM'],
        ];

        $vehicleRecords = [
            [
                'plate' => 'ABC-1234',
                'vehicle_state' => 'Active',
                'qr_code' => 'TQ-9F8A-221B',
                'or_expiry' => 'Aug 15, 2027',
                'driver' => ['name' => 'Rafael Reyes', 'affiliation' => 'Student', 'standing' => 'Active'],
            ],
            [
                'plate' => 'NGA-4510',
                'vehicle_state' => 'Inactive',
                'qr_code' => 'TQ-3C1D-774E',
                'or_expiry' => 'Oct 01, 2026',
                'driver' => ['name' => 'Joshua Lim', 'affiliation' => 'Student', 'standing' => 'Inactive'],
            ],
        ];

        $pendingViolations = [
            ['id' => 501, 'plate' => 'ABC-1234', 'driver' => 'Rafael Reyes (Registered Driver)', 'violation' => 'Unauthorized Parking Zone', 'reported_by' => 'Guard Pedro Penduko', 'time' => 'Nov 30, 2026 • 08:50 AM'],
        ];

        $temporaryVisitors = [
            ['pass_id' => 'VP-019', 'visitor_name' => 'Engr. Roberto Villanueva', 'purpose' => 'Campus Facilities Inspection', 'plate' => 'DAA-8821', 'issued_by' => 'Guard Pedro Penduko', 'status' => 'On Campus • 09:30 AM'],
            ['pass_id' => 'VP-020', 'visitor_name' => 'Marites Aquino', 'purpose' => 'Registrar Document Delivery', 'plate' => 'NBO-3104', 'issued_by' => 'Guard Pedro Penduko', 'status' => 'Exited • 11:15 AM'],
        ];

        $reportTemplates = [
            '1. Vehicle Registration Report',
            '2. Active vs. Inactive Vehicle Paperwork Summary',
            '3. Driver Standing & Suspension Log',
            '4. Daily Gate Entry & Exit Audit',
            '5. Stakeholder Distribution Report',
            '6. Registered Driver and Vehicle Report',
            '7. Temporary Visitor Pass Log',
            '8. Violation Enforcement & Appeals Report',
            '9. Semestral Renewal Compliance Report',
            '10. Immutable System Audit Trail Export',
        ];

        $reportRecords = [
            ['id' => 'VH-0841', 'plate' => 'NBC 4821', 'driver' => 'Maria Clara Santos (Student)', 'type' => '4-Wheeler (Sedan)', 'vehicle_status' => 'Active', 'driver_status' => 'Active', 'qr' => 'TSEK-VH-2026-0841'],
            ['id' => 'VH-0842', 'plate' => '412 QWE', 'driver' => 'Maria Clara Santos (Student)', 'type' => '2-Wheeler (Motorcycle)', 'vehicle_status' => 'Active', 'driver_status' => 'Active', 'qr' => 'TSEK-VH-2026-0842'],
            ['id' => 'VH-0319', 'plate' => 'XYZ 9087', 'driver' => 'Prof. Jose Rizalino (Faculty)', 'type' => '4-Wheeler (Sedan)', 'vehicle_status' => 'Active', 'driver_status' => 'Active', 'qr' => 'TSEK-VH-2026-0319'],
            ['id' => 'VH-0512', 'plate' => 'ABC 1234', 'driver' => 'Rafael Reyes (Student)', 'type' => '4-Wheeler (Sedan)', 'vehicle_status' => 'Active', 'driver_status' => 'Suspended', 'qr' => 'TSEK-VH-2026-0512'],
            ['id' => 'VH-0774', 'plate' => 'MNO 5521', 'driver' => 'Carlo Antonio Mendoza (Student)', 'type' => '2-Wheeler (Motorcycle)', 'vehicle_status' => 'Inactive', 'driver_status' => 'Inactive', 'qr' => 'TSEK-VH-2026-0774'],
            ['id' => 'VH-1691', 'plate' => 'NGA 8820', 'driver' => 'Gabriela Silang-Cruz (Student)', 'type' => '4-Wheeler (Sedan)', 'vehicle_status' => 'Pending', 'driver_status' => 'Pending', 'qr' => 'TSEK-VH-2026-1691'],
        ];

        return view('livewire.admin-dashboard', compact(
            'stats',
            'hourlyTraffic',
            'stakeholderStats',
            'registrationTrend',
            'recentGateLogs',
            'recentAlerts',
            'pendingRegistrations',
            'vehicleRecords',
            'pendingViolations',
            'temporaryVisitors',
            'reportTemplates',
            'reportRecords'
        ));
    }
}
