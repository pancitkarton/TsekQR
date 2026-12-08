<div class="space-y-5">

    <!-- ===================================================================== -->
    <!-- TAB 1: MAIN OVERVIEW (MIRRORS SECURITY DASHBOARD CARD STRUCTURE)      -->
    <!-- ===================================================================== -->
    @if($activeTab === 'overview')
        <!-- Card 1: Current Administrator & Governance Status Card -->
        <section class="rounded-lg border border-slate-200 bg-white p-5">
            <div class="flex items-center gap-2 text-xs text-slate-500">
                <span>Current Administrator</span>
                <span class="inline-flex items-center gap-1.5 font-semibold text-emerald-600">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    Command Center Active
                </span>
            </div>

            <h2 class="mt-1 text-lg font-bold text-slate-900">
                Juan Dela Cruz — Administrator
            </h2>
            <p class="mt-0.5 text-xs text-slate-500">
                PUPQC Campus Vehicle Access &amp; Security Management • Two-Layer FSM Governance Enforced
            </p>

            <!-- 6-Column Metadata Strip (Matches Shift Metadata Row) -->
            <div class="mt-4 grid grid-cols-2 gap-4 border-y border-slate-100 py-3.5 sm:grid-cols-3 lg:grid-cols-6">
                <div>
                    <p class="text-[11px] text-slate-400">Academic term</p>
                    <p class="mt-0.5 text-xs font-semibold text-slate-800">AY 2026–2027 (1st)</p>
                </div>
                <div>
                    <p class="text-[11px] text-slate-400">Renewal deadline</p>
                    <p class="mt-0.5 text-xs font-semibold text-slate-800">{{ $renewalDeadline }}</p>
                </div>
                <div>
                    <p class="text-[11px] text-slate-400">Active vehicles</p>
                    <p class="mt-0.5 text-sm font-bold text-slate-900">{{ $stats['active_vehicles'] }}</p>
                </div>
                <div>
                    <p class="text-[11px] text-slate-400">Inactive vehicles</p>
                    <p class="mt-0.5 text-xs font-semibold text-slate-700">{{ $stats['inactive_vehicles'] }}</p>
                </div>
                <div>
                    <p class="text-[11px] text-slate-400">Suspended drivers</p>
                    <p class="mt-0.5 text-xs font-semibold text-rose-600">{{ $stats['suspended_drivers'] }} active holds</p>
                </div>
                <div>
                    <p class="text-[11px] text-slate-400">Pending review</p>
                    <p class="mt-0.5 text-xs font-semibold text-amber-700">{{ $stats['pending_registrations'] + $stats['pending_violations'] }} items</p>
                </div>
            </div>

            <!-- Action Buttons (Primary Maroon + Secondary Light Neutral) -->
            <div class="mt-4 flex flex-wrap items-center gap-2.5">
                <button type="button"
                        wire:click="switchTab('fsm')"
                        class="inline-flex items-center gap-2 rounded-md bg-[#800000] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#660000]">
                    <span>FSM State Transition</span>
                </button>
                <button type="button"
                        wire:click="switchTab('reports')"
                        class="inline-flex items-center gap-2 rounded-md border border-slate-200 bg-slate-50 px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-100">
                    <span>Generate Daily Report</span>
                </button>
            </div>
        </section>

        <!-- Section Header + Tabbed Quick-Operations Card (Mirrors Gate Operations Card) -->
        <div x-data="{ quickTab: 'fsm_quick' }">
            <div class="mb-2">
                <h3 class="text-sm font-bold text-slate-900">Administrative Operations</h3>
                <p class="text-xs text-slate-500">Prioritize controlled state transitions, registration verification, and compliance reporting.</p>
            </div>

            <section class="overflow-hidden rounded-lg border border-slate-200 bg-white">
                <!-- Full-Bleed Top Tab Bar with Maroon Active Tab -->
                <div class="flex flex-wrap border-b border-slate-200 bg-white text-xs">
                    <button type="button"
                            @click="quickTab = 'fsm_quick'"
                            :class="quickTab === 'fsm_quick' ? 'bg-[#800000] text-white font-semibold' : 'text-slate-700 hover:bg-slate-50'"
                            class="inline-flex items-center gap-2 border-r border-slate-200 px-4 py-3 transition">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" />
                        </svg>
                        <span>Quick FSM Transition</span>
                    </button>

                    <button type="button"
                            @click="quickTab = 'approvals_quick'"
                            :class="quickTab === 'approvals_quick' ? 'bg-[#800000] text-white font-semibold' : 'text-slate-700 hover:bg-slate-50'"
                            class="inline-flex items-center gap-2 border-r border-slate-200 px-4 py-3 transition">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Pending Approvals ({{ $stats['pending_registrations'] }})</span>
                    </button>

                    <button type="button"
                            @click="quickTab = 'reports_quick'"
                            :class="quickTab === 'reports_quick' ? 'bg-[#800000] text-white font-semibold' : 'text-slate-700 hover:bg-slate-50'"
                            class="inline-flex items-center gap-2 border-r border-slate-200 px-4 py-3 transition">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Quick Report Export</span>
                    </button>

                    <button type="button"
                            wire:click="switchTab('audit')"
                            class="inline-flex items-center gap-2 px-4 py-3 text-slate-700 transition hover:bg-slate-50">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <span>View Full Audit Trail</span>
                    </button>
                </div>

                <!-- Tab Body 1: Quick FSM Transition (2-Column Split like Scan QR / Select Driver) -->
                <div x-show="quickTab === 'fsm_quick'" class="grid grid-cols-1 divide-y divide-slate-200 lg:grid-cols-12 lg:divide-x lg:divide-y-0">
                    <div class="p-5 lg:col-span-7">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="text-sm font-bold text-slate-900">Execute Controlled FSM Transition</h4>
                                <p class="text-xs text-slate-500">Select Layer 1 (Vehicle) or Layer 2 (Driver) and enter an audit reason.</p>
                            </div>
                            <div class="inline-flex rounded-md border border-slate-200 bg-slate-50 p-0.5 text-[11px]">
                                <button type="button" wire:click="$set('fsmLayer', 'vehicle')" class="rounded-xs px-2.5 py-1 font-semibold {{ $fsmLayer === 'vehicle' ? 'bg-[#800000] text-white' : 'text-slate-600' }}">
                                    Vehicle
                                </button>
                                <button type="button" wire:click="$set('fsmLayer', 'driver')" class="rounded-xs px-2.5 py-1 font-semibold {{ $fsmLayer === 'driver' ? 'bg-[#800000] text-white' : 'text-slate-600' }}">
                                    Driver
                                </button>
                            </div>
                        </div>

                        @if($fsmNotice !== '')
                            <div class="mt-3 rounded-md border px-3 py-2 text-xs font-medium {{ str_starts_with($fsmNotice, 'Error') ? 'border-rose-200 bg-rose-50 text-rose-700' : 'border-emerald-200 bg-emerald-50 text-emerald-700' }}">
                                {{ $fsmNotice }}
                            </div>
                        @endif

                        <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700">Target {{ $fsmLayer === 'vehicle' ? 'Vehicle' : 'Driver' }}</label>
                                <select wire:model="selectedEntityId" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800">
                                    @if($fsmLayer === 'vehicle')
                                        <option value="VH-0841">VH-0841 — NBC 4821 (Active)</option>
                                        <option value="VH-0774">VH-0774 — MNO 5521 (Inactive)</option>
                                        <option value="VH-1691">VH-1691 — NGA 8820 (Pending)</option>
                                    @else
                                        <option value="DR-204">DR-204 — Angela Reyes (Suspended)</option>
                                        <option value="DR-118">DR-118 — Rafael Reyes (Active)</option>
                                    @endif
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700">State Transition</label>
                                <select wire:model="targetTransition" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800">
                                    @if($fsmLayer === 'vehicle')
                                        <option value="ACTIVE → INACTIVE">ACTIVE → INACTIVE</option>
                                        <option value="INACTIVE → ACTIVE">INACTIVE → ACTIVE</option>
                                        <option value="PENDING → ACTIVE">PENDING → ACTIVE</option>
                                    @else
                                        <option value="SUSPENDED → ACTIVE">SUSPENDED → ACTIVE</option>
                                        <option value="ACTIVE → SUSPENDED">ACTIVE → SUSPENDED</option>
                                        <option value="ACTIVE → INACTIVE">ACTIVE → INACTIVE</option>
                                    @endif
                                </select>
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold text-slate-700">Mandatory Audit Justification</label>
                                <input type="text" wire:model="transitionReason" placeholder="Enter reason for status transition..." class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-xs text-slate-800">
                            </div>
                        </div>

                        <button type="button"
                                wire:click="commitStateTransition"
                                class="mt-4 w-full rounded-md bg-[#800000] py-2.5 text-xs font-semibold text-white transition hover:bg-[#660000]">
                            Commit State Transition
                        </button>
                    </div>

                    <div class="p-5 lg:col-span-5">
                        <h4 class="text-sm font-bold text-slate-900">Two-Layer FSM Guard Rules</h4>
                        <p class="text-xs text-slate-500">Paperwork validity is decoupled from individual driver accountability.</p>

                        <div class="mt-4 space-y-2.5 rounded-md border border-slate-200 bg-slate-50 p-3.5 text-xs">
                            <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                                <span class="font-semibold text-slate-700">Layer 1: Vehicle Paperwork</span>
                                <span class="font-mono text-[11px] font-semibold text-emerald-700">Pending • Active • Inactive</span>
                            </div>
                            <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                                <span class="font-semibold text-slate-700">Layer 2: Driver Standing</span>
                                <span class="font-mono text-[11px] font-semibold text-rose-700">Active • Inactive • Suspended</span>
                            </div>
                            <p class="text-[11px] leading-relaxed text-slate-500">
                                Suspending an offending driver blocks only their campus access while keeping the shared vehicle QR token active for authorized co-drivers.
                            </p>
                        </div>

                        <button type="button" wire:click="switchTab('fsm')" class="mt-4 text-xs font-semibold text-[#800000] hover:underline">
                            Open Full FSM Controller &amp; Renewal Queue →
                        </button>
                    </div>
                </div>

                <!-- Tab Body 2: Pending Approvals Quick View -->
                <div x-show="quickTab === 'approvals_quick'" class="p-5" style="display: none;">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="text-sm font-bold text-slate-900">Awaiting LTO Restriction &amp; OR/CR Review</h4>
                            <p class="text-xs text-slate-500">Inspect front/back driver's license images before generating vehicle QR tokens.</p>
                        </div>
                        <button type="button" wire:click="switchTab('approvals')" class="rounded-md bg-[#800000] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#660000]">
                            Open Approvals Queue
                        </button>
                    </div>
                    <div class="mt-4 divide-y divide-slate-100 border-t border-slate-100 text-xs">
                        @foreach($pendingRegistrations as $reg)
                            <div class="flex flex-wrap items-center justify-between gap-2 py-3">
                                <div>
                                    <p class="font-bold text-slate-900">{{ $reg['plate'] }} <span class="font-normal text-slate-500">• {{ $reg['vehicle_type'] }} (LTO {{ $reg['lto_code'] }})</span></p>
                                    <p class="text-slate-500">{{ $reg['applicant'] }} — {{ $reg['role'] }}</p>
                                </div>
                                <button type="button" wire:click="inspectRegistration({{ json_encode($reg) }})" class="rounded-md border border-slate-300 bg-white px-3 py-1.5 font-semibold text-slate-700 hover:bg-slate-50">
                                    Inspect Documents
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Tab Body 3: Quick Report Export -->
                <div x-show="quickTab === 'reports_quick'" class="p-5" style="display: none;">
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-slate-700">Official Report Template</label>
                            <select wire:model.live="reportType" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800">
                                @foreach($reportTemplates as $tpl)
                                    <option value="{{ $tpl }}">{{ $tpl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700">Date From</label>
                            <input type="date" wire:model.live="reportDateFrom" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-xs text-slate-800">
                        </div>
                        <div class="flex items-end">
                            <button type="button" wire:click="switchTab('reports')" class="w-full rounded-md bg-[#800000] py-2 text-xs font-semibold text-white hover:bg-[#660000]">
                                Preview &amp; Export Report
                            </button>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- Unified 4-Column Divided KPI Strip (Mirrors Entries | Exits | Currently Inside | Pending Checks) -->
        <section class="grid grid-cols-1 divide-y divide-slate-200 rounded-lg border border-slate-200 bg-white sm:grid-cols-2 sm:divide-y-0 lg:grid-cols-4 lg:divide-x">
            <div class="p-4">
                <p class="text-xs text-slate-500">Registered Vehicles</p>
                <p class="mt-1.5 text-2xl font-bold text-slate-900">{{ $stats['active_vehicles'] + $stats['inactive_vehicles'] }}</p>
            </div>
            <div class="p-4">
                <p class="text-xs text-slate-500">Active Vehicles</p>
                <p class="mt-1.5 text-2xl font-bold text-slate-900">{{ $stats['active_vehicles'] }}</p>
            </div>
            <button type="button" wire:click="switchTab('violations')" class="p-4 text-left transition hover:bg-slate-50">
                <p class="text-xs text-slate-500">Suspended Drivers</p>
                <p class="mt-1.5 text-2xl font-bold text-rose-600">{{ $stats['suspended_drivers'] }}</p>
            </button>
            <button type="button" wire:click="switchTab('approvals')" class="p-4 text-left transition hover:bg-slate-50">
                <p class="text-xs text-slate-500">Pending Review</p>
                <p class="mt-1.5 text-2xl font-bold text-slate-900">{{ $stats['pending_registrations'] + $stats['pending_violations'] }}</p>
            </button>
        </section>

        <!-- Split 2-Column Section (Mirrors Attention Required + Vehicles Currently Inside) -->
        <section class="grid grid-cols-1 gap-5 lg:grid-cols-12">
            <!-- Left: Attention Required -->
            <article class="rounded-lg border border-slate-200 bg-white p-5 lg:col-span-5">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-900">Attention Required</h3>
                    <span class="text-xs text-slate-400">3 items</span>
                </div>

                <div class="mt-4 divide-y divide-slate-100 text-xs">
                    <div class="py-3">
                        <div class="flex items-center justify-between">
                            <p class="font-bold text-slate-900">XYZ 9087 <span class="font-normal text-slate-500">Toyota Vios</span></p>
                            <span class="font-semibold text-amber-600">Expiring in 12 days</span>
                        </div>
                        <p class="mt-1 text-slate-500">Semestral renewal deadline approaching (Prof. Jose Rizalino)</p>
                    </div>

                    <div class="py-3">
                        <div class="flex items-center justify-between">
                            <p class="font-bold text-slate-900">ABC-1234 <span class="font-normal text-slate-500">Angela Reyes</span></p>
                            <span class="font-semibold text-rose-600">Driver Suspended</span>
                        </div>
                        <p class="mt-1 text-slate-500">Co-driver suspended for Zone B parking; vehicle kept Active</p>
                    </div>

                    <div class="py-3">
                        <div class="flex items-center justify-between">
                            <p class="font-bold text-slate-900">Pass #VP-019 <span class="font-normal text-slate-500">DAA-8821</span></p>
                            <span class="font-semibold text-amber-600">Visitor Log Edited</span>
                        </div>
                        <p class="mt-1 text-slate-500">Guard corrected plate typo on temporary pass (recorded in audit)</p>
                    </div>
                </div>
            </article>

            <!-- Right: Two-Layer FSM & Stakeholder Breakdown -->
            <article class="rounded-lg border border-slate-200 bg-white p-5 lg:col-span-7">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Two-Layer FSM &amp; Stakeholder Overview</h3>
                        <p class="text-xs text-slate-500">Vehicle paperwork standing vs. registered driver distribution</p>
                    </div>
                    <span class="text-xs text-slate-400">170 vehicles</span>
                </div>

                <div class="mt-4 grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div class="space-y-3 text-xs">
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Layer 1: Vehicle FSM</p>
                        <div>
                            <div class="flex justify-between font-medium">
                                <span class="text-slate-700">Active Vehicles</span>
                                <span class="font-semibold text-emerald-600">142 (83.5%)</span>
                            </div>
                            <div class="mt-1.5 h-1.5 w-full rounded-full bg-slate-100">
                                <div class="h-1.5 rounded-full bg-emerald-600" style="width: 83.5%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between font-medium">
                                <span class="text-slate-700">Inactive Vehicles</span>
                                <span class="font-semibold text-slate-600">28 (16.5%)</span>
                            </div>
                            <div class="mt-1.5 h-1.5 w-full rounded-full bg-slate-100">
                                <div class="h-1.5 rounded-full bg-slate-400" style="width: 16.5%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-3 text-xs">
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Stakeholder Distribution</p>
                        @foreach($stakeholderStats as $item)
                            <div>
                                <div class="flex justify-between font-medium">
                                    <span class="text-slate-700">{{ $item['role'] }}</span>
                                    <span class="text-slate-600">{{ $item['count'] }} ({{ $item['pct'] }}%)</span>
                                </div>
                                <div class="mt-1.5 h-1.5 w-full rounded-full bg-slate-100">
                                    <div class="h-1.5 rounded-full bg-[#800000]" style="width: {{ $item['pct'] }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </article>
        </section>

        <!-- Analytics Row: Hourly Entry/Exit Traffic + Monthly Registration Trends -->
        <section class="grid grid-cols-1 gap-5 lg:grid-cols-12">
            <article class="rounded-lg border border-slate-200 bg-white p-5 lg:col-span-8">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Daily Entry &amp; Exit Trends</h3>
                        <p class="text-xs text-slate-500">Hourly campus vehicle scans (QR + visual driver check)</p>
                    </div>
                    <div class="flex items-center gap-3 text-xs">
                        <span class="inline-flex items-center gap-1.5 text-slate-600"><span class="h-2.5 w-2.5 rounded-xs bg-[#800000]"></span>Entry</span>
                        <span class="inline-flex items-center gap-1.5 text-slate-600"><span class="h-2.5 w-2.5 rounded-xs bg-slate-400"></span>Exit</span>
                    </div>
                </div>

                <div class="mt-5 flex h-40 items-end justify-between gap-3 border-b border-slate-100 px-2 pb-2">
                    @foreach($hourlyTraffic as $bar)
                        <div class="flex h-full flex-1 flex-col items-center justify-end gap-1.5">
                            <div class="flex h-32 w-full items-end justify-center gap-1">
                                <div class="w-3 rounded-t-xs bg-[#800000] sm:w-3.5" style="height: {{ $bar['in'] }}%"></div>
                                <div class="w-3 rounded-t-xs bg-slate-400 sm:w-3.5" style="height: {{ $bar['out'] }}%"></div>
                            </div>
                            <span class="text-[11px] font-medium text-slate-500">{{ $bar['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </article>

            <article class="rounded-lg border border-slate-200 bg-white p-5 lg:col-span-4">
                <h3 class="text-sm font-bold text-slate-900">Registration Trends</h3>
                <p class="text-xs text-slate-500">Approved vehicle stickers per month</p>
                <div class="mt-5 flex h-40 items-end justify-between gap-3 border-b border-slate-100 px-2 pb-2">
                    @foreach($registrationTrend as $regBar)
                        <div class="flex h-full flex-1 flex-col items-center justify-end gap-1">
                            <span class="text-[10px] font-semibold text-slate-500">{{ $regBar['count'] }}</span>
                            <div class="w-full max-w-7 rounded-t-xs bg-slate-800" style="height: {{ $regBar['val'] }}%"></div>
                            <span class="text-[11px] font-medium text-slate-500">{{ $regBar['month'] }}</span>
                        </div>
                    @endforeach
                </div>
            </article>
        </section>

        <!-- Full-Width Recent Gate Activity Table (Mirrors Security Dashboard Bottom Table) -->
        <section class="rounded-lg border border-slate-200 bg-white p-5">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Recent Gate Activity</h3>
                    <p class="text-xs text-slate-500">Live gate verification and driver standing log</p>
                </div>
                <button type="button" wire:click="switchTab('logs')" class="text-xs font-semibold text-[#800000] hover:underline">
                    View All Activity
                </button>
            </div>

            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
                    <thead class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="py-2.5 pr-4">Event</th>
                            <th class="px-4 py-2.5">Time</th>
                            <th class="px-4 py-2.5">Plate Number</th>
                            <th class="px-4 py-2.5">Driver / Vehicle Owner</th>
                            <th class="px-4 py-2.5">Verification</th>
                            <th class="py-2.5 pl-4 text-right">Result</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($recentGateLogs as $log)
                            <tr class="hover:bg-slate-50/70">
                                <td class="py-3 pr-4 font-semibold text-slate-800">Vehicle {{ ucfirst(strtolower($log['type'])) }}</td>
                                <td class="px-4 py-3 text-slate-500">Nov 30 • {{ $log['time'] }}</td>
                                <td class="px-4 py-3 font-mono font-bold text-slate-900">{{ $log['plate'] }}</td>
                                <td class="px-4 py-3 text-slate-700">{{ $log['driver'] }}</td>
                                <td class="px-4 py-3 text-slate-500">QR Scan • Visual Check</td>
                                <td class="py-3 pl-4 text-right font-semibold {{ str_starts_with($log['result'], 'Allowed') ? 'text-emerald-600' : 'text-rose-600' }}">
                                    {{ str_starts_with($log['result'], 'Allowed') ? 'Granted' : $log['result'] }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <p class="text-[11px] text-slate-400">
            Administrator Governance View • Two-Layer FSM rules and immutable audit logging enforced.
        </p>
    @endif

    <!-- ===================================================================== -->
    <!-- FEATURE 2: D. FINITE STATE MACHINE (FSM) STATUS MANAGEMENT            -->
    <!-- ===================================================================== -->
    @if($activeTab === 'fsm')
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-900">D. Finite State Machine (FSM) Status Management</h2>
                <p class="text-xs text-slate-500">Deterministic Two-Layer lifecycle controller. Enforces valid state rules and mandatory audit justification.</p>
            </div>
            <button type="button" wire:click="switchTab('overview')" class="self-start rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                ← Back to Overview
            </button>
        </div>

        <!-- Card 1: Two-Layer Deterministic State Transition Model -->
        <section class="rounded-lg border border-slate-200 bg-white p-5">
            <h3 class="text-sm font-bold text-slate-900">TsekQR Two-Layer Deterministic State Transition Model</h3>
            <p class="text-xs text-slate-500">Arbitrary state overrides are blocked; transitions require verified Admin credentials + reason log.</p>

            <div class="mt-3 flex items-center gap-2 rounded-md border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs font-semibold text-slate-700">
                <span class="h-2 w-2 rounded-full bg-[#800000]"></span>
                <span>FSM Guard Rules Enforced — Vehicles transition between Pending, Active &amp; Inactive; Suspensions apply strictly to Drivers.</span>
            </div>

            <p class="mt-5 text-[10px] font-bold uppercase tracking-wider text-slate-400">Layer 1: Vehicle Paperwork &amp; QR Lifecycle (3 States)</p>
            <div class="mt-2 grid grid-cols-1 gap-4 md:grid-cols-3">
                <div class="rounded-lg border border-amber-300 bg-amber-50/50 p-4 text-center">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-amber-700">Initial State (S₀)</p>
                    <p class="mt-1 text-base font-extrabold text-amber-950">PENDING</p>
                    <p class="mt-1 text-xs text-amber-800">Awaiting OR/CR &amp; COR approval</p>
                    <p class="mt-2 text-xs font-semibold text-amber-700">→ Verify &amp; Activate</p>
                </div>

                <div class="rounded-lg border border-emerald-300 bg-emerald-50/50 p-4 text-center">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-700">Operational State (S₁)</p>
                    <p class="mt-1 text-base font-extrabold text-emerald-950">ACTIVE</p>
                    <p class="mt-1 text-xs text-emerald-800">Vehicle QR Token valid at gate</p>
                    <p class="mt-2 text-xs font-semibold text-emerald-700">↔ Deactivate on Term Expiry</p>
                </div>

                <div class="rounded-lg border border-slate-300 bg-slate-50 p-4 text-center">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-600">Expired State (S₂)</p>
                    <p class="mt-1 text-base font-extrabold text-slate-900">INACTIVE</p>
                    <p class="mt-1 text-xs text-slate-600">Semestral renewal required</p>
                    <p class="mt-2 text-xs font-semibold text-slate-800">→ Revalidate to Active</p>
                </div>
            </div>

            <p class="mt-5 text-[10px] font-bold uppercase tracking-wider text-slate-400">Layer 2: Individual Driver Standing (3 States — Co-Driver Safe)</p>
            <div class="mt-2 grid grid-cols-1 gap-4 md:grid-cols-3">
                <div class="rounded-lg border border-emerald-200 bg-white p-4 text-center">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-600">Driver State (D₁)</p>
                    <p class="mt-1 text-sm font-extrabold text-slate-900">ACTIVE DRIVER</p>
                    <p class="mt-1 text-xs text-slate-500">Permitted when driving an Active vehicle</p>
                </div>

                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Driver State (D₂)</p>
                    <p class="mt-1 text-sm font-extrabold text-slate-900">INACTIVE DRIVER</p>
                    <p class="mt-1 text-xs text-slate-500">Expired license or unrenewed term</p>
                </div>

                <div class="rounded-lg border border-rose-300 bg-rose-50/50 p-4 text-center">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-rose-700">Restricted State (D₃)</p>
                    <p class="mt-1 text-sm font-extrabold text-rose-950">SUSPENDED DRIVER</p>
                    <p class="mt-1 text-xs text-rose-800">Individual hold; shared vehicle stays Active</p>
                    <p class="mt-2 text-xs font-semibold text-rose-700">→ Lift Suspension to Active</p>
                </div>
            </div>
        </section>

        <!-- Card 2: Execute Controlled FSM State Transition -->
        <section class="rounded-lg border border-slate-200 bg-white p-5">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <h3 class="text-sm font-bold text-slate-900">Execute Controlled FSM State Transition</h3>
                <div class="inline-flex rounded-md border border-slate-200 bg-slate-50 p-0.5 text-xs">
                    <button type="button" wire:click="$set('fsmLayer', 'vehicle')" class="rounded-xs px-3 py-1 font-semibold {{ $fsmLayer === 'vehicle' ? 'bg-[#800000] text-white' : 'text-slate-600' }}">
                        Layer 1: Vehicle
                    </button>
                    <button type="button" wire:click="$set('fsmLayer', 'driver')" class="rounded-xs px-3 py-1 font-semibold {{ $fsmLayer === 'driver' ? 'bg-[#800000] text-white' : 'text-slate-600' }}">
                        Layer 2: Driver
                    </button>
                </div>
            </div>

            @if($fsmNotice !== '')
                <div class="mt-3 rounded-md border px-3.5 py-2 text-xs font-medium {{ str_starts_with($fsmNotice, 'Error') ? 'border-rose-200 bg-rose-50 text-rose-700' : 'border-emerald-200 bg-emerald-50 text-emerald-700' }}">
                    {{ $fsmNotice }}
                </div>
            @endif

            <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold text-slate-700">
                        1. Select {{ $fsmLayer === 'vehicle' ? 'Vehicle' : 'Driver' }}
                    </label>
                    <select wire:model="selectedEntityId" class="mt-1.5 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800">
                        @if($fsmLayer === 'vehicle')
                            <option value="VH-0841">VH-0841 — NBC 4821 (Maria Clara Santos) [Current: Active]</option>
                            <option value="VH-0774">VH-0774 — MNO 5521 (Carlo Mendoza) [Current: Inactive]</option>
                            <option value="VH-1691">VH-1691 — NGA 8820 (Gabriela Silang-Cruz) [Current: Pending]</option>
                        @else
                            <option value="DR-204">DR-204 — Angela Reyes (Co-Driver on ABC-1234) [Current: Suspended]</option>
                            <option value="DR-118">DR-118 — Rafael Reyes (Main Driver on ABC-1234) [Current: Active]</option>
                        @endif
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700">2. Current State → Valid Target State</label>
                    <select wire:model="targetTransition" class="mt-1.5 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800">
                        @if($fsmLayer === 'vehicle')
                            <option value="ACTIVE → INACTIVE">ACTIVE → INACTIVE (Term Expiry / OR Lapsed)</option>
                            <option value="INACTIVE → ACTIVE">INACTIVE → ACTIVE (Semestral Renewal Verified)</option>
                            <option value="PENDING → ACTIVE">PENDING → ACTIVE (Initial Approval)</option>
                        @else
                            <option value="SUSPENDED → ACTIVE">SUSPENDED → ACTIVE (Lift Driver Suspension)</option>
                            <option value="ACTIVE → SUSPENDED">ACTIVE → SUSPENDED (Enforce Violation Hold)</option>
                            <option value="ACTIVE → INACTIVE">ACTIVE → INACTIVE (Expired License)</option>
                        @endif
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700">3. Mandatory Justification / Audit Reason <span class="text-rose-600">*</span></label>
                    <input type="text"
                           wire:model="transitionReason"
                           placeholder="e.g., Completed 1st Sem AY 2026-2027 OR/CR renewal verification..."
                           class="mt-1.5 w-full rounded-md border border-slate-300 px-3 py-2 text-xs text-slate-800">
                </div>
            </div>

            <div class="mt-4 flex flex-col gap-3 border-t border-slate-100 pt-4 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-xs text-slate-500">Logged under: <strong class="text-slate-800">Juan Dela Cruz (Administrator)</strong></p>
                <button type="button"
                        wire:click="commitStateTransition"
                        class="inline-flex items-center justify-center gap-2 rounded-md bg-[#800000] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#660000]">
                    <span>Commit State Transition</span>
                </button>
            </div>
        </section>

        <!-- Card 3: Renewal Deadline & Expiring Queue -->
        <section class="rounded-lg border border-slate-200 bg-white p-5">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h3 class="text-sm font-bold text-slate-900">Renewal Deadline &amp; Expiring Queue</h3>
                <span class="rounded-sm bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-800">Due: {{ $renewalDeadline }}</span>
            </div>

            <div class="mt-3 flex flex-col gap-3 sm:flex-row">
                <input type="date" wire:model="renewalDeadline" class="flex-1 rounded-md border border-slate-300 px-3 py-2 text-xs text-slate-800">
                <button type="button" class="rounded-md bg-[#800000] px-4 py-2 text-xs font-semibold text-white hover:bg-[#660000]">
                    Update Deadline
                </button>
            </div>

            <p class="mt-4 text-[10px] font-bold uppercase tracking-wider text-slate-400">Vehicles Approaching Renewal</p>
            <div class="mt-2 space-y-2">
                <div class="flex items-center justify-between rounded-md border border-amber-200 bg-amber-50/50 px-4 py-3">
                    <div>
                        <p class="text-xs font-bold text-slate-900">XYZ 9087 • Toyota Vios</p>
                        <p class="text-xs text-slate-500">Owner: Prof. Jose Rizalino • Expires in 12 days</p>
                    </div>
                    <span class="rounded-sm bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800">Expiring</span>
                </div>

                <div class="flex items-center justify-between rounded-md border border-slate-200 bg-slate-50/70 px-4 py-3">
                    <div>
                        <p class="text-xs font-bold text-slate-900">MNO 5521 • Honda Click 160</p>
                        <p class="text-xs text-slate-500">Owner: Carlo Mendoza • Already Inactive</p>
                    </div>
                    <span class="rounded-sm bg-slate-200 px-2.5 py-0.5 text-xs font-semibold text-slate-700">Inactive</span>
                </div>
            </div>
        </section>

        <!-- Card 4: FSM Transition History & Audit Trail -->
        <section class="rounded-lg border border-slate-200 bg-white p-5">
            <h3 class="text-sm font-bold text-slate-900">FSM Transition History &amp; Audit Trail</h3>
            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
                    <thead class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-4 py-2.5">Timestamp</th>
                            <th class="px-4 py-2.5">Entity / Plate</th>
                            <th class="px-4 py-2.5">Transition</th>
                            <th class="px-4 py-2.5">Recorded Reason</th>
                            <th class="px-4 py-2.5">Authorized By</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($fsmHistory as $item)
                            <tr class="hover:bg-slate-50/70">
                                <td class="whitespace-nowrap px-4 py-3 font-mono text-slate-500">{{ $item['timestamp'] }}</td>
                                <td class="px-4 py-3 font-bold text-slate-900">{{ $item['entity'] }}</td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    <div class="inline-flex items-center gap-1.5 whitespace-nowrap">
                                        <span class="rounded-sm border border-emerald-200 bg-emerald-50 px-2 py-0.5 font-semibold text-emerald-700">{{ $item['from'] }}</span>
                                        <span class="text-slate-400">→</span>
                                        <span class="rounded-sm border px-2 py-0.5 font-semibold {{ $item['to'] === 'Suspended' ? 'border-rose-200 bg-rose-50 text-rose-700' : ($item['to'] === 'Inactive' ? 'border-amber-200 bg-amber-50 text-amber-700' : 'border-emerald-200 bg-emerald-50 text-emerald-700') }}">
                                            {{ $item['to'] }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-slate-600">{{ $item['reason'] }}</td>
                                <td class="whitespace-nowrap px-4 py-3 font-semibold text-slate-800">{{ $item['actor'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    <!-- ===================================================================== -->
    <!-- FEATURE 3: I. REPORTS & ANALYTICS GENERATOR                           -->
    <!-- ===================================================================== -->
    @if($activeTab === 'reports')
        <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-900">I. Reports &amp; Analytics Generator</h2>
                <p class="text-xs text-slate-500">Generate official campus security &amp; vehicular compliance reports for PDF, Excel, or Print distribution.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" onclick="window.print()" class="rounded-md bg-[#800000] px-3.5 py-2 text-xs font-semibold text-white hover:bg-[#660000]">Export PDF</button>
                <button type="button" class="rounded-md border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Export Excel</button>
                <button type="button" onclick="window.print()" class="rounded-md bg-slate-900 px-3.5 py-2 text-xs font-semibold text-white hover:bg-slate-800">Print Report</button>
                <button type="button" wire:click="switchTab('overview')" class="rounded-md border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">← Back</button>
            </div>
        </div>

        <section class="rounded-lg border border-slate-200 bg-white p-5">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Select Report Type (10 Official Templates)</label>
                    <select wire:model.live="reportType" class="mt-1.5 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-800">
                        @foreach($reportTemplates as $tpl)
                            <option value="{{ $tpl }}">{{ $tpl }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700">Date From</label>
                    <input type="date" wire:model.live="reportDateFrom" class="mt-1.5 w-full rounded-md border border-slate-300 px-3 py-2 text-xs text-slate-800">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700">Date To</label>
                    <input type="date" wire:model.live="reportDateTo" class="mt-1.5 w-full rounded-md border border-slate-300 px-3 py-2 text-xs text-slate-800">
                </div>
            </div>
        </section>

        <section class="rounded-lg border border-slate-200 bg-white p-6">
            <div class="flex flex-col gap-3 border-b border-slate-200 pb-4 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-[#800000]">TSEKQR CAMPUS SECURITY OFFICE</p>
                    <h3 class="mt-1 text-lg font-extrabold text-slate-900">{{ preg_replace('/^\d+\.\s*/', '', $reportType) }}</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Generated by Juan Dela Cruz, Administrator • Period: {{ $reportDateFrom }} to {{ $reportDateTo }}</p>
                </div>
                <span class="shrink-0 whitespace-nowrap rounded-sm border border-slate-200 bg-slate-100 px-3 py-1.5 font-mono text-xs font-semibold text-slate-700">
                    DOC-REF: TSEK-2026-1201
                </span>
            </div>

            <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-md border border-slate-200 bg-slate-50/70 p-4">
                    <p class="text-xs text-slate-500">Total Records Evaluated</p>
                    <p class="mt-1 text-2xl font-extrabold text-slate-900">1,690</p>
                </div>
                <div class="rounded-md border border-emerald-200 bg-emerald-50/60 p-4">
                    <p class="text-xs text-emerald-700">Compliant / Active Vehicles</p>
                    <p class="mt-1 text-2xl font-extrabold text-emerald-900">1,412 (83.5%)</p>
                </div>
                <div class="rounded-md border border-amber-200 bg-amber-50/60 p-4">
                    <p class="text-xs text-amber-700">Inactive / Renewal Due</p>
                    <p class="mt-1 text-2xl font-extrabold text-amber-900">278</p>
                </div>
                <div class="rounded-md border border-rose-200 bg-rose-50/60 p-4">
                    <p class="text-xs text-rose-700">Suspended Drivers (Layer 2)</p>
                    <p class="mt-1 text-2xl font-extrabold text-rose-900">4</p>
                </div>
            </div>

            <div class="mt-5 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
                    <thead class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-4 py-2.5">Vehicle ID</th>
                            <th class="px-4 py-2.5">Plate Number</th>
                            <th class="px-4 py-2.5">Owner / Stakeholder</th>
                            <th class="px-4 py-2.5">Classification</th>
                            <th class="px-4 py-2.5">Vehicle FSM</th>
                            <th class="px-4 py-2.5">Driver Standing</th>
                            <th class="px-4 py-2.5">QR Token</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($reportRecords as $rec)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-3 font-mono text-slate-600">{{ $rec['id'] }}</td>
                                <td class="px-4 py-3 font-bold text-slate-900">{{ $rec['plate'] }}</td>
                                <td class="px-4 py-3 text-slate-700">{{ $rec['owner'] }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $rec['type'] }}</td>
                                <td class="px-4 py-3 font-semibold {{ $rec['vehicle_fsm'] === 'Active' ? 'text-emerald-600' : 'text-slate-600' }}">{{ $rec['vehicle_fsm'] }}</td>
                                <td class="px-4 py-3 font-semibold {{ str_contains($rec['driver_standing'], 'Suspended') ? 'text-rose-600' : 'text-slate-700' }}">{{ $rec['driver_standing'] }}</td>
                                <td class="px-4 py-3 font-mono text-slate-500">{{ $rec['qr'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    <!-- ===================================================================== -->
    <!-- EXISTING TABS: APPROVALS, VEHICLES, VIOLATIONS, LOGS, VISITORS, AUDIT -->
    <!-- ===================================================================== -->
    @if($activeTab === 'approvals')
        <section class="rounded-lg border border-slate-200 bg-white p-5">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Pending Vehicle &amp; Driver Registrations</h2>
                    <p class="text-xs text-slate-500">Inspect front/back LTO license restriction codes and OR/CR before activating QR credentials.</p>
                </div>
                <input type="text" wire:model.live="searchQuery" placeholder="Search plate or applicant..." class="w-full rounded-md border border-slate-300 px-3 py-1.5 text-xs sm:w-64">
            </div>

            <div class="mt-5 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
                    <thead class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-4 py-2.5">Plate &amp; Vehicle Type</th>
                            <th class="px-4 py-2.5">Required LTO Code</th>
                            <th class="px-4 py-2.5">Applicant &amp; Role</th>
                            <th class="px-4 py-2.5">Submitted</th>
                            <th class="px-4 py-2.5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($pendingRegistrations as $reg)
                            <tr>
                                <td class="px-4 py-3">
                                    <p class="font-mono font-bold text-slate-900">{{ $reg['plate'] }}</p>
                                    <p class="text-slate-500">{{ $reg['vehicle_type'] }}</p>
                                </td>
                                <td class="px-4 py-3"><span class="rounded-sm bg-slate-100 px-2 py-0.5 font-mono font-bold text-slate-800">{{ $reg['lto_code'] }}</span></td>
                                <td class="px-4 py-3">
                                    <p class="font-semibold text-slate-800">{{ $reg['applicant'] }}</p>
                                    <p class="text-slate-500">{{ $reg['role'] }}</p>
                                </td>
                                <td class="px-4 py-3 text-slate-500">{{ $reg['submitted'] }}</td>
                                <td class="px-4 py-3 text-right">
                                    <button type="button" wire:click="inspectRegistration({{ json_encode($reg) }})" class="rounded-md bg-[#800000] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#660000]">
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

    @if($activeTab === 'vehicles')
        <section class="rounded-lg border border-slate-200 bg-white p-5">
            <h2 class="text-base font-bold text-slate-900">Registered Vehicles &amp; Co-Drivers</h2>
            <p class="text-xs text-slate-500">Vehicles remain Active/Inactive independently of individual driver suspensions.</p>

            <div class="mt-5 space-y-3">
                @foreach($vehiclesWithDrivers as $vehicle)
                    <div x-data="{ open: false }" class="rounded-lg border border-slate-200 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <span class="font-mono text-sm font-bold text-slate-900">{{ $vehicle['plate'] }}</span>
                                <span class="rounded-sm px-2 py-0.5 text-xs font-semibold {{ $vehicle['vehicle_state'] === 'Active' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    Vehicle: {{ $vehicle['vehicle_state'] }}
                                </span>
                                <span class="font-mono text-xs text-slate-400">QR: {{ $vehicle['qr_code'] }}</span>
                            </div>
                            <button type="button" @click="open = !open" class="rounded-md border border-slate-300 px-3 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                <span x-text="open ? 'Hide Drivers' : 'Co-Drivers ({{ count($vehicle['drivers']) }})'"></span>
                            </button>
                        </div>

                        <div x-show="open" x-transition class="mt-4 border-t border-slate-100 pt-3">
                            <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                                @foreach($vehicle['drivers'] as $driver)
                                    <div class="flex items-center justify-between rounded-md bg-slate-50 px-3 py-2 text-xs">
                                        <div>
                                            <p class="font-semibold text-slate-800">{{ $driver['name'] }}</p>
                                            <p class="text-slate-500">{{ $driver['relation'] }}</p>
                                        </div>
                                        <span class="rounded-sm px-2 py-0.5 font-semibold {{ $driver['standing'] === 'Active' ? 'bg-emerald-100 text-emerald-700' : ($driver['standing'] === 'Suspended' ? 'bg-rose-100 text-rose-700' : 'bg-slate-200 text-slate-600') }}">
                                            {{ $driver['standing'] }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @if($activeTab === 'violations')
        <section class="rounded-lg border border-slate-200 bg-white p-5">
            <h2 class="text-base font-bold text-slate-900">Violation Reports &amp; Driver Suspensions</h2>
            <p class="text-xs text-slate-500">Suspending a driver blocks their campus entry without deactivating the shared vehicle QR token.</p>

            <div class="mt-5 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
                    <thead class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-4 py-2.5">Vehicle &amp; Offending Driver</th>
                            <th class="px-4 py-2.5">Violation</th>
                            <th class="px-4 py-2.5">Reported By</th>
                            <th class="px-4 py-2.5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($pendingViolations as $vio)
                            <tr>
                                <td class="px-4 py-3">
                                    <p class="font-mono font-bold text-slate-900">{{ $vio['plate'] }}</p>
                                    <p class="font-medium text-rose-600">{{ $vio['driver'] }}</p>
                                </td>
                                <td class="px-4 py-3 text-slate-700">{{ $vio['violation'] }}</td>
                                <td class="px-4 py-3 text-slate-500">{{ $vio['reported_by'] }}<br>{{ $vio['time'] }}</td>
                                <td class="px-4 py-3 text-right">
                                    <button type="button" wire:click="inspectViolation({{ json_encode($vio) }})" class="rounded-md bg-[#800000] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#660000]">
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

    @if($activeTab === 'logs')
        <section class="rounded-lg border border-slate-200 bg-white p-5">
            <h2 class="text-base font-bold text-slate-900">Gate Entry &amp; Exit Logs</h2>
            <p class="text-xs text-slate-500">Complete chronological history of QR scans and guard-selected driver verifications.</p>
            <div class="mt-5 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
                    <thead class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-4 py-2.5">Timestamp</th>
                            <th class="px-4 py-2.5">Plate &amp; Driver</th>
                            <th class="px-4 py-2.5">Direction</th>
                            <th class="px-4 py-2.5">Result</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($recentGateLogs as $row)
                            <tr>
                                <td class="px-4 py-3 font-mono text-slate-500">Nov 30, 2026 • {{ $row['time'] }}</td>
                                <td class="px-4 py-3 font-mono font-bold text-slate-800">{{ $row['plate'] }} ({{ $row['driver'] }})</td>
                                <td class="px-4 py-3 font-semibold text-slate-700">{{ $row['type'] }}</td>
                                <td class="px-4 py-3 font-semibold {{ str_starts_with($row['result'], 'Allowed') ? 'text-emerald-600' : 'text-rose-600' }}">{{ $row['result'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    @if($activeTab === 'visitors')
        <section class="rounded-lg border border-slate-200 bg-white p-5">
            <h2 class="text-base font-bold text-slate-900">Temporary Visitors (Read-Only Oversight)</h2>
            <p class="text-xs text-slate-500">Visitor passes issued by gate security; any edits made by guards are logged in the Audit Trail.</p>
            <div class="mt-5 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
                    <thead class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-4 py-2.5">Pass ID</th>
                            <th class="px-4 py-2.5">Visitor &amp; Purpose</th>
                            <th class="px-4 py-2.5">Plate Number</th>
                            <th class="px-4 py-2.5">Issued By</th>
                            <th class="px-4 py-2.5">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($temporaryVisitors as $visitor)
                            <tr>
                                <td class="px-4 py-3 font-mono font-bold text-slate-800">{{ $visitor['pass_id'] }}</td>
                                <td class="px-4 py-3">
                                    <p class="font-semibold text-slate-800">{{ $visitor['visitor_name'] }}</p>
                                    <p class="text-slate-500">{{ $visitor['purpose'] }}</p>
                                </td>
                                <td class="px-4 py-3 font-mono font-semibold text-slate-700">{{ $visitor['plate'] }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $visitor['issued_by'] }}</td>
                                <td class="px-4 py-3 font-medium text-amber-700">{{ $visitor['status'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    @if($activeTab === 'calendar')
        <section class="rounded-lg border border-slate-200 bg-white p-5">
            <h2 class="text-base font-bold text-slate-900">Academic Calendar Renewal Cutoffs</h2>
            <p class="text-xs text-slate-500">Configure semester/school-year deadlines that automatically transition expired vehicles to Inactive.</p>
            <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Active Academic Term</label>
                    <input type="text" value="AY 2026–2027 • 1st Semester" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Automatic Inactive Cutoff Date</label>
                    <input type="date" value="2027-02-15" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-xs">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700">Audit Justification (Required)</label>
                    <input type="text" placeholder="State reason for updating renewal cutoff schedule..." class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-xs">
                </div>
                <div>
                    <button type="button" class="rounded-md bg-[#800000] px-4 py-2 text-xs font-semibold text-white hover:bg-[#660000]">Save Academic Cutoff</button>
                </div>
            </div>
        </section>
    @endif

    @if($activeTab === 'audit')
        <section class="rounded-lg border border-slate-200 bg-white p-5">
            <h2 class="text-base font-bold text-slate-900">Immutable Audit Trail</h2>
            <p class="text-xs text-slate-500">Permanent governance ledger of FSM state transitions, approvals, and security edits.</p>
            <div class="mt-5 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
                    <thead class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-4 py-2.5">Timestamp</th>
                            <th class="px-4 py-2.5">Entity / Plate</th>
                            <th class="px-4 py-2.5">Transition</th>
                            <th class="px-4 py-2.5">Recorded Reason</th>
                            <th class="px-4 py-2.5">Authorized By</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($fsmHistory as $audit)
                            <tr>
                                <td class="whitespace-nowrap px-4 py-3 font-mono text-slate-500">{{ $audit['timestamp'] }}</td>
                                <td class="px-4 py-3 font-bold text-slate-900">{{ $audit['entity'] }}</td>
                                <td class="whitespace-nowrap px-4 py-3 font-semibold text-[#800000]">{{ $audit['from'] }} → {{ $audit['to'] }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $audit['reason'] }}</td>
                                <td class="whitespace-nowrap px-4 py-3 font-semibold text-slate-800">{{ $audit['actor'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    <!-- ===================================================================== -->
    <!-- MODALS: LTO LICENSE INSPECTION & DRIVER SUSPENSION                    -->
    <!-- ===================================================================== -->
    @if($selectedRegistration)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4 backdrop-blur-xs">
            <div class="w-full max-w-3xl rounded-lg border border-slate-200 bg-white p-6 shadow-xl">
                <div class="flex items-start justify-between border-b border-slate-200 pb-4">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Document &amp; LTO License Verification — {{ $selectedRegistration['plate'] }}</h3>
                        <p class="text-xs text-slate-500">Verify that the restriction code on the back of the driver's license matches {{ $selectedRegistration['vehicle_type'] }} ({{ $selectedRegistration['lto_code'] }}).</p>
                    </div>
                    <button type="button" wire:click="closeRegistrationModal" class="text-slate-400 hover:text-slate-700">✕</button>
                </div>

                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="rounded-md border border-slate-200 bg-slate-50 p-3">
                        <p class="text-xs font-semibold text-slate-700">LTO Driver's License (Front)</p>
                        <div class="mt-2 flex h-32 items-center justify-center rounded-sm border border-dashed border-slate-300 bg-white text-xs text-slate-400">[Front License Image Preview]</div>
                    </div>
                    <div class="rounded-md border border-slate-200 bg-slate-50 p-3">
                        <p class="text-xs font-semibold text-slate-700">LTO Driver's License (Back — Restriction Codes)</p>
                        <div class="mt-2 flex h-32 items-center justify-center rounded-sm border border-dashed border-slate-300 bg-white text-xs text-slate-600">[Back License Image — Check Code {{ $selectedRegistration['lto_code'] }}]</div>
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block text-xs font-semibold text-slate-700">Verification Note / Rejection Reason (Logged in Audit Trail)</label>
                    <input type="text" wire:model="actionRemarks" placeholder="e.g., LTO Restriction Code verified / Mismatched restriction code" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-xs">
                </div>

                <div class="mt-5 flex justify-end gap-2.5 border-t border-slate-200 pt-4">
                    <button type="button" wire:click="closeRegistrationModal" class="rounded-md border border-slate-300 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Cancel</button>
                    <button type="button" wire:click="closeRegistrationModal" class="rounded-md bg-rose-600 px-4 py-2 text-xs font-semibold text-white hover:bg-rose-700">Reject Registration</button>
                    <button type="button" wire:click="closeRegistrationModal" class="rounded-md bg-[#800000] px-4 py-2 text-xs font-semibold text-white hover:bg-[#660000]">Approve &amp; Activate</button>
                </div>
            </div>
        </div>
    @endif

    @if($selectedViolation)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4 backdrop-blur-xs">
            <div class="w-full max-w-lg rounded-lg border border-slate-200 bg-white p-6 shadow-xl">
                <h3 class="text-base font-bold text-slate-900">Enforce Driver Suspension</h3>
                <p class="mt-1 text-xs text-slate-500">Suspending <strong class="text-slate-800">{{ $selectedViolation['driver'] }}</strong> sets their driver standing to <span class="font-semibold text-rose-600">Suspended</span>. Vehicle <strong class="font-mono text-slate-800">{{ $selectedViolation['plate'] }}</strong> remains <span class="font-semibold text-emerald-600">Active</span>.</p>
                <div class="mt-4">
                    <label class="block text-xs font-semibold text-slate-700">Written Justification (Required for Audit Trail)</label>
                    <textarea wire:model="actionRemarks" rows="3" placeholder="Enter official suspension remarks..." class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-xs"></textarea>
                </div>
                <div class="mt-5 flex justify-end gap-2.5">
                    <button type="button" wire:click="closeViolationModal" class="rounded-md border border-slate-300 px-4 py-2 text-xs font-semibold text-slate-700">Cancel</button>
                    <button type="button" wire:click="closeViolationModal" class="rounded-md bg-[#800000] px-4 py-2 text-xs font-semibold text-white hover:bg-[#660000]">Confirm Driver Suspension</button>
                </div>
            </div>
        </div>
    @endif

</div>
