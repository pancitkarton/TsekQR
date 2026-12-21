<x-layouts.admin dashboard-type="security" title="TsekQR - Security Dashboard">
    @php $user = auth()->user(); $profilePhoto = $user->documents()->where('document_type', 'driver_photo')->latest('created_at')->first(); $todayLogs = auth()->user()->accessLogsAsOfficer()->whereDate('scanned_at', today())->get();
        $recentLogs = auth()->user()->accessLogsAsOfficer()->with(['vehicle', 'driver', 'temporaryVisitor'])->latest('scanned_at')->take(5)->get();
        $entriesToday = $todayLogs->where('event_type', \App\Enums\AccessEventType::Entry)->count();
        $exitsToday = $todayLogs->where('event_type', \App\Enums\AccessEventType::Exit)->count();
        $allowedToday = $todayLogs->filter->isAllowed()->count();
        $deniedToday = $todayLogs->filter->isDenied()->count();
    @endphp

    <div class="space-y-6">
        <section x-show="activeSection === 'overview'" x-cloak class="space-y-6">
            <div><h2 class="text-2xl font-semibold tracking-tight text-[#35101a]">Welcome, {{ auth()->user()->name }}!</h2><p class="mt-1 text-sm text-[#766a6d]">Monitor vehicle movement and review your security activity.</p></div>
            <div class="security-kpis grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([['Entries today', $entriesToday, 'text-[#800000]'], ['Exits today', $exitsToday, 'text-sky-700'], ['Allowed today', $allowedToday, 'text-emerald-700'], ['Denied today', $deniedToday, 'text-rose-700']] as [$label, $value, $color])<article class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm"><p class="text-xs text-[#766a6d]">{{ $label }}</p><p class="mt-2 text-3xl font-semibold {{ $color }}">{{ $value }}</p></article>@endforeach
            </div>
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                <section class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm">
                    <h3 class="font-semibold text-[#35101a]">Quick action</h3>
                    <p class="mt-2 text-sm text-[#766a6d]">
                        Search a registered vehicle by plate number or scan a vehicle QR code.
                    </p>git add resources/views/security-dashboard/index.blade.php

                    <div class="mt-4 rounded-xl border border-[#eee7da] p-4">
                        <p class="mb-3 text-xs font-semibold text-[#35101a]">
                            Search Plate Number
                        </p>
                        <livewire:plate-search :navigate-to-scanner="true" />
                    </div>

                    <button type="button" @click="activeSection = 'scan'" class="mt-4 w-full cursor-pointer rounded-xl bg-[#800000] px-4 py-3 text-sm font-semibold text-white">
                        Scan QR code
                    </button>
                </section>

                <livewire:today-violation-reports wire:key="today-violation-reports" />
            </div>
            <section class="overflow-hidden rounded-2xl border border-[#e8dfce] bg-white shadow-sm"><div class="border-b border-[#eee7da] px-5 py-4"><h3 class="font-semibold text-[#35101a]">Recent vehicle activity</h3></div><div class="overflow-x-auto"><table class="min-w-full text-left text-xs"><thead class="bg-[#fbf8f1] text-[10px] uppercase tracking-wider text-[#766a6d]"><tr><th class="px-5 py-3">Time</th><th class="px-5 py-3">Plate</th><th class="px-5 py-3">Driver/Owner</th><th class="px-5 py-3">Result</th></tr></thead><tbody class="divide-y divide-[#eee7da]">@forelse ($recentLogs as $log)<tr><td class="px-5 py-3.5">{{ $log->scanned_at?->format('M d, h:i A') }}</td><td class="px-5 py-3.5 font-semibold">{{ $log->vehicle?->plate_number ?? $log->temporaryVisitor?->vehicle_plate ?? '-' }}</td><td class="px-5 py-3.5">{{ $log->driver?->name ?? $log->temporaryVisitor?->owner_name ?? 'Temporary vehicle owner' }}</td><td class="px-5 py-3.5">{{ ucfirst($log->verification_outcome?->value ?? '-') }}</td></tr>@empty<tr><td colspan="4" class="px-5 py-8 text-center text-[#766a6d]">No scans have been recorded yet.</td></tr>@endforelse</tbody></table></div></section>
        </section>

        <section x-show="activeSection === 'scan'" x-cloak class="space-y-5"><div><h2 class="text-2xl font-semibold tracking-tight text-[#35101a]">Scan Vehicle QR</h2><p class="mt-1 text-sm text-[#766a6d]">Scan a registered vehicle or temporary vehicle pass, review the details, then record movement.</p></div><livewire:gate-scanner /></section>

        <section x-show="activeSection === 'visitors'" x-cloak class="space-y-5"><div><h2 class="text-2xl font-semibold tracking-tight text-[#35101a]">Temporary Vehicle Passes</h2><p class="mt-1 text-sm text-[#766a6d]">Issue a time-limited QR pass for a vehicle owner.</p></div><livewire:temporary-visitor-pass /></section>

        <section x-show="activeSection === 'activity'" x-cloak><livewire:security-activity-logs /></section>

        <section x-show="activeSection === 'violations'" x-cloak><livewire:security-violation-report /></section>

        <section x-show="activeSection === 'profile'" x-cloak class="space-y-5">
    <div>
        <h2 class="text-2xl font-semibold tracking-tight text-[#35101a]">My Profile</h2>
        <p class="mt-1 text-sm text-[#766a6d]">Your account information.</p>
    </div>
    <div class="max-w-2xl rounded-2xl border border-[#e8dfce] bg-white p-6 shadow-sm">
        <div class="flex items-center gap-4 border-b border-[#eee7da] pb-5">
            <img src="{{ $profilePhoto ? route('security.documents.view', $profilePhoto) : asset('images/pfp.jpg') }}" alt="Profile photo" class="h-16 w-16 rounded-2xl object-cover shadow-sm">
            <div>
                <h3 class="font-semibold text-[#35101a]">{{ $user->name }}</h3>
                <p class="mt-1 text-xs text-[#766a6d]">Security Personnel</p>
            </div>
        </div>
        <dl class="grid gap-4 py-5 sm:grid-cols-2">
            <div><dt class="text-[10px] font-semibold uppercase tracking-wide text-[#766a6d]">Email</dt><dd class="mt-1 text-sm text-[#35101a]">{{ $user->email }}</dd></div>
            <div><dt class="text-[10px] font-semibold uppercase tracking-wide text-[#766a6d]">Affiliation</dt><dd class="mt-1 text-sm text-[#35101a]">{{ ucfirst($user->affiliation?->value ?? 'Not provided') }}</dd></div>
            <div><dt class="text-[10px] font-semibold uppercase tracking-wide text-[#766a6d]">ID number</dt><dd class="mt-1 text-sm text-[#35101a]">{{ $user->id_number ?: 'Not provided' }}</dd></div>
            <div><dt class="text-[10px] font-semibold uppercase tracking-wide text-[#766a6d]">Account status</dt><dd class="mt-1 text-sm text-emerald-700">{{ ucfirst($user->account_status?->value ?? 'active') }}</dd></div>
        </dl>
    </div>
</section>
</div>
</x-layouts.admin>


