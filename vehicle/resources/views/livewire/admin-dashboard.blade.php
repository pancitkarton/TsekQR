<div class="space-y-6">

    <!-- ===================================================================== -->
    <!-- TAB 1: MAIN OVERVIEW (COMMAND SECTOR BAR + ASYMMETRIC ANALYTICS)      -->
    <!-- ===================================================================== -->
    @if($activeTab === 'overview')
        <!-- Command Sector Top Bar -->
        <section class="rounded-2xl bg-[#0F172A] p-6 text-white shadow-sm sm:p-7">
            <div class="inline-flex items-center gap-2 rounded-full border border-emerald-500/30 bg-emerald-500/10 px-3 py-1 text-xs font-medium text-emerald-300">
                <svg class="h-3.5 w-3.5 text-emerald-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                </svg>
                <span>Command Center Active • AY 2026–2027 (1st Semester)</span>
            </div>

            <h2 class="mt-3 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                Welcome back, Juan Dela Cruz
            </h2>
            <p class="mt-1.5 max-w-2xl text-xs text-slate-300 sm:text-sm">
                Administrator • Campus vehicular telemetry, Two-Layer FSM status control, and gate audit overview.
            </p>

            <div class="mt-5 flex flex-wrap items-center gap-3">
                <button type="button"
                        wire:click="switchTab('fsm')"
                        class="inline-flex items-center gap-2 rounded-lg bg-emerald-500 px-4 py-2.5 text-xs font-semibold text-slate-950 shadow-xs transition hover:bg-emerald-400">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" />
                    </svg>
                    <span>FSM State Transition</span>
                </button>

                <button type="button"
                        wire:click="switchTab('reports')"
                        class="inline-flex items-center gap-2 rounded-lg border border-slate-600 bg-slate-800/80 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-slate-700">
                    <svg class="h-4 w-4 text-slate-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                    <span>Generate Daily Report</span>
                </button>
            </div>
        </section>

        <!-- Tier 1: 4 Focused KPI Cards -->
        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                <p class="text-xs font-medium text-slate-500">Registered Vehicles</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">{{ $stats['active_vehicles'] + $stats['inactive_vehicles'] }}</p>
                <p class="mt-1 text-xs text-slate-400">Across all stakeholder groups</p>
            </article>

            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                <p class="text-xs font-medium text-slate-500">Active Vehicles</p>
                <p class="mt-2 text-3xl font-bold text-emerald-600">{{ $stats['active_vehicles'] }}</p>
                <p class="mt-1 text-xs text-emerald-700">Valid OR &amp; current term</p>
            </article>

            <button type="button"
                    wire:click="switchTab('violations')"
                    class="rounded-xl border border-slate-200 bg-white p-5 text-left shadow-xs transition hover:border-rose-300">
                <p class="text-xs font-medium text-slate-500">Suspended Drivers</p>
                <p class="mt-2 text-3xl font-bold text-rose-600">{{ $stats['suspended_drivers'] }}</p>
                <p class="mt-1 text-xs text-rose-500">Driver-level penalty only →</p>
            </button>

            <button type="button"
                    wire:click="switchTab('approvals')"
                    class="rounded-xl border border-amber-200 bg-amber-50/40 p-5 text-left shadow-xs transition hover:border-amber-400">
                <p class="text-xs font-medium text-slate-600">Pending Review</p>
                <p class="mt-2 text-3xl font-bold text-amber-600">{{ $stats['pending_registrations'] + $stats['pending_violations'] }}</p>
                <p class="mt-1 text-xs text-amber-700">{{ $stats['pending_registrations'] }} registrations • {{ $stats['pending_violations'] }} violations →</p>
            </button>
        </section>

        <!-- Tier 2: Asymmetric Primary Analytics (65% Traffic / 35% Two-Layer FSM Status) -->
        <section class="grid grid-cols-1 gap-5 lg:grid-cols-12">
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs lg:col-span-8">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Daily Entry &amp; Exit Trends</h2>
                        <p class="text-xs text-slate-500">Hourly campus vehicle scans (QR + visual driver check)</p>
                    </div>
                    <div class="flex items-center gap-3 text-xs">
                        <span class="inline-flex items-center gap-1.5 text-slate-600"><span class="h-2.5 w-2.5 rounded-full bg-teal-600"></span>Entry</span>
                        <span class="inline-flex items-center gap-1.5 text-slate-600"><span class="h-2.5 w-2.5 rounded-full bg-blue-500"></span>Exit</span>
                    </div>
                </div>

                <div class="mt-6 flex h-44 items-end justify-between gap-3 border-b border-slate-100 px-2 pb-2">
                    @foreach($hourlyTraffic as $bar)
                        <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                            <div class="flex h-36 w-full items-end justify-center gap-1.5">
                                <div class="w-3 rounded-t bg-teal-600 sm:w-4" style="height: {{ $bar['in'] }}%"></div>
                                <div class="w-3 rounded-t bg-blue-500 sm:w-4" style="height: {{ $bar['out'] }}%"></div>
                            </div>
                            <span class="text-[11px] font-medium text-slate-500">{{ $bar['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </article>

            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs lg:col-span-4">
                <h2 class="text-sm font-bold text-slate-900">Two-Layer FSM Status</h2>
                <p class="text-xs text-slate-500">Vehicle paperwork vs. individual driver standing</p>

                <div class="mt-4 border-b border-slate-100 pb-4">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Layer 1: Vehicles (170)</p>
                    <div class="mt-2.5 space-y-2 text-xs">
                        <div>
                            <div class="flex justify-between font-medium">
                                <span class="text-emerald-700">Active</span>
                                <span>142 (83.5%)</span>
                            </div>
                            <div class="mt-1 h-2 w-full rounded-full bg-slate-100">
                                <div class="h-2 rounded-full bg-emerald-600" style="width: 83.5%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between font-medium">
                                <span class="text-slate-600">Inactive</span>
                                <span>28 (16.5%)</span>
                            </div>
                            <div class="mt-1 h-2 w-full rounded-full bg-slate-100">
                                <div class="h-2 rounded-full bg-slate-400" style="width: 16.5%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Layer 2: Drivers (214)</p>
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
                <p class="text-xs text-slate-500">Registered drivers and temporary passes by campus role</p>
                <div class="mt-4 space-y-3 text-xs">
                    @foreach($stakeholderStats as $item)
                        <div>
                            <div class="flex justify-between font-medium">
                                <span class="text-slate-700">{{ $item['role'] }}</span>
                                <span class="text-slate-600">{{ $item['count'] }} ({{ $item['pct'] }}%)</span>
                            </div>
                            <div class="mt-1 h-2 w-full rounded-full bg-slate-100">
                                <div class="h-2 rounded-full {{ $item['color'] }}" style="width: {{ $item['pct'] }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </article>

            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                <h2 class="text-sm font-bold text-slate-900">Registration Trends</h2>
                <p class="text-xs text-slate-500">Approved vehicle stickers per month (AY 2026–2027)</p>
                <div class="mt-5 flex h-32 items-end justify-between gap-3 border-b border-slate-100 px-2 pb-2">
                    @foreach($registrationTrend as $regBar)
                        <div class="flex h-full flex-1 flex-col items-center justify-end gap-1.5">
                            <span class="text-[10px] font-semibold text-slate-500">{{ $regBar['count'] }}</span>
                            <div class="w-full max-w-8 rounded-t bg-slate-800 transition-all" style="height: {{ $regBar['val'] }}%"></div>
                            <span class="text-[11px] font-medium text-slate-500">{{ $regBar['month'] }}</span>
                        </div>
                    @endforeach
                </div>
            </article>
        </section>

        <!-- Tier 4: Full-Width Security Transactions Ledger Table -->
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Recent Security Transactions</h2>
                    <p class="text-xs text-slate-500">Latest QR scans and guard-selected driver verifications</p>
                </div>
                <button type="button" wire:click="switchTab('logs')" class="text-xs font-semibold text-teal-700 hover:underline">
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
                                    <span class="rounded-md px-2 py-0.5 text-xs font-semibold {{ $log['type'] === 'ENTRY' ? 'bg-emerald-50 text-emerald-700' : 'bg-blue-50 text-blue-700' }}">
                                        {{ $log['type'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <p class="font-mono text-xs font-bold text-slate-900">{{ $log['plate'] }}</p>
                                    <p class="text-xs text-slate-500">{{ $log['driver'] }}</p>
                                </td>
                                <td class="px-4 py-3 text-xs text-slate-600">QR Scan • Visual Check</td>
                                <td class="px-4 py-3">
                                    <span class="text-xs font-semibold {{ str_starts_with($log['result'], 'Allowed') ? 'text-emerald-600' : 'text-rose-600' }}">
                                        {{ $log['result'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right font-mono text-xs text-slate-500">{{ $log['time'] }}</td>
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
                    <p class="text-xs text-slate-500">Latest FSM state transitions and administrative overrides</p>
                </div>
                <button type="button" wire:click="switchTab('audit')" class="text-xs font-semibold text-teal-700 hover:underline">
                    View Full Audit Trail →
                </button>
            </div>

            <ul class="mt-3 divide-y divide-slate-100 text-xs">
                @foreach($recentAlerts as $alert)
                    <li class="flex flex-col gap-1 py-2.5 sm:flex-row sm:items-center sm:justify-between">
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
    <!-- FEATURE 2: D. FINITE STATE MACHINE (FSM) STATUS MANAGEMENT            -->
    <!-- ===================================================================== -->
    @if($activeTab === 'fsm')
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-bold text-slate-900">D. Finite State Machine (FSM) Status Management</h2>
                <p class="text-xs text-slate-500">Deterministic Two-Layer lifecycle controller. Enforces valid state rules and mandatory audit justification.</p>
            </div>
            <button type="button" wire:click="switchTab('overview')" class="self-start rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                ← Back to Overview
            </button>
        </div>

        <!-- Card 1: Two-Layer Deterministic State Transition Model -->
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <h3 class="text-sm font-bold text-slate-900">TsekQR Two-Layer Deterministic State Transition Model</h3>
            <p class="text-xs text-slate-500">Arbitrary state overrides are blocked; transitions require verified Admin credentials + reason log.</p>

            <div class="mt-3 flex items-center gap-2 rounded-lg border border-indigo-200 bg-indigo-50/70 px-3.5 py-2 text-xs font-semibold text-indigo-700">
                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                </svg>
                <span>FSM Guard Rules Enforced — Vehicles transition between Pending, Active &amp; Inactive; Suspensions apply strictly to Drivers.</span>
            </div>

            <!-- Layer 1: Vehicle Lifecycle States -->
            <p class="mt-5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Layer 1: Vehicle Paperwork &amp; QR Lifecycle (3 States)</p>
            <div class="mt-2.5 grid grid-cols-1 gap-4 md:grid-cols-3">
                <div class="rounded-xl border border-amber-300 bg-amber-50/60 p-4 text-center">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-amber-700">Initial State (S₀)</p>
                    <p class="mt-1 text-lg font-extrabold text-amber-950">PENDING</p>
                    <p class="mt-1 text-xs text-amber-800">Awaiting OR/CR &amp; COR approval</p>
                    <p class="mt-2.5 text-xs font-semibold text-amber-700">→ Verify &amp; Activate</p>
                </div>

                <div class="rounded-xl border border-emerald-300 bg-emerald-50/60 p-4 text-center">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Operational State (S₁)</p>
                    <p class="mt-1 text-lg font-extrabold text-emerald-950">ACTIVE</p>
                    <p class="mt-1 text-xs text-emerald-800">Vehicle QR Token valid at gate</p>
                    <p class="mt-2.5 text-xs font-semibold text-emerald-700">↔ Deactivate on Term Expiry</p>
                </div>

                <div class="rounded-xl border border-slate-300 bg-slate-100/80 p-4 text-center">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-600">Expired State (S₂)</p>
                    <p class="mt-1 text-lg font-extrabold text-slate-900">INACTIVE</p>
                    <p class="mt-1 text-xs text-slate-600">Semestral renewal required</p>
                    <p class="mt-2.5 text-xs font-semibold text-slate-800">→ Revalidate to Active</p>
                </div>
            </div>

            <!-- Layer 2: Driver Standing States -->
            <p class="mt-5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Layer 2: Individual Driver Standing (3 States — Co-Driver Safe)</p>
            <div class="mt-2.5 grid grid-cols-1 gap-4 md:grid-cols-3">
                <div class="rounded-xl border border-emerald-200 bg-white p-4 text-center">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-600">Driver State (D₁)</p>
                    <p class="mt-1 text-base font-extrabold text-slate-900">ACTIVE DRIVER</p>
                    <p class="mt-1 text-xs text-slate-500">Permitted when driving an Active vehicle</p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-4 text-center">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Driver State (D₂)</p>
                    <p class="mt-1 text-base font-extrabold text-slate-900">INACTIVE DRIVER</p>
                    <p class="mt-1 text-xs text-slate-500">Expired license or unrenewed term</p>
                </div>

                <div class="rounded-xl border border-rose-300 bg-rose-50/70 p-4 text-center">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-rose-700">Restricted State (D₃)</p>
                    <p class="mt-1 text-base font-extrabold text-rose-950">SUSPENDED DRIVER</p>
                    <p class="mt-1 text-xs text-rose-800">Individual hold; shared vehicle stays Active</p>
                    <p class="mt-2 text-xs font-semibold text-rose-700">→ Lift Suspension to Active</p>
                </div>
            </div>
        </section>

        <!-- Card 2: Execute Controlled FSM State Transition -->
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <h3 class="text-sm font-bold text-slate-900">Execute Controlled FSM State Transition</h3>
                <div class="inline-flex rounded-lg border border-slate-200 bg-slate-50 p-1 text-xs">
                    <button type="button" wire:click="$set('fsmLayer', 'vehicle')" class="rounded-md px-3 py-1 font-semibold {{ $fsmLayer === 'vehicle' ? 'bg-slate-900 text-white' : 'text-slate-600' }}">
                        Layer 1: Vehicle
                    </button>
                    <button type="button" wire:click="$set('fsmLayer', 'driver')" class="rounded-md px-3 py-1 font-semibold {{ $fsmLayer === 'driver' ? 'bg-slate-900 text-white' : 'text-slate-600' }}">
                        Layer 2: Driver
                    </button>
                </div>
            </div>

            @if($fsmNotice !== '')
                <div class="mt-3 rounded-lg border px-3.5 py-2 text-xs font-medium {{ str_starts_with($fsmNotice, 'Error') ? 'border-rose-200 bg-rose-50 text-rose-700' : 'border-emerald-200 bg-emerald-50 text-emerald-700' }}">
                    {{ $fsmNotice }}
                </div>
            @endif

            <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold text-slate-700">
                        1. Select {{ $fsmLayer === 'vehicle' ? 'Vehicle' : 'Driver' }}
                    </label>
                    <select wire:model="selectedEntityId" class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800">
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
                    <select wire:model="targetTransition" class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800">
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
                           class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-800">
                </div>
            </div>

            <div class="mt-4 flex flex-col gap-3 border-t border-slate-100 pt-4 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-xs text-slate-500">Logged under: <strong class="text-slate-800">Juan Dela Cruz (Administrator)</strong></p>
                <button type="button"
                        wire:click="commitStateTransition"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#0F172A] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-slate-800">
                    <span>✓ Commit State Transition</span>
                </button>
            </div>
        </section>

        <!-- Card 3: Renewal Deadline & Expiring Queue -->
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h3 class="text-sm font-bold text-slate-900">Renewal Deadline &amp; Expiring Queue</h3>
                <span class="rounded-md bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-800">Due: {{ $renewalDeadline }}</span>
            </div>

            <div class="mt-3 flex flex-col gap-3 sm:flex-row">
                <input type="date" wire:model="renewalDeadline" class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-800">
                <button type="button" class="rounded-lg bg-emerald-600 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-500">
                    Update Deadline
                </button>
            </div>

            <p class="mt-4 text-[11px] font-bold uppercase tracking-wider text-slate-400">Vehicles Approaching Renewal</p>
            <div class="mt-2 space-y-2.5">
                <div class="flex items-center justify-between rounded-lg border border-amber-200 bg-amber-50/50 px-4 py-3">
                    <div>
                        <p class="text-xs font-bold text-slate-900">XYZ 9087 • Toyota Vios</p>
                        <p class="text-xs text-slate-500">Owner: Prof. Jose Rizalino • Expires in 12 days</p>
                    </div>
                    <span class="rounded-md bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-800">Expiring</span>
                </div>

                <div class="flex items-center justify-between rounded-lg border border-slate-200 bg-slate-50/70 px-4 py-3">
                    <div>
                        <p class="text-xs font-bold text-slate-900">MNO 5521 • Honda Click 160</p>
                        <p class="text-xs text-slate-500">Owner: Carlo Mendoza • Already Inactive</p>
                    </div>
                    <span class="rounded-md bg-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-700">Inactive</span>
                </div>
            </div>
        </section>

        <!-- Card 4: FSM Transition History & Audit Trail -->
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <h3 class="text-sm font-bold text-slate-900">FSM Transition History &amp; Audit Trail</h3>
            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
                    <thead class="bg-slate-50 font-semibold uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Timestamp</th>
                            <th class="px-4 py-3">Entity / Plate</th>
                            <th class="px-4 py-3">Transition</th>
                            <th class="px-4 py-3">Recorded Reason</th>
                            <th class="px-4 py-3">Authorized By</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($fsmHistory as $item)
                            <tr class="hover:bg-slate-50/70">
                                <td class="whitespace-nowrap px-4 py-3 font-mono text-slate-500">{{ $item                   ['timestamp'] }}</td>
                                <td class="px-4 py-3 font-bold text-slate-900">{{ $item['entity'] }}</td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    <div class="inline-flex items-center gap-1.5 whitespace-nowrap">
                                        <span class="rounded-full border border-emerald-200 bg-emerald-50                   px-2.5 py-0.5 font-semibold text-emerald-700">{{ $item['from'] }}               </span>
                                        <span class="text-slate-400">→</span>
                                        <span class="rounded-full border px-2.5 py-0.5 font-semibold {{                     $item['to'] === 'Suspended' ? 'border-rose-200 bg-rose-50                   text-rose-700' : ($item['to'] === 'Inactive' ? 'border-amber-200                bg-amber-50 text-amber-700' : 'border-emerald-200 bg-emerald-50             text-emerald-700') }}">
                                            {{ $item['to'] }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-slate-600">{{ $item['reason'] }}</td>
                                <td class="whitespace-nowrap px-4 py-3 font-semibold text-slate-800">{{                     $item['actor'] }}</td>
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
                <h2 class="text-xl font-bold text-slate-900">I. Reports &amp; Analytics Generator</h2>
                <p class="text-xs text-slate-500">Generate official campus security &amp; vehicular compliance reports for PDF, Excel, or Print distribution.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" onclick="window.print()" class="rounded-lg bg-rose-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-rose-500">Export PDF</button>
                <button type="button" class="rounded-lg bg-emerald-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-emerald-500">Export Excel</button>
                <button type="button" onclick="window.print()" class="rounded-lg bg-[#0F172A] px-3.5 py-2 text-xs font-semibold text-white hover:bg-slate-800">Print Report</button>
                <button type="button" wire:click="switchTab('overview')" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">← Back</button>
            </div>
        </div>

        <!-- Filter Controls -->
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Select Report Type (10 Official Templates)</label>
                    <select wire:model.live="reportType" class="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-800">
                        @foreach($reportTemplates as $tpl)
                            <option value="{{ $tpl }}">{{ $tpl }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700">Date From</label>
                    <input type="date" wire:model.live="reportDateFrom" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-800">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700">Date To</label>
                    <input type="date" wire:model.live="reportDateTo" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-800">
                </div>
            </div>
        </section>

        <!-- Official Report Preview Sheet -->
        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
            <div class="flex flex-col gap-3 border-b border-slate-200 pb-4 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-teal-700">TSEK QR CAMPUS SECURITY OFFICE</p>
                    <h3 class="mt-1 text-lg font-extrabold text-slate-900">{{ preg_replace('/^\d+\.\s*/', '', $reportType) }}</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Generated by Juan Dela Cruz, Administrator • Period: {{ $reportDateFrom }} to {{ $reportDateTo }}</p>
                </div>
                <span class="shrink-0 whitespace-nowrap rounded-md border border-slate-200 bg-slate-100 px-3 py-1.5 font-mono text-xs font-semibold text-slate-700">
                    DOC-REF: TSEK-2026-1201
                </span>
            </div>

            <!-- Summary Metric Boxes -->
            <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                    <p class="text-xs text-slate-500">Total Records Evaluated</p>
                    <p class="mt-1 text-2xl font-extrabold text-slate-900">1,690</p>
                </div>
                <div class="rounded-xl border border-emerald-200 bg-emerald-50/60 p-4">
                    <p class="text-xs text-emerald-700">Compliant / Active Vehicles</p>
                    <p class="mt-1 text-2xl font-extrabold text-emerald-900">1,412 (83.5%)</p>
                </div>
                <div class="rounded-xl border border-amber-200 bg-amber-50/60 p-4">
                    <p class="text-xs text-amber-700">Inactive / Renewal Due</p>
                    <p class="mt-1 text-2xl font-extrabold text-amber-900">278</p>
                </div>
                <div class="rounded-xl border border-rose-200 bg-rose-50/60 p-4">
                    <p class="text-xs text-rose-700">Suspended Drivers (Layer 2)</p>
                    <p class="mt-1 text-2xl font-extrabold text-rose-900">4</p>
                </div>
            </div>

            <!-- Report Table -->
            <div class="mt-5 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
                    <thead class="bg-slate-50 font-semibold uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Vehicle ID</th>
                            <th class="px-4 py-3">Plate Number</th>
                            <th class="px-4 py-3">Owner / Stakeholder</th>
                            <th class="px-4 py-3">Classification</th>
                            <th class="px-4 py-3">Vehicle FSM</th>
                            <th class="px-4 py-3">Driver Standing</th>
                            <th class="px-4 py-3">QR Token</th>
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
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Pending Vehicle &amp; Driver Registrations</h2>
                    <p class="text-xs text-slate-500">Inspect front/back LTO license restriction codes and OR/CR before activating QR credentials.</p>
                </div>
                <input type="text" wire:model.live="searchQuery" placeholder="Search plate or applicant..." class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm sm:w-64">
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
                            <tr>
                                <td class="px-4 py-3">
                                    <p class="font-mono font-bold text-slate-900">{{ $reg['plate'] }}</p>
                                    <p class="text-xs text-slate-500">{{ $reg['vehicle_type'] }}</p>
                                </td>
                                <td class="px-4 py-3"><span class="rounded bg-blue-50 px-2 py-0.5 font-mono text-xs font-bold text-blue-700">{{ $reg['lto_code'] }}</span></td>
                                <td class="px-4 py-3">
                                    <p class="font-medium text-slate-800">{{ $reg['applicant'] }}</p>
                                    <p class="text-xs text-slate-500">{{ $reg['role'] }}</p>
                                </td>
                                <td class="px-4 py-3 text-xs text-slate-500">{{ $reg['submitted'] }}</td>
                                <td class="px-4 py-3 text-right">
                                    <button type="button" wire:click="inspectRegistration({{ json_encode($reg) }})" class="rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-slate-800">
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
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <h2 class="text-base font-bold text-slate-900">Registered Vehicles &amp; Co-Drivers</h2>
            <p class="text-xs text-slate-500">Vehicles remain Active/Inactive independently of individual driver suspensions.</p>

            <div class="mt-5 space-y-3">
                @foreach($vehiclesWithDrivers as $vehicle)
                    <div x-data="{ open: false }" class="rounded-xl border border-slate-200 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <span class="font-mono text-sm font-bold text-slate-900">{{ $vehicle['plate'] }}</span>
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $vehicle['vehicle_state'] === 'Active' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    Vehicle: {{ $vehicle['vehicle_state'] }}
                                </span>
                                <span class="font-mono text-xs text-slate-400">QR: {{ $vehicle['qr_code'] }}</span>
                            </div>
                            <button type="button" @click="open = !open" class="rounded-lg border border-slate-300 px-3 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                <span x-text="open ? 'Hide Drivers' : 'Co-Drivers ({{ count($vehicle['drivers']) }})'"></span>
                            </button>
                        </div>

                        <div x-show="open" x-transition class="mt-4 border-t border-slate-100 pt-3">
                            <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                                @foreach($vehicle['drivers'] as $driver)
                                    <div class="flex items-center justify-between rounded-lg bg-slate-50 px-3 py-2 text-xs">
                                        <div>
                                            <p class="font-semibold text-slate-800">{{ $driver['name'] }}</p>
                                            <p class="text-slate-500">{{ $driver['relation'] }}</p>
                                        </div>
                                        <span class="rounded-full px-2 py-0.5 font-semibold {{ $driver['standing'] === 'Active' ? 'bg-emerald-100 text-emerald-700' : ($driver['standing'] === 'Suspended' ? 'bg-rose-100 text-rose-700' : 'bg-slate-200 text-slate-600') }}">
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
                        @foreach($pendingViolations as $vio)
                            <tr>
                                <td class="px-4 py-3">
                                    <p class="font-mono font-bold text-slate-900">{{ $vio['plate'] }}</p>
                                    <p class="text-xs font-medium text-rose-600">{{ $vio['driver'] }}</p>
                                </td>
                                <td class="px-4 py-3 text-slate-700">{{ $vio['violation'] }}</td>
                                <td class="px-4 py-3 text-xs text-slate-500">{{ $vio['reported_by'] }}<br>{{ $vio['time'] }}</td>
                                <td class="px-4 py-3 text-right">
                                    <button type="button" wire:click="inspectViolation({{ json_encode($vio) }})" class="rounded-lg bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-rose-700">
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
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <h2 class="text-base font-bold text-slate-900">Gate Entry &amp; Exit Logs</h2>
            <p class="text-xs text-slate-500">Complete chronological history of QR scans and guard-selected driver verifications.</p>
            <div class="mt-5 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Timestamp</th>
                            <th class="px-4 py-3">Plate &amp; Driver</th>
                            <th class="px-4 py-3">Direction</th>
                            <th class="px-4 py-3">Result</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($recentGateLogs as $row)
                            <tr>
                                <td class="px-4 py-3 font-mono text-xs text-slate-500">Nov 30, 2026 • {{ $row['time'] }}</td>
                                <td class="px-4 py-3 font-mono text-xs font-bold text-slate-800">{{ $row['plate'] }} ({{ $row['driver'] }})</td>
                                <td class="px-4 py-3 text-xs font-semibold text-slate-700">{{ $row['type'] }}</td>
                                <td class="px-4 py-3 text-xs font-semibold {{ str_starts_with($row['result'], 'Allowed') ? 'text-emerald-600' : 'text-rose-600' }}">{{ $row['result'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    @if($activeTab === 'visitors')
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <h2 class="text-base font-bold text-slate-900">Temporary Visitors (Read-Only Oversight)</h2>
            <p class="text-xs text-slate-500">Visitor passes issued by gate security; any edits made by guards are logged in the Audit Trail.</p>
            <div class="mt-5 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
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
                            <tr>
                                <td class="px-4 py-3 font-mono text-xs font-bold text-slate-800">{{ $visitor['pass_id'] }}</td>
                                <td class="px-4 py-3">
                                    <p class="font-medium text-slate-800">{{ $visitor['visitor_name'] }}</p>
                                    <p class="text-xs text-slate-500">{{ $visitor['purpose'] }}</p>
                                </td>
                                <td class="px-4 py-3 font-mono text-xs font-semibold text-slate-700">{{ $visitor['plate'] }}</td>
                                <td class="px-4 py-3 text-xs text-slate-600">{{ $visitor['issued_by'] }}</td>
                                <td class="px-4 py-3 text-xs font-medium text-amber-700">{{ $visitor['status'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    @if($activeTab === 'calendar')
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <h2 class="text-base font-bold text-slate-900">Academic Calendar Renewal Cutoffs</h2>
            <p class="text-xs text-slate-500">Configure semester/school-year deadlines that automatically transition expired vehicles to Inactive.</p>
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
                    <button type="button" class="rounded-lg bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-800">Save Academic Cutoff</button>
                </div>
            </div>
        </section>
    @endif

    @if($activeTab === 'audit')
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <h2 class="text-base font-bold text-slate-900">Immutable Audit Trail</h2>
            <p class="text-xs text-slate-500">Permanent governance ledger of FSM state transitions, approvals, and security edits.</p>
            <div class="mt-5 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
                    <thead class="bg-slate-50 font-semibold uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Timestamp</th>
                            <th class="px-4 py-3">Entity / Plate</th>
                            <th class="px-4 py-3">Transition</th>
                            <th class="px-4 py-3">Recorded Reason</th>
                            <th class="px-4 py-3">Authorized By</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($fsmHistory as $audit)
                            <tr>
                                <td class="px-4 py-3 font-mono text-slate-500">{{ $audit['timestamp'] }}</td>
                                <td class="px-4 py-3 font-bold text-slate-900">{{ $audit['entity'] }}</td>
                                <td class="px-4 py-3 font-semibold text-teal-700">{{ $audit['from'] }} → {{ $audit['to'] }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $audit['reason'] }}</td>
                                <td class="px-4 py-3 font-semibold text-slate-800">{{ $audit['actor'] }}</td>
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
            <div class="w-full max-w-3xl rounded-2xl bg-white p-6 shadow-xl">
                <div class="flex items-start justify-between border-b border-slate-200 pb-4">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Document &amp; LTO License Verification — {{ $selectedRegistration['plate'] }}</h3>
                        <p class="text-xs text-slate-500">Verify that the restriction code on the back of the driver's license matches {{ $selectedRegistration['vehicle_type'] }} ({{ $selectedRegistration['lto_code'] }}).</p>
                    </div>
                    <button type="button" wire:click="closeRegistrationModal" class="text-slate-400 hover:text-slate-700">✕</button>
                </div>

                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                        <p class="text-xs font-semibold text-slate-700">LTO Driver's License (Front)</p>
                        <div class="mt-2 flex h-32 items-center justify-center rounded-lg border border-dashed border-slate-300 bg-white text-xs text-slate-400">[Front License Image Preview]</div>
                    </div>
                    <div class="rounded-xl border border-blue-200 bg-blue-50/40 p-3">
                        <p class="text-xs font-semibold text-blue-800">LTO Driver's License (Back — Restriction Codes)</p>
                        <div class="mt-2 flex h-32 items-center justify-center rounded-lg border border-dashed border-blue-300 bg-white text-xs text-blue-600">[Back License Image — Check Code {{ $selectedRegistration['lto_code'] }}]</div>
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block text-xs font-semibold text-slate-700">Verification Note / Rejection Reason (Logged in Audit Trail)</label>
                    <input type="text" wire:model="actionRemarks" placeholder="e.g., LTO Restriction Code verified / Mismatched restriction code" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>

                <div class="mt-5 flex justify-end gap-3 border-t border-slate-200 pt-4">
                    <button type="button" wire:click="closeRegistrationModal" class="rounded-lg border border-slate-300 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Cancel</button>
                    <button type="button" wire:click="closeRegistrationModal" class="rounded-lg bg-rose-600 px-4 py-2 text-xs font-semibold text-white hover:bg-rose-700">Reject Registration</button>
                    <button type="button" wire:click="closeRegistrationModal" class="rounded-lg bg-emerald-600 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-700">Approve &amp; Activate</button>
                </div>
            </div>
        </div>
    @endif

    @if($selectedViolation)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4 backdrop-blur-xs">
            <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-xl">
                <h3 class="text-lg font-bold text-slate-900">Enforce Driver Suspension</h3>
                <p class="mt-1 text-xs text-slate-500">Suspending <strong class="text-slate-800">{{ $selectedViolation['driver'] }}</strong> sets their driver standing to <span class="font-semibold text-rose-600">Suspended</span>. Vehicle <strong class="font-mono text-slate-800">{{ $selectedViolation['plate'] }}</strong> remains <span class="font-semibold text-emerald-600">Active</span>.</p>
                <div class="mt-4">
                    <label class="block text-xs font-semibold text-slate-700">Written Justification (Required for Audit Trail)</label>
                    <textarea wire:model="actionRemarks" rows="3" placeholder="Enter official suspension remarks..." class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
                </div>
                <div class="mt-5 flex justify-end gap-3">
                    <button type="button" wire:click="closeViolationModal" class="rounded-lg border border-slate-300 px-4 py-2 text-xs font-semibold text-slate-700">Cancel</button>
                    <button type="button" wire:click="closeViolationModal" class="rounded-lg bg-rose-600 px-4 py-2 text-xs font-semibold text-white hover:bg-rose-700">Confirm Driver Suspension</button>
                </div>
            </div>
        </div>
    @endif

</div>
