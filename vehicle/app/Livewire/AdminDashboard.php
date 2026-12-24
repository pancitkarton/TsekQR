<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Http\UploadedFile;
use App\Enums\RegistrationStatus;
use App\Enums\AccountStatus;
use App\Enums\VehicleStatus;
use App\Models\Vehicle;
use App\Models\VehicleRegistration;
use App\Models\AccessLog;
use App\Models\AdminAuditLog;
use App\Models\TemporaryVisitor;
use App\Notifications\AccountActivationNotification;
use App\Services\QrCodeService;
use App\Enums\DriverStatus;
use App\Enums\UserRole;
use App\Enums\ViolationStatus;
use App\Models\ViolationDecision;
use App\Models\ViolationLog;
use App\Models\AcademicCutoff;
use App\Services\SqlCrudService;
use App\Services\VehicleStatusService;
use App\Services\EligibilityStatusService;
use App\Enums\RenewalReason;
use App\Enums\RenewalStatus;
use App\Models\VehicleRenewalApplication;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminDashboard extends Component
{
    use WithFileUploads;

    public string $activeTab = 'overview';
    public string $search = '';
    public string $statusFilter = 'ALL';
    public ?int $reviewingId = null;
    public ?int $reviewingRenewalId = null;
    public ?int $reviewingRenewalApplicationId = null;
    public ?int $reviewingViolationId = null;
    public ?int $pendingStatusVehicleId = null;
    public ?string $pendingStatusTarget = null;
    public ?int $validityExtensionVehicleId = null;
    public string $validityExtensionDate = '';
    public string $validityExtensionReason = '';
    public string $validityExtensionVehiclePlateNumber = '';
    public string $validityExtensionCurrentDate = '';
    public string $rejectionReason = '';
    #[Locked]
    public string $reviewingOrExpiry = '';
    public ?string $approvalError = null;
    public array $renewals = [];
    public string $renewalRemarks = '';
    public string $renewalOrExpiry = '';

    // Academic cutoff controls
    public string $semesterCutoff = '2027-02-15';
    public string $schoolYearCutoff = '2027-07-31';

    // Registered Owner & Vehicle records
    public array $records = [];
    public array $users = [];
    public ?int $editingUserId = null;
    public string $editingUserName = '';
    public string $editingUserEmail = '';
    public string $editingUserIdNumber = '';
    public string $editingUserAccountStatus = 'pending';
    public ?int $editingVehicleId = null;
    public string $editingVehiclePlateNumber = '';
    public string $editingVehicleType = '';
    public string $editingVehicleMake = '';
    public string $editingVehicleModel = '';
    public string $editingVehicleColor = '';
    public string $editingVehicleOrExpiry = '';
    public string $editingVehicleValidityDate = '';
    public string $editingVehicleValidityReason = '';
    public string $profileName = '';
    public string $profileEmail = '';
    public string $profileIdNumber = '';
    public ?UploadedFile $profilePhoto = null;
    public array $violations = [];
    public array $accessLogs = [];
    public array $visitors = [];
    public array $auditLogs = [];
    public array $scenarioResults = [];
    public string $reportType = 'vehicle_registration';
    public string $reportFromDate = '';
    public string $reportToDate = '';
    public string $reportStatus = 'ALL';
    public string $reportSearch = '';

    public function boot(): void
    {
        abort_unless(auth()->user()?->role === UserRole::Administrator, 403);
    }

    public function mount(): void
    {
        $admin = auth()->user();
        $this->profileName = $admin?->name ?? '';
        $this->profileEmail = $admin?->email ?? '';
        $this->profileIdNumber = (string) ($admin?->id_number ?? '');
        $this->reportFromDate = now()->subDays(30)->toDateString();
        $this->reportToDate = now()->toDateString();
        $this->syncEligibilitySafely();
        $this->loadAcademicCutoffs();
        $this->loadAuditLogs();
        $this->loadViolations();
        $this->loadAccessLogs();
        $this->loadTemporaryVisitors();
        $this->loadRenewals();

        $this->users = User::query()
            ->where('role', 'user')
            ->latest('created_at')
            ->get()
            ->map(fn (User $user): array => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'id_number' => $user->id_number,
                'affiliation' => $user->affiliation?->value ?? 'Not provided',
                'account_status' => $user->account_status?->value ?? 'pending',
                'driver_status' => $user->driver_status?->value ?? 'inactive',
                'photo_path' => $user->photo_path,
                'vehicle_count' => $user->drivenVehicles()->count(),
            ])
            ->toArray();

        $this->records = Vehicle::with('driver')
            ->withCount('documents')
            ->get()
            ->map(function (Vehicle $vehicle): array {
                return [
                    'id' => $vehicle->id,
            'owner_name' => $vehicle->driver?->name ?? 'Unknown',
            'email' => $vehicle->driver?->email ?? '',
            'id_number' => $vehicle->driver?->id_number ?? '',
            'role' => $vehicle->driver?->affiliation?->value ?? '',
                    'plate_number' => $vehicle->plate_number,
                    'vehicle_type' => $vehicle->vehicle_type,
                    'make' => $vehicle->make,
                    'model' => $vehicle->model,
                    'color' => $vehicle->color,
                    'or_expiry' => $vehicle->or_expiry_date?->format('Y-m-d'),
                    'created_at' => $vehicle->created_at?->toDateString(),
                    'documents_count' => (int) $vehicle->documents_count,
                    'registration_status' => strtolower($vehicle->registration_status?->value ?? 'pending'),
                    // The dashboard UI uses title/uppercase labels for filtering and badges.
                    'account_status' => ucfirst($vehicle->driver?->account_status?->value ?? 'pending'),
                    'vehicle_status' => strtoupper($vehicle->status?->value ?? 'inactive'),
                    'inactivity_reason' => $vehicle->status === VehicleStatus::Inactive
                        ? (
                            app(EligibilityStatusService::class)->orReason($vehicle)
                            ?? app(EligibilityStatusService::class)->academicReason($vehicle->driver ?? new User)
                            ?? 'Inactive'
                        )
                        : null,
                ];
            })
            ->toArray();
    }

    public function refreshDashboard(): void
    {
        $this->syncEligibilitySafely();
        $this->applyAcademicCutoffRules();
        $this->loadAuditLogs();
        $this->loadViolations();
        $this->users = User::query()
            ->where('role', 'user')
            ->latest('created_at')
            ->get()
            ->map(fn (User $user): array => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'id_number' => $user->id_number,
                'affiliation' => $user->affiliation?->value ?? 'Not provided',
                'account_status' => $user->account_status?->value ?? 'pending',
                'driver_status' => $user->driver_status?->value ?? 'inactive',
                'photo_path' => $user->photo_path,
                'vehicle_count' => $user->drivenVehicles()->count(),
            ])
            ->toArray();

        $this->records = Vehicle::with('driver')
            ->withCount('documents')
            ->get()
            ->map(function (Vehicle $vehicle): array {
                return [
                    'id' => $vehicle->id,
                    'owner_name' => $vehicle->driver?->name ?? 'Unknown',
                    'email' => $vehicle->driver?->email ?? '',
                    'role' => $vehicle->driver?->affiliation?->value ?? '',
                    'plate_number' => $vehicle->plate_number,
                    'vehicle_type' => $vehicle->vehicle_type,
                    'make' => $vehicle->make,
                    'model' => $vehicle->model,
                    'color' => $vehicle->color,
                    'or_expiry' => $vehicle->or_expiry_date?->format('Y-m-d'),
                    'documents_count' => (int) $vehicle->documents_count,
                    'registration_status' => strtolower($vehicle->registration_status?->value ?? 'pending'),
                    'account_status' => ucfirst($vehicle->driver?->account_status?->value ?? 'pending'),
                    'vehicle_status' => strtoupper($vehicle->status?->value ?? 'inactive'),
                    'inactivity_reason' => $vehicle->status === VehicleStatus::Inactive
                        ? (
                            app(EligibilityStatusService::class)->orReason($vehicle)
                            ?? ($vehicle->driver ? app(EligibilityStatusService::class)->academicReason($vehicle->driver) : null)
                            ?? 'Inactive'
                        )
                        : null,
                ];
            })
            ->toArray();
        $this->refreshAttentionCounts();
    }

    private function refreshAttentionCounts(): void
    {
        $this->dispatch('admin-records-updated');
    }

    protected function loadAccessLogs(): void
    {
        $sqlRows = $this->queryReportingSql('SELECT * FROM dbo.vw_access_log_details ORDER BY scanned_at DESC');
        if ($sqlRows !== null) {
            $this->accessLogs = array_map(fn (object $row): array => [
                'timestamp' => $row->scanned_at ? \Illuminate\Support\Carbon::parse($row->scanned_at)->format('M d, Y h:i A') : 'Not recorded',
                '__date' => $row->scanned_at ? \Illuminate\Support\Carbon::parse($row->scanned_at)->toDateString() : null,
                'plate_number' => $row->plate_number ?? $row->temporary_vehicle_plate ?? 'Temporary pass',
                'owner_name' => $row->driver_name ?? $row->temporary_visitor_name ?? 'Temporary pass holder',
                'role' => $row->driver_affiliation ?? 'Temporary pass',
                'direction' => strtolower((string) $row->event_type) === 'entry' ? 'IN' : 'OUT',
                'outcome' => $row->verification_outcome ?? 'unknown',
                '__status' => $row->verification_outcome ?? 'unknown',
            ], $sqlRows);
            return;
        }

        $this->accessLogs = AccessLog::with([
            'vehicle',
            'driver',
            'temporaryVisitor',
        ])
            ->latest('scanned_at')
            ->get()
            ->map(function (AccessLog $log): array {
                $temporary = $log->temporaryVisitor;
                $direction = $log->event_type?->value ?? 'entry';

                return [
                    'timestamp' => $log->scanned_at?->format('M d, Y h:i A') ?? 'Not recorded',
                    '__date' => $log->scanned_at?->toDateString(),
                    'plate_number' => $log->vehicle?->plate_number
                        ?? $temporary?->vehicle_plate
                        ?? 'Temporary pass',
                    'owner_name' => $log->driver?->name
                        ?? $temporary?->owner_name
                        ?? 'Temporary pass holder',
                    'role' => $log->driver?->affiliation?->value ?? 'Temporary pass',
                    'direction' => $direction === 'entry' ? 'IN' : 'OUT',
                    'outcome' => $log->verification_outcome?->value ?? 'unknown',
                    '__status' => $log->verification_outcome?->value ?? 'unknown',
                ];
            })
            ->all();
    }

    protected function loadTemporaryVisitors(): void
    {
        $sqlRows = $this->queryReportingSql('SELECT * FROM dbo.vw_temporary_pass_activity ORDER BY id DESC');
        if ($sqlRows !== null) {
            $this->visitors = array_map(function (object $visitor): array {
                $entry = $visitor->last_entry_at ? \Illuminate\Support\Carbon::parse($visitor->last_entry_at) : null;
                $exit = $visitor->last_exit_at ? \Illuminate\Support\Carbon::parse($visitor->last_exit_at) : null;
                $inside = $entry !== null && ($exit === null || $entry->gt($exit));
                $usable = strtolower((string) $visitor->status) === 'active'
                    && $visitor->valid_from !== null
                    && $visitor->expires_at !== null
                    && now()->between($visitor->valid_from, $visitor->expires_at);

                return [
                    'visitor_name' => $visitor->owner_name,
                    'plate_number' => $visitor->vehicle_plate,
                    'purpose' => $visitor->reason_for_visit ?? 'Not provided',
                    'time_in' => $visitor->last_entry_at
                        ? \Illuminate\Support\Carbon::parse($visitor->last_entry_at)->format('M d, Y h:i A')
                        : ($visitor->valid_from ? \Illuminate\Support\Carbon::parse($visitor->valid_from)->format('M d, Y h:i A') : 'Not recorded'),
                    '__date' => $visitor->valid_from ? \Illuminate\Support\Carbon::parse($visitor->valid_from)->toDateString() : null,
                    'status' => $inside ? 'Inside Campus' : ($usable ? 'Pass Active' : ucfirst((string) $visitor->status)),
                    '__status' => strtolower((string) ($visitor->status ?? 'unknown')),
                ];
            }, $sqlRows);
            return;
        }

        $this->visitors = TemporaryVisitor::with([
            'accessLogs',
        ])
            ->latest('created_at')
            ->get()
            ->map(function (TemporaryVisitor $visitor): array {
                $latestAllowedLog = $visitor->accessLogs
                    ->filter(fn (AccessLog $log): bool => $log->verification_outcome?->value === 'allowed')
                    ->first();

                $inside = $latestAllowedLog?->event_type?->value === 'entry';

                return [
                    'visitor_name' => $visitor->owner_name,
                    'plate_number' => $visitor->vehicle_plate,
                    'purpose' => $visitor->reason_for_visit ?? 'Not provided',
                    'time_in' => $latestAllowedLog?->scanned_at?->format('M d, Y h:i A')
                        ?? $visitor->valid_from?->format('M d, Y h:i A')
                        ?? 'Not recorded',
                    '__date' => $visitor->created_at?->toDateString(),
                    'status' => $inside
                        ? 'Inside Campus'
                        : ($visitor->isUsable() ? 'Pass Active' : ucfirst($visitor->status)),
                    '__status' => $visitor->status?->value ?? 'unknown',
                ];
            })
            ->all();
    }

    protected function loadViolations(): void
    {
        $sqlRows = $this->queryReportingSql(
            'SELECT summary.*, offender.driver_status AS offending_driver_status FROM dbo.vw_violation_summary AS summary LEFT JOIN dbo.users AS offender ON offender.id = summary.offending_user_id ORDER BY summary.recorded_at DESC'
        );
        if ($sqlRows !== null) {
            $this->violations = array_map(function (object $row): array {
                $suspended = $row->offending_driver_status === DriverStatus::Suspended->value;
                return [
                    'id' => (int) $row->id,
                    'timestamp' => $row->recorded_at ? \Illuminate\Support\Carbon::parse($row->recorded_at)->format('M d, Y h:i A') : 'Not recorded',
                    '__date' => $row->recorded_at ? \Illuminate\Support\Carbon::parse($row->recorded_at)->toDateString() : null,
                    'plate_number' => $row->plate_number ?? $row->temporary_vehicle_plate ?? 'Temporary pass',
                    'owner_name' => $row->offending_user_name ?? $row->temporary_visitor_name ?? 'Temporary pass holder',
                    'reported_by' => $row->reported_by_name ?? 'Unknown officer',
                    'description' => $row->violation_details,
                    'status' => $suspended ? 'Suspended' : ucfirst(str_replace('_', ' ', (string) ($row->status ?? 'reported'))),
                    '__status' => $row->status ?? 'reported',
                    'has_registered_user' => $row->offending_user_id !== null,
                ];
            }, $sqlRows);
            return;
        }

        $this->violations = ViolationLog::with([
            'vehicle',
            'offendingDriver',
            'reportingOfficer',
            'temporaryVisitor',
            'decision',
        ])
            ->latest('recorded_at')
            ->get()
            ->map(function (ViolationLog $violation): array {
                $driver = $violation->offendingDriver;
                $temporary = $violation->temporaryVisitor;
                $suspended = $driver?->driver_status === DriverStatus::Suspended;

                return [
                    'id' => $violation->id,
                    'timestamp' => $violation->recorded_at?->format('M d, Y h:i A') ?? 'Not recorded',
                    '__date' => $violation->recorded_at?->toDateString(),
                    'plate_number' => $violation->vehicle?->plate_number
                        ?? $temporary?->vehicle_plate
                        ?? 'Temporary pass',
                    'owner_name' => $driver?->name
                        ?? $temporary?->owner_name
                        ?? 'Temporary pass holder',
                    'reported_by' => $violation->reportingOfficer?->name ?? 'Unknown officer',
                    'description' => $violation->violation_details,
                    'status' => $suspended
                        ? 'Suspended'
                        : ucfirst(str_replace('_', ' ', $violation->status?->value ?? 'reported')),
                    '__status' => $violation->status?->value ?? 'reported',
                    'has_registered_user' => $driver !== null,
                ];
            })
            ->all();
    }

    #[On('switch-tab')]
    public function switchTab(string $tab): void
    {
        $this->activeTab = $tab;
        $this->closeVerificationModal();
        $this->refreshAttentionCounts();

        if (in_array($tab, ['vehicles', 'status', 'approvals', 'account-approvals', 'vehicle-approvals'], true)) {
            $this->loadVehicleRecords();
        }

        if (in_array($tab, ['users', 'registered-users'], true)) {
            $this->loadRegisteredUsers();
        }

        if ($tab === 'logs') {
            $this->loadAccessLogs();
        }

        if ($tab === 'visitors') {
            $this->loadTemporaryVisitors();
        }

        if (in_array($tab, ['violations', 'violation-suspensions'], true)) {
            $this->loadViolations();
        }

        if ($tab === 'audit') {
            $this->loadAuditLogs();
        }

        if ($tab === 'reports') {
            $this->loadReportSource($this->reportType);
        }

        if ($tab === 'renewal-applications') {
            $this->loadRenewals();
        }

        if ($tab === 'overview') {
            $this->loadVehicleRecords();
            $this->loadAccessLogs();
            $this->loadTemporaryVisitors();
            $this->loadViolations();
            $this->loadAuditLogs();
        }

        $this->dispatch('section-changed', section: $tab);
    }

    protected function loadRegisteredUsers(): void
    {
        $sqlRows = $this->queryReportingSql(
            'SELECT overview.*, users.photo_path FROM dbo.vw_user_account_overview AS overview INNER JOIN dbo.users AS users ON users.id = overview.id ORDER BY overview.name'
        );
        if ($sqlRows !== null) {
            $this->users = array_map(fn (object $user): array => [
                'id' => (int) $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'id_number' => $user->id_number,
                'affiliation' => $user->affiliation ?? 'Not provided',
                'account_status' => $user->account_status ?? 'pending',
                'driver_status' => $user->driver_status ?? 'inactive',
                'photo_path' => $user->photo_path,
                'vehicle_count' => (int) $user->vehicle_count,
            ], array_values(array_filter($sqlRows, fn (object $user): bool => $user->role === 'user')));
            return;
        }

        $this->users = User::query()
            ->where('role', 'user')
            ->latest('created_at')
            ->get()
            ->map(fn (User $user): array => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'id_number' => $user->id_number,
                'affiliation' => $user->affiliation?->value ?? 'Not provided',
                'account_status' => $user->account_status?->value ?? 'pending',
                'driver_status' => $user->driver_status?->value ?? 'inactive',
                'photo_path' => $user->photo_path,
                'vehicle_count' => $user->drivenVehicles()->count(),
            ])
            ->all();
    }

    protected function loadVehicleRecords(): void
    {
        $sqlRows = $this->queryReportingSql(
            "SELECT overview.*, vehicles.created_at FROM dbo.vw_vehicle_registration_overview AS overview INNER JOIN dbo.vehicles AS vehicles ON vehicles.id = overview.id ORDER BY vehicles.created_at DESC"
        );
        if ($sqlRows !== null) {
            $this->records = array_map(fn (object $vehicle): array => [
                'id' => (int) $vehicle->id,
                'owner_name' => $vehicle->owner_name ?? 'Unknown',
                'email' => $vehicle->owner_email ?? '',
                'role' => $vehicle->owner_affiliation ?? '',
                'plate_number' => $vehicle->plate_number,
                'vehicle_type' => $vehicle->vehicle_type,
                'make' => $vehicle->make,
                'model' => $vehicle->model,
                'color' => $vehicle->color,
                'or_expiry' => $vehicle->or_expiry_date ? \Illuminate\Support\Carbon::parse($vehicle->or_expiry_date)->toDateString() : null,
                'created_at' => $vehicle->created_at ? \Illuminate\Support\Carbon::parse($vehicle->created_at)->toDateString() : null,
                'documents_count' => (int) $vehicle->document_count,
                'registration_status' => strtolower((string) $vehicle->registration_status),
                'account_status' => ucfirst((string) ($vehicle->owner_account_status ?? 'pending')),
                'vehicle_status' => strtoupper((string) ($vehicle->vehicle_status ?? 'inactive')),
            ], $sqlRows);
            return;
        }

        $this->records = Vehicle::with('driver')
            ->withCount('documents')
            ->get()
            ->map(fn (Vehicle $vehicle): array => [
                'id' => $vehicle->id,
                'owner_name' => $vehicle->driver?->name ?? 'Unknown',
                'email' => $vehicle->driver?->email ?? '',
                'role' => $vehicle->driver?->affiliation?->value ?? '',
                'plate_number' => $vehicle->plate_number,
                'vehicle_type' => $vehicle->vehicle_type,
                'make' => $vehicle->make,
                'model' => $vehicle->model,
                'color' => $vehicle->color,
                'or_expiry' => $vehicle->or_expiry_date?->format('Y-m-d'),
                'created_at' => $vehicle->created_at?->toDateString(),
                'documents_count' => (int) $vehicle->documents_count,
                'registration_status' => strtolower($vehicle->registration_status?->value ?? 'pending'),
                'account_status' => ucfirst($vehicle->driver?->account_status?->value ?? 'pending'),
                'vehicle_status' => strtoupper($vehicle->status?->value ?? 'inactive'),
            ])
            ->all();
    }

    public function runScenarioChecks(): void
    {
        $checks = [
            ['id' => 'TC-01', 'name' => 'Valid vehicle QR lookup', 'category' => 'QR verification', 'check' => fn (): bool => Vehicle::whereNotNull('qr_code_reference')->exists(), 'pass' => 'An approved vehicle has a QR reference available for lookup.', 'fail' => 'No generated vehicle QR reference was found.'],
            ['id' => 'TC-02', 'name' => 'Unknown QR code rejection', 'category' => 'QR verification', 'check' => fn (): bool => class_exists(\App\Services\GateVerificationService::class), 'pass' => 'The gate verification service handles QR lookup failures.', 'fail' => 'Gate verification service is unavailable.'],
            ['id' => 'TC-03', 'name' => 'Active vehicle verification', 'category' => 'Access control', 'check' => fn (): bool => class_exists(\App\Services\GateVerificationService::class) && Schema::hasTable('access_logs'), 'pass' => 'Verification logic and access logging are available.', 'fail' => 'Verification logic or access logs are unavailable.'],
            ['id' => 'TC-04', 'name' => 'Inactive vehicle denial', 'category' => 'Access control', 'check' => fn (): bool => class_exists(\App\Enums\VehicleStatus::class), 'pass' => 'Vehicle status values are available to support denial rules.', 'fail' => 'Vehicle status definitions are unavailable.'],
            ['id' => 'TC-05', 'name' => 'Entry and exit recording', 'category' => 'Access logs', 'check' => fn (): bool => Schema::hasTable('access_logs'), 'pass' => 'The access_logs table is available for entry and exit records.', 'fail' => 'The access_logs table is missing.'],
            ['id' => 'TC-06', 'name' => 'Unauthenticated page protection', 'category' => 'Security', 'check' => fn (): bool => \Illuminate\Support\Facades\Route::has('login'), 'pass' => 'Authentication routes are registered.', 'fail' => 'Login route is unavailable.'],
            ['id' => 'TC-07', 'name' => 'Role-based dashboard protection', 'category' => 'Security', 'check' => fn (): bool => \Illuminate\Support\Facades\Route::has('admin.dashboard') && \Illuminate\Support\Facades\Route::has('security.dashboard'), 'pass' => 'Admin and security dashboard routes are registered.', 'fail' => 'One or more role dashboard routes are missing.'],
            ['id' => 'TC-08', 'name' => 'Registration approval workflow', 'category' => 'Administration', 'check' => fn (): bool => Schema::hasTable('vehicles') && Schema::hasTable('documents'), 'pass' => 'Vehicle and document records are available for approval review.', 'fail' => 'Vehicle or document tables are missing.'],
            ['id' => 'TC-09', 'name' => 'Document verification review', 'category' => 'Administration', 'check' => fn (): bool => class_exists(\App\Http\Controllers\AdminDocumentController::class), 'pass' => 'Document viewing and verification controller is available.', 'fail' => 'Document controller is unavailable.'],
            ['id' => 'TC-10', 'name' => 'QR generation after approval', 'category' => 'QR management', 'check' => fn (): bool => class_exists(QrCodeService::class), 'pass' => 'The local QR code service is available.', 'fail' => 'QR code service is unavailable.'],
            ['id' => 'TC-11', 'name' => 'Account activation email', 'category' => 'Email', 'check' => fn (): bool => class_exists(AccountActivationNotification::class), 'pass' => 'The activation email notification is available after approval.', 'fail' => 'Activation notification is unavailable.'],
            ['id' => 'TC-12', 'name' => 'Signup validation', 'category' => 'Registration', 'check' => fn (): bool => \Illuminate\Support\Facades\Route::has('signup.store'), 'pass' => 'The signup submission route is registered.', 'fail' => 'Signup submission route is unavailable.'],
        ];

        $this->scenarioResults = [];

        foreach ($checks as $check) {
            $applicable = $check['category'] !== 'Not in current system';
            $passed = $applicable ? (bool) ($check['check'])() : false;

            $this->scenarioResults[] = [
                'id' => $check['id'],
                'name' => $check['name'],
                'category' => $check['category'],
                'status' => ! $applicable ? 'Not applicable' : ($passed ? 'Ready' : 'Needs attention'),
                'message' => ! $applicable ? $check['fail'] : ($passed ? $check['pass'] : $check['fail']),
            ];
        }
    }

    public function openVerificationModal(int $id): void
    {
        $this->reviewingRenewalId = null;
        $this->reviewingRenewalApplicationId = null;
        $this->reviewingId = $id;
        $this->rejectionReason = '';
        $this->approvalError = null;
        $this->reviewingOrExpiry = Vehicle::find($id)?->or_expiry_date?->format('Y-m-d') ?? '';
    }

    public function closeVerificationModal(): void
    {
        $this->reviewingId = null;
        $this->reviewingRenewalId = null;
        $this->reviewingRenewalApplicationId = null;
        $this->rejectionReason = '';
        $this->reviewingOrExpiry = '';
        $this->approvalError = null;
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

    public function getReviewingDocumentsProperty(): \Illuminate\Support\Collection
    {
        if ($this->reviewingRenewalId !== null) {
            return collect($this->reviewingRenewal?->documents ?? []);
        }

        $documents = collect($this->reviewingVehicle?->documents ?? []);

        if ($this->activeTab === 'account-approvals') {
            $documents = $documents->merge($this->reviewingVehicle?->driver?->documents ?? []);
        }

        return $documents;
    }

    public function getReviewingRenewalProperty(): ?VehicleRegistration
    {
        if ($this->reviewingRenewalId === null) {
            return null;
        }

        return VehicleRegistration::query()
            ->with('documents')
            ->find($this->reviewingRenewalId);
    }

    public function openRenewalReview(int $registrationId): void
    {
        $registration = VehicleRegistration::query()->with('vehicle')->findOrFail($registrationId);
        abort_unless($registration->status === RegistrationStatus::Pending, 404);

        $this->activeTab = 'renewal-applications';
        $this->reviewingRenewalApplicationId = null;
        $this->reviewingRenewalId = $registration->getKey();
        $this->reviewingId = $registration->vehicle_id;
        $this->reviewingOrExpiry = $registration->or_expiry_date?->toDateString() ?? '';
        $this->rejectionReason = '';
    }


    public function approveRegistration(int $id, QrCodeService $qrCodeService): void
    {
        if ($this->reviewingRenewalId !== null) {
            $this->approveVehicleRenewal($id);
            return;
        }

        $this->validate([
            'reviewingOrExpiry' => ['required', 'date'],
        ], [
            'reviewingOrExpiry.required' => 'Enter the OR/CR expiration date before approving this registration.',
        ]);

        $approvedAt = now();
        $approvedBy = (int) auth()->id();

        [$vehicle, $wasPendingAccount] = DB::transaction(function () use (
            $id,
            $approvedAt,
            $approvedBy
        ): array {
            $vehicle = Vehicle::query()
                ->with('driver')
                ->lockForUpdate()
                ->findOrFail($id);

            if ($vehicle->registration_status !== RegistrationStatus::Pending) {
                throw new \LogicException('This vehicle registration is no longer pending.');
            }

            $owner = $vehicle->driver;
            $wasPendingAccount = $owner?->account_status === AccountStatus::Pending;

            $cutoff = AcademicCutoff::query()->latest('id')->first();

            $validUntil = match ($owner?->affiliation?->value) {
                'student' => $cutoff?->semester_cutoff?->toDateString(),
                'faculty', 'staff' => $cutoff?->school_year_cutoff?->toDateString(),
                default => null,
            };

            if ($validUntil === null) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'reviewingOrExpiry' => 'Set the applicable academic cutoff before approving this registration.',
                ]);
            }

            $procedureUpdated = app(SqlCrudService::class)->approveInitialVehicleRegistration(
                $vehicle->getKey(),
                $this->reviewingOrExpiry,
                $validUntil,
                $approvedBy,
                $approvedAt->toDateTimeString(),
            );

            if (! $procedureUpdated) {
                $vehicle->update([
                    'registration_status' => RegistrationStatus::Approved,
                    'status' => VehicleStatus::Active,
                    'driver_authorization_status' => 'active',
                    'driver_authorization_active' => true,
                    'driver_authorized_from' => $approvedAt->toDateString(),
                    'or_expiry_date' => $this->reviewingOrExpiry,
                    'semester_end_date' => $validUntil,
                    'approved_by_user_id' => $approvedBy,
                    'approved_at' => $approvedAt,
                ]);
            }

            VehicleRegistration::query()->create([
                'vehicle_id' => $vehicle->getKey(),
                'term_label' => 'Initial registration ending '.$validUntil,
                'or_number' => $vehicle->or_number,
                'or_expiry_date' => $this->reviewingOrExpiry,
                'valid_until' => $validUntil,
                'status' => RegistrationStatus::Approved,
                'submitted_at' => $vehicle->created_at ?? $approvedAt,
                'reviewed_by_user_id' => $approvedBy,
                'reviewed_at' => $approvedAt,
            ]);

            $vehicle->documents()->update([
                'verified_at' => $approvedAt,
                'verified_by_user_id' => $approvedBy,
            ]);

            $owner?->documents()->update([
                'verified_at' => $approvedAt,
                'verified_by_user_id' => $approvedBy,
            ]);

            if ($owner && $wasPendingAccount) {
                app(SqlCrudService::class)->updateUser($owner->id, [
                    'account_status' => AccountStatus::Active->value,
                    'driver_status' => DriverStatus::Active->value,
                ]);

                $owner->update([
                    'account_status' => AccountStatus::Active,
                    'driver_status' => DriverStatus::Active,
                ]);
            }

            return [
                $vehicle->refresh()->load('driver'),
                $wasPendingAccount,
            ];
        });

        $qrCodeService->issue($vehicle->fresh());

        $this->addAuditLog(
            'VEHICLE_REGISTRATION_APPROVED',
            $vehicle->plate_number,
            'Initial registration valid through '.$vehicle->semester_end_date?->toDateString()
        );

        $this->closeVerificationModal();
        $this->loadVehicleRecords();
        $this->refreshAttentionCounts();

        if ($wasPendingAccount && $user = $vehicle->driver) {
            try {
                $user->notify(new AccountActivationNotification($id));
            } catch (\Throwable $exception) {
                report($exception);

                session()->flash(
                    'message',
                    'Account and vehicle approved successfully. The QR code was generated, but the approval email could not be sent.',
                );

                return;
            }
        }

        session()->flash(
            'message',
            $wasPendingAccount
                ? 'Account and initial vehicle approved. The account is active and the vehicle QR code was generated.'
                : 'Additional vehicle approved. The vehicle owner can now use the generated QR code.'
        );
    }

    public function loadRenewals(): void
    {
        $this->renewals = VehicleRenewalApplication::with(['owner', 'vehicle', 'document', 'reviewer'])
            ->latest('created_at')
            ->get()
            ->map(fn (VehicleRenewalApplication $renewal): array => [
                'id' => $renewal->id,
                'owner_name' => $renewal->owner?->name ?? 'Unknown',
                'affiliation' => ucfirst($renewal->owner?->affiliation?->value ?? 'Not provided'),
                'plate_number' => $renewal->vehicle?->plate_number ?? '-',
                'vehicle_type' => $renewal->vehicle?->vehicle_type ?? '-',
                'make' => $renewal->vehicle?->make ?? '-',
                'model' => $renewal->vehicle?->model ?? '-',
                'renewal_reason' => $renewal->renewal_reason?->value ?? 'unknown',
                'or_expiry_date' => $renewal->vehicle?->or_expiry_date?->format('M d, Y'),
                'status' => $renewal->status?->value ?? 'pending',
                'submitted_at' => $renewal->created_at?->format('M d, Y h:i A') ?? 'Not recorded',
                'sort_timestamp' => $renewal->created_at?->timestamp ?? 0,
                'remarks' => $renewal->remarks,
                'document_id' => $renewal->document?->id,
                'document_name' => $renewal->document?->file_name,
            ])
            ->all();
    }

    public function openRenewalApplicationReview(int $id): void
    {
        $renewal = VehicleRenewalApplication::with(['vehicle', 'owner', 'document'])->findOrFail($id);
        $this->reviewingId = null;
        $this->reviewingRenewalId = null;
        $this->reviewingRenewalApplicationId = $renewal->id;
        $this->renewalRemarks = $renewal->remarks ?? '';
        $this->renewalOrExpiry = $renewal->vehicle?->or_expiry_date?->format('Y-m-d') ?? '';
    }

    public function closeRenewalReview(): void
    {
        $this->reviewingRenewalApplicationId = null;
        $this->renewalRemarks = '';
        $this->renewalOrExpiry = '';
    }

    public function approveRenewal(int $id): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $renewal = VehicleRenewalApplication::with(['owner', 'vehicle', 'document'])->findOrFail($id);
        abort_unless($renewal->status === RenewalStatus::Pending, 422, 'This renewal application is no longer pending.');

        if ($renewal->renewal_reason === RenewalReason::OrExpiration) {
            $this->validate([
                'renewalOrExpiry' => ['required', 'date', 'after:today'],
            ], [
                'renewalOrExpiry.required' => 'Enter the new OR expiration date.',
                'renewalOrExpiry.after' => 'The approved OR expiration date must be in the future.',
            ]);
        }

        try {
            DB::transaction(function () use ($renewal): void {
                $locked = VehicleRenewalApplication::with(['owner', 'vehicle', 'document'])
                    ->lockForUpdate()
                    ->findOrFail($renewal->id);

                if ($locked->renewal_reason === RenewalReason::AcademicCutoff) {
                    $owner = $locked->owner;
                    if ($owner) {
                        app(SqlCrudService::class)->updateUser($owner->id, [
                            'account_status' => AccountStatus::Active->value,
                            'driver_status' => DriverStatus::Active->value,
                        ]);
                        $owner->update([
                            'account_status' => AccountStatus::Active,
                            'driver_status' => DriverStatus::Active,
                        ]);

                        foreach ($owner->drivenVehicles()->get() as $vehicle) {
                            if ($vehicle->or_expiry_date && $vehicle->or_expiry_date->toDateString() >= now()->toDateString()) {
                                $vehicle->update([
                                    'status' => VehicleStatus::Active,
                                    'driver_authorization_status' => 'active',
                                    'driver_authorization_active' => true,
                                ]);
                            }
                        }
                    }
                } else {
                    $vehicle = $locked->vehicle;
                    if ($vehicle) {
                        $vehicle->update([
                            'or_expiry_date' => $this->renewalOrExpiry,
                            'status' => VehicleStatus::Active,
                            'driver_authorization_status' => 'active',
                            'driver_authorization_active' => true,
                        ]);
                    }
                }

                $locked->document?->update([
                    'verified_at' => now(),
                    'verified_by_user_id' => auth()->id(),
                ]);
                $locked->update([
                    'status' => RenewalStatus::Approved,
                    'remarks' => trim($this->renewalRemarks) ?: null,
                    'reviewed_by_user_id' => auth()->id(),
                    'reviewed_at' => now(),
                ]);
            });
        } catch (\Throwable $exception) {
            report($exception);
            session()->flash('message', 'Renewal approval could not be completed.');
            return;
        }

        $this->closeRenewalReview();
        $this->loadRenewals();
        $this->loadVehicleRecords();
        $this->refreshAttentionCounts();
        $this->addAuditLog(
            'VEHICLE_RENEWAL_APPROVED',
            $renewal->vehicle?->plate_number ?? 'Vehicle',
            ucfirst(str_replace('_', ' ', $renewal->renewal_reason?->value ?? 'renewal')).' renewal approved.',
        );
        session()->flash('message', 'Renewal application approved.');
    }

    public function declineRenewal(int $id): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);
        $this->validate([
            'renewalRemarks' => ['required', 'string', 'max:1000'],
        ], [
            'renewalRemarks.required' => 'Provide remarks explaining why the renewal was declined.',
        ]);

        $renewal = VehicleRenewalApplication::findOrFail($id);
        abort_unless($renewal->status === RenewalStatus::Pending, 422, 'This renewal application is no longer pending.');
        $remarks = trim($this->renewalRemarks);

        $renewal->update([
            'status' => RenewalStatus::Rejected,
            'remarks' => $remarks,
            'reviewed_by_user_id' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        $this->closeRenewalReview();
        $this->loadRenewals();
        $this->refreshAttentionCounts();
        $this->addAuditLog(
            'VEHICLE_RENEWAL_REJECTED',
            $renewal->vehicle?->plate_number ?? 'Vehicle',
            'Renewal rejected: '.$remarks,
        );
        session()->flash('message', 'Renewal application declined.');
    }

    public function declineRegistration(int $id): void
    {
        $this->validate([
            'rejectionReason' => ['required', 'string', 'max:1000'],
        ], [
            'rejectionReason.required' => 'Please provide a reason for declining this registration.',
        ]);

        $vehicle = Vehicle::findOrFail($id);

        if ($this->reviewingRenewalId !== null) {
            $renewal = VehicleRegistration::query()
                ->whereKey($this->reviewingRenewalId)
                ->where('vehicle_id', $vehicle->getKey())
                ->where('status', RegistrationStatus::Pending)
                ->firstOrFail();

            $renewal->update([
                'status' => RegistrationStatus::Rejected,
                'reviewed_by_user_id' => auth()->id(),
                'reviewed_at' => now(),
                'rejection_reason' => trim($this->rejectionReason),
            ]);
            $this->addAuditLog('VEHICLE_RENEWAL_DECLINED', $vehicle->plate_number, trim($this->rejectionReason));
            $this->closeVerificationModal();
            session()->flash('message', 'Vehicle renewal declined. The existing registration and QR code were left unchanged.');
            return;
        }

        $vehicleValues = [
            'registration_status' => RegistrationStatus::Rejected,
            'status' => VehicleStatus::Inactive,
            'rejection_reason' => trim($this->rejectionReason),
        ];
        $crudUpdated = app(SqlCrudService::class)->updateVehicle($vehicle->id, [
            ...$vehicleValues,
            'registration_status' => RegistrationStatus::Rejected->value,
            'status' => VehicleStatus::Inactive->value,
        ]);
        if (! $crudUpdated) {
            $vehicle->update($vehicleValues);
        }

        $this->records = array_values(array_filter(
            $this->records,
            fn (array $record): bool => $record['id'] !== $id
        ));

        $this->closeVerificationModal();
        $this->loadVehicleRecords();
        $this->refreshAttentionCounts();

        session()->flash('message', 'Vehicle registration declined and the reason was recorded.');
    }

    protected function approveVehicleRenewal(int $vehicleId): void
    {
        $this->validate(['reviewingOrExpiry' => ['required', 'date', 'after:today']]);

        $registrationId = $this->reviewingRenewalId;
        $adminId = (int) auth()->id();
        $vehicle = DB::transaction(function () use ($vehicleId, $registrationId, $adminId): Vehicle {
            $renewal = VehicleRegistration::query()->lockForUpdate()->findOrFail($registrationId);
            if ((int) $renewal->vehicle_id !== $vehicleId || $renewal->status !== RegistrationStatus::Pending) {
                abort(409, 'This renewal is no longer pending review.');
            }

            $vehicle = Vehicle::query()->with('driver')->lockForUpdate()->findOrFail($vehicleId);
            $cutoff = AcademicCutoff::query()->latest('id')->first();
            $validUntil = match ($vehicle->driver?->affiliation?->value) {
                'student' => $cutoff?->semester_cutoff?->toDateString(),
                'faculty', 'staff' => $cutoff?->school_year_cutoff?->toDateString(),
                default => null,
            };

            if ($validUntil === null || $validUntil <= now()->toDateString()) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'reviewingOrExpiry' => 'Set a future applicable academic cutoff before approving this renewal.',
                ]);
            }

            $orNumber = trim((string) $renewal->or_number);
            if ($orNumber === '') {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'reviewingRenewalId' => 'This renewal has no OR number. Decline it and ask the owner to resubmit.',
                ]);
            }

            $updatedByProcedure = app(SqlCrudService::class)->approveVehicleRenewal(
                $vehicleId,
                $orNumber,
                $this->reviewingOrExpiry,
                $validUntil,
                $adminId,
            );

            if (! $updatedByProcedure) {
                $vehicle->update([
                    'or_number' => $orNumber,
                    'or_expiry_date' => $this->reviewingOrExpiry,
                    'semester_end_date' => $validUntil,
                    'approved_by_user_id' => $adminId,
                    'approved_at' => now(),
                ]);
            }

            $renewal->update([
                'term_label' => 'Academic period ending ' . $validUntil,
                'or_expiry_date' => $this->reviewingOrExpiry,
                'valid_until' => $validUntil,
                'status' => RegistrationStatus::Approved,
                'reviewed_by_user_id' => $adminId,
                'reviewed_at' => now(),
                'rejection_reason' => null,
            ]);
            $renewal->documents()->update([
                'verified_at' => now(),
                'verified_by_user_id' => $adminId,
            ]);

            if ($vehicle->status !== VehicleStatus::Active) {
                $vehicle = app(VehicleStatusService::class)->activate(
                    $vehicle,
                    auth()->user(),
                    'Vehicle registration renewal approved.',
                );
            }

            return $vehicle->refresh();
        });

        $this->addAuditLog(
            'VEHICLE_RENEWAL_APPROVED',
            $vehicle->plate_number,
            'OR number ' . $vehicle->or_number . '; OR/CR expiry ' . $this->reviewingOrExpiry . '; campus validity through ' . $vehicle->semester_end_date?->toDateString(),
        );
        $this->closeVerificationModal();
        session()->flash('message', 'Vehicle renewal approved. Its existing QR code remains unchanged.');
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

    public function prepareStatusChange(int $id, string $newStatus): void
    {
        $newStatus = strtoupper($newStatus);

        if (!in_array($newStatus, ['ACTIVE', 'INACTIVE'], true)) {
            return;
        }

        $this->pendingStatusVehicleId = $id;
        $this->pendingStatusTarget = $newStatus;
    }

    public function cancelStatusChange(): void
    {
        $this->pendingStatusVehicleId = null;
        $this->pendingStatusTarget = null;
    }

    public function confirmStatusChange(): void
    {
        if ($this->pendingStatusVehicleId === null || $this->pendingStatusTarget === null) {
            return;
        }

        $vehicleId = $this->pendingStatusVehicleId;
        $targetStatus = $this->pendingStatusTarget;

        $this->cancelStatusChange();
        $this->updateRuleBasedVehicleStatus($vehicleId, $targetStatus);
        $this->refreshAttentionCounts();
    }

    public function openValidityExtensionModal(int $vehicleId): void
    {
        $vehicle = Vehicle::query()->with('latestApprovedRegistration')->findOrFail($vehicleId);
        abort_unless($vehicle->isApproved(), 422, 'Only approved vehicles can have their campus validity extended.');

        $this->validityExtensionVehicleId = $vehicle->getKey();
        $this->validityExtensionVehiclePlateNumber = $vehicle->plate_number;
        $this->validityExtensionCurrentDate = ($vehicle->latestApprovedRegistration?->valid_until ?? $vehicle->semester_end_date)?->toDateString() ?? '';
        $this->validityExtensionDate = '';
        $this->validityExtensionReason = '';
        $this->resetValidation('validityExtensionVehicleId');
        $this->resetValidation('validityExtensionDate');
        $this->resetValidation('validityExtensionReason');
        $this->dispatch('validity-extension-modal-opened');
    }

    public function extendVehicleRegistrationValidity(): void
    {
        $this->validate([
            'validityExtensionVehicleId' => ['required', 'integer', 'exists:vehicles,id'],
            'validityExtensionDate' => ['required', 'date', 'after:today'],
            'validityExtensionReason' => ['required', 'string', 'max:1000'],
        ]);

        $vehicle = DB::transaction(function (): Vehicle {
            $vehicle = Vehicle::query()->lockForUpdate()->findOrFail($this->validityExtensionVehicleId);
            abort_unless($vehicle->isApproved(), 422, 'Only approved vehicles can have their campus validity extended.');
            $registration = $vehicle->latestApprovedRegistration()->lockForUpdate()->first();
            if ($registration === null) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'validityExtensionVehicleId' => 'This vehicle has no approved registration history to extend.',
                ]);
            }
            if ($registration->valid_until !== null && $this->validityExtensionDate <= $registration->valid_until->toDateString()) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'validityExtensionDate' => 'Choose a date later than the current validity date.',
                ]);
            }

            $updatedByProcedure = app(SqlCrudService::class)->extendVehicleRegistrationValidity(
                $vehicle->getKey(),
                $this->validityExtensionDate,
            );
            if (! $updatedByProcedure) {
                $vehicle->update(['semester_end_date' => $this->validityExtensionDate]);
            }
            $registration->update(['valid_until' => $this->validityExtensionDate]);

            return $vehicle->refresh();
        });

        $this->addAuditLog(
            'VEHICLE_REGISTRATION_VALIDITY_EXTENDED',
            $vehicle->plate_number,
            'Extended through ' . $this->validityExtensionDate . ': ' . trim($this->validityExtensionReason),
        );
        $this->validityExtensionVehicleId = null;
        $this->validityExtensionDate = '';
        $this->validityExtensionReason = '';
        $this->dispatch('validity-extension-saved');
        session()->flash('message', 'Vehicle campus validity was extended and recorded in the audit trail.');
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

    public function openViolationReview(int $id): void
    {
        $this->reviewingViolationId = $id;
    }

    public function closeViolationReview(): void
    {
        $this->reviewingViolationId = null;
    }

    public function getReviewingViolationProperty(): ?ViolationLog
    {
        if ($this->reviewingViolationId === null) {
            return null;
        }

        return ViolationLog::with([
            'vehicle.documents',
            'offendingDriver.documents',
            'reportingOfficer',
            'temporaryVisitor',
            'decision',
        ])->find($this->reviewingViolationId);
    }

    public function suspendUserForViolation(int $violationId): void
    {
        $violation = ViolationLog::with('offendingDriver')->findOrFail($violationId);
        $user = $violation->offendingDriver;

        if (! $user) {
            session()->flash('message', 'Temporary-pass violations cannot suspend a registered user.');
            return;
        }

        $crudUpdated = app(SqlCrudService::class)->updateUser(
            $user->id,
            ['driver_status' => DriverStatus::Suspended->value],
        );
        if (! $crudUpdated) {
            $user->update(['driver_status' => DriverStatus::Suspended]);
        }

        ViolationDecision::updateOrCreate(
            ['violation_log_id' => $violation->id],
            [
                'decided_by_user_id' => auth()->id(),
                'decision' => 'confirmed',
                'resulting_driver_status' => DriverStatus::Suspended->value,
                'penalty_details' => 'Driver access suspended after confirmed violation.',
                'suspension_start_date' => now()->toDateString(),
                'remarks' => 'Suspended by administrator.',
                'decided_at' => now(),
            ],
        );

        $crudUpdated = app(SqlCrudService::class)->updateViolationStatus(
            $violation->id,
            ViolationStatus::Confirmed->value,
        );
        if (! $crudUpdated) {
            $violation->update(['status' => ViolationStatus::Confirmed]);
        }
        $this->loadViolations();
        $this->refreshDashboard();
        $this->refreshAttentionCounts();
        $this->addAuditLog('USER_SUSPENDED', $user->name, 'Driver status changed to suspended after violation review.');
        session()->flash('message', 'Violation confirmed and the registered user was suspended.');
    }

    public function liftViolationSuspension(int $violationId): void
    {
        $violation = ViolationLog::with('offendingDriver')->findOrFail($violationId);
        $user = $violation->offendingDriver;

        if (! $user) {
            return;
        }

        $crudUpdated = app(SqlCrudService::class)->updateUser(
            $user->id,
            ['driver_status' => DriverStatus::Active->value],
        );
        if (! $crudUpdated) {
            $user->update(['driver_status' => DriverStatus::Active]);
        }

        if ($violation->decision) {
            $violation->decision->update([
                'resulting_driver_status' => DriverStatus::Active->value,
                'suspension_end_date' => now()->toDateString(),
                'remarks' => 'Suspension lifted by administrator.',
                'decided_at' => now(),
            ]);
        }

        $this->loadViolations();
        $this->refreshDashboard();
        $this->refreshAttentionCounts();
        $this->addAuditLog('USER_SUSPENSION_LIFTED', $user->name, 'Driver status changed to active.');
        session()->flash('message', 'User suspension was lifted.');
    }

    public function openUserEditor(int $id): void
    {
        $user = User::findOrFail($id);

        $this->editingUserId = $user->id;
        $this->editingUserName = $user->name;
        $this->editingUserEmail = $user->email;
        $this->editingUserIdNumber = (string) ($user->id_number ?? '');
        $this->editingUserAccountStatus = $user->account_status?->value ?? 'pending';
    }

    public function closeUserEditor(): void
    {
        $this->editingUserId = null;
    }

    public function saveUserEdit(): void
    {
        $this->validate([
            'editingUserName' => ['required', 'string', 'max:255'],
            'editingUserEmail' => ['required', 'email', 'max:255', 'unique:users,email,' . $this->editingUserId],
            'editingUserIdNumber' => ['nullable', 'string', 'max:50'],
            'editingUserAccountStatus' => ['required', 'in:pending,active,inactive'],
        ]);

        $user = User::findOrFail($this->editingUserId);
        $oldValues = [$user->name, $user->email, $user->id_number, $user->account_status?->value];

        $user->update([
            'name' => $this->editingUserName,
            'email' => $this->editingUserEmail,
            'id_number' => $this->editingUserIdNumber ?: null,
            'account_status' => $this->editingUserAccountStatus,
        ]);

        $this->users = collect($this->users)->map(function (array $item) use ($user): array {
            return $item['id'] === $user->id ? [
                ...$item,
                'name' => $user->name,
                'email' => $user->email,
                'id_number' => $user->id_number,
                'account_status' => $user->account_status?->value ?? 'pending',
                'driver_status' => $user->driver_status?->value ?? 'inactive',
            ] : $item;
        })->all();
        $this->refreshAttentionCounts();

        $this->addAuditLog('USER_PROFILE_UPDATED', $user->name, implode(' | ', $oldValues));
        $this->closeUserEditor();
        session()->flash('message', 'User profile updated and added to the audit trail.');
    }

    public function openVehicleEditor(int $id): void
    {
        $vehicle = Vehicle::query()->with('latestApprovedRegistration')->findOrFail($id);
        $this->editingVehicleId = $vehicle->id;
        $this->editingVehiclePlateNumber = $vehicle->plate_number;
        $this->editingVehicleType = $vehicle->vehicle_type;
        $this->editingVehicleMake = $vehicle->make ?? '';
        $this->editingVehicleModel = $vehicle->model ?? '';
        $this->editingVehicleColor = $vehicle->color ?? '';
        $this->editingVehicleOrExpiry = $vehicle->or_expiry_date?->format('Y-m-d') ?? '';
        $this->editingVehicleValidityDate = ($vehicle->latestApprovedRegistration?->valid_until ?? $vehicle->semester_end_date)?->toDateString() ?? '';
        $this->editingVehicleValidityReason = '';
    }

    public function closeVehicleEditor(): void
    {
        $this->editingVehicleId = null;
        $this->editingVehicleValidityReason = '';
    }

    public function saveAdminProfile(): void
    {
        $admin = auth()->user();

        $this->validate([
            'profileName' => ['required', 'string', 'max:255'],
            'profileEmail' => ['required', 'email', 'max:255', 'unique:users,email,' . $admin->id],
            'profileIdNumber' => ['nullable', 'string', 'max:50'],
            'profilePhoto' => ['nullable', 'image', 'max:5120'],
        ]);

        $oldValues = [$admin->name, $admin->email, $admin->id_number, $admin->photo_path];

        $admin->name = $this->profileName;
        $admin->email = $this->profileEmail;
        $admin->id_number = $this->profileIdNumber ?: null;

        if ($this->profilePhoto) {
            $admin->photo_path = $this->profilePhoto->store('profile-photos', 'public');
        }

        $admin->save();
        $this->profilePhoto = null;
        $this->addAuditLog('ADMIN_PROFILE_UPDATED', $admin->name, implode(' | ', $oldValues));
        $this->dispatch(
            'admin-profile-updated',
            name: $admin->name,
            photoUrl: $admin->photo_path
                ? asset('storage/' . $admin->photo_path)
                : asset('images/pfp.jpg'),
        );
        session()->flash('message', 'Administrator profile updated and added to the audit trail.');
    }

    public function saveVehicleEdit(): void
    {
        $vehicle = Vehicle::query()->with('latestApprovedRegistration')->findOrFail($this->editingVehicleId);
        $currentValidityDate = ($vehicle->latestApprovedRegistration?->valid_until ?? $vehicle->semester_end_date)?->toDateString() ?? '';
        $validityChanged = $this->editingVehicleValidityDate !== $currentValidityDate;

        $this->validate([
            'editingVehiclePlateNumber' => ['required', 'string', 'max:30'],
            'editingVehicleType' => ['required', 'string', 'max:50'],
            'editingVehicleMake' => ['nullable', 'string', 'max:100'],
            'editingVehicleModel' => ['nullable', 'string', 'max:100'],
            'editingVehicleColor' => ['nullable', 'string', 'max:50'],
            'editingVehicleOrExpiry' => ['nullable', 'date'],
            'editingVehicleValidityDate' => $validityChanged
                ? ['required', 'date', 'after:today']
                : ['nullable', 'date'],
            'editingVehicleValidityReason' => $validityChanged
                ? ['required', 'string', 'max:1000']
                : ['nullable', 'string', 'max:1000'],
        ]);

        if ($validityChanged) {
            if (! $vehicle->isApproved()) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'editingVehicleValidityDate' => 'Only approved vehicles can have their campus validity changed.',
                ]);
            }

            if ($vehicle->latestApprovedRegistration === null) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'editingVehicleValidityDate' => 'This vehicle has no approved registration history to update.',
                ]);
            }

            if ($currentValidityDate !== '' && $this->editingVehicleValidityDate <= $currentValidityDate) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'editingVehicleValidityDate' => 'Choose a date later than the current campus validity date.',
                ]);
            }
        }

        $registrationId = $vehicle->latestApprovedRegistration?->getKey();
        $oldValues = [
            $vehicle->plate_number,
            $vehicle->vehicle_type,
            $vehicle->or_expiry_date?->format('Y-m-d'),
        ];

        $vehicleValues = [
            'plate_number' => $this->editingVehiclePlateNumber,
            'vehicle_type' => $this->editingVehicleType,
            'make' => $this->editingVehicleMake ?: null,
            'model' => $this->editingVehicleModel ?: null,
            'color' => $this->editingVehicleColor ?: null,
            'or_expiry_date' => $this->editingVehicleOrExpiry ?: null,
        ];
        DB::transaction(function () use ($vehicle, $vehicleValues, $validityChanged, $registrationId, $currentValidityDate): void {
            $lockedVehicle = Vehicle::query()->lockForUpdate()->findOrFail($vehicle->getKey());
            $crudUpdated = app(SqlCrudService::class)->updateVehicle($lockedVehicle->getKey(), $vehicleValues);
            if (! $crudUpdated) {
                $lockedVehicle->update($vehicleValues);
            }

            if (! $validityChanged) {
                return;
            }

            $registration = VehicleRegistration::query()
                ->whereKey($registrationId)
                ->where('vehicle_id', $lockedVehicle->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            $latestValidityDate = $registration->valid_until?->toDateString() ?? $lockedVehicle->semester_end_date?->toDateString() ?? $currentValidityDate;

            if ($latestValidityDate !== '' && $this->editingVehicleValidityDate <= $latestValidityDate) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'editingVehicleValidityDate' => 'Choose a date later than the current campus validity date.',
                ]);
            }

            $updatedByProcedure = app(SqlCrudService::class)->extendVehicleRegistrationValidity(
                $lockedVehicle->getKey(),
                $this->editingVehicleValidityDate,
            );
            if (! $updatedByProcedure) {
                $lockedVehicle->update(['semester_end_date' => $this->editingVehicleValidityDate]);
            }

            $registration->update(['valid_until' => $this->editingVehicleValidityDate]);
        });

        $vehicle->refresh();
        $this->records = collect($this->records)->map(function (array $item) use ($vehicle): array {
            return $item['id'] === $vehicle->id ? [
                ...$item,
                'plate_number' => $vehicle->plate_number,
                'vehicle_type' => $vehicle->vehicle_type,
                'make' => $vehicle->make,
                'model' => $vehicle->model,
                'color' => $vehicle->color,
                'or_expiry' => $vehicle->or_expiry_date?->format('Y-m-d'),
                'valid_until' => $vehicle->semester_end_date?->toDateString(),
            ] : $item;
        })->all();

        $this->addAuditLog('VEHICLE_PROFILE_UPDATED', $vehicle->plate_number, implode(' | ', $oldValues));
        if ($validityChanged) {
            $this->addAuditLog(
                'VEHICLE_REGISTRATION_VALIDITY_EXTENDED',
                $vehicle->plate_number,
                'Extended through ' . $this->editingVehicleValidityDate . ': ' . trim($this->editingVehicleValidityReason),
            );
        }
        $this->closeVehicleEditor();
        session()->flash('message', 'Vehicle information updated and added to the audit trail.');
    }

    public function saveCutoffs(): void
    {
        $this->validate([
            'semesterCutoff' => ['required', 'date'],
            'schoolYearCutoff' => ['required', 'date'],
        ]);

        AcademicCutoff::query()->latest('id')->first()?->update([
            'semester_cutoff' => $this->semesterCutoff,
            'school_year_cutoff' => $this->schoolYearCutoff,
            'set_by_user_id' => auth()->id(),
        ]) ?? AcademicCutoff::create([
            'semester_cutoff' => $this->semesterCutoff,
            'school_year_cutoff' => $this->schoolYearCutoff,
            'set_by_user_id' => auth()->id(),
        ]);

        $this->addAuditLog('ACADEMIC_CUTOFFS_UPDATED', 'Semester & School Year', "Sem: {$this->semesterCutoff}, SY: {$this->schoolYearCutoff}");
        $this->syncEligibilitySafely();
        $this->applyAcademicCutoffRules();
        $this->refreshDashboard();
        session()->flash('message', 'Academic validity cutoffs updated.');
    }

    protected function loadAcademicCutoffs(): void
    {
        $cutoff = AcademicCutoff::query()->latest('id')->first();

        if ($cutoff) {
            $this->semesterCutoff = $cutoff->semester_cutoff?->format('Y-m-d') ?? $this->semesterCutoff;
            $this->schoolYearCutoff = $cutoff->school_year_cutoff?->format('Y-m-d') ?? $this->schoolYearCutoff;
        }
    }

    protected function applyAcademicCutoffRules(): void
    {
        $this->syncEligibilitySafely();
    }

    protected function syncEligibilitySafely(): void
    {
        try {
            app(EligibilityStatusService::class)->sync();
        } catch (\Throwable $exception) {
            report($exception);
        }
    }

    protected function getReportDataLegacy(): array
    {
        $definitions = [
            'vehicle_registration' => ['title' => 'Vehicle Registration', 'statuses' => ['pending', 'approved', 'rejected']],
            'access_logs' => ['title' => 'Access Logs', 'statuses' => ['IN', 'OUT', 'allowed', 'denied']],
            'daily_gate_activity' => ['title' => 'Daily Gate Activity', 'statuses' => []],
            'violations' => ['title' => 'Violations', 'statuses' => ['reported', 'under_review', 'confirmed', 'resolved']],
            'temporary_visitors' => ['title' => 'Temporary Visitors', 'statuses' => ['active', 'expired', 'revoked']],
            'vehicle_expiration' => ['title' => 'Vehicle Expiration', 'statuses' => ['ACTIVE', 'INACTIVE']],
            'audit_trail' => ['title' => 'Audit Trail', 'statuses' => []],
        ];
        $type = isset($definitions[$this->reportType]) ? $this->reportType : 'vehicle_registration';
        $definition = $definitions[$type];

        $rows = match ($type) {
            'vehicle_registration', 'vehicle_expiration' => array_map(fn (array $r): array => [
                'Plate Number' => $r['plate_number'], 'Owner' => $r['owner_name'], 'Email' => $r['email'],
                'Affiliation' => $r['role'], 'Vehicle Type' => $r['vehicle_type'], 'Make' => $r['make'] ?? '',
                'Model' => $r['model'] ?? '', 'OR Expiry' => $r['or_expiry'] ?? 'Not provided',
                'Registration Status' => $r['registration_status'], 'Vehicle Status' => $r['vehicle_status'],
                '__date' => $r['or_expiry'] ?? null,
                '__status' => $type === 'vehicle_expiration' ? $r['vehicle_status'] : $r['registration_status'],
            ], $this->records),
            'access_logs' => array_map(fn (array $r): array => [
                'Timestamp' => $r['timestamp'], 'Plate Number' => $r['plate_number'], 'Driver / Visitor' => $r['owner_name'],
                'Role' => $r['role'], 'Direction' => $r['direction'], 'Outcome' => $r['outcome'],
                '__date' => $this->reportDate($r['timestamp']), '__status' => $r['outcome'],
            ], $this->accessLogs),
            'daily_gate_activity' => $this->dailyGateActivityRows(),
            'violations' => array_map(fn (array $r): array => [
                'Plate Number' => $r['plate_number'], 'Driver / Visitor' => $r['owner_name'], 'Reported By' => $r['reported_by'],
                'Details' => $r['description'], 'Status' => $r['status'], '__date' => $this->reportDate($r['timestamp'] ?? ''),
                '__status' => $r['__status'] ?? strtolower(str_replace(' ', '_', $r['status'])),
            ], $this->violations),
            'temporary_visitors' => array_map(fn (array $r): array => [
                'Visitor' => $r['visitor_name'], 'Plate Number' => $r['plate_number'], 'Reason for Visit' => $r['purpose'],
                'Last Entry / Valid From' => $r['time_in'], 'Status' => $r['status'],
                '__date' => $this->reportDate($r['time_in']), '__status' => strtolower($r['status']),
            ], $this->visitors),
            'audit_trail' => array_map(fn (array $r): array => [
                'Timestamp' => $r['timestamp'], 'Administrator' => $r['admin'], 'Action' => $r['action'],
                'Target' => $r['target'], 'Details' => $r['transition'], '__date' => $this->reportDate($r['timestamp']),
            ], $this->auditLogs),
        };

        $rows = array_values(array_filter($rows, function (array $row) use ($type): bool {
            $date = $row['__date'] ?? null;
            if ($this->reportFromDate !== '' && (! $date || $date < $this->reportFromDate)) return false;
            if ($this->reportToDate !== '' && (! $date || $date > $this->reportToDate)) return false;
            if ($type === 'vehicle_expiration' && ($row['OR Expiry'] ?? 'Not provided') === 'Not provided') return false;
            if ($this->reportStatus !== 'ALL' && $type !== 'daily_gate_activity'
                && strtolower((string) ($row['__status'] ?? '')) !== strtolower($this->reportStatus)
                && strtolower((string) ($row['Direction'] ?? '')) !== strtolower($this->reportStatus)) return false;
            $visible = array_filter($row, fn ($key): bool => !str_starts_with((string) $key, '__'), ARRAY_FILTER_USE_KEY);
            return $this->reportSearch === '' || str_contains(mb_strtolower(implode(' ', array_map('strval', $visible))), mb_strtolower(trim($this->reportSearch)));
        }));

        $columns = array_values(array_filter(array_keys($rows[0] ?? []), fn (string $key): bool => !str_starts_with($key, '__')));
        if (! $columns) $columns = match ($type) {
            'vehicle_registration', 'vehicle_expiration' => ['Plate Number', 'Owner', 'Email', 'Affiliation', 'Vehicle Type', 'Make', 'Model', 'OR Expiry', 'Registration Status', 'Vehicle Status'],
            'access_logs' => ['Timestamp', 'Plate Number', 'Driver / Visitor', 'Role', 'Direction', 'Outcome'],
            'daily_gate_activity' => ['Date', 'Entries', 'Exits', 'Allowed', 'Denied'],
            'violations' => ['Plate Number', 'Driver / Visitor', 'Reported By', 'Details', 'Status'],
            'temporary_visitors' => ['Visitor', 'Plate Number', 'Reason for Visit', 'Last Entry / Valid From', 'Status'],
            default => ['Timestamp', 'Administrator', 'Action', 'Target', 'Details'],
        };
        return ['title' => $definition['title'], 'statuses' => $definition['statuses'], 'columns' => $columns, 'rows' => $rows, 'count' => count($rows)];
    }

    protected function reportDateLegacy(string $value): ?string
    {
        try { return \Illuminate\Support\Carbon::parse($value)->toDateString(); } catch (\Throwable) { return null; }
    }

    protected function dailyGateActivityRowsLegacy(): array
    {
        $days = [];
        foreach ($this->accessLogs as $log) {
            $date = $this->reportDate($log['timestamp']);
            if (! $date) continue;
            $days[$date] ??= ['Date' => $date, 'Entries' => 0, 'Exits' => 0, 'Allowed' => 0, 'Denied' => 0, '__date' => $date];
            $days[$date][$log['direction'] === 'IN' ? 'Entries' : 'Exits']++;
            $days[$date][$log['outcome'] === 'allowed' ? 'Allowed' : 'Denied']++;
        }
        return array_values($days);
    }

    protected function clearReportFiltersLegacy(): void
    {
        $this->reportFromDate = now()->subDays(30)->toDateString();
        $this->reportToDate = now()->toDateString();
        $this->reportStatus = 'ALL';
        $this->reportSearch = '';
    }

    public function updatedReportType(): void
    {
        $this->reportStatus = 'ALL';
        $this->resetValidation('reportFromDate');
        if ($this->activeTab === 'reports') {
            $this->loadReportSource($this->reportType);
        }
    }

    protected function loadReportSource(string $type): void
    {
        switch ($type) {
            case 'vehicle_registration':
            case 'vehicle_expiration':
                $this->loadVehicleRecords();
                break;
            case 'access_logs':
            case 'daily_gate_activity':
                $this->loadAccessLogs();
                break;
            case 'violations':
                $this->loadViolations();
                break;
            case 'temporary_visitors':
                $this->loadTemporaryVisitors();
                break;
            case 'audit_trail':
                $this->loadAuditLogs();
                break;
        }
    }

    public function getReportData(): array
    {
        $definitions = [
            'vehicle_registration' => ['title' => 'Vehicle Registration', 'statuses' => ['pending', 'approved', 'rejected']],
            'access_logs' => ['title' => 'Access Logs', 'statuses' => ['IN', 'OUT', 'allowed', 'denied']],
            'daily_gate_activity' => ['title' => 'Daily Gate Activity', 'statuses' => []],
            'violations' => ['title' => 'Violations', 'statuses' => ['reported', 'under_review', 'confirmed', 'resolved']],
            'temporary_visitors' => ['title' => 'Temporary Visitors', 'statuses' => ['active', 'expired', 'revoked']],
            'vehicle_expiration' => ['title' => 'Vehicle Expiration', 'statuses' => ['ACTIVE', 'INACTIVE']],
            'audit_trail' => ['title' => 'Audit Trail', 'statuses' => []],
        ];
        $type = isset($definitions[$this->reportType]) ? $this->reportType : 'vehicle_registration';
        $definition = $definitions[$type];
        $rows = match ($type) {
            'vehicle_registration', 'vehicle_expiration' => array_map(fn (array $r): array => [
                'Plate Number' => $r['plate_number'], 'Owner' => $r['owner_name'], 'Email' => $r['email'],
                'Affiliation' => $r['role'], 'Vehicle Type' => $r['vehicle_type'], 'Make' => $r['make'] ?? '',
                'Model' => $r['model'] ?? '', 'OR Expiry' => $r['or_expiry'] ?? 'Not provided',
                'Registration Status' => $r['registration_status'], 'Vehicle Status' => $r['vehicle_status'],
                '__date' => $type === 'vehicle_expiration' ? ($r['or_expiry'] ?? null) : ($r['created_at'] ?? null),
                '__status' => $type === 'vehicle_expiration' ? $r['vehicle_status'] : $r['registration_status'],
            ], $this->records),
            'access_logs' => array_map(fn (array $r): array => [
                'Timestamp' => $r['timestamp'], 'Plate Number' => $r['plate_number'], 'Driver / Visitor' => $r['owner_name'],
                'Role' => $r['role'], 'Direction' => $r['direction'], 'Outcome' => $r['outcome'],
                '__date' => $r['__date'] ?? $this->reportDate($r['timestamp']), '__status' => $r['outcome'],
            ], $this->accessLogs),
            'daily_gate_activity' => $this->dailyGateActivityRows(),
            'violations' => array_map(fn (array $r): array => [
                'Timestamp' => $r['timestamp'] ?? 'Not recorded', 'Plate Number' => $r['plate_number'],
                'Driver / Visitor' => $r['owner_name'], 'Reported By' => $r['reported_by'],
                'Details' => $r['description'], 'Status' => $r['status'], '__date' => $r['__date'] ?? null,
                '__status' => strtolower(str_replace(' ', '_', $r['status'])),
            ], $this->violations),
            'temporary_visitors' => array_map(fn (array $r): array => [
                'Visitor' => $r['visitor_name'], 'Plate Number' => $r['plate_number'],
                'Reason for Visit' => $r['purpose'], 'Last Entry / Valid From' => $r['time_in'],
                'Status' => $r['status'], '__date' => $r['__date'] ?? $this->reportDate($r['time_in']), '__status' => $r['__status'] ?? strtolower($r['status']),
            ], $this->visitors),
            'audit_trail' => AdminAuditLog::query()->latest('created_at')->get()->map(fn (AdminAuditLog $r): array => [
                'Timestamp' => $r->created_at?->format('M d, Y h:i A') ?? 'Not recorded',
                'Administrator' => $r->admin?->name ?? 'Administrator', 'Action' => $r->action,
                'Target' => $r->target ?? '', 'Details' => $r->transition ?? '',
                '__date' => $r->created_at?->toDateString(),
            ])->all(),
        };

        $procedureRows = $this->reportRowsFromProcedure($type);
        if ($procedureRows !== null) {
            $rows = match ($type) {
                'vehicle_registration', 'vehicle_expiration' => array_map(function (object $r) use ($type): array {
                    $record = collect($this->records)->firstWhere('id', (int) $r->id);
                    return [
                        'Plate Number' => $r->plate_number ?? '',
                        'Owner' => $type === 'vehicle_expiration'
                            ? ($r->driver_name ?? '')
                            : ($r->owner_name ?? ''),
                        'Email' => $type === 'vehicle_expiration'
                            ? ($r->driver_email ?? '')
                            : ($r->owner_email ?? ''),
                        'Affiliation' => $r->owner_affiliation ?? '',
                        'Vehicle Type' => $r->vehicle_type ?? '',
                        'Make' => $r->make ?? '',
                        'Model' => $r->model ?? '',
                        'OR Expiry' => $r->or_expiry_date ?? 'Not provided',
                        'Registration Status' => $r->registration_status ?? '',
                        'Vehicle Status' => strtoupper((string) (
                            $type === 'vehicle_expiration'
                                ? ($r->status ?? 'inactive')
                                : ($r->vehicle_status ?? 'inactive')
                        )),
                        '__date' => $type === 'vehicle_expiration'
                            ? ($r->or_expiry_date ?? null)
                            : ($record['created_at'] ?? null),
                        '__status' => $type === 'vehicle_expiration'
                            ? strtoupper((string) ($r->status ?? 'inactive'))
                            : strtolower((string) ($r->registration_status ?? '')),
                    ];
                }, $procedureRows),
                'access_logs' => array_map(fn (object $r): array => [
                    'Timestamp' => $r->scanned_at ? \Illuminate\Support\Carbon::parse($r->scanned_at)->format('M d, Y h:i A') : 'Not recorded',
                    'Plate Number' => $r->plate_number ?? $r->temporary_vehicle_plate ?? 'Temporary pass',
                    'Driver / Visitor' => $r->driver_name ?? $r->temporary_visitor_name ?? 'Temporary pass holder',
                    'Role' => $r->driver_affiliation ?? 'Temporary pass',
                    'Direction' => strtolower((string) $r->event_type) === 'entry' ? 'IN' : 'OUT',
                    'Outcome' => $r->verification_outcome ?? 'unknown',
                    '__date' => $r->scanned_at ? \Illuminate\Support\Carbon::parse($r->scanned_at)->toDateString() : null,
                    '__status' => $r->verification_outcome ?? 'unknown',
                ], $procedureRows),
                'daily_gate_activity' => $this->dailyGateActivityRowsFromSql($procedureRows),
                'audit_trail' => array_map(fn (object $r): array => [
                    'Timestamp' => $r->created_at
                        ? \Illuminate\Support\Carbon::parse($r->created_at)->format('M d, Y h:i A')
                        : 'Not recorded',
                    'Administrator' => $r->admin_name ?? 'Administrator',
                    'Action' => $r->action ?? '',
                    'Target' => $r->target ?? '',
                    'Details' => $r->transition ?? '',
                    '__date' => $r->created_at
                        ? \Illuminate\Support\Carbon::parse($r->created_at)->toDateString()
                        : null,
                ], $procedureRows),
                'violations' => array_map(fn (object $r): array => [
                    'Timestamp' => $r->recorded_at ? \Illuminate\Support\Carbon::parse($r->recorded_at)->format('M d, Y h:i A') : 'Not recorded',
                    'Plate Number' => $r->plate_number ?? $r->temporary_vehicle_plate ?? 'Temporary pass',
                    'Driver / Visitor' => $r->offending_user_name ?? $r->temporary_visitor_name ?? 'Temporary pass holder',
                    'Reported By' => $r->reported_by_name ?? 'Unknown officer',
                    'Details' => $r->violation_details ?? '',
                    'Status' => ucfirst(str_replace('_', ' ', (string) ($r->status ?? 'reported'))),
                    '__date' => $r->recorded_at ? \Illuminate\Support\Carbon::parse($r->recorded_at)->toDateString() : null,
                    '__status' => strtolower((string) ($r->status ?? 'reported')),
                ], $procedureRows),
                'temporary_visitors' => array_map(fn (object $r): array => [
                    'Visitor' => $r->owner_name ?? '',
                    'Plate Number' => $r->vehicle_plate ?? '',
                    'Reason for Visit' => $r->reason_for_visit ?? 'Not provided',
                    'Last Entry / Valid From' => $r->last_entry_at ?? $r->valid_from ?? 'Not recorded',
                    'Status' => ucfirst((string) ($r->status ?? 'unknown')),
                    '__date' => $r->valid_from ? \Illuminate\Support\Carbon::parse($r->valid_from)->toDateString() : null,
                    '__status' => strtolower((string) ($r->status ?? 'unknown')),
                ], $procedureRows),
                default => $rows,
            };
        }

        $rows = array_values(array_filter($rows, function (array $row) use ($type): bool {
            $date = $row['__date'] ?? null;
            if ($this->reportFromDate !== '' && (! $date || $date < $this->reportFromDate)) return false;
            if ($this->reportToDate !== '' && (! $date || $date > $this->reportToDate)) return false;
            if ($type === 'vehicle_expiration' && ($row['OR Expiry'] ?? 'Not provided') === 'Not provided') return false;
            if ($this->reportStatus !== 'ALL' && $type !== 'daily_gate_activity'
                && strtolower((string) ($row['__status'] ?? '')) !== strtolower($this->reportStatus)
                && strtolower((string) ($row['Direction'] ?? '')) !== strtolower($this->reportStatus)) return false;
            $visible = array_filter($row, fn ($key): bool => !str_starts_with((string) $key, '__'), ARRAY_FILTER_USE_KEY);
            return $this->reportSearch === '' || str_contains(mb_strtolower(implode(' ', array_map('strval', $visible))), mb_strtolower(trim($this->reportSearch)));
        }));
        $columns = array_values(array_filter(array_keys($rows[0] ?? []), fn (string $key): bool => !str_starts_with($key, '__')));
        if (! $columns) $columns = match ($type) {
            'vehicle_registration', 'vehicle_expiration' => ['Plate Number', 'Owner', 'Email', 'Affiliation', 'Vehicle Type', 'Make', 'Model', 'OR Expiry', 'Registration Status', 'Vehicle Status'],
            'access_logs' => ['Timestamp', 'Plate Number', 'Driver / Visitor', 'Role', 'Direction', 'Outcome'],
            'daily_gate_activity' => ['Date', 'Entries', 'Exits', 'Allowed', 'Denied'],
            'violations' => ['Timestamp', 'Plate Number', 'Driver / Visitor', 'Reported By', 'Details', 'Status'],
            'temporary_visitors' => ['Visitor', 'Plate Number', 'Reason for Visit', 'Last Entry / Valid From', 'Status'],
            default => ['Timestamp', 'Administrator', 'Action', 'Target', 'Details'],
        };
        return ['title' => $definition['title'], 'statuses' => $definition['statuses'], 'columns' => $columns, 'rows' => $rows, 'count' => count($rows)];
    }

    protected function reportDate(string $value): ?string
    {
        try { return \Illuminate\Support\Carbon::parse($value)->toDateString(); } catch (\Throwable) { return null; }
    }

    protected function dailyGateActivityRows(): array
    {
        $days = [];
        foreach ($this->accessLogs as $log) {
            $date = $log['__date'] ?? $this->reportDate($log['timestamp']);
            if (! $date) continue;
            $days[$date] ??= ['Date' => $date, 'Entries' => 0, 'Exits' => 0, 'Allowed' => 0, 'Denied' => 0, '__date' => $date];
            $days[$date][$log['direction'] === 'IN' ? 'Entries' : 'Exits']++;
            $days[$date][$log['outcome'] === 'allowed' ? 'Allowed' : 'Denied']++;
        }
        return array_values($days);
    }

    protected function dailyGateActivityRowsFromSql(array $logs): array
    {
        $days = [];
        foreach ($logs as $log) {
            $dateValue = property_exists($log, 'activity_date')
                ? $log->activity_date
                : (property_exists($log, 'scanned_at') ? $log->scanned_at : null);
            $date = $dateValue
                ? \Illuminate\Support\Carbon::parse($dateValue)->toDateString()
                : null;
            if (! $date) {
                continue;
            }

            $days[$date] ??= [
                'Date' => $date,
                'Entries' => 0,
                'Exits' => 0,
                'Allowed' => 0,
                'Denied' => 0,
                '__date' => $date,
            ];

            if (property_exists($log, 'total_events')) {
                $count = (int) $log->total_events;
                if (strtolower((string) $log->event_type) === 'entry') {
                    $days[$date]['Entries'] += $count;
                } else {
                    $days[$date]['Exits'] += $count;
                }
                if (strtolower((string) $log->verification_outcome) === 'allowed') {
                    $days[$date]['Allowed'] += $count;
                } else {
                    $days[$date]['Denied'] += $count;
                }
                continue;
            }

            $days[$date][strtolower((string) $log->event_type) === 'entry' ? 'Entries' : 'Exits']++;
            $days[$date][strtolower((string) $log->verification_outcome) === 'allowed' ? 'Allowed' : 'Denied']++;
        }

        return array_values($days);
    }

    public function clearReportFilters(): void
    {
        $this->reportFromDate = now()->subDays(30)->toDateString();
        $this->reportToDate = now()->toDateString();
        $this->reportStatus = 'ALL';
        $this->reportSearch = '';
    }

    public function exportFilteredReport()
    {
        if ($this->reportFromDate !== '' && $this->reportToDate !== '' && $this->reportFromDate > $this->reportToDate) {
            $this->addError('reportFromDate', 'The start date must be on or before the end date.');
            return null;
        }
        $report = $this->getReportData();
        if ($report['count'] === 0) {
            session()->flash('message', 'No matching records to export. Adjust or clear the report filters.');
            return null;
        }
        return response()->streamDownload(function () use ($report): void {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['TsekQR - ' . $report['title']]);
            fputcsv($out, ['Generated by', $this->safeCsvValue(auth()->user()?->name ?? 'Administrator')]);
            fputcsv($out, ['Generated at', $this->safeCsvValue(now()->format('Y-m-d H:i:s'), true)]);
            fputcsv($out, ['Date range', ($this->reportFromDate ?: 'Any') . ' to ' . ($this->reportToDate ?: 'Any')]);
            fputcsv($out, ['Status filter', $this->safeCsvValue($this->reportStatus)]);
            fputcsv($out, ['Search', $this->safeCsvValue($this->reportSearch ?: 'None')]);
            fputcsv($out, ['Matching records', $report['count']]);
            fputcsv($out, $report['columns']);
            foreach ($report['rows'] as $row) {
                $values = array_map(
                    fn (string $column): string => $this->safeCsvValue(
                        (string) ($row[$column] ?? ''),
                        str_contains(strtolower($column), 'date') || str_contains(strtolower($column), 'timestamp') || str_contains(strtolower($column), 'time'),
                    ),
                    $report['columns'],
                );
                fputcsv($out, $values);
            }
            fclose($out);
        }, 'tsekqr-' . str_replace(' ', '-', strtolower($report['title'])) . '-' . now()->format('Ymd-His') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    protected function safeCsvValue(string $value, bool $forceText = false): string
    {
        if ($forceText || preg_match('/^[=+@\-\t\r]/u', $value)) {
            return "'" . $value;
        }

        return $value;
    }

    public function exportReport()
    {
        $fileName = 'vehicle-access-report-' . now()->format('Y-m-d_H-i-s') . '.csv';
        $records = $this->records;
        $accessLogs = $this->accessLogs;
        $violations = $this->violations;
        $this->loadAuditLogs();
        $auditLogs = $this->auditLogs;
        $archivedUsers = User::onlyTrashed()
            ->get()
            ->map(fn (User $user): array => [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role?->value ?? $user->role,
                'account_status' => $user->account_status?->value ?? $user->account_status,
                'driver_status' => $user->driver_status?->value ?? $user->driver_status,
                'archived_at' => $user->deleted_at?->format('Y-m-d H:i:s'),
                'archived_by' => $user->archived_by_user_id,
                'reason' => $user->archive_reason,
            ])
            ->all();
        $archivedVehicles = Vehicle::onlyTrashed()
            ->get()
            ->map(function (Vehicle $vehicle): array {
                $owner = User::withTrashed()->find($vehicle->driver_user_id);

                return [
                    'plate_number' => $vehicle->plate_number,
                    'owner' => $owner?->name ?? 'Unknown',
                    'vehicle_type' => $vehicle->vehicle_type,
                    'vehicle_status' => $vehicle->status?->value ?? $vehicle->status,
                    'registration_status' => $vehicle->registration_status?->value ?? $vehicle->registration_status,
                    'archived_at' => $vehicle->deleted_at?->format('Y-m-d H:i:s'),
                    'archived_by' => $vehicle->archived_by_user_id,
                    'reason' => $vehicle->archive_reason,
                ];
            })
            ->all();

        return response()->streamDownload(function () use ($records, $accessLogs, $violations, $auditLogs, $archivedUsers, $archivedVehicles): void {
            $output = fopen('php://output', 'w');

            fputcsv($output, ['TsekQR Administrative Report']);
            fputcsv($output, ['Generated at', now()->format('Y-m-d H:i:s')]);
            fputcsv($output, []);
            fputcsv($output, ['REGISTERED VEHICLES']);
            fputcsv($output, ['Plate Number', 'Owner', 'Email', 'Affiliation', 'Vehicle Type', 'Make', 'Model', 'Color', 'OR Expiry', 'Registration Status', 'Account Status', 'Vehicle Status']);
            foreach ($records as $record) {
                fputcsv($output, [$record['plate_number'], $record['owner_name'], $record['email'], $record['role'], $record['vehicle_type'], $record['make'], $record['model'], $record['color'], $record['or_expiry'] ?? 'Not provided', $record['registration_status'], $record['account_status'], $record['vehicle_status']]);
            }
            fputcsv($output, []);
            fputcsv($output, ['GATE ENTRY/EXIT LOGS']);
            fputcsv($output, ['Timestamp', 'Plate Number', 'Owner', 'Role', 'Direction', 'Outcome']);
            foreach ($accessLogs as $log) {
                fputcsv($output, [$log['timestamp'], $log['plate_number'], $log['owner_name'], $log['role'], $log['direction'], $log['outcome']]);
            }
            fputcsv($output, []);
            fputcsv($output, ['VIOLATIONS']);
            fputcsv($output, ['Plate Number', 'Owner', 'Reported By', 'Description', 'Status']);
            foreach ($violations as $violation) {
                fputcsv($output, [$violation['plate_number'], $violation['owner_name'], $violation['reported_by'], $violation['description'], $violation['status']]);
            }
            fputcsv($output, []);
            fputcsv($output, ['ADMINISTRATIVE AUDIT TRAIL']);
            fputcsv($output, ['Timestamp', 'Admin', 'Action', 'Target', 'Transition']);
            foreach ($auditLogs as $audit) {
                fputcsv($output, [$audit['timestamp'], $audit['admin'], $audit['action'], $audit['target'], $audit['transition']]);
            }
            fputcsv($output, []);
            fputcsv($output, ['ARCHIVED USERS']);
            fputcsv($output, ['Name', 'Email', 'Role', 'Account Status', 'Driver Status', 'Archived At', 'Archived By User ID', 'Archive Reason']);
            foreach ($archivedUsers as $user) {
                fputcsv($output, [$user['name'], $user['email'], $user['role'], $user['account_status'], $user['driver_status'], $user['archived_at'], $user['archived_by'], $user['reason']]);
            }
            fputcsv($output, []);
            fputcsv($output, ['ARCHIVED VEHICLES']);
            fputcsv($output, ['Plate Number', 'Owner', 'Vehicle Type', 'Vehicle Status', 'Registration Status', 'Archived At', 'Archived By User ID', 'Archive Reason']);
            foreach ($archivedVehicles as $vehicle) {
                fputcsv($output, [$vehicle['plate_number'], $vehicle['owner'], $vehicle['vehicle_type'], $vehicle['vehicle_status'], $vehicle['registration_status'], $vehicle['archived_at'], $vehicle['archived_by'], $vehicle['reason']]);
            }
            fclose($output);
        }, $fileName, ['Content-Type' => 'text/csv; charset=UTF-8']);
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

    protected function loadAuditLogs(): void
    {
        $sqlRows = $this->queryReportingSql(
            'EXEC dbo.usp_GetAuditTrailReport ?, ?',
            [null, null],
        );

        if ($sqlRows !== null) {
            $this->auditLogs = array_slice(array_map(fn (object $log): array => [
                'timestamp' => $log->created_at
                    ? \Illuminate\Support\Carbon::parse($log->created_at)->format('M d, Y h:i A')
                    : 'Not recorded',
                'admin' => $log->admin_name ?? 'Administrator',
                'action' => $log->action,
                'target' => $log->target ?? 'Not specified',
                'transition' => $log->transition ?? '',
            ], $sqlRows), 0, 50);
            return;
        }

        $this->auditLogs = AdminAuditLog::query()
            ->latest('created_at')
            ->limit(50)
            ->get()
            ->map(fn (AdminAuditLog $log): array => [
                'timestamp' => $log->created_at?->format('M d, Y h:i A') ?? 'Not recorded',
                'admin' => $log->admin?->name ?? 'Administrator',
                'action' => $log->action,
                'target' => $log->target ?? 'Not specified',
                'transition' => $log->transition ?? '',
            ])
            ->all();
    }

    protected function addAuditLog(string $action, string $target, string $transition): void
    {
        AdminAuditLog::create([
            'admin_user_id' => auth()->id(),
            'action' => $action,
            'target' => $target,
            'transition' => $transition,
        ]);

        array_unshift($this->auditLogs, [
            'timestamp' => now()->format('M d, Y h:i A'),
            'admin' => auth()->user()?->name ?? 'Administrator',
            'action' => $action,
            'target' => $target,
            'transition' => $transition,
        ]);
    }

    protected function getDashboardSummaryFromProcedure(): ?object
    {
        if (DB::connection()->getDriverName() !== 'sqlsrv') {
            return null;
        }

        try {
            return DB::selectOne('EXEC dbo.usp_GetDashboardSummary');
        } catch (QueryException) {
            // Keep the dashboard available if the procedure is not installed
            // in this database or the current connection lacks EXECUTE access.
            return null;
        }
    }

    /** Run optional SQL Server reporting objects; callers retain their Eloquent fallback. */
    protected function queryReportingSql(string $sql, array $bindings = []): ?array
    {
        if (DB::connection()->getDriverName() !== 'sqlsrv') {
            return null;
        }

        try {
            return DB::select($sql, $bindings);
        } catch (QueryException) {
            // Reporting objects may not yet be migrated or granted to this DB user.
            return null;
        }
    }

    protected function reportRowsFromProcedure(string $type): ?array
    {
        $from = $this->reportFromDate !== '' ? $this->reportFromDate : null;
        $to = $this->reportToDate !== '' ? $this->reportToDate : null;

        return match ($type) {
            'vehicle_registration' => $this->queryReportingSql(
                'EXEC dbo.usp_GetVehicleRegistrationReport ?, ?',
                [$this->reportStatus === 'ALL' ? null : $this->reportStatus, null],
            ),
            'vehicle_expiration' => $this->queryReportingSql(
                'EXEC dbo.usp_GetVehicleExpirationReport ?',
                [30],
            ),
            'access_logs', 'daily_gate_activity' => $this->queryReportingSql(
                $type === 'daily_gate_activity'
                    ? 'EXEC dbo.usp_GetDailyGateActivity ?, ?'
                    : 'EXEC dbo.usp_GetAccessLogReport ?, ?',
                [$from, $to],
            ),
            'violations' => $this->queryReportingSql(
                'EXEC dbo.usp_GetViolationReport ?, ?, ?',
                [$from, $to, $this->reportStatus === 'ALL' ? null : $this->reportStatus],
            ),
            'temporary_visitors' => $this->queryReportingSql(
                'EXEC dbo.usp_GetTemporaryVisitorReport ?',
                [$this->reportStatus === 'ALL' ? null : $this->reportStatus],
            ),
            'audit_trail' => $this->queryReportingSql(
                'EXEC dbo.usp_GetAuditTrailReport ?, ?',
                [$from, $to],
            ),
            default => null,
        };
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

        $pendingRecords = array_filter($this->records, fn ($r) => $r['registration_status'] === 'pending');
        $pendingAccountRecords = array_filter($pendingRecords, fn ($r) => $r['account_status'] === 'Pending');
        $pendingVehicleRecords = array_filter(
            $pendingRecords,
            fn (array $record): bool => $record['account_status'] === 'Active'
        );
        $pendingRenewals = VehicleRegistration::query()
            ->with(['vehicle.driver'])
            ->where('status', RegistrationStatus::Pending)
            ->latest('submitted_at')
            ->get();
        $renewalQueue = collect($this->renewals)
            ->map(fn (array $renewal): array => [
                'kind' => 'application',
                'id' => $renewal['id'],
                'owner_name' => $renewal['owner_name'],
                'affiliation' => $renewal['affiliation'],
                'plate_number' => $renewal['plate_number'],
                'vehicle_details' => $renewal['make'].' '.$renewal['model'].' · '.$renewal['vehicle_type'],
                'request_type' => $renewal['renewal_reason'] === 'academic_cutoff'
                    ? 'Academic Cutoff'
                    : 'OR Expiration',
                'or_number' => null,
                'or_expiry' => $renewal['or_expiry_date'],
                'status' => $renewal['status'],
                'submitted_at' => $renewal['submitted_at'],
                'sort_timestamp' => $renewal['sort_timestamp'],
            ])
            ->merge($pendingRenewals->map(fn (VehicleRegistration $renewal): array => [
                'kind' => 'or-cr',
                'id' => $renewal->id,
                'owner_name' => $renewal->vehicle?->driver?->name ?? 'Unknown',
                'affiliation' => ucfirst($renewal->vehicle?->driver?->affiliation?->value ?? 'Not provided'),
                'plate_number' => $renewal->vehicle?->plate_number ?? 'Vehicle unavailable',
                'vehicle_details' => $renewal->vehicle
                    ? $renewal->vehicle->make.' '.$renewal->vehicle->model.' · '.$renewal->vehicle->vehicle_type
                    : 'Vehicle unavailable',
                'request_type' => 'OR/CR Update',
                'or_number' => $renewal->or_number,
                'or_expiry' => $renewal->or_expiry_date?->format('M d, Y'),
                'status' => $renewal->status?->value ?? 'pending',
                'submitted_at' => $renewal->submitted_at?->format('M d, Y h:i A') ?? 'Not recorded',
                'sort_timestamp' => $renewal->submitted_at?->timestamp ?? 0,
            ]))
            ->sortByDesc('sort_timestamp')
            ->values();
        $dashboardSummary = $this->getDashboardSummaryFromProcedure();

        $kpis = [
            'active_vehicles' => (int) ($dashboardSummary?->active_vehicles
                ?? count(array_filter($this->records, fn ($r) => $r['vehicle_status'] === 'ACTIVE'))),
            'pending_approvals' => count($pendingVehicleRecords),
            'suspended_users' => User::where('role', 'user')->where('driver_status', DriverStatus::Suspended->value)->count(),
            'visitors_inside' => count(array_filter($this->visitors, fn ($v) => $v['status'] === 'Inside Campus')),
            'total_vehicles' => (int) ($dashboardSummary?->total_vehicles ?? count($this->records)),
            'approved_vehicles' => count(array_filter($this->records, fn ($r) => $r['registration_status'] === 'approved')),
            'documents_submitted' => array_sum(array_column($this->records, 'documents_count')),
        ];

        return view('livewire.admin-dashboard', [
            'filteredRecords' => $filteredRecords,
            'users' => $this->users,
            'pendingRecords' => $pendingRecords,
            'pendingAccountRecords' => $pendingAccountRecords,
            'pendingVehicleRecords' => $pendingVehicleRecords,
            'renewalQueue' => $renewalQueue,
            'kpis' => $kpis,
            'forecastData' => $this->trafficForecast,
            'reportData' => $this->activeTab === 'reports' ? $this->getReportData() : [],
        ]);
    }
}











