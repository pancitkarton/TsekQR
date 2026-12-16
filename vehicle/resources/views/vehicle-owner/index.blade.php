<x-layouts.admin dashboard-type="owner" title="TsekQR - Vehicle Owner Dashboard">
    @php
        $user = auth()->user();
        $vehicles = $user->drivenVehicles()->with('documents')->withCount('documents')->latest('created_at')->get();
        $uploadedDocuments = \App\Models\Document::query()->where('uploaded_by_user_id', $user->id)->get();
        $documents = $vehicles->flatMap(fn ($vehicle) => $vehicle->documents)->concat($user->documents()->get())->concat($uploadedDocuments)->unique('id')->sortByDesc('created_at');
        $profilePhoto = $user->documents()->where('document_type', 'driver_photo')->latest('created_at')->first() ?? $uploadedDocuments->where('document_type', 'driver_photo')->sortByDesc('created_at')->first();
        $accessLogs = $user->accessLogsAsDriver()->with('vehicle')->latest('scanned_at')->take(50)->get();
        $activeVehicles = $vehicles->filter(fn ($vehicle) => $vehicle->isActive());
        $approvedVehicles = $vehicles->filter(fn ($vehicle) => $vehicle->isApproved());
    @endphp

    <div class="space-y-6">
        <section x-show="activeSection === 'overview'" x-cloak x-transition.opacity.duration.200ms class="space-y-6">
            <div><h2 class="text-2xl font-semibold tracking-tight text-[#35101a]">Welcome, {{ $user->name }}!</h2><p class="mt-1 text-sm text-[#766a6d]">A quick look at your registered vehicles and campus access.</p></div>
            <div class="owner-kpis grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4"><article class="rounded-2xl border bg-white p-5 shadow-sm"><p class="text-xs text-[#766a6d]">Registered vehicles</p><p class="mt-2 text-3xl font-semibold text-[#35101a]">{{ $vehicles->count() }}</p></article><article class="rounded-2xl border bg-white p-5 shadow-sm"><p class="text-xs text-[#766a6d]">Active vehicles</p><p class="mt-2 text-3xl font-semibold text-emerald-700">{{ $activeVehicles->count() }}</p></article><article class="rounded-2xl border bg-white p-5 shadow-sm"><p class="text-xs text-[#766a6d]">Recorded movements</p><p class="mt-2 text-3xl font-semibold text-sky-700">{{ $accessLogs->count() }}</p></article><article class="rounded-2xl border bg-white p-5 shadow-sm"><p class="text-xs text-[#766a6d]">Pending review</p><p class="mt-2 text-3xl font-semibold text-amber-700">{{ $vehicles->where('registration_status', \App\Enums\RegistrationStatus::Pending)->count() }}</p></article></div>
            <section class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm"><div class="flex items-center justify-between"><div><h3 class="font-semibold text-[#35101a]">My vehicles</h3><p class="mt-1 text-xs text-[#766a6d]">Live vehicle records linked to your account</p></div><button type="button" @click="activeSection = 'vehicle'" class="cursor-pointer text-xs font-semibold text-[#800000] hover:underline">View details</button></div><div class="mt-4 grid gap-4 md:grid-cols-2">@forelse ($vehicles as $vehicle)<article class="rounded-xl border border-[#eee7da] bg-[#fbf8f1] p-4 transition hover:-translate-y-0.5 hover:border-[#d9b451]"><div class="flex items-start justify-between gap-3"><div><p class="text-xs text-[#766a6d]">{{ $vehicle->vehicle_type }}</p><h4 class="mt-1 text-lg font-semibold text-[#35101a]">{{ $vehicle->plate_number }}</h4></div><span class="rounded-full px-2.5 py-1 text-[10px] font-semibold {{ $vehicle->isActive() ? 'bg-emerald-50 text-emerald-800' : ($vehicle->isPending() ? 'bg-[#fff9e8] text-[#8b6b22]' : 'bg-gray-100 text-gray-600') }}">{{ ucfirst($vehicle->status?->value ?? 'inactive') }}</span></div><dl class="mt-4 grid grid-cols-2 gap-3 text-xs"><div><dt class="text-[#766a6d]">Make and model</dt><dd class="mt-1 font-semibold text-[#35101a]">{{ $vehicle->make }} {{ $vehicle->model }}</dd></div><div><dt class="text-[#766a6d]">Color</dt><dd class="mt-1 font-semibold text-[#35101a]">{{ $vehicle->color }}</dd></div></dl></article>@empty<p class="rounded-xl bg-[#fbf8f1] p-4 text-sm text-[#766a6d]">No vehicles are currently linked to your account.</p>@endforelse</div></section>
            <section class="grid gap-4 lg:grid-cols-2"><article class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm"><h3 class="mt-1 font-semibold text-[#35101a]">Account standing</h3><p class="mt-3 text-sm text-[#766a6d]">{{ ucfirst($user->account_status?->value ?? 'pending') }}</p></article><article class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm"><h3 class="mt-1 font-semibold text-[#35101a]">Registration updates</h3><p class="mt-3 text-sm text-[#766a6d]">{{ $vehicles->where('registration_status', \App\Enums\RegistrationStatus::Pending)->count() > 0 ? 'Your vehicle registration is still awaiting review.' : ($approvedVehicles->isNotEmpty() ? 'Your approved vehicle is eligible for campus access.' : 'No new registration notices.') }}</p></article></section>
        </section>

        <section x-show="activeSection === 'vehicle'" x-cloak x-transition.opacity.duration.200ms class="space-y-5"><div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between"><div><h2 class="text-2xl font-semibold tracking-tight text-[#35101a]">My Vehicles &amp; QR Codes</h2><p class="mt-1 text-sm text-[#766a6d]">View your approved vehicle details and scan-ready QR code.</p></div><a href="{{ url('/signup') }}" class="inline-flex cursor-pointer items-center justify-center rounded-xl bg-[#800000] px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-[#5b1725] focus:outline-none focus:ring-4 focus:ring-[#d9b451]/30">Register New Vehicle</a></div><div class="grid gap-6 xl:grid-cols-2">@forelse ($vehicles as $vehicle)<article class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm sm:p-6"><div class="flex items-start justify-between"><div><h3 class="mt-2 text-xl font-semibold text-[#35101a]">{{ $vehicle->plate_number }}</h3></div><span class="rounded-full px-2.5 py-1 text-[10px] font-semibold {{ $vehicle->isApproved() ? 'bg-emerald-50 text-emerald-800' : ($vehicle->isPending() ? 'bg-[#fff9e8] text-[#8b6b22]' : 'bg-rose-50 text-rose-700') }}">{{ ucfirst($vehicle->registration_status?->value ?? 'pending') }}</span></div><dl class="mt-5 grid gap-4 border-t border-[#eee7da] pt-5 sm:grid-cols-2"><div><dt class="text-[10px] font-semibold uppercase text-[#766a6d]">Make and model</dt><dd class="mt-1 text-sm">{{ $vehicle->make }} {{ $vehicle->model }}</dd></div><div><dt class="text-[10px] font-semibold uppercase text-[#766a6d]">Vehicle type</dt><dd class="mt-1 text-sm">{{ $vehicle->vehicle_type }}</dd></div><div><dt class="text-[10px] font-semibold uppercase text-[#766a6d]">Color</dt><dd class="mt-1 text-sm">{{ $vehicle->color }}</dd></div><div><dt class="text-[10px] font-semibold uppercase text-[#766a6d]">Documents</dt><dd class="mt-1 text-sm">{{ $vehicle->documents_count }} uploaded</dd></div></dl>@if ($vehicle->documents->isNotEmpty())<div class="mt-4 border-t border-[#eee7da] pt-4"><p class="text-xs font-semibold text-[#35101a]">Uploaded documents</p><ul class="mt-2 space-y-1">@foreach ($vehicle->documents as $document)<li><a href="{{ route('vehicle-owner.documents.view', $document) }}" target="_blank" rel="noopener" class="text-xs font-medium text-[#800000] underline hover:text-[#5b1725]">{{ $document->file_name }}</a></li>@endforeach</ul></div>@endif @if ($vehicle->isApproved() && $vehicle->qr_code_reference)<div class="mt-5 rounded-xl border border-[#e7d7ad] bg-[#fff9e8] p-4 text-center"><p class="text-xs font-semibold text-[#5b1725]">Vehicle QR Code</p><img src="{{ route('vehicle-owner.qr-code', $vehicle) }}" alt="QR code for {{ $vehicle->plate_number }}" class="mx-auto mt-3 h-64 w-64 bg-white p-3"><a href="{{ route('vehicle-owner.qr-code', $vehicle) }}" download="{{ $vehicle->plate_number }}-qr.png" class="mt-3 inline-block cursor-pointer rounded-xl bg-[#800000] px-4 py-2.5 text-xs font-semibold text-white hover:bg-[#5b1725]">Download QR Code</a></div>@elseif ($vehicle->isPending())<p class="mt-5 rounded-xl bg-[#fbf8f1] p-3 text-xs text-[#766a6d]">Your registration is still under admin review. A QR code will appear after approval.</p>@else<p class="mt-5 rounded-xl bg-red-50 p-3 text-xs text-red-700">A QR code is not available for this vehicle.</p>@endif</article>@empty<p class="rounded-xl bg-[#fbf8f1] p-4 text-sm text-[#766a6d]">No vehicle registration found.</p>@endforelse</div></section>

<section x-show="activeSection === 'documents'" x-cloak x-transition.opacity.duration.200ms class="space-y-5"><div><h2 class="text-2xl font-semibold tracking-tight text-[#35101a]">My Documents</h2><p class="mt-1 text-sm text-[#766a6d]">Documents grouped by vehicle to keep each OR/CR easy to identify.</p></div><section x-show="activeSection === 'documents'" x-cloak x-transition.opacity.duration.200ms class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm"><div class="border-b border-[#eee7da] pb-3"><h3 class="mt-1 text-lg font-semibold text-[#35101a]">One-time identity documents</h3><p class="mt-1 text-xs text-[#766a6d]">These documents are uploaded once for your account and are view-only.</p></div><div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">@forelse ($user->documents()->get() as $document)<article class="rounded-xl border border-[#eee7da] bg-[#fbf8f1] p-4"><p class="text-xs font-semibold uppercase text-[#5b1725]">{{ str_replace('_', ' ', $document->document_type) }}</p><a href="{{ route('vehicle-owner.documents.view', $document) }}" target="_blank" rel="noopener" class="mt-2 block truncate text-xs font-medium text-[#800000] underline hover:text-[#5b1725]" title="{{ $document->file_name }}">{{ $document->file_name }}</a><p class="mt-1 text-[11px] text-[#766a6d]">View only</p></article>@empty<p class="text-sm text-[#766a6d]">No account documents were uploaded.</p>@endforelse</div></section><div class="space-y-5">@forelse ($vehicles as $vehicle)<section class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm"><div class="border-b border-[#eee7da] pb-3"><h3 class="mt-1 text-lg font-semibold text-[#35101a]">{{ $vehicle->plate_number }}</h3><p class="mt-1 text-xs text-[#766a6d]">{{ $vehicle->make }} {{ $vehicle->model }} -· {{ $vehicle->vehicle_type }}</p></div><div class="mt-4 grid gap-3 sm:grid-cols-2">@forelse ($vehicle->documents as $document)<article class="rounded-xl border border-[#eee7da] bg-[#fbf8f1] p-4"><p class="text-xs font-semibold uppercase text-[#5b1725]">{{ str_replace('_', ' ', $document->document_type) }}</p><a href="{{ route('vehicle-owner.documents.view', $document) }}" target="_blank" rel="noopener" class="mt-2 block truncate text-xs font-medium text-[#800000] underline hover:text-[#5b1725]" title="{{ $document->file_name }}">{{ $document->file_name }}</a><p class="mt-1 text-[11px] text-[#766a6d]">View only</p></article>@empty<p class="text-sm text-[#766a6d]">No documents uploaded for this vehicle.</p>@endforelse</div></section>@empty<div class="rounded-2xl border border-dashed border-[#d9b451] bg-[#fff9e8] p-6 text-sm text-[#766a6d]">No vehicle documents were found.</div>@endforelse</div></section>

        <section x-show="activeSection === 'history'" x-cloak x-transition.opacity.duration.200ms class="space-y-5"><div><h2 class="text-2xl font-semibold tracking-tight text-[#35101a]">Entry/Exit History</h2><p class="mt-1 text-sm text-[#766a6d]">Your recorded vehicle movements.</p></div><div class="overflow-hidden rounded-2xl border border-[#e8dfce] bg-white shadow-sm"><div class="overflow-x-auto"><table class="min-w-full text-left text-xs"><thead class="bg-[#fbf8f1] text-[10px] uppercase tracking-wider text-[#766a6d]"><tr><th class="px-5 py-3">Date and time</th><th class="px-5 py-3">Plate</th><th class="px-5 py-3">Movement</th><th class="px-5 py-3">Result</th></tr></thead><tbody class="divide-y divide-[#eee7da]">@forelse ($accessLogs as $log)<tr><td class="px-5 py-4">{{ $log->scanned_at?->format('M d, Y h:i A') }}</td><td class="px-5 py-4 font-semibold">{{ $log->vehicle?->plate_number ?? '-' }}</td><td class="px-5 py-4">{{ ucfirst($log->event_type?->value ?? $log->event_type ?? '-') }}</td><td class="px-5 py-4">{{ ucfirst($log->verification_outcome?->value ?? $log->verification_outcome ?? '-') }}</td></tr>@empty<tr><td colspan="4" class="px-5 py-8 text-center text-[#766a6d]">No access history is available yet.</td></tr>@endforelse</tbody></table></div></div></section>

        <section x-show="activeSection === 'status'" x-cloak x-transition.opacity.duration.200ms class="space-y-5"><div><h2 class="text-2xl font-semibold tracking-tight text-[#35101a]">Status &amp; Notices</h2><p class="mt-1 text-sm text-[#766a6d]">Review your current registration standing.</p></div><div class="grid gap-5 lg:grid-cols-2"><article class="rounded-2xl border border-emerald-200 bg-white p-5 shadow-sm"><p class="text-sm font-semibold text-[#35101a]">Account status</p><p class="mt-2 text-xl font-semibold text-emerald-700">{{ ucfirst($user->account_status?->value ?? 'pending') }}</p></article><article class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm"><p class="text-sm font-semibold text-[#35101a]">Approved vehicles</p><p class="mt-2 text-xl font-semibold text-emerald-700">{{ $approvedVehicles->count() }}</p></article></div></section>

        <section x-show="activeSection === 'profile'" x-cloak x-transition.opacity.duration.200ms class="space-y-5"><div><h2 class="text-2xl font-semibold tracking-tight text-[#35101a]">My Profile</h2><p class="mt-1 text-sm text-[#766a6d]">Your account information.</p></div><div class="max-w-2xl rounded-2xl border border-[#e8dfce] bg-white p-6 shadow-sm"><div class="flex items-center gap-4 border-b border-[#eee7da] pb-5"><img src="{{ $profilePhoto ? route('vehicle-owner.documents.view', $profilePhoto) : asset('images/pfp.jpg') }}" alt="Profile photo" class="h-16 w-16 rounded-2xl object-cover shadow-sm"><div><h3 class="font-semibold text-[#35101a]">{{ $user->name }}</h3><p class="mt-1 text-xs text-[#766a6d]">Vehicle Owner</p></div></div><dl class="grid gap-4 py-5 sm:grid-cols-2"><div><dt class="text-[10px] font-semibold uppercase tracking-wide text-[#766a6d]">Email</dt><dd class="mt-1 text-sm text-[#35101a]">{{ $user->email }}</dd></div><div><dt class="text-[10px] font-semibold uppercase tracking-wide text-[#766a6d]">Affiliation</dt><dd class="mt-1 text-sm text-[#35101a]">{{ ucfirst($user->affiliation?->value ?? 'Not provided') }}</dd></div><div><dt class="text-[10px] font-semibold uppercase tracking-wide text-[#766a6d]">ID number</dt><dd class="mt-1 text-sm text-[#35101a]">{{ $user->id_number ?: 'Not provided' }}</dd></div><div><dt class="text-[10px] font-semibold uppercase tracking-wide text-[#766a6d]">Account status</dt><dd class="mt-1 text-sm text-emerald-700">{{ ucfirst($user->account_status?->value ?? 'pending') }}</dd></div></dl></div></section>
    </div>
<dialog id="vehicle-registration-modal" class="m-auto w-[calc(100%-2rem)] max-w-3xl rounded-2xl border border-[#e8dfce] bg-white p-0 text-[#241a1d] shadow-2xl backdrop:bg-[#241a1d]/60">
    <form method="POST" action="{{ route('vehicle-owner.vehicles.store') }}" enctype="multipart/form-data" class="max-h-[90vh] overflow-y-auto p-6 sm:p-8">
        @csrf
        <div class="flex items-start justify-between gap-4 border-b border-[#eee7da] pb-4">
            <div><h2 class="mt-1 text-2xl font-semibold text-[#35101a]">Register a new vehicle</h2><p class="mt-1 text-sm text-[#766a6d]">Submit the vehicle details and documents for administrator review.</p></div>
            <button type="button" onclick="document.getElementById('vehicle-registration-modal').close()" class="cursor-pointer rounded-lg px-2 py-1 text-xl text-[#766a6d] hover:bg-[#fbf8f1]" aria-label="Close">&times;</button>
        </div>
        <div class="mt-5 grid gap-4 sm:grid-cols-2">
            <div><label for="owner-plate-number" class="mb-2 block text-sm font-medium">Plate number</label><input id="owner-plate-number" name="plate_number" required maxlength="20" placeholder="e.g. ABC-1234" class="w-full rounded-xl border border-[#e4daca] px-4 py-3 text-sm uppercase outline-none focus:border-[#8b6b22]"></div>
            <div><label for="owner-vehicle-type" class="mb-2 block text-sm font-medium">Vehicle type</label><select id="owner-vehicle-type" name="vehicle_type" required onchange="toggleOwnerVehicleTypeOther()" class="w-full rounded-xl border border-[#e4daca] px-4 py-3 text-sm outline-none focus:border-[#8b6b22]"><option value="" disabled selected>Select type</option><option>Motorcycle</option><option>Car</option><option>SUV</option><option>Van</option><option>Pickup</option><option>Other</option></select><input id="owner-vehicle-type-other" name="vehicle_type_other" type="text" placeholder="Type the vehicle type" maxlength="50" disabled hidden class="mt-2 w-full rounded-xl border border-[#e4daca] px-4 py-3 text-sm outline-none focus:border-[#8b6b22]"></div>
            <div><label for="owner-vehicle-make" class="mb-2 block text-sm font-medium">Make</label><input id="owner-vehicle-make" name="vehicle_make" required maxlength="50" placeholder="e.g. Toyota" class="w-full rounded-xl border border-[#e4daca] px-4 py-3 text-sm outline-none focus:border-[#8b6b22]"></div>
            <div><label for="owner-vehicle-model" class="mb-2 block text-sm font-medium">Model</label><input id="owner-vehicle-model" name="vehicle_model" required maxlength="50" placeholder="e.g. Vios" class="w-full rounded-xl border border-[#e4daca] px-4 py-3 text-sm outline-none focus:border-[#8b6b22]"></div>
            <div class="sm:col-span-2"><label for="owner-vehicle-color" class="mb-2 block text-sm font-medium">Color</label><input id="owner-vehicle-color" name="vehicle_color" required maxlength="50" placeholder="e.g. Pearl White" class="w-full rounded-xl border border-[#e4daca] px-4 py-3 text-sm outline-none focus:border-[#8b6b22]"></div>
        </div>
        <div class="mt-6 border-t border-[#eee7da] pt-5"><h3 class="font-semibold text-[#35101a]">Required documents</h3><p class="mt-1 text-xs text-[#766a6d]">Upload the vehicle's OR/CR as a PDF or image up to 5 MB.</p><div class="mt-4 grid gap-4 sm:grid-cols-2"><div class="flex flex-col rounded-xl border border-[#e8dfce] bg-[#fbf8f1] p-4 text-sm font-semibold">OR/CR photocopy<input type="file" name="documents[or_cr]" accept=".pdf,image/*" required class="mt-2 block w-full text-xs font-normal"></div></div></div>
        <div class="mt-6 flex justify-end gap-3 border-t border-[#eee7da] pt-5"><button type="button" onclick="document.getElementById('vehicle-registration-modal').close()" class="cursor-pointer rounded-xl border border-[#d9b451] px-4 py-2.5 text-sm font-semibold text-[#5b1725] hover:bg-[#fff9e8]">Cancel</button><button type="submit" class="cursor-pointer rounded-xl bg-[#800000] px-5 py-2.5 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-[#5b1725]">Submit for review</button></div>
    </form>
</dialog>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const modal = document.getElementById('vehicle-registration-modal');
        window.toggleOwnerVehicleTypeOther = () => {
            const vehicleType = document.getElementById('owner-vehicle-type');
            const customType = document.getElementById('owner-vehicle-type-other');
            const isOther = vehicleType.value === 'Other';

            customType.hidden = !isOther;
            customType.disabled = !isOther;
            customType.required = isOther;
        };

        toggleOwnerVehicleTypeOther();
        document.querySelectorAll('#vehicle-registration-modal input[type="file"]').forEach((input) => {
            input.classList.add('sr-only');
            const browseButton = document.createElement('button');
            browseButton.type = 'button';
            browseButton.textContent = 'Browse file';
        browseButton.className = 'mt-2 ml-auto inline-flex shrink-0 cursor-pointer rounded-lg border border-[#d9b451] px-3 py-2 text-xs font-semibold text-[#5b1725] transition hover:-translate-y-0.5 hover:bg-[#fff9e8] hover:shadow-sm active:translate-y-0';
            browseButton.addEventListener('click', () => input.click());
            input.parentElement.insertBefore(browseButton, input);
        input.parentElement.classList.remove('flex-col');
        input.parentElement.classList.add('flex-row', 'items-center', 'justify-between', 'gap-3');
        });
        document.querySelectorAll('a').forEach((link) => {
            if (link.textContent.trim() === 'Register New Vehicle') {
                link.removeAttribute('href');
                link.setAttribute('role', 'button');
                link.addEventListener('click', () => modal?.showModal());
            }
        });
    });
</script>
</x-layouts.admin>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const profilePhoto = document.querySelector('img[alt="Profile photo"]');
    const seededPhotoPath = @json(auth()->user()?->photo_path);

    if (profilePhoto && seededPhotoPath) {
        profilePhoto.src = `{{ asset('storage') }}/${seededPhotoPath}`;
    }

    document.querySelectorAll('body *').forEach((element) => {
        element.childNodes.forEach((node) => {
            if (node.nodeType === Node.TEXT_NODE) {
                node.nodeValue = node.nodeValue
                    .replaceAll('Â·', ' - ')
                    .replaceAll('Â', '')
                    .replaceAll('â', ' - ')
                    .replaceAll('â¢', ' - ');
            }
        });
    });
});
</script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const rejectionReasons = @json($vehicles->mapWithKeys(fn ($vehicle) => [$vehicle->plate_number => $vehicle->rejection_reason])->filter());
        const vehicleSection = document.querySelector('section[x-show*="activeSection === \'vehicle\'"]');

        if (!vehicleSection) {
            return;
        }

        vehicleSection.querySelectorAll('article').forEach((card) => {
            const plate = card.querySelector('h3')?.textContent.trim();
            const reason = plate ? rejectionReasons[plate] : null;

            if (!reason || card.querySelector('[data-decline-reason]')) {
                return;
            }

            const notice = document.createElement('div');
            notice.dataset.declineReason = 'true';
            notice.className = 'mt-4 rounded-xl border border-red-200 bg-red-50 p-3 text-xs text-red-800';
            notice.innerHTML = `<p class="font-semibold">Admin decline message</p><p class="mt-1"></p>`;
            notice.querySelector('p:last-child').textContent = reason;
            card.appendChild(notice);
        });
    });
</script>
