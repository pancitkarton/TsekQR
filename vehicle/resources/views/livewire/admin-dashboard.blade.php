<div class="space-y-6">
    @if (session()->has('message'))
        <div class="rounded-lg border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            {{ session('message') }}
        </div>
    @endif

    {{-- 1. MAIN OVERVIEW --}}
    @if ($activeTab === 'overview')
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-2xs">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Active Vehicles</p>
                <p class="mt-1 text-2xl font-bold text-emerald-700">{{ $kpis['active_vehicles'] }}</p>
            </div>
            <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-2xs">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Pending Approvals</p>
                <p class="mt-1 text-2xl font-bold text-amber-600">{{ $kpis['pending_approvals'] }}</p>
            </div>
            <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-2xs">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Suspended User Accounts</p>
                <p class="mt-1 text-2xl font-bold text-rose-700">{{ $kpis['suspended_users'] }}</p>
            </div>
            <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-2xs">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Next Month Forecast (&alpha;={{ $forecastData['alpha'] }})</p>
                <p class="mt-1 text-2xl font-bold text-[#800000]">{{ $forecastData['next_prediction'] }} <span class="text-xs font-normal text-slate-500">vehicles</span></p>
            </div>
        </div>

        {{-- Single Exponential Smoothing Forecast Card --}}
        <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-2xs space-y-3">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <h2 class="text-sm font-bold text-slate-900">Campus Vehicle Volume Forecast (Single Exponential Smoothing)</h2>
                <span class="rounded-sm bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">
                    Projected Next Month: {{ $forecastData['next_prediction'] }} entries
                </span>
            </div>

            <p class="rounded border-l-4 border-[#800000] bg-slate-50 px-3 py-2 text-xs text-slate-700">
                <strong>Operational Advisory:</strong> {{ $forecastData['advisory'] }}
            </p>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
                    <thead class="bg-slate-50 font-semibold uppercase text-slate-600">
                        <tr>
                            <th class="px-3 py-2">Period</th>
                            <th class="px-3 py-2">Baseline Entries (Y<sub>t</sub>)</th>
                            <th class="px-3 py-2">Smoothed Forecast (F<sub>t</sub>)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($forecastData['series'] as $point)
                            <tr>
                                <td class="px-3 py-2 font-medium text-slate-800">{{ $point['month'] }}</td>
                                <td class="px-3 py-2">{{ $point['actual'] }}</td>
                                <td class="px-3 py-2">{{ $point['forecast'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- 2. GATE ENTRY/EXIT LOGS --}}
    @if ($activeTab === 'logs')
        <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-2xs">
            <div class="border-b border-slate-200 px-5 py-4">
                <h2 class="text-sm font-bold text-slate-900">Gate Entry/Exit Logs</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
                    <thead class="bg-slate-50 font-semibold uppercase text-slate-600">
                        <tr>
                            <th class="px-4 py-3">Timestamp</th>
                            <th class="px-4 py-3">Plate Number</th>
                            <th class="px-4 py-3">Registered Owner</th>
                            <th class="px-4 py-3">Role</th>
                            <th class="px-4 py-3">Direction</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($accessLogs as $log)
                            <tr>
                                <td class="px-4 py-3 text-slate-600">{{ $log['timestamp'] }}</td>
                                <td class="px-4 py-3 font-bold text-slate-900">{{ $log['plate_number'] }}</td>
                                <td class="px-4 py-3">{{ $log['owner_name'] }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $log['role'] }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-sm px-2 py-0.5 font-semibold {{ $log['direction'] === 'IN' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">
                                        {{ $log['direction'] }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- 3. TEMPORARY VISITORS --}}
    @if ($activeTab === 'visitors')
        <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-2xs">
            <div class="border-b border-slate-200 px-5 py-4">
                <h2 class="text-sm font-bold text-slate-900">Temporary Visitor Gate Records</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
                    <thead class="bg-slate-50 font-semibold uppercase text-slate-600">
                        <tr>
                            <th class="px-4 py-3">Visitor Name</th>
                            <th class="px-4 py-3">Plate Number</th>
                            <th class="px-4 py-3">Purpose</th>
                            <th class="px-4 py-3">Time In</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($visitors as $visitor)
                            <tr>
                                <td class="px-4 py-3 font-semibold text-slate-900">{{ $visitor['visitor_name'] }}</td>
                                <td class="px-4 py-3 font-mono">{{ $visitor['plate_number'] }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $visitor['purpose'] }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $visitor['time_in'] }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-sm px-2 py-0.5 font-semibold {{ $visitor['status'] === 'Inside Campus' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-700' }}">
                                        {{ $visitor['status'] }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- 4. REGISTRATION APPROVALS --}}
    @if ($activeTab === 'approvals')
        <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-2xs">
            <div class="border-b border-slate-200 px-5 py-4">
                <h2 class="text-sm font-bold text-slate-900">Pending Owner &amp; Vehicle Registration Approvals</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
                    <thead class="bg-slate-50 font-semibold uppercase text-slate-600">
                        <tr>
                            <th class="px-4 py-3">Applicant</th>
                            <th class="px-4 py-3">Role</th>
                            <th class="px-4 py-3">Plate Number</th>
                            <th class="px-4 py-3">Vehicle Type</th>
                            <th class="px-4 py-3 text-right">Verification</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($pendingRecords as $record)
                            <tr>
                                <td class="px-4 py-3 font-semibold text-slate-900">{{ $record['owner_name'] }}</td>
                                <td class="px-4 py-3">{{ $record['role'] }}</td>
                                <td class="px-4 py-3 font-bold">{{ $record['plate_number'] }}</td>
                                <td class="px-4 py-3">{{ $record['vehicle_type'] }}</td>
                                <td class="px-4 py-3 text-right">
                                    <button type="button"
                                            wire:click="openVerificationModal({{ $record['id'] }})"
                                            class="rounded bg-[#800000] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#660000]">
                                        Review Credentials
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-slate-500">All registrations have been reviewed.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- 5. REGISTERED VEHICLES --}}
    @if ($activeTab === 'vehicles')
        <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-2xs">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-slate-200 px-5 py-4">
                <h2 class="text-sm font-bold text-slate-900">Registered Vehicles &amp; Owners</h2>
                <div class="flex items-center gap-2">
                    <input type="text"
                           wire:model.live.debounce.300ms="search"
                           placeholder="Search plate or owner..."
                           class="rounded-md border border-slate-300 px-3 py-1.5 text-xs focus:border-[#800000] focus:outline-none" />
                    <select wire:model.live="statusFilter" class="rounded-md border border-slate-300 px-2.5 py-1.5 text-xs">
                        <option value="ALL">All Statuses</option>
                        <option value="ACTIVE">ACTIVE</option>
                        <option value="INACTIVE">INACTIVE</option>
                    </select>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
                    <thead class="bg-slate-50 font-semibold uppercase text-slate-600">
                        <tr>
                            <th class="px-4 py-3">Plate Number</th>
                            <th class="px-4 py-3">Registered Owner</th>
                            <th class="px-4 py-3">Vehicle Type</th>
                            <th class="px-4 py-3">OR Expiry</th>
                            <th class="px-4 py-3">User Account</th>
                            <th class="px-4 py-3">Vehicle Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($filteredRecords as $record)
                            <tr>
                                <td class="px-4 py-3 font-bold text-slate-900">{{ $record['plate_number'] }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-slate-800">{{ $record['owner_name'] }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $record['role'] }}</div>
                                </td>
                                <td class="px-4 py-3">{{ $record['vehicle_type'] }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $record['or_expiry'] }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-sm px-2 py-0.5 font-semibold {{ $record['account_status'] === 'Active' ? 'bg-emerald-100 text-emerald-800' : ($record['account_status'] === 'Suspended' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">
                                        {{ $record['account_status'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="rounded-sm px-2 py-0.5 font-semibold {{ $record['vehicle_status'] === 'ACTIVE' ? 'bg-blue-100 text-blue-800' : 'bg-slate-200 text-slate-700' }}">
                                        {{ $record['vehicle_status'] }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-slate-500">No matching records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- 6. VIOLATIONS & USER-LEVEL SUSPENSIONS --}}
    @if ($activeTab === 'violations')
        <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-2xs">
            <div class="border-b border-slate-200 px-5 py-4">
                <h2 class="text-sm font-bold text-slate-900">Violations &amp; User Account Suspensions</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
                    <thead class="bg-slate-50 font-semibold uppercase text-slate-600">
                        <tr>
                            <th class="px-4 py-3">Plate Number</th>
                            <th class="px-4 py-3">Offending Owner</th>
                            <th class="px-4 py-3">Reported By</th>
                            <th class="px-4 py-3">Violation</th>
                            <th class="px-4 py-3">Account Enforcement</th>
                            <th class="px-4 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($violations as $violation)
                            <tr>
                                <td class="px-4 py-3 font-bold text-slate-900">{{ $violation['plate_number'] }}</td>
                                <td class="px-4 py-3">{{ $violation['owner_name'] }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $violation['reported_by'] }}</td>
                                <td class="px-4 py-3 text-slate-700">{{ $violation['description'] }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-sm px-2 py-0.5 font-semibold {{ $violation['status'] === 'Suspended' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $violation['status'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    @if ($violation['status'] !== 'Suspended')
                                        <button type="button"
                                                wire:click="approveViolationAndSuspendUser({{ $violation['id'] }})"
                                                class="rounded bg-rose-700 px-3 py-1 text-xs font-semibold text-white hover:bg-rose-800">
                                            Suspend User
                                        </button>
                                    @else
                                        <button type="button"
                                                wire:click="liftUserSuspension({{ $violation['record_id'] }})"
                                                class="rounded bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800 hover:bg-emerald-200">
                                            Lift Suspension
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- 7. RULE-BASED STATUS CONTROL (BINARY VEHICLE STATUS) --}}
    @if ($activeTab === 'status')
        <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-2xs">
            <div class="border-b border-slate-200 px-5 py-4">
                <h2 class="text-sm font-bold text-slate-900">Rule-Based Vehicle Status Control (Binary: ACTIVE / INACTIVE)</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
                    <thead class="bg-slate-50 font-semibold uppercase text-slate-600">
                        <tr>
                            <th class="px-4 py-3">Plate Number</th>
                            <th class="px-4 py-3">Registered Owner</th>
                            <th class="px-4 py-3">User Account Status</th>
                            <th class="px-4 py-3">Vehicle Status</th>
                            <th class="px-4 py-3 text-right">Rule-Based Override</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($records as $record)
                            <tr>
                                <td class="px-4 py-3 font-bold text-slate-900">{{ $record['plate_number'] }}</td>
                                <td class="px-4 py-3">{{ $record['owner_name'] }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-sm px-2 py-0.5 font-semibold {{ $record['account_status'] === 'Active' ? 'bg-emerald-100 text-emerald-800' : ($record['account_status'] === 'Suspended' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">
                                        {{ $record['account_status'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="rounded-sm px-2 py-0.5 font-semibold {{ $record['vehicle_status'] === 'ACTIVE' ? 'bg-blue-100 text-blue-800' : 'bg-slate-200 text-slate-700' }}">
                                        {{ $record['vehicle_status'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right space-x-2">
                                    @if ($record['vehicle_status'] === 'ACTIVE')
                                        <button type="button"
                                                wire:click="updateRuleBasedVehicleStatus({{ $record['id'] }}, 'INACTIVE')"
                                                class="rounded bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800 hover:bg-amber-200">
                                            Set INACTIVE
                                        </button>
                                    @else
                                        <button type="button"
                                                wire:click="updateRuleBasedVehicleStatus({{ $record['id'] }}, 'ACTIVE')"
                                                class="rounded bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800 hover:bg-emerald-200">
                                            Set ACTIVE
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- 8. REPORTS GENERATOR --}}
    @if ($activeTab === 'reports')
        <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-2xs space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Administrative Reports Generator</h2>
                    <p class="text-xs text-slate-500">Exports owner-vehicle registry, gate access logs, user suspensions, and Exponential Smoothing forecast.</p>
                </div>
                <button type="button"
                        onclick="window.print()"
                        class="rounded-md bg-[#800000] px-4 py-2 text-xs font-semibold text-white hover:bg-[#660000]">
                    Print / Save PDF Report
                </button>
            </div>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-3 text-xs">
                <div class="rounded border border-slate-200 p-3">
                    <p class="font-semibold text-slate-800">Vehicle Registry</p>
                    <p class="mt-1 text-slate-500">{{ count($records) }} total records ready for export.</p>
                </div>
                <div class="rounded border border-slate-200 p-3">
                    <p class="font-semibold text-slate-800">Gate Entry/Exit Summary</p>
                    <p class="mt-1 text-slate-500">{{ count($accessLogs) }} logged movements.</p>
                </div>
                <div class="rounded border border-slate-200 p-3">
                    <p class="font-semibold text-slate-800">Projected Traffic Next Month</p>
                    <p class="mt-1 text-slate-500">{{ $forecastData['next_prediction'] }} vehicles (&alpha;={{ $forecastData['alpha'] }}).</p>
                </div>
            </div>
        </div>
    @endif

    {{-- 9. ACADEMIC CUTOFFS --}}
    @if ($activeTab === 'calendar')
        <div class="max-w-xl rounded-lg border border-slate-200 bg-white p-5 shadow-2xs space-y-4">
            <h2 class="text-sm font-bold text-slate-900">Academic Validity Cutoffs (AY 2026–2027)</h2>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 text-xs">
                <div>
                    <label class="block font-semibold text-slate-700">Student Semester Cutoff</label>
                    <input type="date" wire:model="semesterCutoff" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2" />
                </div>
                <div>
                    <label class="block font-semibold text-slate-700">Faculty / Staff School Year Cutoff</label>
                    <input type="date" wire:model="schoolYearCutoff" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2" />
                </div>
            </div>
            <button type="button"
                    wire:click="saveCutoffs"
                    class="rounded-md bg-[#800000] px-4 py-2 text-xs font-semibold text-white hover:bg-[#660000]">
                Save Academic Cutoffs
            </button>
        </div>
    @endif

    {{-- 10. AUDIT TRAIL --}}
    @if ($activeTab === 'audit')
        <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-2xs">
            <div class="border-b border-slate-200 px-5 py-4">
                <h2 class="text-sm font-bold text-slate-900">Immutable Administrative Audit Trail</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
                    <thead class="bg-slate-50 font-semibold uppercase text-slate-600">
                        <tr>
                            <th class="px-4 py-3">Timestamp</th>
                            <th class="px-4 py-3">Admin</th>
                            <th class="px-4 py-3">Action</th>
                            <th class="px-4 py-3">Target</th>
                            <th class="px-4 py-3">Transition</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($auditLogs as $audit)
                            <tr>
                                <td class="px-4 py-3 text-slate-600">{{ $audit['timestamp'] }}</td>
                                <td class="px-4 py-3">{{ $audit['admin'] }}</td>
                                <td class="px-4 py-3 font-semibold">{{ $audit['action'] }}</td>
                                <td class="px-4 py-3">{{ $audit['target'] }}</td>
                                <td class="px-4 py-3 font-mono text-slate-600">{{ $audit['transition'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- Manual Credential Verification Modal --}}
    @if ($this->reviewingRecord)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4">
            <div class="w-full max-w-lg rounded-lg border border-slate-200 bg-white p-6 shadow-xl space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-base font-bold text-slate-900">
                        Verify Registration — {{ $this->reviewingRecord['plate_number'] }}
                    </h3>
                    <button type="button" wire:click="closeVerificationModal" class="text-slate-400 hover:text-slate-700">&times;</button>
                </div>

                <div class="space-y-2 text-xs text-slate-700">
                    <p><strong>Registered Owner:</strong> {{ $this->reviewingRecord['owner_name'] }} ({{ $this->reviewingRecord['role'] }})</p>
                    <p><strong>Vehicle Type:</strong> {{ $this->reviewingRecord['vehicle_type'] }}</p>
                    <p><strong>OR Expiration Date:</strong> {{ $this->reviewingRecord['or_expiry'] }}</p>
                    <p class="rounded bg-slate-50 p-2.5 text-slate-600">
                        Confirm that the LTO Driver's License (front &amp; back) restriction code matches the vehicle type and that OR/CR and COR/Employee ID are valid.
                    </p>
                </div>

                <div class="flex justify-end gap-2 border-t border-slate-100 pt-3">
                    <button type="button"
                            wire:click="closeVerificationModal"
                            class="rounded-md border border-slate-200 px-3.5 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">
                        Cancel
                    </button>
                    <button type="button"
                            wire:click="approveRegistration({{ $this->reviewingRecord['id'] }})"
                            class="rounded-md bg-[#800000] px-4 py-1.5 text-xs font-semibold text-white hover:bg-[#660000]">
                        Approve &amp; Activate
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
