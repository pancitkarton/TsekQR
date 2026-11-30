<div class="space-y-6">
    <!-- Mobile Quick-Tab Bar (Visible on Mobile/Tablet so switching works even without opening sidebar) -->
    <div class="flex gap-2 overflow-x-auto pb-1 lg:hidden">
        @foreach([
            'overview' => 'Overview',
            'approvals' => 'Approvals (5)',
            'vehicles' => 'Vehicles & Drivers',
            'violations' => 'Violations (3)',
            'logs' => 'Gate Logs',
            'visitors' => 'Visitors',
            'calendar' => 'Cutoffs',
            'audit' => 'Audit Trail'
        ] as $key => $label)
            <button type="button"
                    wire:click="switchTab('{{ $key }}')"
                    class="shrink-0 rounded-full px-3.5 py-1.5 text-xs font-medium transition {{ $activeTab === $key ? 'bg-slate-900 text-white' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
                {{ $label }}
            </button>
        @endforeach
    </div>

    <!-- ===================================================================== -->
    <!-- TAB 1: MAIN OVERVIEW                                                  -->
    <!-- ===================================================================== -->
    @if($activeTab === 'overview')
        <!-- Tier 1: 6 Schema-Accurate KPI Cards -->
        <section class="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 xl:grid-cols-6">
            <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
                <p class="text-xs font-medium text-slate-500">Active Vehicles</p>
                <p class="mt-2 text-2xl font-bold text-emerald-600">{{ $stats['active_vehicles'] }}</p>
                <p class="mt-1 text-[11px] text-slate-400">Valid OR &amp; Term</p>
            </article>

            <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
                <p class="text-xs font-medium text-slate-500">Inactive Vehicles</p>
                <p class="mt-2 text-2xl font-bold text-slate-700">{{ $stats['inactive_vehicles'] }}</p>
                <p class="mt-1 text-[11px] text-slate-400">Expired / Unrenewed</p>
            </article>

            <button type="button"
                    wire:click="switchTab('violations')"
                    class="rounded-xl border border-slate-200 bg-white p-4 text-left shadow-xs transition hover:border-rose-300">
                <p class="text-xs font-medium text-slate-500">Suspended Drivers</p>
                <p class="mt-2 text-2xl font-bold text-rose-600">{{ $stats['suspended_drivers'] }}</p>
                <p class="mt-1 text-[11px] text-rose-500">Driver-level only →</p>
            </button>

            <button type="button"
                    wire:click="switchTab('approvals')"
                    class="rounded-xl border border-slate-200 bg-white p-4 text-left shadow-xs transition hover:border-blue-300">
                <p class="text-xs font-medium text-slate-500">Pending Approvals</p>
                <p class="mt-2 text-2xl font-bold text-blue-600">{{ $stats['pending_registrations'] }}</p>
                <p class="mt-1 text-[11px] text-blue-500">Verify LTO codes →</p>
            </button>

            <button type="button"
                    wire:click="switchTab('violations')"
                    class="rounded-xl border border-slate-200 bg-white p-4 text-left shadow-xs transition hover:border-amber-300">
                <p class="text-xs font-medium text-slate-500">Pending Violations</p>
                <p class="mt-2 text-2xl font-bold text-amber-600">{{ $stats['pending_violations'] }}</p>
                <p class="mt-1 text-[11px] text-amber-600">Review reports →</p>
            </button>

            <button type="button"
                    wire:click="switchTab('logs')"
                    class="rounded-xl border border-slate-200 bg-white p-4 text-left shadow-xs transition hover:border-slate-300">
                <p class="text-xs font-medium text-slate-500">Today's Gate Scans</p>
                <p class="mt-2 text-2xl font-bold text-slate-900">{{ $stats['todays_scans'] }}</p>
                <p class="mt-1 text-[11px] text-slate-400">Entry &amp; Exit logs →</p>
            </button>
        </section>

        <!-- Tier 2: Two-Layer FSM Visual Charts (Zero External JS Library Required) -->
        <section class="grid grid-cols-1 gap-5 lg:grid-cols-3">
            <!-- Chart 1: Layer 1 Vehicle Paperwork Status (Strictly Active vs Inactive) -->
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-semibold text-slate-800">Layer 1: Vehicle Paperwork</h2>
                        <p class="text-xs text-slate-500">Binary state (Active vs. Inactive)</p>
                    </div>
                    <span class="rounded-md bg-slate-100 px-2 py-1 text-[11px] font-medium text-slate-600">170 Total</span>
                </div>

                <div class="mt-5 flex items-center gap-6">
                    <!-- SVG Donut (84% Active / 16% Inactive) -->
                    <div class="relative h-28 w-28 shrink-0">
                        <svg viewBox="0 0 36 36" class="h-28 w-28 -rotate-90">
                            <circle cx="18" cy="18" r="15.9155" fill="none" stroke="#e2e8f0" stroke-width="3.8" />
                            <circle cx="18" cy="18" r="15.9155" fill="none" stroke="#10b981" stroke-width="3.8" stroke-dasharray="84 16" />
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <span class="text-lg font-bold text-slate-900">84%</span>
                            <span class="text-[10px] text-slate-400">Active</span>
                        </div>
                    </div>

                    <div class="flex-1 space-y-3 text-xs">
                        <div>
                            <div class="flex justify-between font-medium">
                                <span class="flex items-center gap-1.5 text-slate-700"><span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>Active</span>
                                <span>142</span>
                            </div>
                            <div class="mt-1 h-1.5 w-full rounded-full bg-slate-100">
                                <div class="h-1.5 rounded-full bg-emerald-500" style="width: 84%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between font-medium">
                                <span class="flex items-center gap-1.5 text-slate-700"><span class="h-2.5 w-2.5 rounded-full bg-slate-400"></span>Inactive</span>
                                <span>28</span>
                            </div>
                            <div class="mt-1 h-1.5 w-full rounded-full bg-slate-100">
                                <div class="h-1.5 rounded-full bg-slate-400" style="width: 16%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </article>

            <!-- Chart 2: Layer 2 Driver Standing (Active / Inactive / Suspended) -->
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-semibold text-slate-800">Layer 2: Driver Standing</h2>
                        <p class="text-xs text-slate-500">Individual accountability (3 states)</p>
                    </div>
                    <span class="rounded-md bg-slate-100 px-2 py-1 text-[11px] font-medium text-slate-600">214 Drivers</span>
                </div>

                <div class="mt-5 space-y-3.5 text-xs">
                    <div>
                        <div class="flex justify-between font-medium">
                            <span class="text-emerald-700">Active Drivers</span>
                            <span class="text-slate-700">178 (83%)</span>
                        </div>
                        <div class="mt-1 h-2 w-full rounded-full bg-slate-100">
                            <div class="h-2 rounded-full bg-emerald-500" style="width: 83%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between font-medium">
                            <span class="text-slate-600">Inactive Drivers</span>
                            <span class="text-slate-700">32 (15%)</span>
                        </div>
                        <div class="mt-1 h-2 w-full rounded-full bg-slate-100">
                            <div class="h-2 rounded-full bg-slate-400" style="width: 15%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between font-medium">
                            <span class="text-rose-600">Suspended Drivers</span>
                            <span class="text-slate-700">4 (2%)</span>
                        </div>
                        <div class="mt-1 h-2 w-full rounded-full bg-slate-100">
                            <div class="h-2 rounded-full bg-rose-500" style="width: 4%"></div>
                        </div>
                    </div>
                </div>
            </article>

            <!-- Chart 3: Hourly Gate Traffic Trend -->
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-semibold text-slate-800">Gate Traffic Volume</h2>
                        <p class="text-xs text-slate-500">Verified Entry vs. Exit scans today</p>
                    </div>
                    <span class="rounded-md bg-emerald-50 px-2 py-1 text-[11px] font-medium text-emerald-700">Live Log</span>
                </div>

                <div class="mt-6 flex h-28 items-end justify-between gap-2 px-1">
                    @foreach([
                        ['label' => '7AM', 'in' => 85, 'out' => 20],
                        ['label' => '9AM', 'in' => 65, 'out' => 30],
                        ['label' => '11AM', 'in' => 45, 'out' => 55],
                        ['label' => '1PM', 'in' => 70, 'out' => 40],
                        ['label' => '3PM', 'in' => 35, 'out' => 75],
                        ['label' => '5PM', 'in' => 25, 'out' => 90],
                    ] as $bar)
                        <div class="flex flex-1 flex-col items-center gap-1.5">
                            <div class="flex h-20 w-full items-end justify-center gap-1">
                                <div class="w-2.5 rounded-t bg-emerald-500" style="height: {{ $bar['in'] }}%" title="Entry"></div>
                                <div class="w-2.5 rounded-t bg-slate-300" style="height: {{ $bar['out'] }}%" title="Exit"></div>
                            </div>
                            <span class="text-[10px] font-medium text-slate-500">{{ $bar['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </article>
        </section>

        <!-- Tier 3: Recent Gate Activity & Governance Alerts -->
        <section class="grid grid-cols-1 gap-5 lg:grid-cols-2">
            <!-- Recent Gate Scans -->
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <h2 class="text-sm font-semibold text-slate-800">Recent Gate Activity</h2>
                    <button type="button" wire:click="switchTab('logs')" class="text-xs font-medium text-blue-600 hover:underline">
                        View all logs
                    </button>
                </div>

                <ul class="mt-4 divide-y divide-slate-100 text-sm">
                    @foreach($recentGateLogs as $log)
                        <li class="flex flex-col gap-1 py-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-mono text-xs font-bold text-slate-900">{{ $log['plate'] }}</span>
                                    <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-semibold text-slate-600">{{ $log['type'] }}</span>
                                </div>
                                <p class="text-xs text-slate-500">Driver: {{ $log['driver'] }}</p>
                            </div>
                            <div class="flex items-center justify-between gap-3 sm:justify-end">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ str_starts_with($log['result'], 'Allowed') ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                    {{ $log['result'] }}
                                </span>
                                <span class="text-xs text-slate-400">{{ $log['time'] }}</span>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </article>

            <!-- Governance & Security Alerts -->
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <h2 class="text-sm font-semibold text-slate-800">Recent Governance &amp; Security Alerts</h2>
                    <button type="button" wire:click="switchTab('audit')" class="text-xs font-medium text-blue-600 hover:underline">
                        Audit trail
                    </button>
                </div>

                <ul class="mt-4 divide-y divide-slate-100 text-sm">
                    @foreach($recentAlerts as $alert)
                        <li class="py-3">
                            <div class="flex items-start justify-between gap-2">
                                <p class="font-medium text-slate-800">{{ $alert['title'] }}</p>
                                <span class="shrink-0 text-xs text-slate-400">{{ $alert['time'] }}</span>
                            </div>
                            <p class="mt-0.5 text-xs text-slate-500">{{ $alert['detail'] }}</p>
                        </li>
                    @endforeach
                </ul>
            </article>
        </section>
    @endif

    <!-- ===================================================================== -->
    <!-- TAB 2: REGISTRATION APPROVALS & LTO LICENSE VERIFICATION              -->
    <!-- ===================================================================== -->
    @if($activeTab === 'approvals')
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Pending Vehicle &amp; Driver Registrations</h2>
                    <p class="text-xs text-slate-500">Inspect front/back LTO license restriction codes and OR/CR before activating QR credentials.</p>
                </div>
                <input type="text"
                       wire:model.live.debounce.300ms="search"
                       placeholder="Search plate or applicant..."
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-slate-900 focus:outline-none sm:w-64">
            </div>

            <div class="mt-5 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Plate &amp; Vehicle Type</th>
                            <th class="px-4 py-3">Required LTO Code</th>
                            <th class="px-4 py-3">Applicant &amp; Role</th>
                            <th class="px-4 py-3">Submitted</th>
                            <th class="px-4 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($pendingRegistrations as $reg)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-3">
                                    <p class="font-mono font-bold text-slate-900">{{ $reg['plate_number'] }}</p>
                                    <p class="text-xs text-slate-500">{{ $reg['vehicle_type'] }}</p>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="rounded-md bg-blue-50 px-2.5 py-1 font-mono text-xs font-semibold text-blue-700">
                                        {{ $reg['required_lto_code'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <p class="font-medium text-slate-800">{{ $reg['applicant_name'] }}</p>
                                    <p class="text-xs text-slate-500">{{ $reg['driver_type'] }} • {{ $reg['role'] }}</p>
                                </td>
                                <td class="px-4 py-3 text-xs text-slate-500">{{ $reg['submitted_at'] }}</td>
                                <td class="px-4 py-3 text-right">
                                    <button type="button"
                                            wire:click="openRegistrationModal({{ $reg['id'] }})"
                                            class="rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-slate-800">
                                        Inspect Documents
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    <!-- ===================================================================== -->
    <!-- TAB 3: VEHICLES & CO-DRIVERS (TWO-LAYER FSM MANAGEMENT)               -->
    <!-- ===================================================================== -->
    @if($activeTab === 'vehicles')
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Registered Vehicles &amp; Co-Drivers</h2>
                    <p class="text-xs text-slate-500">Vehicles remain Active/Inactive independently of individual driver suspensions.</p>
                </div>
                <div class="flex gap-2">
                    <button type="button" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">Export PDF</button>
                    <button type="button" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">Export Excel</button>
                </div>
            </div>

            <div class="mt-5 space-y-3">
                @foreach($vehicles as $vehicle)
                    <div class="rounded-xl border border-slate-200">
                        <div class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-center gap-3">
                                <span class="font-mono text-base font-bold text-slate-900">{{ $vehicle['plate_number'] }}</span>
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $vehicle['paperwork_status'] === 'Active' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    Vehicle: {{ $vehicle['paperwork_status'] }}
                                </span>
                                <span class="hidden font-mono text-xs text-slate-400 sm:inline">QR: {{ $vehicle['qr_token'] }}</span>
                            </div>

                            <div class="flex items-center justify-between gap-3 sm:justify-end">
                                <span class="text-xs text-slate-500">OR Expiry: {{ $vehicle['or_expiry'] }}</span>
                                <button type="button"
                                        wire:click="toggleVehicleDrivers({{ $vehicle['id'] }})"
                                        class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                    {{ $expandedVehicleId === $vehicle['id'] ? 'Hide Drivers' : 'Co-Drivers (' . count($vehicle['drivers']) . ')' }}
                                </button>
                            </div>
                        </div>

                        @if($expandedVehicleId === $vehicle['id'])
                            <div class="border-t border-slate-100 bg-slate-50/70 p-4">
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Linked Drivers (Layer 2 Standing)</p>
                                <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">
                                    @foreach($vehicle['drivers'] as $driver)
                                        <div class="flex items-center justify-between rounded-lg border border-slate-200 bg-white p-3">
                                            <div>
                                                <p class="text-sm font-semibold text-slate-800">{{ $driver['name'] }}</p>
                                                <p class="text-xs text-slate-500">{{ $driver['role'] }}</p>
                                            </div>
                                            <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold
                                                {{ $driver['status'] === 'Active' ? 'bg-emerald-50 text-emerald-700' : ($driver['status'] === 'Suspended' ? 'bg-rose-50 text-rose-700' : 'bg-slate-100 text-slate-600') }}">
                                                {{ $driver['status'] }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <!-- ===================================================================== -->
    <!-- TAB 4: VIOLATIONS & DRIVER SUSPENSION ENFORCEMENT                     -->
    <!-- ===================================================================== -->
    @if($activeTab === 'violations')
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <h2 class="text-base font-bold text-slate-900">Violation Reports &amp; Driver Suspensions</h2>
            <p class="text-xs text-slate-500">Suspending a driver blocks their campus entry without deactivating the shared vehicle QR token.</p>

            <div class="mt-5 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Vehicle &amp; Offending Driver</th>
                            <th class="px-4 py-3">Violation</th>
                            <th class="px-4 py-3">Reported By</th>
                            <th class="px-4 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($pendingViolations as $violation)
                            <tr>
                                <td class="px-4 py-3">
                                    <p class="font-mono font-bold text-slate-900">{{ $violation['plate_number'] }}</p>
                                    <p class="text-xs text-rose-600">{{ $violation['offending_driver'] }}</p>
                                </td>
                                <td class="px-4 py-3 text-slate-700">{{ $violation['violation_type'] }}</td>
                                <td class="px-4 py-3 text-xs text-slate-500">
                                    {{ $violation['reported_by'] }}<br>{{ $violation['reported_at'] }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <button type="button"
                                            wire:click="openViolationModal({{ $violation['id'] }})"
                                            class="rounded-lg bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-rose-700">
                                        Review &amp; Enforce
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    <!-- ===================================================================== -->
    <!-- TABS 5–8: GATE LOGS, TEMPORARY VISITORS, ACADEMIC CUTOFFS, AUDIT TRAIL -->
    <!-- ===================================================================== -->
    @if(in_array($activeTab, ['logs', 'visitors', 'calendar', 'audit']))
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-base font-bold capitalize text-slate-900">
                        {{ $activeTab === 'logs' ? 'Gate Entry & Exit Logs' : ($activeTab === 'visitors' ? 'Temporary Visitors (Read-Only Oversight)' : ($activeTab === 'calendar' ? 'Academic Calendar Renewal Cutoffs' : 'Immutable Audit Trail')) }}
                    </h2>
                    <p class="text-xs text-slate-500">
                        {{ $activeTab === 'calendar' ? 'Configure semester/school-year deadlines that automatically transition expired vehicles to Inactive.' : 'All administrative actions and security overrides are permanently recorded and exportable.' }}
                    </p>
                </div>
                <div class="flex gap-2">
                    <button type="button" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">Export PDF</button>
                    <button type="button" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">Export Excel</button>
                </div>
            </div>

            @if($activeTab === 'calendar')
                <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700">Active Academic Term</label>
                        <input type="text" value="AY 2026–2027 • 1st Semester" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700">Automatic Inactive Cutoff Date</label>
                        <input type="date" value="2027-02-15" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700">Audit Justification (Required)</label>
                        <input type="text" placeholder="State reason for updating renewal cutoff schedule..." class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <button type="button" class="rounded-lg bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-800">
                            Save Academic Cutoff
                        </button>
                    </div>
                </div>
            @else
                <div class="mt-5 overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                        <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                            <tr>
                                <th class="px-4 py-3">Timestamp</th>
                                <th class="px-4 py-3">Actor / Plate</th>
                                <th class="px-4 py-3">Event / Action</th>
                                <th class="px-4 py-3">Outcome</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($recentGateLogs as $row)
                                <tr>
                                    <td class="px-4 py-3 text-xs text-slate-500">Nov 30, 2026 • {{ $row['time'] }}</td>
                                    <td class="px-4 py-3 font-mono text-xs font-bold text-slate-800">{{ $row['plate'] }} ({{ $row['driver'] }})</td>
                                    <td class="px-4 py-3 text-xs text-slate-600">{{ $row['type'] }}</td>
                                    <td class="px-4 py-3 text-xs font-medium text-slate-800">{{ $row['result'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    @endif

    <!-- ===================================================================== -->
    <!-- MODAL 1: LTO LICENSE & DOCUMENT VERIFICATION MODAL                    -->
    <!-- ===================================================================== -->
    @if($inspectingRegistration)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4 backdrop-blur-xs">
            <div class="max-h-[90vh] w-full max-w-3xl overflow-y-auto rounded-2xl bg-white p-6 shadow-xl">
                <div class="flex items-start justify-between border-b border-slate-100 pb-4">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">
                            Document &amp; LTO License Verification — {{ $inspectingRegistration['plate_number'] }}
                        </h3>
                        <p class="text-xs text-slate-500">
                            Verify that the restriction code on the back of the driver's license matches {{ $inspectingRegistration['vehicle_type'] }} ({{ $inspectingRegistration['required_lto_code'] }}).
                        </p>
                    </div>
                    <button type="button" wire:click="closeRegistrationModal" class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-700">✕</button>
                </div>

                <!-- Document Preview Grid -->
                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                        <p class="text-xs font-semibold text-slate-700">LTO Driver's License (Front)</p>
                        <div class="mt-2 flex h-36 items-center justify-center rounded-lg border border-dashed border-slate-300 bg-white text-xs text-slate-400">
                            [Front License Image Preview]
                        </div>
                    </div>
                    <div class="rounded-xl border border-blue-200 bg-blue-50/40 p-3">
                        <p class="text-xs font-semibold text-blue-800">LTO Driver's License (Back — Restriction Codes)</p>
                        <div class="mt-2 flex h-36 items-center justify-center rounded-lg border border-dashed border-blue-300 bg-white text-xs text-blue-500">
                            [Back License Image — Check Code {{ $inspectingRegistration['required_lto_code'] }}]
                        </div>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                        <p class="text-xs font-semibold text-slate-700">LTO OR / CR</p>
                        <div class="mt-2 flex h-28 items-center justify-center rounded-lg border border-dashed border-slate-300 bg-white text-xs text-slate-400">
                            [OR/CR Document Preview]
                        </div>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                        <p class="text-xs font-semibold text-slate-700">University ID / COR</p>
                        <div class="mt-2 flex h-28 items-center justify-center rounded-lg border border-dashed border-slate-300 bg-white text-xs text-slate-400">
                            [PUP ID / COR Preview]
                        </div>
                    </div>
                </div>

                <!-- Mandatory Decision Reason / Audit Note -->
                <div class="mt-4">
                    <label class="block text-xs font-semibold text-slate-700">Verification Note / Rejection Reason (Logged in Audit Trail)</label>
                    <input type="text"
                           wire:model="decisionReason"
                           placeholder="e.g., LTO Restriction Code verified / Mismatched restriction code on back of license"
                           class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-slate-900 focus:outline-none">
                </div>

                <div class="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <button type="button" wire:click="closeRegistrationModal" class="rounded-lg border border-slate-300 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                        Cancel
                    </button>
                    <button type="button" wire:click="closeRegistrationModal" class="rounded-lg bg-rose-600 px-4 py-2 text-xs font-semibold text-white hover:bg-rose-700">
                        Reject Registration
                    </button>
                    <button type="button" wire:click="closeRegistrationModal" class="rounded-lg bg-emerald-600 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-700">
                        Approve &amp; Activate
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- ===================================================================== -->
    <!-- MODAL 2: DRIVER SUSPENSION ENFORCEMENT MODAL                          -->
    <!-- ===================================================================== -->
    @if($reviewingViolation)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4 backdrop-blur-xs">
            <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-xl">
                <h3 class="text-base font-bold text-slate-900">Enforce Driver Suspension</h3>
                <p class="mt-1 text-xs text-slate-500">
                    Suspending <strong class="text-slate-800">{{ $reviewingViolation['offending_driver'] }}</strong> will set their driver standing to <span class="font-semibold text-rose-600">Suspended</span>. Vehicle <span class="font-mono font-bold">{{ $reviewingViolation['plate_number'] }}</span> will remain <span class="font-semibold text-emerald-600">Active</span> for other authorized drivers.
                </p>

                <div class="mt-4">
                    <label class="block text-xs font-semibold text-slate-700">Written Justification (Required for Audit Trail)</label>
                    <textarea wire:model="suspensionJustification"
                              rows="3"
                              placeholder="Enter official suspension remarks..."
                              class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-slate-900 focus:outline-none"></textarea>
                </div>

                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" wire:click="closeViolationModal" class="rounded-lg border border-slate-300 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                        Cancel
                    </button>
                    <button type="button" wire:click="closeViolationModal" class="rounded-lg bg-rose-600 px-4 py-2 text-xs font-semibold text-white hover:bg-rose-700">
                        Confirm Driver Suspension
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
