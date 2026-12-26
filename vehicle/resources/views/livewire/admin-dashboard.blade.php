@php
    $forecastLastPoint = collect($forecastData['series'])->last();
    $forecastChangePercent = $forecastLastPoint && $forecastLastPoint['actual'] !== 0
        ? (($forecastData['next_prediction'] - $forecastLastPoint['actual']) / $forecastLastPoint['actual']) * 100
        : null;
    $forecastLevelClasses = match ($forecastData['level']) {
        'low' => 'border-sky-200 bg-sky-50 text-sky-800',
        'high' => 'border-amber-200 bg-amber-50 text-amber-800',
        default => 'border-emerald-200 bg-emerald-50 text-emerald-800',
    };
    $forecastAdvisoryClasses = match ($forecastData['level']) {
        'low' => 'border-sky-200 bg-sky-50 text-sky-900',
        'high' => 'border-amber-200 bg-amber-50 text-amber-900',
        default => 'border-emerald-200 bg-emerald-50 text-emerald-900',
    };
@endphp
<div x-data="{ showStatusConfirm: false, statusTarget: '' }" class="space-y-6">
    <style>
        @keyframes fade-in {
            from { opacity: 0; transform: translateY(5px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    @if (session()->has('message'))
        <div class="rounded-xl border border-[#e7d7ad] bg-[#fff9e8] px-4 py-3 text-sm font-medium text-[#5b1725] shadow-2xs">
            {{ session('message') }}
        </div>
    @endif

    {{-- RENEWAL REVIEW --}}
    @if ($activeTab === 'renewal-applications')
        <div class="overflow-hidden rounded-2xl border border-[#e8dfce] bg-white shadow-sm">
            <div class="border-b border-[#eee7da] px-6 py-4">
                <h2 class="mt-0.5 text-lg font-semibold tracking-tight text-[#35101a]">Renewal Review</h2>
                <p class="mt-1 text-xs text-[#766a6d]">Review all vehicle renewal requests here. Initial vehicle registrations are listed under Vehicle Approvals.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#eee7da] text-left text-xs">
                    <thead class="bg-[#fbf8f1] font-semibold uppercase tracking-wider text-[#766a6d]">
                        <tr><th class="px-5 py-3">Owner</th><th class="px-5 py-3">Vehicle</th><th class="px-5 py-3">Request Type</th><th class="px-5 py-3">OR / Expiry</th><th class="px-5 py-3">Submitted</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Action</th></tr>
                    </thead>
                    <tbody class="divide-y divide-[#eee7da]">
                        @forelse ($renewalQueue as $renewal)
                            <tr class="transition hover:bg-[#fbf8f1]/70">
                                <td class="px-5 py-3.5"><p class="font-semibold text-[#35101a]">{{ $renewal['owner_name'] }}</p><p class="mt-1 text-[#766a6d]">{{ $renewal['affiliation'] }}</p></td>
                                <td class="px-5 py-3.5"><p class="font-semibold text-[#5b1725]">{{ $renewal['plate_number'] }}</p><p class="mt-1 text-[#766a6d]">{{ $renewal['vehicle_details'] }}</p></td>
                                <td class="px-5 py-3.5">{{ $renewal['request_type'] }}</td>
                                <td class="px-5 py-3.5 text-[#766a6d]">
                                    @if ($renewal['kind'] === 'or-cr')
                                        <p>OR: {{ $renewal['or_number'] ?: 'Not provided' }}</p>
                                        <p class="mt-1">Expiry: {{ $renewal['or_expiry'] ?: 'Not provided' }}</p>
                                    @elseif ($renewal['request_type'] === 'OR Expiration')
                                        <p>Current expiry: {{ $renewal['or_expiry'] ?: 'Not provided' }}</p>
                                        <p class="mt-1">See uploaded document for the new OR.</p>
                                    @else
                                        <p>Supporting document submitted</p>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-[#766a6d]">{{ $renewal['submitted_at'] }}</td>
                                <td class="px-5 py-3.5"><span class="rounded-lg px-2.5 py-1 text-[11px] font-semibold {{ $renewal['status'] === 'approved' ? 'bg-emerald-50 text-emerald-800' : ($renewal['status'] === 'rejected' ? 'bg-red-50 text-red-700' : 'bg-[#fff9e8] text-[#8b6b22]') }}">{{ ucfirst($renewal['status']) }}</span></td>
                                <td class="px-5 py-3.5 text-right">
                                    @if ($renewal['kind'] === 'or-cr')
                                        <button type="button" wire:click="openRenewalReview({{ $renewal['id'] }})" class="cursor-pointer rounded-xl bg-[#800000] px-3.5 py-2 text-xs font-semibold text-white transition hover:-translate-y-0.5 hover:bg-[#45111d]">Review</button>
                                    @else
                                        <button type="button" wire:click="openRenewalApplicationReview({{ $renewal['id'] }})" class="cursor-pointer rounded-xl bg-[#800000] px-3.5 py-2 text-xs font-semibold text-white transition hover:-translate-y-0.5 hover:bg-[#45111d]">{{ $renewal['status'] === 'pending' ? 'Review' : 'View' }}</button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-5 py-8 text-center text-[#766a6d]">No renewal requests to review.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if ($activeTab === 'forecast')
        <section class="space-y-5">
            <header class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h1 class="text-2xl font-semibold tracking-tight text-[#35101a]">Campus Vehicle Entry Forecast</h1>
                    <p class="mt-1 text-sm text-[#766a6d]">{{ $forecastData['is_sample'] ? 'Presentation preview using example monthly counts.' : 'Estimate next month’s allowed vehicle entries from recent completed months.' }}</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    @if ($forecastData['is_sample'])
                        <span class="inline-flex w-fit items-center rounded-full border border-[#e7d7ad] bg-[#fff9e8] px-3 py-1.5 text-xs font-semibold text-[#5b1725]">Presentation sample data</span>
                    @elseif (! $forecastData['has_data'])
                        <span class="inline-flex w-fit items-center rounded-full border border-sky-200 bg-sky-50 px-3 py-1.5 text-xs font-semibold text-sky-800">No entry data yet</span>
                    @endif
                    <button type="button" wire:click="toggleForecastSample" class="cursor-pointer rounded-xl border border-[#e4daca] px-3 py-2 text-xs font-semibold text-[#5b1725] transition hover:border-[#d9b451] hover:bg-[#fff9e8]">
                        {{ $forecastData['is_sample'] ? 'Back to live data' : 'Show presentation sample' }}
                    </button>
                </div>
            </header>

            @if ($forecastData['is_sample'])
                <div class="rounded-xl border border-[#e7d7ad] bg-[#fff9e8] px-4 py-3.5 text-sm leading-6 text-[#5b1725]">
                    Presentation sample only. These example values are not real access-log data and are not used in the live forecast.
                </div>
            @elseif (! $forecastData['has_data'])
                <div class="rounded-xl border border-sky-200 bg-sky-50 px-4 py-3.5 text-sm leading-6 text-sky-900">
                    No allowed entries were logged during the completed months shown. The estimate uses the real logged counts and will update as entries are recorded.
                </div>
            @endif

            <div class="grid gap-4 md:grid-cols-3">
                <article class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm">
                    <p class="text-xs font-medium text-[#766a6d]">Next month estimate</p>
                    <p class="mt-2 text-3xl font-semibold tracking-tight text-[#800000]">{{ number_format($forecastData['next_prediction']) }}</p>
                    <p class="mt-1 text-xs text-[#766a6d]">allowed entries</p>
                </article>
                <article class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm">
                    <p class="text-xs font-medium text-[#766a6d]">Last month: actual vs forecast</p>
                    <p class="mt-2 text-2xl font-semibold tracking-tight text-[#35101a]">
                        {{ number_format($forecastLastPoint['actual'] ?? 0) }}
                        <span class="text-sm font-normal text-[#766a6d]">actual / {{ number_format($forecastLastPoint['forecast'] ?? 0, 1) }} forecast</span>
                    </p>
                </article>
                <article class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm">
                    <p class="text-xs font-medium text-[#766a6d]">Accuracy</p>
                    <p class="mt-2 text-sm font-semibold text-[#35101a]">Mean absolute error: {{ $forecastData['mae'] === null ? 'Not available' : number_format($forecastData['mae'], 1) }}</p>
                    <p class="mt-1 text-xs text-[#766a6d]">Mean absolute percentage error: {{ $forecastData['mape'] === null ? 'Not available' : number_format($forecastData['mape'], 1).'%' }}</p>
                </article>
            </div>

            @if ($forecastData['has_data'])
                <div class="rounded-xl border px-4 py-3.5 text-sm leading-6 {{ $forecastAdvisoryClasses }}">
                    <strong class="font-semibold">{{ ucfirst($forecastData['level']) }} advisory:</strong>
                    {{ $forecastData['advisory'] }}
                </div>
            @endif

            <section class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="font-semibold text-[#35101a]">Monthly allowed entries</h2>
                        <p class="mt-1 text-xs text-[#766a6d]">Observed entries and the estimate made for each month.</p>
                    </div>
                    <div class="flex gap-4 text-[11px] text-[#766a6d]">
                        <span><i class="mr-1 inline-block h-2.5 w-2.5 rounded-sm bg-[#800000]"></i>Actual</span>
                        <span><i class="mr-1 inline-block h-2.5 w-2.5 rounded-sm bg-[#d9b451]"></i>Forecast</span>
                    </div>
                </div>
                <div class="mt-6 flex h-52 items-end gap-3 overflow-x-auto border-b border-[#eee7da] pb-2 sm:gap-5">
                    @foreach ($forecastData['series'] as $point)
                        <div class="flex h-full min-w-[72px] flex-1 flex-col items-center justify-end gap-2">
                            <span class="text-[10px] font-semibold text-[#5b1725]">{{ number_format($point['actual']) }}</span>
                            <div class="flex h-36 w-full items-end justify-center gap-1">
                                <div class="w-1/2 rounded-t-md bg-[#800000]" style="height: {{ $point['actual'] > 0 ? max(4, ($point['actual'] / $forecastData['chart_max']) * 100) : 0 }}%" title="Actual: {{ $point['actual'] }}"></div>
                                <div class="w-1/2 rounded-t-md bg-[#d9b451]" style="height: {{ $point['forecast'] > 0 ? max(4, ($point['forecast'] / $forecastData['chart_max']) * 100) : 0 }}%" title="Forecast: {{ number_format($point['forecast'], 1) }}"></div>
                            </div>
                            <span class="max-w-full truncate text-[10px] text-[#766a6d]">{{ $point['month'] }}</span>
                        </div>
                    @endforeach
                    <div class="flex h-full min-w-[72px] flex-1 flex-col items-center justify-end gap-2">
                        <span class="text-[10px] font-semibold text-[#5b1725]">{{ number_format($forecastData['next_prediction']) }}</span>
                        <div class="flex h-36 w-full items-end justify-center">
                            <div class="w-1/2 rounded-t-md bg-[#d9b451]" style="height: {{ $forecastData['next_prediction'] > 0 ? max(4, ($forecastData['next_prediction'] / $forecastData['chart_max']) * 100) : 0 }}%" title="Next month forecast: {{ $forecastData['next_prediction'] }}"></div>
                        </div>
                        <span class="text-[10px] font-semibold text-[#800000]">Forecast</span>
                    </div>
                </div>
            </section>

            <section class="overflow-hidden rounded-2xl border border-[#e8dfce] bg-white shadow-sm">
                <div class="border-b border-[#eee7da] px-5 py-4">
                    <h2 class="font-semibold text-[#35101a]">Forecast details</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-xs">
                        <thead class="bg-[#fbf8f1] font-semibold uppercase tracking-wider text-[#766a6d]">
                            <tr><th class="px-5 py-3">Month</th><th class="px-5 py-3">Actual</th><th class="px-5 py-3">Forecast</th><th class="px-5 py-3">Error</th></tr>
                        </thead>
                        <tbody class="divide-y divide-[#eee7da]">
                            @foreach ($forecastData['series'] as $point)
                                <tr>
                                    <td class="px-5 py-3 font-medium text-[#35101a]">{{ $point['month'] }}</td>
                                    <td class="px-5 py-3">{{ number_format($point['actual']) }}</td>
                                    <td class="px-5 py-3">{{ number_format($point['forecast'], 1) }}</td>
                                    <td class="px-5 py-3">{{ number_format($point['error'], 1) }}</td>
                                </tr>
                            @endforeach
                            <tr class="bg-[#fbf8f1]">
                                <td class="px-5 py-3 font-semibold text-[#800000]">Next month</td>
                                <td class="px-5 py-3 text-[#766a6d]">Not available</td>
                                <td class="px-5 py-3 font-semibold text-[#35101a]">{{ number_format($forecastData['next_prediction']) }}</td>
                                <td class="px-5 py-3 text-[#766a6d]">Not available</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <button type="button" wire:click="exportTrafficForecast" class="cursor-pointer rounded-xl bg-[#800000] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#5b1725]">Download CSV</button>
        </section>
    @endif

    {{-- 1. MAIN OVERVIEW --}}
    @if ($activeTab === 'overview')
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-[#35101a]">
 Welcome back, {{ auth()->user()?->name ?? 'Administrator' }}!
            </h1>
            <p class="mt-1 text-sm text-[#766a6d]">Here is your campus vehicle access overview for today.</p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-emerald-300">
            <p class="text-sm font-semibold text-[#766a6d]">Active Vehicles</p>
                <p class="mt-2 text-3xl font-semibold tracking-tight text-emerald-700">{{ $kpis['active_vehicles'] }}</p>
            </div>
            <div class="rounded-2xl border border-amber-200 bg-amber-50/70 p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-amber-300">
            <p class="text-sm font-semibold text-[#766a6d]">Pending Approvals</p>
                <p class="mt-2 text-3xl font-semibold tracking-tight text-[#8b6b22]">{{ $kpis['pending_approvals'] }}</p>
            </div>
            <div class="rounded-2xl border border-rose-200 bg-rose-50/70 p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-rose-300">
            <p class="text-sm font-semibold text-[#766a6d]">Suspended User Accounts</p>
                <p class="mt-2 text-3xl font-semibold tracking-tight text-[#800000]">{{ $kpis['suspended_users'] }}</p>
            </div>
            <div class="rounded-2xl border border-sky-200 bg-sky-50/80 p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-sky-300">
            <p class="text-sm font-semibold text-[#766a6d]">Vehicles Registered on Campus</p>
                <p class="mt-2 text-3xl font-semibold tracking-tight text-[#5b1725]">{{ $kpis['approved_vehicles'] }} <span class="text-xs font-medium text-[#766a6d]">of {{ $kpis['total_vehicles'] }}</span></p>
            </div>
        </div>
        <div class="grid grid-cols-1 gap-4">
            <div class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="mt-1 text-base font-semibold text-[#35101a]">Recent actions</h2>
                    </div>
                    <button type="button" wire:click="switchTab('audit')" class="cursor-pointer rounded-lg border border-[#e4daca] px-3 py-1.5 text-xs font-semibold text-[#5b1725] transition hover:border-[#d9b451] hover:bg-[#fff9e8]">Audit trail</button>
                </div>
                <div class="mt-4 space-y-2">
                    @forelse (array_slice($auditLogs, 0, 4) as $audit)
                        <div class="flex items-start justify-between gap-3 rounded-xl border border-[#eee7da] px-3 py-2.5">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-[#35101a]">{{ $audit['action'] }}</p>
                                <p class="truncate text-xs text-[#766a6d]">{{ $audit['target'] }}</p>
                            </div>
                            <span class="shrink-0 text-[10px] text-[#766a6d]">{{ $audit['timestamp'] }}</span>
                        </div>
                    @empty
                        <p class="rounded-xl bg-[#fbf8f1] px-3 py-4 text-sm text-[#766a6d]">Recent administrator actions will appear here.</p>
                    @endforelse
                </div>
            </div>

            {{-- Registration status card hidden temporarily; restore by removing this Blade comment.
            <div class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm">
                <h2 class="mt-1 text-base font-semibold text-[#35101a]">Registration status</h2>
                <div class="mt-4 grid grid-cols-2 gap-3">
                    <div class="rounded-xl bg-[#f0fdf4] p-3"><p class="text-xs text-emerald-700">Approved vehicles</p><p class="mt-1 text-xl font-semibold text-emerald-900">{{ $kpis['approved_vehicles'] }}</p></div>
                    <div class="rounded-xl bg-[#eff6ff] p-3"><p class="text-xs text-blue-700">Total records</p><p class="mt-1 text-xl font-semibold text-blue-900">{{ $kpis['total_vehicles'] }}</p></div>
                    <div class="rounded-xl bg-[#fff9e8] p-3"><p class="text-xs text-amber-700">Pending review</p><p class="mt-1 text-xl font-semibold text-amber-900">{{ $kpis['pending_approvals'] }}</p></div>
                    <div class="rounded-xl bg-[#fff1f2] p-3"><p class="text-xs text-rose-700">Suspended accounts</p><p class="mt-1 text-xl font-semibold text-rose-900">{{ $kpis['suspended_users'] }}</p></div>
                </div>
            </div>
            --}}
        </div>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
            <div class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="mt-1 text-base font-semibold text-[#35101a]">Pending applications</h2>
                    </div>
                    <button type="button" @click="$dispatch('switch-tab', { tab: 'vehicle-approvals' }); activeSection = 'vehicle-approvals'" class="cursor-pointer rounded-lg border border-[#e4daca] px-3 py-1.5 text-xs font-semibold text-[#5b1725] transition hover:border-[#d9b451] hover:bg-[#fff9e8]">View all</button>
                </div>
                <div class="mt-4 space-y-2">
                    @forelse (array_slice($pendingRecords, 0, 4) as $record)
                        <button type="button" wire:click="openVerificationModal({{ $record['id'] }})" class="flex w-full cursor-pointer items-center justify-between rounded-xl border border-[#eee7da] px-3 py-2.5 text-left transition hover:border-[#d9b451] hover:bg-[#fffaf0]">
                            <span class="min-w-0">
                                <span class="block truncate text-sm font-semibold text-[#35101a]">{{ $record['owner_name'] }}</span>
                                <span class="block text-xs text-[#766a6d]">{{ $record['plate_number'] }} - {{ $record['vehicle_type'] }}</span>
                            </span>
                            <span class="ml-3 shrink-0 rounded-lg bg-[#fff9e8] px-2 py-1 text-[10px] font-bold uppercase text-[#8b6b22]">Review</span>
                        </button>
                    @empty
                        <p class="rounded-xl bg-[#fbf8f1] px-3 py-4 text-sm text-[#766a6d]">No applications are waiting for review.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm">
                <h2 class="mt-1 text-base font-semibold text-[#35101a]">Registration activity</h2>
                <div class="mt-4 grid grid-cols-2 gap-3">
                    <div class="rounded-xl bg-[#f0fdf4] p-3">
                        <p class="text-xs text-emerald-700">Approved vehicles</p>
                        <p class="mt-1 text-xl font-semibold text-emerald-900">{{ $kpis['approved_vehicles'] }}</p>
                    </div>
                    <div class="rounded-xl bg-[#eff6ff] p-3">
                        <p class="text-xs text-blue-700">Total records</p>
                        <p class="mt-1 text-xl font-semibold text-blue-900">{{ $kpis['total_vehicles'] }}</p>
                    </div>
                    <div class="rounded-xl bg-[#fff1f2] p-3">
                        <p class="text-xs text-rose-700">Suspended accounts</p>
                        <p class="mt-1 text-xl font-semibold text-rose-900">{{ $kpis['suspended_users'] }}</p>
                    </div>
                    <div class="rounded-xl bg-[#fffbeb] p-3">
                        <p class="text-xs text-amber-700">Visitors inside</p>
                        <p class="mt-1 text-xl font-semibold text-amber-900">{{ $kpis['visitors_inside'] }}</p>
                    </div>
                </div>
                <button type="button" wire:click="switchTab('vehicles')" class="mt-4 w-full cursor-pointer rounded-xl border border-[#e4daca] px-3 py-2.5 text-xs font-semibold text-[#5b1725] transition hover:border-[#d9b451] hover:bg-[#fff9e8]">Open vehicle registry</button>
            </div>
        </div>
        <section class="rounded-2xl border border-[#e8dfce] bg-white p-4 shadow-sm sm:flex sm:items-center sm:justify-between sm:gap-6">
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-sm font-semibold text-[#35101a]">Next month vehicle entry forecast</h2>
                    @if ($forecastData['is_sample'])
                        <span class="rounded-full border border-[#e7d7ad] bg-[#fff9e8] px-2 py-0.5 text-[10px] font-semibold text-[#5b1725]">Presentation sample</span>
                    @elseif (! $forecastData['has_data'])
                        <span class="rounded-full border border-sky-200 bg-sky-50 px-2 py-0.5 text-[10px] font-semibold text-sky-800">No log data</span>
                    @endif
                </div>
                <div class="mt-2 flex flex-wrap items-baseline gap-x-3 gap-y-1">
                    <span class="text-3xl font-semibold tracking-tight text-[#800000]">{{ number_format($forecastData['next_prediction']) }}</span>
                    <span class="text-xs text-[#766a6d]">allowed entries</span>
                    @if ($forecastChangePercent !== null)
                        <span class="text-xs font-semibold {{ $forecastChangePercent > 0 ? 'text-emerald-700' : ($forecastChangePercent < 0 ? 'text-sky-700' : 'text-[#766a6d]') }}">
                            {{ $forecastChangePercent > 0 ? '↑' : ($forecastChangePercent < 0 ? '↓' : '→') }}
                            {{ number_format(abs($forecastChangePercent), 1) }}% vs last month
                        </span>
                    @else
                        <span class="text-xs text-[#766a6d]">Change unavailable for last month</span>
                    @endif
                </div>
                <div class="mt-3 flex h-10 items-end gap-1.5" aria-label="Recent monthly entry volume">
                    @foreach ($forecastData['series'] as $point)
                        <div class="flex h-full min-w-5 flex-1 items-end" title="{{ $point['month'] }}: {{ $point['actual'] }} entries">
                            <span class="w-full rounded-t-sm bg-[#800000]" style="height: {{ $point['actual'] > 0 ? max(8, ($point['actual'] / $forecastData['chart_max']) * 100) : 0 }}%"></span>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="mt-4 flex shrink-0 items-center gap-3 sm:mt-0">
                @if ($forecastData['has_data'])
                    <span class="rounded-full border px-3 py-1.5 text-xs font-semibold {{ $forecastLevelClasses }}">{{ ucfirst($forecastData['level']) }}</span>
                @endif
                <button type="button" @click="$dispatch('switch-tab', { tab: 'forecast' }); activeSection = 'forecast'" class="cursor-pointer rounded-xl border border-[#e4daca] px-3 py-2 text-xs font-semibold text-[#5b1725] transition hover:border-[#d9b451] hover:bg-[#fff9e8]">View full forecast</button>
            </div>
        </section>
    @endif

    {{-- 2. GATE ENTRY/EXIT LOGS --}}
    @if ($activeTab === 'logs')
        <div x-data="{ logSearch: '', logMovement: 'ALL' }" class="overflow-hidden rounded-2xl border border-[#e8dfce] bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-[#eee7da] px-6 py-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                <h2 class="mt-0.5 text-lg font-semibold tracking-tight text-[#35101a]">Gate Entry/Exit Logs</h2>
                </div>
                <div class="flex flex-col gap-2 sm:flex-row">
                    <input x-model="logSearch" type="search" placeholder="Search plate or owner..." class="rounded-xl border border-[#e4daca] px-3 py-2 text-xs outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15">
                    <select x-model="logMovement" class="rounded-xl border border-[#e4daca] px-3 py-2 text-xs outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15"><option value="ALL">All movements</option><option value="IN">Entry</option><option value="OUT">Exit</option></select>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#eee7da] text-left text-xs">
                    <thead class="bg-[#fbf8f1] font-semibold uppercase tracking-wider text-[#766a6d]">
                        <tr>
                            <th class="px-5 py-3">Timestamp</th>
                            <th class="px-5 py-3">Plate Number</th>
                            <th class="px-5 py-3">Registered Owner</th>
                            <th class="px-5 py-3">Role</th>
                            <th class="px-5 py-3">Direction</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#eee7da]">
                        @foreach ($accessLogs as $log)
                            <tr x-show="(logSearch === '' || {{ Js::from(strtolower($log['plate_number'].' '.$log['owner_name'].' '.$log['role'])) }}.includes(logSearch.toLowerCase())) && (logMovement === 'ALL' || logMovement === {{ Js::from($log['direction']) }})" class="transition hover:bg-[#fbf8f1]/70">
                                <td class="px-5 py-3.5 text-[#766a6d]">{{ $log['timestamp'] }}</td>
                                <td class="px-5 py-3.5 font-semibold text-[#35101a]">{{ $log['plate_number'] }}</td>
                                <td class="px-5 py-3.5 text-[#241a1d]">{{ $log['owner_name'] }}</td>
                                <td class="px-5 py-3.5 text-[#766a6d]">{{ $log['role'] }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex rounded-lg px-2.5 py-1 text-[11px] font-semibold {{ $log['direction'] === 'IN' ? 'border border-emerald-200 bg-emerald-50 text-emerald-800' : 'border border-[#e4daca] bg-[#fbf8f1] text-[#5a4d50]' }}">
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
        <div class="overflow-hidden rounded-2xl border border-[#e8dfce] bg-white shadow-sm">
            <div class="border-b border-[#eee7da] px-6 py-4">
                <h2 class="mt-0.5 text-lg font-semibold tracking-tight text-[#35101a]">Temporary Visitor Gate Records</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#eee7da] text-left text-xs">
                    <thead class="bg-[#fbf8f1] font-semibold uppercase tracking-wider text-[#766a6d]">
                        <tr>
                            <th class="px-5 py-3">Visitor Name</th>
                            <th class="px-5 py-3">Plate Number</th>
                            <th class="px-5 py-3">Purpose</th>
                            <th class="px-5 py-3">Time In</th>
                            <th class="px-5 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#eee7da]">
                        @foreach ($visitors as $visitor)
                            <tr class="transition hover:bg-[#fbf8f1]/70">
                                <td class="px-5 py-3.5 font-semibold text-[#35101a]">{{ $visitor['visitor_name'] }}</td>
                                <td class="px-5 py-3.5 font-semibold text-[#35101a]">{{ $visitor['plate_number'] }}</td>
                                <td class="px-5 py-3.5 text-[#766a6d]">{{ $visitor['purpose'] }}</td>
                                <td class="px-5 py-3.5 text-[#766a6d]">{{ $visitor['time_in'] }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex rounded-lg px-2.5 py-1 text-[11px] font-semibold {{ in_array($visitor['status'], ['Inside Campus', 'Pass Active'], true) ? 'border border-emerald-200 bg-emerald-50 text-emerald-800' : 'border border-[#e4daca] bg-[#fbf8f1] text-[#5a4d50]' }}">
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

    {{-- 4. ACCOUNT APPROVALS --}}
    @if ($activeTab === 'account-approvals')
        <div class="overflow-hidden rounded-2xl border border-[#e8dfce] bg-white shadow-sm">
            <div class="border-b border-[#eee7da] px-6 py-4">
                <h2 class="mt-0.5 text-lg font-semibold tracking-tight text-[#35101a]">Pending Account Approvals</h2>
                <p class="mt-1 text-xs text-[#766a6d]">Review the applicant account and its submitted vehicle application together.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#eee7da] text-left text-xs">
                    <thead class="bg-[#fbf8f1] font-semibold uppercase tracking-wider text-[#766a6d]"><tr><th class="px-5 py-3">Applicant</th><th class="px-5 py-3">Email</th><th class="px-5 py-3">Vehicle</th><th class="px-5 py-3 text-right">Action</th></tr></thead>
                    <tbody class="divide-y divide-[#eee7da]">
                        @forelse ($pendingAccountRecords as $record)
                            <tr class="transition hover:bg-[#fbf8f1]/70"><td class="px-5 py-3.5 font-semibold text-[#35101a]">{{ $record['owner_name'] }}</td><td class="px-5 py-3.5 text-[#766a6d]">{{ $record['email'] }}</td><td class="px-5 py-3.5 font-semibold text-[#5b1725]">{{ $record['plate_number'] }} <span class="font-normal text-[#766a6d]">({{ $record['vehicle_type'] }})</span></td><td class="px-5 py-3.5 text-right"><button type="button" wire:click="openVerificationModal({{ $record['id'] }})" class="cursor-pointer rounded-xl bg-[#800000] px-3.5 py-2 text-xs font-semibold text-white transition hover:-translate-y-0.5 hover:bg-[#45111d]">Review Account</button></td></tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-8 text-center text-[#766a6d]">No pending account approvals.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- 5. VEHICLE APPROVALS --}}
    @if ($activeTab === 'vehicle-approvals')
        <div class="overflow-hidden rounded-2xl border border-[#e8dfce] bg-white shadow-sm">
            <div class="border-b border-[#eee7da] px-6 py-4">
                <h2 class="mt-0.5 text-lg font-semibold tracking-tight text-[#35101a]">Pending Vehicle Approvals</h2>
                <p class="mt-1 text-xs text-[#766a6d]">Review vehicle details and uploaded documents before activating campus access.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#eee7da] text-left text-xs">
                    <thead class="bg-[#fbf8f1] font-semibold uppercase tracking-wider text-[#766a6d]"><tr><th class="px-5 py-3">Owner</th><th class="px-5 py-3">Plate Number</th><th class="px-5 py-3">Vehicle Type</th><th class="px-5 py-3 text-right">Action</th></tr></thead>
                    <tbody class="divide-y divide-[#eee7da]">
                        @forelse ($pendingVehicleRecords as $record)
                            <tr class="transition hover:bg-[#fbf8f1]/70"><td class="px-5 py-3.5 font-semibold text-[#35101a]">{{ $record['owner_name'] }}</td><td class="px-5 py-3.5 font-semibold text-[#5b1725]">{{ $record['plate_number'] }}</td><td class="px-5 py-3.5 text-[#3d3033]">{{ $record['vehicle_type'] }}</td><td class="px-5 py-3.5 text-right"><button type="button" wire:click="openVerificationModal({{ $record['id'] }})" class="cursor-pointer rounded-xl bg-[#800000] px-3.5 py-2 text-xs font-semibold text-white transition hover:-translate-y-0.5 hover:bg-[#45111d]">Review Vehicle</button></td></tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-8 text-center text-[#766a6d]">No pending vehicle approvals.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- 6. REGISTERED VEHICLES --}}
    @if ($activeTab === 'vehicles')
        <div class="overflow-hidden rounded-2xl border border-[#e8dfce] bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-[#eee7da] px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="mt-0.5 text-lg font-semibold tracking-tight text-[#35101a]">Registered Vehicles &amp; Owners</h2>
                </div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <input type="text"
                           wire:model.live.debounce.300ms="search"
                           placeholder="Search plate or owner..."
                           class="rounded-xl border border-[#e4daca] bg-white px-4 py-2.5 text-xs text-[#241a1d] outline-none transition placeholder:text-[#aa9fa1] hover:border-[#c8b47a] focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/15" />
                    <select wire:model.live="statusFilter" class="rounded-xl border border-[#e4daca] bg-white px-3.5 py-2.5 text-xs text-[#3d3033] outline-none transition hover:border-[#c8b47a] focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/15">
                        <option value="ALL">All Statuses</option>
                        <option value="ACTIVE">ACTIVE</option>
                        <option value="INACTIVE">INACTIVE</option>
                    </select>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#eee7da] text-left text-xs">
                    <thead class="bg-[#fbf8f1] font-semibold uppercase tracking-wider text-[#766a6d]">
                        <tr>
                            <th class="px-5 py-3">Plate Number</th>
                            <th class="px-5 py-3">Registered Owner</th>
                            <th class="px-5 py-3">Vehicle Type</th>
                            <th class="px-5 py-3">OR Expiry</th>
                            <th class="px-5 py-3">User Account</th>
                            <th class="px-5 py-3">Vehicle Status</th>
                            <th class="px-5 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#eee7da]">
                        @forelse ($filteredRecords as $record)
                            <tr class="transition hover:bg-[#fbf8f1]/70">
                                <td class="px-5 py-3.5 font-semibold text-[#35101a]">{{ $record['plate_number'] }}</td>
                                <td class="px-5 py-3.5">
                                    <div class="font-semibold text-[#241a1d]">{{ $record['owner_name'] }}</div>
                                    <div class="text-[11px] text-[#766a6d]">{{ $record['role'] }}</div>
                                </td>
                                <td class="px-5 py-3.5 text-[#3d3033]">{{ $record['vehicle_type'] }}</td>
                                <td class="px-5 py-3.5 text-[#766a6d]">{{ $record['or_expiry'] ?? 'Not provided' }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex rounded-lg px-2.5 py-1 text-[11px] font-semibold {{ $record['account_status'] === 'Active' ? 'border border-emerald-200 bg-emerald-50 text-emerald-800' : ($record['account_status'] === 'Suspended' ? 'border border-rose-200 bg-rose-50 text-[#800000]' : 'border border-[#e7d7ad] bg-[#fff9e8] text-[#8b6b22]') }}">
                                        {{ $record['account_status'] }}
                                    </span>
                                    @if ($record['account_status'] === 'Inactive')
                                        <p class="mt-1 max-w-48 text-[10px] leading-4 text-[#766a6d]">Academic cutoff reached</p>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex rounded-lg px-2.5 py-1 text-[11px] font-semibold {{ $record['vehicle_status'] === 'ACTIVE' ? 'border border-emerald-200 bg-emerald-50 text-emerald-800' : 'border border-[#e4daca] bg-[#fbf8f1] text-[#766a6d]' }}">
                                        {{ $record['vehicle_status'] }}
                                    </span>
                                    @if ($record['vehicle_status'] !== 'ACTIVE' && ! empty($record['inactivity_reason'] ?? null))
                                        <p class="mt-1 max-w-48 text-[10px] leading-4 text-[#766a6d]">{{ $record['inactivity_reason'] }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right"><button type="button" wire:click="openVehicleEditor({{ $record['id'] }})" class="cursor-pointer rounded-xl bg-[#800000] px-3.5 py-2 text-xs font-semibold text-white transition hover:-translate-y-0.5 hover:bg-[#45111d]">Edit vehicle</button></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-8 text-center text-[#766a6d]">No matching records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if ($activeTab === 'vehicles' && $editingVehicleId)
        <template x-teleport="body">
        <div class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto overscroll-contain bg-[#241a1d]/20 p-4 backdrop-blur-sm sm:p-6" style="backdrop-filter: blur(3px); -webkit-backdrop-filter: blur(1px);">
            <div @click.stop class="my-4 max-h-[90vh] w-full max-w-5xl space-y-6 overflow-y-auto rounded-3xl border border-[#e8dfce] bg-white p-6 text-[#241a1d] shadow-2xl sm:my-8 sm:p-8 lg:p-10">
                <div class="flex items-center justify-between"><div><h3 class="mt-1 text-base font-semibold text-[#35101a]">Edit vehicle information</h3></div><button type="button" wire:click="closeVehicleEditor" class="cursor-pointer rounded-lg px-2 py-1 text-sm text-[#766a6d] hover:bg-[#fbf8f1]">&times;</button></div>
            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">Plate number</label><input wire:model.defer="editingVehiclePlateNumber" type="text" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15"></div>
                <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">Vehicle type</label><input wire:model.defer="editingVehicleType" type="text" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15"></div>
                <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">Make</label><input wire:model.defer="editingVehicleMake" type="text" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15"></div>
                <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">Model</label><input wire:model.defer="editingVehicleModel" type="text" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15"></div>
                <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">Color</label><input wire:model.defer="editingVehicleColor" type="text" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15"></div>
                <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">OR/CR expiry</label><input wire:model.defer="editingVehicleOrExpiry" type="date" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15"></div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#3d3033]" for="editing-vehicle-validity-date">Campus valid until</label>
                    <input id="editing-vehicle-validity-date" wire:model.defer="editingVehicleValidityDate" type="date" min="{{ now()->addDay()->toDateString() }}" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15">
                    @error('editingVehicleValidityDate')<p role="alert" class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
                </div>
                <div class="sm:col-span-2 lg:col-span-3">
                    <label class="mb-1.5 block text-xs font-semibold text-[#3d3033]" for="editing-vehicle-validity-reason">Validity change reason</label>
                    <textarea id="editing-vehicle-validity-reason" wire:model.defer="editingVehicleValidityReason" rows="2" maxlength="1000" placeholder="Required when changing the campus validity date." class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15"></textarea>
                    @error('editingVehicleValidityReason')<p role="alert" class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
                </div>
            </div>
                <div class="mt-5 flex flex-col-reverse gap-3 border-t border-[#eee7da] pt-4 sm:flex-row sm:items-center sm:justify-between">
                    <button type="button" wire:click="$dispatch('archive-request', { type: 'vehicle', id: {{ $editingVehicleId }} })" wire:loading.attr="disabled" class="min-h-11 cursor-pointer rounded-xl border border-red-200 px-4 py-2.5 text-xs font-semibold text-red-700 transition hover:bg-red-50 focus:outline-none focus:ring-4 focus:ring-red-100 disabled:cursor-not-allowed disabled:opacity-60">Archive vehicle</button>
                    <div class="flex justify-end gap-3">
                        <button type="button" wire:click="closeVehicleEditor" class="min-h-11 cursor-pointer rounded-xl border border-[#d9b451] px-4 py-2.5 text-xs font-semibold text-[#5b1725] hover:bg-[#fff9e8]">Cancel</button>
                        <button type="button" wire:click="saveVehicleEdit" wire:loading.attr="disabled" class="min-h-11 cursor-pointer rounded-xl bg-[#800000] px-4 py-2.5 text-xs font-semibold text-white hover:bg-[#45111d] disabled:cursor-not-allowed disabled:opacity-60">Save changes</button>
                    </div>
                </div>
            </div>
        </div>
        </template>
    @endif

    {{-- 6. REGISTERED USERS --}}
    @if ($activeTab === 'users')
        <div class="space-y-5">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="mt-0.5 text-lg font-semibold tracking-tight text-[#35101a]">Registered Users</h2>
                    <p class="mt-1 text-xs text-[#766a6d]">View registered vehicle owners and update basic account details.</p>
                </div>
                <span class="rounded-xl border border-[#e7d7ad] bg-[#fff9e8] px-3 py-1.5 text-xs font-semibold text-[#8b6b22]">{{ count($users) }} users</span>
            </div>

            <div class="overflow-hidden rounded-2xl border border-[#e8dfce] bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#eee7da] text-left text-xs">
                        <thead class="bg-[#fbf8f1] font-semibold uppercase tracking-wider text-[#766a6d]"><tr><th class="px-5 py-3">User</th><th class="px-5 py-3">ID Number</th><th class="px-5 py-3">Affiliation</th><th class="px-5 py-3">Vehicles</th><th class="px-5 py-3">Account Status</th><th class="px-5 py-3 text-right">Action</th></tr></thead>
                        <tbody class="divide-y divide-[#eee7da]">
                            @forelse ($users as $user)
                                <tr class="transition hover:bg-[#fbf8f1]/70">
                                    <td class="px-5 py-3.5"><div class="font-semibold text-[#35101a]">{{ $user['name'] }}</div><div class="text-[11px] text-[#766a6d]">{{ $user['email'] }}</div></td>
                                    <td class="px-5 py-3.5 text-[#3d3033]">{{ $user['id_number'] ?: 'Not provided' }}</td>
                                    <td class="px-5 py-3.5 text-[#766a6d]">{{ ucfirst($user['affiliation']) }}</td>
                                    <td class="px-5 py-3.5 font-semibold text-[#5b1725]">{{ $user['vehicle_count'] }}</td>
                                    <td class="px-5 py-3.5"><span class="inline-flex rounded-lg border px-2.5 py-1 text-[11px] font-semibold uppercase {{ $user['driver_status'] === 'suspended' ? 'border-rose-200 bg-rose-50 text-[#800000]' : ($user['account_status'] === 'active' ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : ($user['account_status'] === 'inactive' ? 'border-gray-300 bg-gray-100 text-gray-600' : 'border-[#e7d7ad] bg-[#fff9e8] text-[#8b6b22]')) }}">{{ $user['driver_status'] === 'suspended' ? 'Suspended' : $user['account_status'] }}</span></td>
                                    <td class="px-5 py-3.5 text-right"><button type="button" wire:click="openUserEditor({{ $user['id'] }})" class="cursor-pointer rounded-xl bg-[#800000] px-3.5 py-2 text-xs font-semibold text-white transition hover:-translate-y-0.5 hover:bg-[#45111d]">Edit profile</button></td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-5 py-8 text-center text-[#766a6d]">No registered vehicle owners found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if (false && $editingVehicleId)
                <div class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm sm:p-6">
                    <div class="flex items-center justify-between"><div><h3 class="mt-1 text-base font-semibold text-[#35101a]">Edit vehicle information</h3></div><button type="button" wire:click="closeVehicleEditor" class="cursor-pointer rounded-lg px-2 py-1 text-sm text-[#766a6d] hover:bg-[#fbf8f1]">&times;</button></div>
                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">Plate number</label><input wire:model.defer="editingVehiclePlateNumber" type="text" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15"></div>
                        <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">Vehicle type</label><input wire:model.defer="editingVehicleType" type="text" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15"></div>
                        <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">Make</label><input wire:model.defer="editingVehicleMake" type="text" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15"></div>
                        <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">Model</label><input wire:model.defer="editingVehicleModel" type="text" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15"></div>
                        <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">Color</label><input wire:model.defer="editingVehicleColor" type="text" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15"></div>
                        <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">OR/CR expiry</label><input wire:model.defer="editingVehicleOrExpiry" type="date" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15"></div>
                    </div>
                    <div class="mt-5 flex justify-end gap-3"><button type="button" wire:click="closeVehicleEditor" class="cursor-pointer rounded-xl border border-[#d9b451] px-4 py-2.5 text-xs font-semibold text-[#5b1725] hover:bg-[#fff9e8]">Cancel</button><button type="button" wire:click="saveVehicleEdit" wire:loading.attr="disabled" class="cursor-pointer rounded-xl bg-[#800000] px-4 py-2.5 text-xs font-semibold text-white hover:bg-[#45111d] disabled:cursor-not-allowed disabled:opacity-60">Save changes</button></div>
                </div>
            @endif

            @if ($editingUserId)
                <template x-teleport="body">
                <div class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto overscroll-contain bg-[#241a1d]/20 p-4 backdrop-blur-sm sm:p-6" style="backdrop-filter: blur(3px); -webkit-backdrop-filter: blur(1px);">
                    <div @click.stop class="my-4 max-h-[90vh] w-full max-w-5xl space-y-6 overflow-y-auto rounded-3xl border border-[#e8dfce] bg-white p-6 text-[#241a1d] shadow-2xl sm:my-8 sm:p-8 lg:p-10">
                        <div class="flex items-center justify-between"><div><h3 class="mt-1 text-base font-semibold text-[#35101a]">Edit user profile</h3></div><button type="button" wire:click="closeUserEditor" class="cursor-pointer rounded-lg px-2 py-1 text-sm text-[#766a6d] hover:bg-[#fbf8f1]">&times;</button></div>
                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">Full name</label><input wire:model.defer="editingUserName" type="text" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15">@error('editingUserName')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror</div>
                        <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">Email</label><input wire:model.defer="editingUserEmail" type="email" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15">@error('editingUserEmail')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror</div>
                        <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">ID number</label><input wire:model.defer="editingUserIdNumber" type="text" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15">@error('editingUserIdNumber')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror</div>
                        <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">Account status</label><select wire:model.defer="editingUserAccountStatus" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15"><option value="pending">Pending</option><option value="active">Active</option><option value="inactive">Inactive</option></select>@error('editingUserAccountStatus')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror</div>
                    </div>
                        <div class="mt-5 flex flex-col-reverse gap-3 border-t border-[#eee7da] pt-4 sm:flex-row sm:items-center sm:justify-between">
                            <button type="button" wire:click="$dispatch('archive-request', { type: 'user', id: {{ $editingUserId }} })" wire:loading.attr="disabled" class="min-h-11 cursor-pointer rounded-xl border border-red-200 px-4 py-2.5 text-xs font-semibold text-red-700 transition hover:bg-red-50 focus:outline-none focus:ring-4 focus:ring-red-100 disabled:cursor-not-allowed disabled:opacity-60">Archive user</button>
                            <div class="flex justify-end gap-3">
                                <button type="button" wire:click="closeUserEditor" class="min-h-11 cursor-pointer rounded-xl border border-[#d9b451] px-4 py-2.5 text-xs font-semibold text-[#5b1725] hover:bg-[#fff9e8]">Cancel</button>
                                <button type="button" wire:click="saveUserEdit" wire:loading.attr="disabled" class="min-h-11 cursor-pointer rounded-xl bg-[#800000] px-4 py-2.5 text-xs font-semibold text-white hover:bg-[#45111d] disabled:cursor-not-allowed disabled:opacity-60">Save changes</button>
                            </div>
                        </div>
                    </div>
                </div>
                </template>
            @endif
        </div>
    @endif

    {{-- 7. ADMIN PROFILE --}}
    @if ($activeTab === 'profile')
        <section x-data="{ editingProfile: false }" class="space-y-5">
            <div>
                <h2 class="mt-0.5 text-2xl font-semibold tracking-tight text-[#35101a]">My Profile</h2>
                <p class="mt-1 text-sm text-[#766a6d]">Update your administrator account information and profile picture.</p>
            </div>

            <form wire:submit="saveAdminProfile" enctype="multipart/form-data" class="max-w-3xl rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm sm:p-6">
                <div class="flex flex-col gap-5 border-b border-[#eee7da] pb-5 sm:flex-row sm:items-center">
                    <div class="flex h-24 w-24 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-[#e7d7ad] bg-[#fff9e8]">
                        @if ($profilePhoto)
                            <img src="{{ $profilePhoto->temporaryUrl() }}" alt="New profile preview" class="h-full w-full object-cover">
                        @elseif (auth()->user()?->photo_path)
                            <img src="{{ asset('storage/' . auth()->user()->photo_path) }}" alt="Administrator profile photo" class="h-full w-full object-cover">
                        @else
                            <img src="{{ asset('images/pfp.jpg') }}" alt="Default profile photo" class="h-full w-full object-cover">
                        @endif
                    </div>
                    <div>
                        <h3 class="font-semibold text-[#35101a]">Profile picture</h3>
                        <p class="mt-1 text-xs text-[#766a6d]">Use a JPG, PNG, or WEBP image up to 5 MB.</p>
                        <input type="file" wire:model="profilePhoto" accept="image/*" :disabled="!editingProfile" class="mt-3 block w-full cursor-pointer text-xs text-[#5b1725] file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-[#800000] file:px-3 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-[#45111d] disabled:cursor-not-allowed disabled:opacity-60">
                        @error('profilePhoto')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">Full name</label><input wire:model="profileName" type="text" :disabled="!editingProfile" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15 disabled:cursor-not-allowed disabled:bg-[#fbf8f1] disabled:text-[#766a6d]">@error('profileName')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror</div>
                    <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">Email</label><input wire:model="profileEmail" type="email" :disabled="!editingProfile" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15 disabled:cursor-not-allowed disabled:bg-[#fbf8f1] disabled:text-[#766a6d]">@error('profileEmail')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror</div>
                    <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">ID number</label><input wire:model="profileIdNumber" type="text" :disabled="!editingProfile" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15 disabled:cursor-not-allowed disabled:bg-[#fbf8f1] disabled:text-[#766a6d]">@error('profileIdNumber')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror</div>
                    <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">Role</label><input value="Administrator" disabled class="w-full rounded-xl border border-[#e4daca] bg-[#fbf8f1] px-3 py-2.5 text-sm text-[#766a6d]"></div>
                </div>
                <div class="mt-5 flex justify-end gap-3"><button type="button" x-show="!editingProfile" @click="editingProfile = true" class="cursor-pointer rounded-xl bg-[#800000] px-4 py-2.5 text-xs font-semibold text-white transition hover:-translate-y-0.5 hover:bg-[#45111d]">Edit Profile</button><span x-show="editingProfile" class="flex gap-3"><button type="button" @click="editingProfile = false" class="cursor-pointer rounded-xl border border-[#d9b451] px-4 py-2.5 text-xs font-semibold text-[#5b1725] transition hover:bg-[#fff9e8]">Cancel</button><button type="submit" wire:loading.attr="disabled" class="cursor-pointer rounded-xl bg-[#800000] px-4 py-2.5 text-xs font-semibold text-white transition hover:-translate-y-0.5 hover:bg-[#45111d] disabled:cursor-not-allowed disabled:opacity-60">Save profile changes</button></span></div>
            </form>
        </section>
    @endif

    {{-- 8. VIOLATIONS & USER-LEVEL SUSPENSIONS --}}
    @if ($activeTab === 'violations')
        <div class="overflow-hidden rounded-2xl border border-[#e8dfce] bg-white shadow-sm">
            <div class="border-b border-[#eee7da] px-6 py-4">
                <h2 class="mt-0.5 text-lg font-semibold tracking-tight text-[#35101a]">Violations &amp; User Account Suspensions</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#eee7da] text-left text-xs">
                    <thead class="bg-[#fbf8f1] font-semibold uppercase tracking-wider text-[#766a6d]">
                        <tr>
                            <th class="px-5 py-3">Plate Number</th>
                            <th class="px-5 py-3">Offending Owner</th>
                            <th class="px-5 py-3">Reported By</th>
                            <th class="px-5 py-3">Violation</th>
                            <th class="px-5 py-3">Account Enforcement</th>
                            <th class="px-5 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#eee7da]">
                        @forelse ($violations as $violation)
                            <tr class="transition hover:bg-[#fbf8f1]/70">
                                <td class="px-5 py-3.5 font-semibold text-[#35101a]">{{ $violation['plate_number'] }}</td>
                                <td class="px-5 py-3.5 text-[#241a1d]">{{ $violation['owner_name'] }}</td>
                                <td class="px-5 py-3.5 text-[#766a6d]">{{ $violation['reported_by'] }}</td>
                                <td class="px-5 py-3.5 text-[#3d3033]">{{ $violation['description'] }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex rounded-lg px-2.5 py-1 text-[11px] font-semibold {{ $violation['status'] === 'Suspended' ? 'border border-rose-200 bg-rose-50 text-[#800000]' : 'border border-[#e7d7ad] bg-[#fff9e8] text-[#8b6b22]' }}">
                                        {{ $violation['status'] }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <button type="button"
                                            wire:click="openViolationReview({{ $violation['id'] }})"
                                            class="cursor-pointer rounded-xl bg-[#800000] px-3.5 py-2 text-xs font-semibold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-[#45111d]">
                                        Review report
                                    </button>
                                </td>
                            </tr>
                        @empty
                                <tr><td colspan="6" class="px-5 py-8 text-center text-[#766a6d]">No violation reports have been submitted.</td></tr>
                            @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

        
    @if ($this->reviewingViolation)
        <template x-teleport="body">
        @php
            $reportedVehicleDocuments = collect($this->reviewingViolation->vehicle?->documents ?? []);
            $reportedUserDocuments = collect($this->reviewingViolation->offendingDriver?->documents ?? []);
            $reportedDriver = $this->reviewingViolation->offendingDriver;
        @endphp
        <div class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto overscroll-contain bg-[#241a1d]/20 p-4 backdrop-blur-sm sm:p-6" style="backdrop-filter: blur(3px); -webkit-backdrop-filter: blur(3px);">
            <div class="my-4 max-h-[90vh] w-full max-w-5xl space-y-6 overflow-y-auto rounded-3xl border border-[#e8dfce] bg-white p-6 text-[#241a1d] shadow-2xl sm:my-8 sm:p-8 lg:p-10">
                <div class="flex items-start justify-between border-b border-[#eee7da] pb-4">
                    <div>
                        <h3 class="mt-1 text-xl font-semibold text-[#35101a]">
                            {{ $this->reviewingViolation->vehicle?->plate_number ?? $this->reviewingViolation->temporaryVisitor?->vehicle_plate ?? 'Temporary pass' }}
                        </h3>
                    </div>
                    <button type="button" wire:click="closeViolationReview" class="cursor-pointer rounded-lg px-2 py-1 text-lg text-[#766a6d] hover:bg-[#fbf8f1]">&times;</button>
                </div>

                <div class="mt-5 grid gap-4 text-sm sm:grid-cols-2">
                    <div class="rounded-xl border border-[#e8dfce] bg-[#fbf8f1] p-4">
                        <p class="mt-2 font-semibold text-[#35101a]">{{ $this->reviewingViolation->vehicle?->plate_number ?? $this->reviewingViolation->temporaryVisitor?->vehicle_plate ?? 'Temporary pass' }}</p>
                        <p class="mt-1 text-[#766a6d]">{{ $this->reviewingViolation->vehicle?->vehicle_type ?? $this->reviewingViolation->temporaryVisitor?->vehicle_type ?? 'Temporary vehicle pass' }}</p>
                        <p class="mt-1 text-[#766a6d]">{{ $this->reviewingViolation->vehicle?->make }} {{ $this->reviewingViolation->vehicle?->model }}</p>
                        <p class="mt-1 text-[#766a6d]">Color: {{ $this->reviewingViolation->vehicle?->color ?? $this->reviewingViolation->temporaryVisitor?->vehicle_color ?? 'Not provided' }}</p>
                    </div>
                    <div class="rounded-xl border border-[#e8dfce] bg-[#fbf8f1] p-4">
                        <p class="mt-2 font-semibold text-[#35101a]">{{ $reportedDriver?->name ?? $this->reviewingViolation->temporaryVisitor?->owner_name ?? 'Temporary pass holder' }}</p>
                            <p class="mt-1 text-[#766a6d]">{{ $reportedDriver?->email ?? $this->reviewingViolation->temporaryVisitor?->owner_contact ?? 'No account linked' }}</p>
                            @if ($reportedDriver)
                                <p class="mt-1 text-[#766a6d]">University ID: {{ $reportedDriver->id_number ?: 'Not provided' }}</p>
                            @endif
                        <p class="mt-1 text-[#766a6d]">Reported by: {{ $this->reviewingViolation->reportingOfficer?->name ?? 'Unknown officer' }}</p>
                    </div>
                </div>

                <div class="mt-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-900">
                    <p class="font-semibold">Violation details</p>
                    <p class="mt-1">{{ $this->reviewingViolation->violation_details }}</p>
                </div>

                <div class="mt-6 space-y-5">
                    <div>
                        <h4 class="text-sm font-semibold text-[#35101a]">One-time user documents</h4>
                        @if ($reportedUserDocuments->isEmpty())
                            <p class="mt-2 rounded-xl border border-dashed border-[#d9b451] bg-[#fff9e8] p-3 text-xs text-[#766a6d]">No personal documents were uploaded.</p>
                        @else
                            <div class="mt-3 grid gap-3 sm:grid-cols-2">
                                @foreach ($reportedUserDocuments as $document)
                                    @php $documentUrl = route('admin.documents.view', $document->id); @endphp
                                    <a href="{{ $documentUrl }}" target="_blank" rel="noopener" class="rounded-xl border border-[#e8dfce] bg-[#fbf8f1] p-3 transition hover:border-[#d9b451]">
                                        <p class="text-xs font-semibold uppercase text-[#5b1725]">{{ str_replace('_', ' ', $document->document_type) }}</p>
                                        <p class="mt-1 truncate text-xs text-[#766a6d]">{{ $document->file_name }}</p>
                                        <p class="mt-2 text-xs font-semibold text-[#800000]">View document</p>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div>
                        <h4 class="text-sm font-semibold text-[#35101a]">Documents for this reported vehicle</h4>
                        @if ($reportedVehicleDocuments->isEmpty())
                            <p class="mt-2 rounded-xl border border-dashed border-[#d9b451] bg-[#fff9e8] p-3 text-xs text-[#766a6d]">No vehicle documents were uploaded.</p>
                        @else
                            <div class="mt-3 grid gap-3 sm:grid-cols-2">
                                @foreach ($reportedVehicleDocuments as $document)
                                    @php $documentUrl = route('admin.documents.view', $document->id); @endphp
                                    <a href="{{ $documentUrl }}" target="_blank" rel="noopener" class="rounded-xl border border-[#e8dfce] bg-[#fbf8f1] p-3 transition hover:border-[#d9b451]">
                                        <p class="text-xs font-semibold uppercase text-[#5b1725]">{{ str_replace('_', ' ', $document->document_type) }}</p>
                                        <p class="mt-1 truncate text-xs text-[#766a6d]">{{ $document->file_name }}</p>
                                        <p class="mt-2 text-xs font-semibold text-[#800000]">View document</p>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap justify-end gap-3 border-t border-[#eee7da] pt-5">
                    <button type="button" wire:click="closeViolationReview" class="cursor-pointer rounded-xl border border-[#d9b451] px-4 py-2.5 text-xs font-semibold text-[#5b1725] hover:bg-[#fff9e8]">Close</button>
                    @if ($reportedDriver)
                        @if ($reportedDriver->driver_status?->value === 'suspended')
                            <button type="button" wire:click="liftViolationSuspension({{ $this->reviewingViolation->id }})" class="cursor-pointer rounded-xl border border-[#d9b451] bg-[#fff9e8] px-4 py-2.5 text-xs font-semibold text-[#5b1725] hover:bg-[#f3ead3]">Lift suspension</button>
                        @else
                            <button type="button" wire:click="suspendUserForViolation({{ $this->reviewingViolation->id }})" class="cursor-pointer rounded-xl bg-[#800000] px-4 py-2.5 text-xs font-semibold text-white hover:bg-[#45111d]">Suspend user</button>
                        @endif
                    @else
                        <span class="rounded-xl bg-[#fbf8f1] px-4 py-2.5 text-xs text-[#766a6d]">No registered user to suspend</span>
                    @endif
                </div>
            </div>
        </div>
        </template>
    @endif
{{-- 7. VEHICLE STATUS OVERVIEW --}}
    @if ($activeTab === 'status')
        <div x-data="{ validityExtensionOpen: false }" @validity-extension-modal-opened.window="validityExtensionOpen = true" class="space-y-4">
        <div class="overflow-hidden rounded-2xl border border-[#e8dfce] bg-white shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#eee7da] px-6 py-4">
                <h2 class="mt-0.5 text-lg font-semibold tracking-tight text-[#35101a]">Vehicle Status Overview (Active / Inactive)</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#eee7da] text-left text-xs">
                    <thead class="bg-[#fbf8f1] font-semibold uppercase tracking-wider text-[#766a6d]">
                        <tr>
                            <th class="px-5 py-3">Plate Number</th>
                            <th class="px-5 py-3">Registered Owner</th>
                            <th class="px-5 py-3">User Account Status</th>
                            <th class="px-5 py-3">Vehicle Status</th>
                            <th class="px-5 py-3 text-right">Status Update</th>
                            <th class="px-5 py-3 text-right">Validity</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#eee7da]">
                        @foreach ($records as $record)
                            <tr class="transition hover:bg-[#fbf8f1]/70">
                                <td class="px-5 py-3.5 font-semibold text-[#35101a]">{{ $record['plate_number'] }}</td>
                                <td class="px-5 py-3.5 text-[#241a1d]">{{ $record['owner_name'] }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex rounded-lg px-2.5 py-1 text-[11px] font-semibold {{ $record['account_status'] === 'Active' ? 'border border-emerald-200 bg-emerald-50 text-emerald-800' : ($record['account_status'] === 'Suspended' ? 'border border-rose-200 bg-rose-50 text-[#800000]' : 'border border-[#e7d7ad] bg-[#fff9e8] text-[#8b6b22]') }}">
                                        {{ $record['account_status'] }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex rounded-lg px-2.5 py-1 text-[11px] font-semibold {{ $record['vehicle_status'] === 'ACTIVE' ? 'border border-emerald-200 bg-emerald-50 text-emerald-800' : 'border border-[#e4daca] bg-[#fbf8f1] text-[#766a6d]' }}">
                                        {{ $record['vehicle_status'] }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    @if ($record['vehicle_status'] === 'ACTIVE')
                                        <button type="button"
 wire:click="prepareStatusChange({{ $record['id'] }}, 'INACTIVE')" @click="statusTarget = 'INACTIVE'; showStatusConfirm = true"
                                                class="cursor-pointer rounded-xl border border-[#e7d7ad] bg-[#fff9e8] px-3.5 py-2 text-xs font-semibold text-[#8b6b22] transition hover:bg-[#f3ead3]">
                                            Set INACTIVE
                                        </button>
                                    @else
                                        <button type="button"
 wire:click="prepareStatusChange({{ $record['id'] }}, 'ACTIVE')" @click="statusTarget = 'ACTIVE'; showStatusConfirm = true"
                                                class="cursor-pointer rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-2 text-xs font-semibold text-emerald-800 transition hover:bg-emerald-100">
                                            Set ACTIVE
                                        </button>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    @if ($record['registration_status'] === 'approved')
                                        <button type="button"
                                                wire:click="openValidityExtensionModal({{ $record['id'] }})"
                                                wire:loading.attr="disabled"
                                                class="cursor-pointer rounded-xl bg-[#800000] px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-[#45111d] disabled:cursor-not-allowed disabled:opacity-60">
                                            Extend validity
                                        </button>
                                    @else
                                        <span class="text-xs text-[#766a6d]">Not eligible</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <template x-teleport="body">
            <div x-show="validityExtensionOpen" x-cloak x-transition.opacity
                 @keydown.escape.window="validityExtensionOpen = false"
                 @validity-extension-saved.window="validityExtensionOpen = false"
                 class="fixed inset-0 z-[70] flex items-center justify-center overflow-y-auto bg-[#241a1d]/50 p-4 backdrop-blur-sm"
                 role="dialog" aria-modal="true" aria-labelledby="validity-extension-modal-title">
                <div @click.self="validityExtensionOpen = false" class="flex min-h-full w-full items-center justify-center py-4">
                    <form wire:submit="extendVehicleRegistrationValidity" class="w-full max-w-xl rounded-2xl border border-[#e8dfce] bg-white p-6 shadow-2xl sm:p-8">
                        <div class="flex items-start justify-between gap-4 border-b border-[#eee7da] pb-4">
                            <div>
                                <h3 id="validity-extension-modal-title" class="text-lg font-semibold text-[#35101a]">Extend vehicle validity</h3>
                                <p class="mt-1 text-xs text-[#766a6d]">Review the current campus validity and enter a later date. The reason is recorded in the audit log.</p>
                            </div>
                            <button type="button" @click="validityExtensionOpen = false" class="cursor-pointer rounded-lg px-2 py-1 text-xl text-[#766a6d] hover:bg-[#fbf8f1]" aria-label="Close validity form">&times;</button>
                        </div>
                        <div class="mt-5 space-y-4">
                            <div class="rounded-xl border border-[#e8dfce] bg-[#fbf8f1] p-4">
                                <p class="text-xs font-semibold uppercase tracking-wide text-[#766a6d]">Vehicle</p>
                                <p class="mt-1 text-sm font-semibold text-[#35101a]">{{ $validityExtensionVehiclePlateNumber }}</p>
                                <p class="mt-2 text-xs text-[#766a6d]">
                                    Current campus validity:
                                    <span class="font-semibold text-[#35101a]">{{ $validityExtensionCurrentDate ? \Illuminate\Support\Carbon::parse($validityExtensionCurrentDate)->format('M d, Y') : 'Not set' }}</span>
                                </p>
                                @error('validityExtensionVehicleId')<p role="alert" class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="validity-extension-date" class="mb-1 block text-xs font-semibold text-[#35101a]">New valid-until date</label>
                                <input id="validity-extension-date" type="date" wire:model="validityExtensionDate" min="{{ $validityExtensionCurrentDate ? \Illuminate\Support\Carbon::parse($validityExtensionCurrentDate)->addDay()->toDateString() : now()->addDay()->toDateString() }}" required class="min-h-11 w-full rounded-xl border border-[#e4daca] bg-white px-3 py-2 text-sm">
                                @error('validityExtensionDate')<p role="alert" class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="validity-extension-reason" class="mb-1 block text-xs font-semibold text-[#35101a]">Reason (required for audit)</label>
                                <textarea id="validity-extension-reason" wire:model="validityExtensionReason" maxlength="1000" rows="3" required class="w-full rounded-xl border border-[#e4daca] bg-white px-3 py-2 text-sm"></textarea>
                                @error('validityExtensionReason')<p role="alert" class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        <div class="mt-5 flex justify-end gap-3 border-t border-[#eee7da] pt-4">
                            <button type="button" @click="validityExtensionOpen = false" class="min-h-11 cursor-pointer rounded-xl border border-[#d9b451] px-4 py-2.5 text-xs font-semibold text-[#5b1725] hover:bg-[#fff9e8]">Cancel</button>
                            <button type="submit" wire:loading.attr="disabled" class="min-h-11 cursor-pointer rounded-xl bg-[#800000] px-4 py-2.5 text-xs font-semibold text-white hover:bg-[#45111d] disabled:cursor-not-allowed disabled:opacity-60">
                                <span wire:loading.remove wire:target="extendVehicleRegistrationValidity">Extend validity</span>
                                <span wire:loading wire:target="extendVehicleRegistrationValidity">Saving...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </template>
        </div>
    @endif

<div x-show="showStatusConfirm" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-[#241a1d]/20 p-4 backdrop-blur-md">
  <div @click.stop class="w-full max-w-md rounded-2xl border border-[#e8dfce] bg-white p-6 shadow-2xl">
    <h3 class="text-lg font-semibold text-[#35101a]">Change vehicle status?</h3>
    <p class="mt-2 text-sm leading-6 text-[#766a6d]">
      Are you sure you want to set this vehicle to
      <strong class="text-[#800000]" x-text="statusTarget"></strong>?
    </p>
    <div class="mt-5 flex justify-end gap-3">
      <button type="button" wire:click="cancelStatusChange" @click="showStatusConfirm = false" class="cursor-pointer rounded-xl border border-[#d9b451] px-4 py-2.5 text-xs font-semibold text-[#5b1725] transition hover:bg-[#fff9e8]">Cancel</button>
      <button type="button" wire:click="confirmStatusChange" @click="showStatusConfirm = false" wire:loading.attr="disabled" class="cursor-pointer rounded-xl bg-[#800000] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#45111d] disabled:cursor-not-allowed disabled:opacity-60">Confirm change</button>
    </div>
  </div>
</div>

{{-- 8. REPORTS GENERATOR --}}
    @if ($activeTab === 'reports')
        <style>@media print { body * { visibility: hidden !important; } #reports-print-area, #reports-print-area * { visibility: visible !important; } #reports-print-area { position: absolute; inset: 0; width: 100%; padding: 1rem; border: 0; box-shadow: none; } .no-print { display: none !important; } }</style>
        <section id="reports-print-area" class="space-y-5 rounded-2xl border border-[#e8dfce] bg-white p-4 shadow-sm sm:p-6" aria-labelledby="reports-heading">
            <header>
                <h2 id="reports-heading" class="text-lg font-semibold tracking-tight text-[#35101a]">Administrative Reports</h2>
                <p class="mt-1 text-sm text-[#766a6d]">Choose a report, apply filters, preview matching records, then export the complete filtered result as CSV.</p>
            </header>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label for="report-type" class="mb-1 block text-sm font-medium text-[#35101a]">Report</label>
                    <select id="report-type" wire:model.live="reportType" class="min-h-11 w-full rounded-xl border border-[#e4daca] px-3 py-2 text-sm focus:border-[#800000] focus:outline-none focus:ring-2 focus:ring-[#d9b451]/40">
                        <option value="vehicle_registration">Vehicle Registration</option><option value="access_logs">Access Logs</option><option value="daily_gate_activity">Daily Gate Activity</option><option value="violations">Violations</option><option value="temporary_visitors">Temporary Visitors</option><option value="vehicle_expiration">Vehicle Expiration</option><option value="audit_trail">Audit Trail</option>
                    </select>
                </div>
                <div><label for="report-from" class="mb-1 block text-sm font-medium text-[#35101a]">From</label><input id="report-from" type="date" wire:model.live="reportFromDate" class="min-h-11 w-full rounded-xl border border-[#e4daca] px-3 py-2 text-sm focus:border-[#800000] focus:outline-none focus:ring-2 focus:ring-[#d9b451]/40"></div>
                <div><label for="report-to" class="mb-1 block text-sm font-medium text-[#35101a]">To</label><input id="report-to" type="date" wire:model.live="reportToDate" class="min-h-11 w-full rounded-xl border border-[#e4daca] px-3 py-2 text-sm focus:border-[#800000] focus:outline-none focus:ring-2 focus:ring-[#d9b451]/40"></div>
                <div>
                    <label for="report-status" class="mb-1 block text-sm font-medium text-[#35101a]">Status / direction</label>
                    <select id="report-status" wire:model.live="reportStatus" class="min-h-11 w-full rounded-xl border border-[#e4daca] px-3 py-2 text-sm focus:border-[#800000] focus:outline-none focus:ring-2 focus:ring-[#d9b451]/40">
                        <option value="ALL">All statuses</option>@foreach ($reportData['statuses'] as $status)<option value="{{ $status }}">{{ ucfirst(str_replace('_', ' ', $status)) }}</option>@endforeach
                    </select>
                </div>
                <div class="sm:col-span-2 lg:col-span-3"><label for="report-search" class="mb-1 block text-sm font-medium text-[#35101a]">Search this report</label><input id="report-search" type="search" wire:model.live.debounce.300ms="reportSearch" placeholder="Search the visible report columns" class="min-h-11 w-full rounded-xl border border-[#e4daca] px-3 py-2 text-sm focus:border-[#800000] focus:outline-none focus:ring-2 focus:ring-[#d9b451]/40"></div>
                <div class="flex items-end"><button type="button" wire:click="clearReportFilters" class="min-h-11 w-full cursor-pointer rounded-xl border border-[#d9b451] px-4 py-2 text-sm font-semibold text-[#5b1725] hover:bg-[#fff9e8]">Clear filters</button></div>
            </div>
            @error('reportFromDate')<p role="alert" class="text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            @if ($reportFromDate !== '' && $reportToDate !== '' && $reportFromDate > $reportToDate)<p role="alert" class="text-sm font-medium text-red-700">The start date must be on or before the end date.</p>@endif
            <div class="flex flex-col gap-3 rounded-xl bg-[#fbf8f1] p-4 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm text-[#5b1725]"><strong>{{ $reportData['title'] }}:</strong> {{ $reportData['count'] }} matching {{ $reportData['count'] === 1 ? 'record' : 'records' }}</p>
                <div class="flex flex-wrap gap-2">
                    <button type="button" onclick="window.print()" class="no-print min-h-11 cursor-pointer rounded-xl border border-[#d9b451] px-4 py-2 text-sm font-semibold text-[#5b1725] hover:bg-[#fff9e8]">Print / Save PDF</button>
                    <button type="button" wire:click="exportFilteredReport" wire:loading.attr="disabled" @disabled($reportData['count'] === 0 || ($reportFromDate !== '' && $reportToDate !== '' && $reportFromDate > $reportToDate)) class="no-print min-h-11 cursor-pointer rounded-xl bg-[#800000] px-4 py-2 text-sm font-semibold text-white hover:bg-[#45111d] disabled:cursor-not-allowed disabled:opacity-50">
                        <span wire:loading.remove wire:target="exportFilteredReport">Download CSV</span><span wire:loading wire:target="exportFilteredReport">Preparing...</span>
                    </button>
                </div>
            </div>
            @if ($reportData['count'] === 0)
                <div class="rounded-xl border border-dashed border-[#d9b451] p-8 text-center"><p class="font-semibold text-[#35101a]">No matching records</p><p class="mt-1 text-sm text-[#766a6d]">Try a different date range or status, or clear the filters.</p></div>
            @else
                <div class="overflow-x-auto rounded-xl border border-[#eee7da]">
                    <table class="min-w-full divide-y divide-[#eee7da] text-left text-sm">
                        <thead class="bg-[#fbf8f1] text-xs font-semibold uppercase text-[#766a6d]"><tr>@foreach ($reportData['columns'] as $column)<th scope="col" class="whitespace-nowrap px-4 py-3">{{ $column }}</th>@endforeach</tr></thead>
                        <tbody class="divide-y divide-[#eee7da]">@foreach (array_slice($reportData['rows'], 0, 50) as $row)<tr class="hover:bg-[#fbf8f1]/70">@foreach ($reportData['columns'] as $column)<td class="max-w-xs break-words px-4 py-3 text-[#3d3033]">{{ $row[$column] ?? '' }}</td>@endforeach</tr>@endforeach</tbody>
                    </table>
                </div>
                @if ($reportData['count'] > 50)<p class="text-xs text-[#766a6d]">Showing first 50 rows in preview. CSV includes all {{ $reportData['count'] }} matching rows.</p>@endif
            @endif
        </section>
    @endif

    {{-- 9. ACADEMIC CUTOFFS --}}
    @if ($activeTab === 'calendar')
        <div class="max-w-xl space-y-5 rounded-2xl border border-[#e8dfce] bg-white p-6 shadow-sm">
            <div>
                <h2 class="mt-0.5 text-lg font-semibold tracking-tight text-[#35101a]">Academic Validity Cutoffs (AY 2026-2027)</h2>
            </div>
            <div class="grid grid-cols-1 gap-4 text-xs sm:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium text-[#3d3033]">Student Semester Cutoff</label>
                    <input type="date" wire:model="semesterCutoff" class="w-full rounded-xl border border-[#e4daca] bg-white px-4 py-3 text-sm text-[#241a1d] outline-none transition hover:border-[#c8b47a] focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/15" />
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-[#3d3033]">Faculty / Staff School Year Cutoff</label>
                    <input type="date" wire:model="schoolYearCutoff" class="w-full rounded-xl border border-[#e4daca] bg-white px-4 py-3 text-sm text-[#241a1d] outline-none transition hover:border-[#c8b47a] focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/15" />
                </div>
            </div>
            <button type="button"
                    wire:click="saveCutoffs"
                    class="cursor-pointer rounded-xl bg-[#800000] px-5 py-3 text-xs font-semibold text-white shadow-md shadow-[#5b1725]/15 transition duration-200 hover:-translate-y-0.5 hover:bg-[#45111d] focus:outline-none focus:ring-4 focus:ring-[#d9b451]/30">
                Save Academic Cutoffs
            </button>
        </div>
    @endif

    {{-- 10. AUDIT TRAIL --}}
    @if ($activeTab === 'audit')
        <div class="overflow-hidden rounded-2xl border border-[#e8dfce] bg-white shadow-sm">
            <div class="border-b border-[#eee7da] px-6 py-4">
                <h2 class="mt-0.5 text-lg font-semibold tracking-tight text-[#35101a]">Immutable Administrative Audit Trail</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#eee7da] text-left text-xs">
                    <thead class="bg-[#fbf8f1] font-semibold uppercase tracking-wider text-[#766a6d]">
                        <tr>
                            <th class="px-5 py-3">Timestamp</th>
                            <th class="px-5 py-3">Admin</th>
                            <th class="px-5 py-3">Action</th>
                            <th class="px-5 py-3">Target</th>
                            <th class="px-5 py-3">Transition</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#eee7da]">
                        @foreach ($auditLogs as $audit)
                            <tr class="transition hover:bg-[#fbf8f1]/70">
                                <td class="px-5 py-3.5 text-[#766a6d]">{{ $audit['timestamp'] }}</td>
                                <td class="px-5 py-3.5 text-[#241a1d]">{{ $audit['admin'] }}</td>
                                <td class="px-5 py-3.5 font-semibold text-[#5b1725]">{{ $audit['action'] }}</td>
                                <td class="px-5 py-3.5 text-[#3d3033]">{{ $audit['target'] }}</td>
                                <td class="px-5 py-3.5 font-mono text-[#766a6d]">{{ $audit['transition'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if ($reviewingRenewalApplicationId)
        <template x-teleport="body">
        <div x-data="{ showApprovePrompt: false }" x-cloak class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-[#241a1d]/20 p-4 backdrop-blur-md sm:p-6" style="backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);">
            @php
                $renewal = \App\Models\VehicleRenewalApplication::with(['owner', 'vehicle', 'document'])->find($reviewingRenewalApplicationId);
            @endphp
            @if ($renewal)
                <div class="my-4 max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-3xl border border-[#e8dfce] bg-white p-6 shadow-2xl sm:p-8">
                    <div class="flex items-start justify-between border-b border-[#eee7da] pb-4">
                        <div><h3 class="text-xl font-semibold text-[#35101a]">Review Vehicle Renewal</h3><p class="mt-1 text-xs text-[#766a6d]">{{ $renewal->vehicle?->plate_number }}</p></div>
                        <button type="button" wire:click="closeRenewalReview" class="cursor-pointer text-xl text-[#766a6d]">&times;</button>
                    </div>
                    <dl class="mt-5 grid gap-4 text-sm sm:grid-cols-2">
                        <div><dt class="text-xs text-[#766a6d]">Owner</dt><dd class="mt-1 font-semibold">{{ $renewal->owner?->name }}</dd></div>
                        <div><dt class="text-xs text-[#766a6d]">Affiliation</dt><dd class="mt-1 font-semibold">{{ ucfirst($renewal->owner?->affiliation?->value ?? 'Not provided') }}</dd></div>
                        <div><dt class="text-xs text-[#766a6d]">Renewal reason</dt><dd class="mt-1 font-semibold">{{ $renewal->renewal_reason === \App\Enums\RenewalReason::AcademicCutoff ? 'Academic Cutoff' : 'OR Expiration' }}</dd></div>
                        <div><dt class="text-xs text-[#766a6d]">Submitted</dt><dd class="mt-1 font-semibold">{{ $renewal->created_at?->format('M d, Y h:i A') }}</dd></div>
                    </dl>
                    @if ($renewal->document)
                        <a href="{{ route('renewal.documents.view', $renewal->document) }}" target="_blank" rel="noopener" class="mt-5 block rounded-xl border border-[#d9b451] bg-[#fff9e8] px-4 py-3 text-sm font-semibold text-[#5b1725] hover:bg-[#f3ead3]">Open submitted document: {{ $renewal->document->file_name }}</a>
                    @endif
                    @if ($renewal->status === \App\Enums\RenewalStatus::Pending)
                        @if ($renewal->renewal_reason === \App\Enums\RenewalReason::OrExpiration)
                            <label class="mt-5 block text-xs font-semibold text-[#35101a]">New OR expiration date
                                <input type="date" wire:model="renewalOrExpiry" class="mt-1 w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm">
                            </label>
                            @error('renewalOrExpiry')<p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p>@enderror
                        @endif
                        <label class="mt-5 block text-xs font-semibold text-[#35101a]">Administrator remarks
                            <textarea wire:model="renewalRemarks" rows="3" placeholder="Optional approval remarks or required rejection reason" class="mt-1 w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm"></textarea>
                        </label>
                        @error('renewalRemarks')<p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p>@enderror
                        <div class="mt-6 flex justify-end gap-3 border-t border-[#eee7da] pt-5">
                            <button type="button" wire:click="closeRenewalReview" class="cursor-pointer rounded-xl border border-[#d9b451] px-4 py-2.5 text-xs font-semibold text-[#5b1725]">Cancel</button>
                            <button type="button" wire:click="declineRenewal({{ $renewal->id }})" wire:loading.attr="disabled" class="cursor-pointer rounded-xl bg-red-700 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-red-800">Decline</button>
                            <button type="button" @click="showApprovePrompt = true" wire:loading.attr="disabled" class="cursor-pointer rounded-xl bg-emerald-700 px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-emerald-800">Approve</button>
                        </div>
                        <template x-teleport="body">
                        <div x-show="showApprovePrompt" x-cloak x-transition.opacity class="fixed inset-0 z-[100] flex items-center justify-center bg-[#241a1d]/35 p-4 backdrop-blur-md" style="backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);">
                            <div @click.stop class="w-full max-w-md rounded-2xl border border-[#e8dfce] bg-white p-7 shadow-2xl sm:p-8">
                                <h4 class="text-lg font-semibold text-[#35101a]">Approve this renewal?</h4>
                                <p class="mt-2 text-sm leading-6 text-[#766a6d]">This will approve the renewal for {{ $renewal->vehicle?->plate_number }} and update its registration eligibility.</p>
                                <div class="mt-5 flex justify-end gap-3">
                                    <button type="button" @click="showApprovePrompt = false" class="cursor-pointer rounded-xl border border-[#d9b451] px-4 py-2.5 text-xs font-semibold text-[#5b1725]">Go back</button>
                                    <button type="button" wire:click="approveRenewal({{ $renewal->id }})" @click="showApprovePrompt = false" wire:loading.attr="disabled" class="cursor-pointer rounded-xl bg-emerald-700 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-emerald-800">Yes, approve renewal</button>
                                </div>
                            </div>
                        </div>
                        </template>
                    @else
                        <div class="mt-5 rounded-xl bg-[#fbf8f1] p-4 text-sm">
                            <p><span class="font-semibold">Status:</span> {{ ucfirst($renewal->status->value) }}</p>
                            <p class="mt-2"><span class="font-semibold">Administrator remarks:</span> {{ $renewal->remarks ?: 'No remarks recorded.' }}</p>
                        </div>
                        <div class="mt-6 flex justify-end border-t border-[#eee7da] pt-5">
                            <button type="button" wire:click="closeRenewalReview" class="cursor-pointer rounded-xl border border-[#d9b451] px-4 py-2.5 text-xs font-semibold text-[#5b1725]">Close</button>
                        </div>
                    @endif
                </div>
            @endif
        </div>
        </template>
    @endif

    {{-- Manual Credential Verification Modal --}}
@php
    $reviewingRenewal = $this->reviewingRenewal;
@endphp
@if (in_array($activeTab, ['overview', 'approvals', 'account-approvals', 'vehicle-approvals', 'renewal-applications'], true) && $this->reviewingRecord !== null)
        <template x-teleport="body">
 <div x-data="{ showDeclinePrompt: false, showApprovePrompt: false }"
      x-show="['overview', 'approvals', 'account-approvals', 'vehicle-approvals', 'renewal-applications'].includes(activeSection)"
      x-cloak
      class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto overscroll-contain bg-[#241a1d]/20 p-4 backdrop-blur-md sm:p-6"
      style="backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);">
        <div class="my-4 max-h-[90vh] w-full max-w-5xl space-y-6 overflow-y-auto rounded-3xl border border-[#e8dfce] bg-white p-6 text-[#241a1d] shadow-2xl sm:my-8 sm:p-8 lg:p-10" style="border-radius: 1.5rem;">
                    <div class="flex items-start justify-between border-b border-[#eee7da] pb-4">
                        <div>
                            <h3 class="mt-1 text-xl font-semibold tracking-tight text-[#35101a]">
                            {{ $reviewingRenewalId !== null ? 'Review Renewal - ' : 'Verify Registration - ' }}{{ data_get($this->reviewingRecord, 'plate_number', '') }}
                            </h3>
                        </div>
                        <button type="button" wire:click="closeVerificationModal" class="cursor-pointer rounded-lg p-1 text-lg leading-none text-[#766a6d] transition hover:bg-[#fbf8f1] hover:text-[#35101a]">&times;</button>
                    </div>

                    <div class="space-y-4 text-sm text-[#3d3033]">
                        @if ($approvalError)
                            <p class="rounded-xl border border-red-200 bg-red-50 p-3 text-xs font-semibold text-red-700">{{ $approvalError }}</p>
                        @endif
                        @if ($activeTab === 'account-approvals')
                            @php
                                $reviewOwner = $this->reviewingVehicle?->driver;
                                $reviewVehicle = $this->reviewingVehicle;
                                $ownerPhoto = $reviewOwner?->documents
                                    ?->where('document_type', 'driver_photo')
                                    ->sortByDesc('created_at')
                                    ->first();
                            @endphp
                            <div class="grid gap-4 md:grid-cols-2">
                                <section class="rounded-xl border border-[#e8dfce] bg-[#fbf8f1] p-4">
                                    <h4 class="text-sm font-semibold text-[#35101a]">Vehicle owner information</h4>
                                    <div class="mt-3 grid grid-cols-[minmax(0,1fr)_112px] gap-3">
                                        <dl class="space-y-3 text-xs">
                                            <div>
                                                <dt class="text-[#766a6d]">Full name</dt>
                                                <dd class="mt-0.5 font-semibold text-[#35101a]">{{ $reviewOwner?->name ?: data_get($this->reviewingRecord, 'owner_name', 'Not provided') }}</dd>
                                            </div>
                                            <div>
                                                <dt class="text-[#766a6d]">Email</dt>
                                                <dd class="mt-0.5 break-all font-semibold text-[#35101a]">{{ $reviewOwner?->email ?: data_get($this->reviewingRecord, 'email', 'Not provided') }}</dd>
                                            </div>
                                            <div>
                                                <dt class="text-[#766a6d]">Affiliation</dt>
                                                <dd class="mt-0.5 font-semibold capitalize text-[#35101a]">{{ $reviewOwner?->affiliation?->value ?? 'Not provided' }}</dd>
                                            </div>
                                            <div>
                                                <dt class="text-[#766a6d]">{{ ucfirst($reviewOwner?->affiliation?->value ?? 'University') }} ID</dt>
                                                <dd class="mt-0.5 font-semibold text-[#35101a]">{{ $reviewOwner?->id_number ?: 'Not provided' }}</dd>
                                            </div>
                                        </dl>
                                        <figure>
                                            <figcaption class="mb-1 text-[10px] font-medium text-[#766a6d]">Owner ID photo</figcaption>
                                            @if ($ownerPhoto && str_starts_with((string) $ownerPhoto->mime_type, 'image/'))
                                                <a href="{{ route('admin.documents.view', $ownerPhoto->id) }}" target="_blank" rel="noopener" class="block overflow-hidden rounded-2xl border border-[#e8dfce] bg-white shadow-sm ring-2 ring-[#d9b451]/60" aria-label="Open owner ID photo">
                                                    <img src="{{ route('admin.documents.view', $ownerPhoto->id) }}" alt="Uploaded ID photo of {{ $reviewOwner?->name ?? 'the vehicle owner' }}" class="aspect-square w-28 object-contain">
                                                </a>
                                            @else
                                                <div class="flex aspect-square w-28 items-center justify-center rounded-lg border border-dashed border-[#d9b451] bg-white px-2 text-center text-[10px] text-[#766a6d]">No photo available</div>
                                            @endif
                                        </figure>
                                    </div>
                                </section>
                                <section class="rounded-xl border border-[#e8dfce] bg-[#fbf8f1] p-4">
                                    <h4 class="text-sm font-semibold text-[#35101a]">Vehicle information</h4>
                                    <dl class="mt-3 space-y-3 text-xs">
                                        <div>
                                            <dt class="text-[#766a6d]">Plate number</dt>
                                            <dd class="mt-0.5 font-semibold text-[#35101a]">{{ $reviewVehicle?->plate_number ?: 'Not provided' }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-[#766a6d]">Vehicle type</dt>
                                            <dd class="mt-0.5 font-semibold text-[#35101a]">{{ $reviewVehicle?->vehicle_type ?: 'Not provided' }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-[#766a6d]">Make and model</dt>
                                            <dd class="mt-0.5 font-semibold text-[#35101a]">{{ trim(($reviewVehicle?->make ?? '').' '.($reviewVehicle?->model ?? '')) ?: 'Not provided' }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-[#766a6d]">Color</dt>
                                            <dd class="mt-0.5 font-semibold text-[#35101a]">{{ $reviewVehicle?->color ?: 'Not provided' }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-[#766a6d]">OR/CR expiration date</dt>
                                            <dd class="mt-0.5 font-semibold text-[#35101a]">{{ $reviewVehicle?->or_expiry_date?->format('M d, Y') ?? 'Not provided' }}</dd>
                                        </div>
                                    </dl>
                                </section>
                            </div>
                        @else
                            <div class="space-y-2.5">
                                <p><strong class="font-semibold text-[#35101a]">Registered Owner:</strong> {{ data_get($this->reviewingRecord, 'owner_name', '') }} ({{ data_get($this->reviewingRecord, 'role', '') }})</p>
                                @if ($this->reviewingVehicle?->driver)
                                    <p><strong class="font-semibold text-[#35101a]">{{ ucfirst($this->reviewingVehicle->driver->affiliation?->value ?? 'University') }} ID:</strong> {{ $this->reviewingVehicle->driver->id_number ?: 'Not provided' }}</p>
                                @endif
                                <p><strong class="font-semibold text-[#35101a]">Vehicle Type:</strong> {{ data_get($this->reviewingRecord, 'vehicle_type', '') }}</p>
                            </div>
                        @endif
                    @if ($reviewingRenewal)
                        <p><strong class="font-semibold text-[#35101a]">Submitted OR Number:</strong> {{ $reviewingRenewal->or_number }}</p>
                        @error('reviewingRenewalId')
                            <p role="alert" class="rounded-xl border border-red-200 bg-red-50 p-3 text-xs font-semibold text-red-800">{{ $message }}</p>
                        @enderror
                    @endif
                    @if ($activeTab !== 'account-approvals')
                    <div>
                        <label for="reviewing-or-expiry" class="font-semibold text-[#35101a]">Owner-submitted OR/CR expiration date (verify against document):</label>
                        <input id="reviewing-or-expiry" type="date" wire:model="reviewingOrExpiry" disabled class="mt-2 block w-full rounded-xl border border-[#e4daca] bg-[#fbf8f1] px-3 py-2.5 text-sm text-[#241a1d]">
                        @error('reviewingOrExpiry')
                            <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p>
                        @enderror
                    </div>
                    @endif
                    @if ($reviewingRenewalId !== null)
                        <p class="rounded-xl border border-sky-200 bg-sky-50 p-3.5 text-xs leading-5 text-sky-900">Approving this renewal updates the vehicle's expiry dates and validity period. Its existing QR code will remain unchanged.</p>
                    @endif
                        <p class="rounded-xl border border-[#e7d7ad] bg-[#fff9e8] p-3.5 text-xs leading-5 text-[#5b1725]">
                            Confirm that the LTO Driver's License (front &amp; back) restriction code matches the vehicle type and that OR/CR and COR/Employee ID are valid.
                        </p>
                    </div>

                    @php
                        $documentTypeLabels = [
                            'or_cr' => 'Vehicle OR/CR',
                            'university_id' => 'Owner university ID',
                            'student_id' => 'Owner student ID / student number proof',
                            'driver_photo' => 'Owner 2×2 identification photo',
                            'driver_license' => 'Owner driver’s license',
                            'valid_id' => 'Owner valid ID',
                            'renewal_cor' => 'Renewal Certificate of Registration (COR)',
                            'renewal_employee_id' => 'Renewal employee ID',
                            'renewal_or' => 'Renewal Official Receipt (OR)',
                        ];
                        $documentGroups = $activeTab === 'account-approvals'
                            ? [
                                [
                                    'title' => 'Owner one-time documents',
                                    'description' => 'Identity documents submitted for the account and reused for future vehicle applications.',
                                    'documents' => $this->reviewingVehicle?->driver?->documents ?? collect(),
                                ],
                                [
                                    'title' => 'Vehicle registration documents',
                                    'description' => 'Documents submitted specifically for this vehicle.',
                                    'documents' => $this->reviewingVehicle?->documents ?? collect(),
                                ],
                            ]
                            : [[
                                'title' => $reviewingRenewalId !== null ? 'Renewal OR/CR document' : 'Vehicle registration documents',
                                'description' => $reviewingRenewalId !== null
                                    ? 'Document submitted for this renewal request.'
                                    : 'Documents submitted for this vehicle.',
                                'documents' => $this->reviewingDocuments,
                            ]];
                    @endphp
                    <div class="space-y-5 border-t border-[#eee7da] pt-4">
                        @foreach ($documentGroups as $documentGroup)
                            <section>
                                <div>
                                    <h4 class="text-sm font-semibold text-[#35101a]">{{ $documentGroup['title'] }}</h4>
                                    <p class="mt-1 text-xs text-[#766a6d]">{{ $documentGroup['description'] }}</p>
                                </div>
                                @if ($documentGroup['documents']->isEmpty())
                                    <p class="mt-3 rounded-xl border border-dashed border-[#d9b451] bg-[#fff9e8] p-4 text-sm text-[#766a6d]">No documents were uploaded in this category.</p>
                                @else
                                    <div class="mt-3 grid gap-4 sm:grid-cols-2">
                                        @foreach ($documentGroup['documents'] as $document)
                                            @php
                                                $documentUrl = route('admin.documents.view', $document->id);
                                                $isImage = str_starts_with((string) $document->mime_type, 'image/');
                                                $documentLabel = $documentTypeLabels[$document->document_type]
                                                    ?? \Illuminate\Support\Str::headline($document->document_type);
                                            @endphp

                                            <article class="overflow-hidden rounded-xl border border-[#e8dfce] bg-[#fbf8f1]">
                                                <div class="border-b border-[#eee7da] px-3 py-2.5">
                                                    <p class="text-xs font-semibold text-[#35101a]">{{ $documentLabel }}</p>
                                                </div>
                                                <a href="{{ $documentUrl }}" target="_blank" rel="noopener" class="{{ $isImage ? 'block' : 'hidden' }}">
                                                    <img src="{{ $documentUrl }}" alt="Preview: {{ $documentLabel }}" class="h-40 w-full bg-white p-2 object-contain">
                                                </a>
                                                <div class="{{ $isImage ? 'hidden' : 'flex' }} h-40 items-center justify-center bg-[#fff9e8] text-sm font-semibold text-[#800000]">
                                                    {{ strtoupper(pathinfo($document->file_name, PATHINFO_EXTENSION) ?: 'FILE') }} document
                                                </div>

                                                <div class="space-y-1 p-3">
                                                    <p class="truncate text-xs text-[#766a6d]" title="{{ $document->file_name }}">{{ $document->file_name }}</p>
                                                    <a href="{{ $documentUrl }}" target="_blank" rel="noopener" class="inline-block pt-1 text-xs font-semibold text-[#800000] underline hover:text-[#45111d]">Open document</a>
                                                </div>
                                            </article>
                                        @endforeach
                                    </div>
                                @endif
                            </section>
                        @endforeach
                    </div>

                <div class="flex justify-end gap-3 border-t border-[#eee7da] pt-4">
                        <button type="button"
                                wire:click="closeVerificationModal"
                                class="cursor-pointer rounded-xl border border-[#d9b451] px-4 py-2.5 text-xs font-semibold text-[#5b1725] transition hover:bg-[#fff9e8]">
                            Cancel
                        </button>
                        <button type="button"
                                @click="showDeclinePrompt = true"
                                wire:loading.attr="disabled"
                                class="cursor-pointer rounded-xl bg-red-700 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-red-800 disabled:cursor-not-allowed disabled:opacity-60">
                            Decline
                        </button>
                        <button type="button"
                                @click="showApprovePrompt = true"
                                wire:loading.attr="disabled"
                                class="cursor-pointer rounded-xl bg-emerald-700 px-5 py-2.5 text-xs font-semibold text-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:bg-emerald-800 focus:outline-none focus:ring-4 focus:ring-emerald-200">
                            {{ $reviewingRenewal ? 'Approve Renewal' : ($activeTab === 'account-approvals' ? 'Approve Account & Vehicle' : 'Approve Vehicle') }}
                        </button>
                    </div>

                    <template x-teleport="body">
                    <div x-show="showApprovePrompt" x-cloak x-transition.opacity class="fixed inset-0 z-[100] flex items-center justify-center bg-[#241a1d]/35 p-4 backdrop-blur-md" style="backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);">
                        <div @click.stop class="w-full max-w-lg rounded-2xl border border-[#e8dfce] bg-white p-7 shadow-2xl sm:p-8">
                            <h4 class="text-lg font-semibold text-[#35101a]">Are you sure you want to approve?</h4>
                            <p class="mt-2 text-sm leading-6 text-[#766a6d]">
                                @if ($reviewingRenewal)
                                    This will approve the renewal for {{ data_get($this->reviewingRecord, 'plate_number', 'this vehicle') }} and update its registration eligibility.
                                @elseif ($activeTab === 'account-approvals')
                                    This will activate the applicant's account and approve {{ data_get($this->reviewingRecord, 'plate_number', 'this vehicle') }} for campus access.
                                @else
                                    This will approve {{ data_get($this->reviewingRecord, 'plate_number', 'this vehicle') }} and activate its campus access.
                                @endif
                            </p>
                            <div class="mt-5 flex justify-end gap-3">
                                <button type="button" @click="showApprovePrompt = false" class="cursor-pointer rounded-xl border border-[#d9b451] px-4 py-2.5 text-xs font-semibold text-[#5b1725] transition hover:bg-[#fff9e8]">Go back</button>
                                <button type="button"
                                        wire:click="approveRegistration({{ data_get($this->reviewingRecord, 'id', 0) }})"
                                        @click="showApprovePrompt = false"
                                        wire:loading.attr="disabled"
                                        class="cursor-pointer rounded-xl bg-emerald-700 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-emerald-800 disabled:cursor-not-allowed disabled:opacity-60">
                                    Yes, approve
                                </button>
                            </div>
                        </div>
                    </div>
                    </template>

                    <template x-teleport="body">
                    <div x-show="showDeclinePrompt" x-cloak x-transition.opacity class="fixed inset-0 z-[100] flex items-center justify-center bg-[#241a1d]/25 p-4 backdrop-blur-md" style="backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);">
                        <div @click.stop class="w-full max-w-lg rounded-2xl border border-[#e8dfce] bg-white p-7 shadow-2xl sm:p-8">
                            <h4 class="mt-1 text-lg font-semibold text-[#35101a]">Provide a decline message</h4>
                            <p class="mt-1 text-xs leading-5 text-[#766a6d]">Explain what the applicant needs to correct before submitting again.</p>
                            <textarea id="rejection-reason" wire:model="rejectionReason" rows="4" placeholder="Example: Please upload a clearer copy of the OR/CR." class="mt-4 w-full rounded-xl border border-[#d9b451] bg-white px-3 py-2.5 text-sm text-[#35101a] outline-none transition focus:border-[#800000] focus:ring-2 focus:ring-[#d9b451]/30"></textarea>
                            @error('rejectionReason') <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p> @enderror
                            <div class="mt-4 flex justify-end gap-3">
                                <button type="button" @click="showDeclinePrompt = false" class="cursor-pointer rounded-xl border border-[#d9b451] px-4 py-2.5 text-xs font-semibold text-[#5b1725] transition hover:bg-[#fff9e8]">Cancel</button>
                                <button type="button" wire:click="declineRegistration({{ data_get($this->reviewingRecord, 'id', 0) }})" wire:loading.attr="disabled" class="cursor-pointer rounded-xl bg-red-700 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-red-800 disabled:cursor-not-allowed disabled:opacity-60">Confirm decline</button>
                            </div>
                        </div>
                    </div>
                    </template>

                </div>
            </div>
    </template>
    @endif
</div>



















