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
        <!-- Tier 1: 4 Focused KPI Cards -->
        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                <p class="text-xs font-medium text-slate-500">Registered Vehicles</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">{{ $stats        ['active_vehicles'] + $stats['inactive_vehicles'] }}</p>
                <p class="mt-1 text-xs text-slate-400">Across all stakeholder groups</p>
            </article>

            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                <p class="text-xs font-medium text-slate-500">Active Vehicles</p>
                <p class="mt-2 text-3xl font-bold text-emerald-600">{{ $stats          ['active_vehicles'] }}</p>
                <p class="mt-1 text-xs text-emerald-700">Valid OR &amp; current term</p>
            </article>

            <button type="button"
                    wire:click="switchTab('violations')"
                    class="rounded-xl border border-slate-200 bg-white p-5 text-left           shadow-xs transition hover:border-rose-300">
                <p class="text-xs font-medium text-slate-500">Suspended Drivers</p>
                <p class="mt-2 text-3xl font-bold text-rose-600">{{ $stats         ['suspended_drivers'] }}</p>
                <p class="mt-1 text-xs text-rose-500">Driver-level penalty only →</p>
            </button>

            <button type="button"
                    wire:click="switchTab('approvals')"
                    class="rounded-xl border border-amber-200 bg-amber-50/40 p-5       text-left  shadow-xs transition hover:border-amber-400">
                <p class="text-xs font-medium text-slate-600">Pending Review</p>
                <p class="mt-2 text-3xl font-bold text-amber-600">{{ $stats        ['pending_registrations'] + $stats['pending_violations'] }}</p>
                <p class="mt-1 text-xs text-amber-700">{{ $stats       ['pending_registrations'] }}    registrations • {{ $stats      ['pending_violations'] }} violations →</p>
            </button>
        </section>

        <!-- Tier 2: Asymmetric Primary Analytics (65% Traffic / 35% Two-Layer FSM Status) -->
        <section class="grid grid-cols-1 gap-5 lg:grid-cols-12">
            <!-- Left (8 cols): Wide Entry & Exit Traffic Chart -->
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs       lg:col-span-8">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center         sm:justify-between">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Daily Entry &amp; Exit         Trends</h2>
                        <p class="text-xs text-slate-500">Hourly campus vehicle scans (QR +         visual driver check)</p>
                    </div>
                    <div class="flex items-center gap-3 text-xs">
                        <span class="inline-flex items-center gap-1.5 text-slate-600"><span         class="h-2.5 w-2.5 rounded-full bg-teal-600"></span>Entry</span>
                        <span class="inline-flex items-center gap-1.5 text-slate-600"><span         class="h-2.5 w-2.5 rounded-full bg-blue-500"></span>Exit</span>
                    </div>
                </div>

                <div class="mt-6 flex h-44 items-end justify-between gap-3 border-b         border-slate-100 px-2 pb-2">
                    @foreach([
                        ['label' => '7AM', 'in' => 88, 'out' => 18],
                        ['label' => '9AM', 'in' => 72, 'out' => 28],
                        ['label' => '11AM', 'in' => 48, 'out' => 54],
                        ['label' => '1PM', 'in' => 76, 'out' => 42],
                        ['label' => '3PM', 'in' => 38, 'out' => 78],
                        ['label' => '5PM', 'in' => 24, 'out' => 92],
                        ['label' => '7PM', 'in' => 12, 'out' => 60],
                    ] as $bar)
                        <div class="flex flex-1 flex-col items-center gap-2">
                            <div class="flex h-36 w-full items-end justify-center gap-1.5">
                                <div class="w-3 rounded-t bg-teal-600 sm:w-4" style="height:        {{ $bar['in'] }}%"></div>
                                <div class="w-3 rounded-t bg-blue-500 sm:w-4" style="height:        {{ $bar['out'] }}%"></div>
                            </div>
                            <span class="text-[11px] font-medium text-slate-500">{{ $bar        ['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </article>

            <!-- Right (4 cols): Compact Two-Layer FSM Breakdown -->
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs       lg:col-span-4">
                <h2 class="text-sm font-bold text-slate-900">Two-Layer FSM Status</h2>
                <p class="text-xs text-slate-500">Vehicle paperwork vs. individual driver       standing</p>

                <!-- Layer 1: Vehicles (Strictly Active vs Inactive) -->
                <div class="mt-4 border-b border-slate-100 pb-4">
                    <p class="text-[11px] font-semibold uppercase tracking-wider        text-slate-400">Layer 1: Vehicles (170)</p>
                    <div class="mt-2.5 space-y-2 text-xs">
                        <div>
                            <div class="flex justify-between font-medium">
                                <span class="text-emerald-700">Active</span>
                                <span>142 (83.5%)</span>
                            </div>
                            <div class="mt-1 h-2 w-full rounded-full bg-slate-100">
                                <div class="h-2 rounded-full bg-emerald-600" style="width: 83.      5%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between font-medium">
                                <span class="text-slate-600">Inactive</span>
                                <span>28 (16.5%)</span>
                            </div>
                            <div class="mt-1 h-2 w-full rounded-full bg-slate-100">
                                <div class="h-2 rounded-full bg-slate-400" style="width: 16.        5%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Layer 2: Drivers (Active / Inactive / Suspended) -->
                <div class="mt-4">
                    <p class="text-[11px] font-semibold uppercase tracking-wider        text-slate-400">Layer 2: Drivers (214)</p>
                    <div class="mt-2.5 space-y-2 text-xs">
                        <div class="flex justify-between">
                            <span class="font-medium text-emerald-700">Active Drivers</span>
                            <span class="font-semibold text-slate-700">178</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-medium text-slate-600">Inactive Drivers</span>
                            <span class="font-semibold text-slate-700">32</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-medium text-rose-600">Suspended Drivers</span>
                            <span class="font-semibold text-rose-600">4</span>
                        </div>
                    </div>
                </div>
            </article>
        </section>

        <!-- Tier 3: Secondary Analytics (Stakeholder Distribution + Registration Trends) -->
        <section class="grid grid-cols-1 gap-5 lg:grid-cols-2">
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                <h2 class="text-sm font-bold text-slate-900">Stakeholder Distribution</h2>
                <p class="text-xs text-slate-500">Registered drivers and temporary passes by        campus role</p>
                <div class="mt-4 space-y-3 text-xs">
                    @foreach([
                        ['role' => 'Students', 'count' => 148, 'pct' => 69, 'color' =>      'bg-teal-600'],
                        ['role' => 'Faculty', 'count' => 42, 'pct' => 20, 'color' =>        'bg-blue-600'],
                        ['role' => 'Non-Teaching Staff', 'count' => 24, 'pct' => 11, 'color'        => 'bg-slate-600'],
                    ] as $item)
                        <div>
                            <div class="flex justify-between font-medium">
                                <span class="text-slate-700">{{ $item['role'] }}</span>
                                <span class="text-slate-600">{{ $item['count'] }} ({{ $item     ['pct'] }}%)</span>
                            </div>
                            <div class="mt-1 h-2 w-full rounded-full bg-slate-100">
                                <div class="h-2 rounded-full {{ $item['color'] }}"      style="width: {{ $item['pct'] }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </article>

            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                <h2 class="text-sm font-bold text-slate-900">Registration Trends</h2>
                <p class="text-xs text-slate-500">Approved vehicle stickers per month (AY           2026–2027)</p>
                <div class="mt-5 flex h-32 items-end justify-between gap-3 border-b             border-slate-100 px-2 pb-2">
                    @foreach($registrationTrend as $regBar)
                        <div class="flex h-full flex-1 flex-col items-center justify-end gap-1.5">
                            <span class="text-[10px] font-semibold text-slate-500">{{ $regBar           ['count'] }}</span>
                            <div class="w-full max-w-8 rounded-t bg-slate-800 transition-all"           style="height: {{ $regBar['val'] }}%"></div>
                            <span class="text-[11px] font-medium text-slate-500">{{ $regBar         ['month'] }}</span>
                        </div>
                    @endforeach
                </div>
            </article>
        </section>

        <!-- Tier 4: Full-Width Security Transactions Ledger Table -->
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Recent Security        Transactions</h2>
                    <p class="text-xs text-slate-500">Latest QR scans and guard-selected        driver verifications</p>
                </div>
                <button type="button" wire:click="switchTab('logs')" class="text-xs         font-semibold text-teal-700 hover:underline">
                    View All Transactions →
                </button>
            </div>

            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3">Vehicle / Driver</th>
                            <th class="px-4 py-3">Verification</th>
                            <th class="px-4 py-3">Result</th>
                            <th class="px-4 py-3 text-right">Time</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($recentGateLogs as $log)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-3">
                                    <span class="rounded-md px-2 py-0.5 text-xs font-semibold       {{ $log['type'] === 'ENTRY' ? 'bg-emerald-50    text-emerald-700' : 'bg-blue-50 text-blue-700' }}">
                                        {{ $log['type'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <p class="font-mono text-xs font-bold text-slate-900">{{        $log['plate'] }}</p>
                                    <p class="text-xs text-slate-500">{{ $log['driver'] }}</p>
                                </td>
                                <td class="px-4 py-3 text-xs text-slate-600">QR Scan • Visual       Check</td>
                                <td class="px-4 py-3">
                                    <span class="text-xs font-semibold {{ str_starts_with($log      ['result'], 'Allowed') ? 'text-emerald-600' :       'text-rose-600' }}">
                                        {{ $log['result'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right font-mono text-xs       text-slate-500">{{ $log['time'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Tier 5: Compact System & Audit Activity Preview -->
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">System &amp; Audit Activity</h2>
                    <p class="text-xs text-slate-500">Latest FSM state transitions and      administrative overrides</p>
                </div>
                <button type="button" wire:click="switchTab('audit')" class="text-xs        font-semibold text-teal-700 hover:underline">
                    View Full Audit Trail →
                </button>
            </div>

            <ul class="mt-3 divide-y divide-slate-100 text-xs">
                @foreach($recentAlerts as $alert)
                    <li class="flex flex-col gap-1 py-2.5 sm:flex-row sm:items-center       sm:justify-between">
                        <div>
                            <span class="font-semibold text-slate-800">{{ $alert['title'] }}</span>
                            <span class="text-slate-500"> — {{ $alert['detail'] }}</span>
                        </div>
                        <span class="shrink-0 font-mono text-slate-400">{{ $alert['time'] }}</span>
                    </li>
                @endforeach
            </ul>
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
    <!-- TAB 5: GATE ENTRY / EXIT LOGS                                         -->
    <!-- ===================================================================== -->
    @if($activeTab === 'logs')
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center     sm:justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Gate Entry &amp; Exit    Logs</h2>
                    <p class="text-xs text-slate-500">Complete chronological history of     QR scans and guard-selected driver verifications.</p>
                </div>
                <div class="flex gap-2">
                    <button type="button" class="rounded-lg border border-slate-300 px-3    py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">Export  PDF</button>
                    <button type="button" class="rounded-lg border border-slate-300 px-3    py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">Export  Excel</button>
                </div>
            </div>

            <div class="mt-5 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase   text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Timestamp</th>
                            <th class="px-4 py-3">Plate &amp; Selected Driver</th>
                            <th class="px-4 py-3">Direction</th>
                            <th class="px-4 py-3">Authorization Result</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($recentGateLogs as $row)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-3 font-mono text-xs  text-slate-500">Nov 30, 2026 • {{ $row['time'] }}</td>
                                <td class="px-4 py-3">
                                    <span class="font-mono text-xs font-bold    text-slate-900">{{ $row['plate'] }}</span>
                                    <span class="text-xs text-slate-600"> — {{ $row ['driver'] }}</span>
                                </td>
                                <td class="px-4 py-3 text-xs font-semibold  text-slate-700">{{ $row['type'] }}</td>
                                <td class="px-4 py-3 text-xs font-semibold {{   str_starts_with($row['result'], 'Allowed') ?  'text-emerald-600' : 'text-rose-600' }}">
                                    {{ $row['result'] }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    <!-- ===================================================================== -->
    <!-- TAB 6: TEMPORARY VISITORS (READ-ONLY OVERSIGHT)                       -->
    <!-- ===================================================================== -->
    @if($activeTab === 'visitors')
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center     sm:justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Temporary Visitors   (Read-Only Oversight)</h2>
                    <p class="text-xs text-slate-500">Visitor passes issued by gate     security; any edits made by guards are logged in the Audit Trail.</p>
                </div>
                <div class="flex gap-2">
                    <button type="button" class="rounded-lg border border-slate-300 px-3    py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">Export  PDF</button>
                    <button type="button" class="rounded-lg border border-slate-300 px-3    py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">Export  Excel</button>
                </div>
            </div>

            <div class="mt-5 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase   text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Pass ID</th>
                            <th class="px-4 py-3">Visitor &amp; Purpose</th>
                            <th class="px-4 py-3">Plate Number</th>
                            <th class="px-4 py-3">Issued By</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($temporaryVisitors as $visitor)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-3 font-mono text-xs font-bold    text-slate-800">{{ $visitor['pass_id'] }}</td>
                                <td class="px-4 py-3">
                                    <p class="font-medium text-slate-800">{{ $visitor   ['visitor_name'] }}</p>
                                    <p class="text-xs text-slate-500">{{ $visitor   ['purpose'] }}</p>
                                </td>
                                <td class="px-4 py-3 font-mono text-xs font-semibold    text-slate-700">{{ $visitor['plate'] }}</td>
                                <td class="px-4 py-3 text-xs text-slate-600">{{ $visitor    ['issued_by'] }}</td>
                                <td class="px-4 py-3 text-xs font-medium text-amber-700">   {{ $visitor['status'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    <!-- ===================================================================== -->
    <!-- TAB 7: ACADEMIC CALENDAR RENEWAL CUTOFFS                              -->
    <!-- ===================================================================== -->
    @if($activeTab === 'calendar')
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center     sm:justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Academic Calendar    Renewal Cutoffs</h2>
                    <p class="text-xs text-slate-500">Configure semester/school-year    deadlines that automatically transition expired vehicles to Inactive.  </p>
                </div>
            </div>

            <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Active    Academic Term</label>
                    <input type="text" value="AY 2026–2027 • 1st Semester" class="mt-1  w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Automatic     Inactive Cutoff Date</label>
                    <input type="date" value="2027-02-15" class="mt-1 w-full rounded-lg     border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700">Audit     Justification (Required)</label>
                    <input type="text" placeholder="State reason for updating renewal   cutoff schedule..." class="mt-1 w-full rounded-lg border  border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <button type="button" class="rounded-lg bg-slate-900 px-4 py-2  text-xs font-semibold text-white hover:bg-slate-800">
                        Save Academic Cutoff
                    </button>
                </div>
            </div>
        </section>
    @endif

    <!-- ===================================================================== -->
    <!-- TAB 8: IMMUTABLE AUDIT TRAIL                                          -->
    <!-- ===================================================================== -->
    @if($activeTab === 'audit')
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center     sm:justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Immutable Audit Trail</h2>
                    <p class="text-xs text-slate-500">Permanent governance ledger of FSM    state changes, approvals, and security edits.</p>
                </div>
                <div class="flex gap-2">
                    <button type="button" class="rounded-lg border border-slate-300 px-3    py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">Export  PDF</button>
                    <button type="button" class="rounded-lg border border-slate-300 px-3    py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">Export  Excel</button>
                </div>
            </div>

            <div class="mt-5 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase   text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Timestamp</th>
                            <th class="px-4 py-3">Personnel</th>
                            <th class="px-4 py-3">Action &amp; Entity</th>
                            <th class="px-4 py-3">Justification / Notes</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($auditLogs as $audit)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-3 font-mono text-xs text-slate-500">{{   $audit['timestamp'] }}</td>
                                <td class="px-4 py-3 text-xs font-semibold  text-slate-800">{{ $audit['actor'] }}</td>
                                <td class="px-4 py-3">
                                    <p class="text-xs font-semibold text-teal-700">{{   $audit['action'] }}</p>
                                    <p class="text-xs text-slate-600">{{ $audit ['entity'] }}</p>
                                </td>
                                <td class="px-4 py-3 text-xs text-slate-600">{{ $audit  ['reason'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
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
