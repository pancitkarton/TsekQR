<x-layouts.admin dashboard-type="owner" title="TsekQR - Vehicle Owner Dashboard">
    @php
        $user = auth()->user();
        try {
            app(\App\Services\EligibilityStatusService::class)->sync();
        } catch (\Throwable $exception) {
            report($exception);
        }
        $user->refresh();
        $vehicles = $user->drivenVehicles()
            ->with(['documents', 'registrations.documents', 'latestApprovedRegistration'])
            ->withCount('documents')
            ->latest('created_at')
            ->get();
        $rejectedRenewals = $vehicles->map(fn ($vehicle) => [
            'vehicle' => $vehicle,
            'registration' => $vehicle->registrations->sortByDesc('id')->first(),
        ])->filter(fn ($item) => $item['registration']?->status === \App\Enums\RegistrationStatus::Rejected);
        $eligibilityService = app(\App\Services\EligibilityStatusService::class);
        $academicReason = $eligibilityService->academicReason($user);
        $expiredOrVehicles = $vehicles->filter(fn ($vehicle) => $eligibilityService->orReason($vehicle) !== null);
        $uploadedDocuments = \App\Models\Document::query()->where('uploaded_by_user_id', $user->id)->get();
        $documents = $vehicles->flatMap(fn ($vehicle) => $vehicle->documents)->concat($user->documents()->get())->concat($uploadedDocuments)->unique('id')->sortByDesc('created_at');
        $profilePhoto = $user->documents()->where('document_type', 'driver_photo')->latest('created_at')->first() ?? $uploadedDocuments->where('document_type', 'driver_photo')->sortByDesc('created_at')->first();
        $accessLogs = $user->accessLogsAsDriver()->with('vehicle')->latest('scanned_at')->take(50)->get();
        $activeVehicles = $vehicles->filter(fn ($vehicle) => $vehicle->isActive());
        $approvedVehicles = $vehicles->filter(fn ($vehicle) => $vehicle->isApproved());
    @endphp

    <div class="space-y-6">
        @if (session()->has('message'))<div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">{{ session('message') }}</div>@endif
        @if ($errors->has('renewal'))<div role="alert" class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">{{ $errors->first('renewal') }}</div>@endif
        @foreach ($rejectedRenewals as $rejectedRenewal)
            <section role="alert" class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-amber-950">
                <h2 class="text-sm font-semibold">{{ $rejectedRenewal['vehicle']->plate_number }} renewal declined</h2>
                <p class="mt-1 text-sm">{{ $rejectedRenewal['registration']->rejection_reason ?: 'No reason was provided. Contact an administrator for details.' }}</p>
                @foreach ($rejectedRenewal['registration']->documents as $document)
                    <a href="{{ route('vehicle-owner.documents.view', $document) }}" target="_blank" rel="noopener" class="mt-2 inline-block text-xs font-semibold text-[#800000] underline">
                        View submitted {{ str_replace('_', ' ', $document->document_type) }} document
                    </a>
                @endforeach
            </section>
        @endforeach
        <section x-show="activeSection === 'overview'" x-cloak x-transition.opacity.duration.200ms class="space-y-6">
            <div><h2 class="text-2xl font-semibold tracking-tight text-[#35101a]">Welcome, {{ $user->name }}!</h2><p class="mt-1 text-sm text-[#766a6d]">A quick look at your registered vehicles and campus access.</p></div>
            @if ($academicReason || $expiredOrVehicles->isNotEmpty())
                <section class="rounded-2xl border border-red-200 bg-red-50 p-5 shadow-sm">
                    <h3 class="font-semibold text-red-900">Renewal required</h3>
                    @if ($academicReason)
                        <p class="mt-2 text-sm text-red-800">{{ $academicReason }}. Your account and associated vehicles are inactive.</p>
                        @if ($user->affiliation?->value === 'student')
                            <p class="mt-1 text-xs text-red-700">Required document: Valid Certificate of Registration (COR).</p>
                        @else
                            <p class="mt-1 text-xs text-red-700">Required document: Valid Employee ID.</p>
                        @endif
                    @endif
                    @foreach ($expiredOrVehicles as $vehicle)
                        <p class="mt-2 text-sm text-red-800">{{ $vehicle->plate_number }}: {{ $eligibilityService->orReason($vehicle) }}. This vehicle is inactive.</p>
                        <p class="mt-1 text-xs text-red-700">Required document: Updated Official Receipt (OR).</p>
                    @endforeach
                    <button type="button" @click="activeSection = 'renewal'" class="mt-4 cursor-pointer rounded-xl bg-[#800000] px-4 py-2.5 text-xs font-semibold text-white hover:bg-[#5b1725]">Open Renewal Application</button>
                </section>
            @endif
            <div class="owner-kpis grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4"><article class="rounded-2xl border bg-white p-5 shadow-sm"><p class="text-xs text-[#766a6d]">Registered vehicles</p><p class="mt-2 text-3xl font-semibold text-[#35101a]">{{ $vehicles->count() }}</p></article><article class="rounded-2xl border bg-white p-5 shadow-sm"><p class="text-xs text-[#766a6d]">Active vehicles</p><p class="mt-2 text-3xl font-semibold text-emerald-700">{{ $activeVehicles->count() }}</p></article><article class="rounded-2xl border bg-white p-5 shadow-sm"><p class="text-xs text-[#766a6d]">Recorded movements</p><p class="mt-2 text-3xl font-semibold text-sky-700">{{ $accessLogs->count() }}</p></article><article class="rounded-2xl border bg-white p-5 shadow-sm"><p class="text-xs text-[#766a6d]">Pending review</p><p class="mt-2 text-3xl font-semibold text-amber-700">{{ $vehicles->where('registration_status', \App\Enums\RegistrationStatus::Pending)->count() }}</p></article></div>
            <section class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="font-semibold text-[#35101a]">My vehicles</h3>
                        <p class="mt-1 text-xs text-[#766a6d]">Live vehicle records linked to your account</p>
                    </div>
                    <button type="button" @click="activeSection = 'vehicle'" class="cursor-pointer text-xs font-semibold text-[#800000] hover:underline">View details</button>
                </div>
                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    @forelse ($vehicles as $vehicle)
                        @php
                            $approvedRegistration = $vehicle->latestApprovedRegistration;
                            $effectiveExpiryDate = collect([
                                $approvedRegistration?->or_expiry_date?->toDateString() ?? $vehicle->or_expiry_date?->toDateString(),
                                $approvedRegistration?->valid_until?->toDateString() ?? $vehicle->semester_end_date?->toDateString(),
                            ])->filter()->min();
                        @endphp
                        <article class="rounded-xl border border-[#eee7da] bg-[#fbf8f1] p-4 transition hover:-translate-y-0.5 hover:border-[#d9b451]">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-xs text-[#766a6d]">{{ $vehicle->vehicle_type }}</p>
                                    <h4 class="mt-1 text-lg font-semibold text-[#35101a]">{{ $vehicle->plate_number }}</h4>
                                </div>
                                <span class="rounded-full px-2.5 py-1 text-[10px] font-semibold {{ $vehicle->isActive() ? 'bg-emerald-50 text-emerald-800' : ($vehicle->isPending() ? 'bg-[#fff9e8] text-[#8b6b22]' : 'bg-gray-100 text-gray-600') }}">{{ ucfirst($vehicle->status?->value ?? 'inactive') }}</span>
                            </div>
                            <dl class="mt-4 grid grid-cols-2 gap-3 text-xs">
                                <div><dt class="text-[#766a6d]">Make and model</dt><dd class="mt-1 font-semibold text-[#35101a]">{{ $vehicle->make }} {{ $vehicle->model }}</dd></div>
                                <div><dt class="text-[#766a6d]">Color</dt><dd class="mt-1 font-semibold text-[#35101a]">{{ $vehicle->color }}</dd></div>
                                <div class="col-span-2 border-t border-[#eee7da] pt-3">
                                    <dt class="text-[#766a6d]">Registration expires</dt>
                                    <dd class="mt-1 font-semibold text-[#35101a]">{{ $effectiveExpiryDate ? \Illuminate\Support\Carbon::parse($effectiveExpiryDate)->format('M d, Y') : 'Not available' }}</dd>
                                </div>
                            </dl>
                        </article>
                    @empty
                        <p class="rounded-xl bg-[#fbf8f1] p-4 text-sm text-[#766a6d]">No vehicles are currently linked to your account.</p>
                    @endforelse
                </div>
            </section>
            <section class="grid gap-4 lg:grid-cols-2"><article class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm"><h3 class="mt-1 font-semibold text-[#35101a]">Account standing</h3><p class="mt-3 text-sm text-[#766a6d]">{{ ucfirst($user->account_status?->value ?? 'pending') }}</p></article><article class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm"><h3 class="mt-1 font-semibold text-[#35101a]">Registration updates</h3><p class="mt-3 text-sm text-[#766a6d]">{{ $vehicles->where('registration_status', \App\Enums\RegistrationStatus::Pending)->count() > 0 ? 'Your vehicle registration is still awaiting review.' : ($approvedVehicles->isNotEmpty() ? 'Your approved vehicle is eligible for campus access.' : 'No new registration notices.') }}</p></article></section>
        </section>

        <section x-show="activeSection === 'vehicle'" x-cloak x-transition.opacity.duration.200ms class="space-y-5">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="text-2xl font-semibold tracking-tight text-[#35101a]">My Vehicles &amp; QR Codes</h2>
                    <p class="mt-1 text-sm text-[#766a6d]">View your approved vehicle details and scan-ready QR code.</p>
                </div>
                <button type="button" onclick="document.getElementById('vehicle-registration-modal').showModal()" class="group inline-flex min-h-11 cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#800000] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-[#5b1725] hover:shadow-md focus:outline-none focus:ring-4 focus:ring-[#d9b451]/30 active:translate-y-0 active:scale-[.98]">
                    <svg class="h-4 w-4 transition-transform duration-200 group-hover:rotate-90" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                    Add new vehicle
                </button>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                @forelse ($vehicles as $vehicle)
                    @php
                        $pendingRenewal = $vehicle->registrations->contains(
                            fn ($registration) => $registration->status === \App\Enums\RegistrationStatus::Pending
                        );
                        $approvedRegistration = $vehicle->latestApprovedRegistration;
                        $expiryDates = collect([
                            $approvedRegistration?->or_expiry_date?->toDateString() ?? $vehicle->or_expiry_date?->toDateString(),
                            $approvedRegistration?->valid_until?->toDateString() ?? $vehicle->semester_end_date?->toDateString(),
                        ])->filter();
                        $effectiveExpiryDate = $expiryDates->min();
                    @endphp
                    <article x-data="{ renewalModalOpen: {{ $errors->any() && (int) old('renew_vehicle_id') === $vehicle->id ? 'true' : 'false' }} }" class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm sm:p-6">
                        <div class="flex items-start justify-between">
                            <h3 class="mt-2 text-xl font-semibold text-[#35101a]">{{ $vehicle->plate_number }}</h3>
                            <span class="rounded-full px-2.5 py-1 text-[10px] font-semibold {{ $vehicle->isApproved() ? 'bg-emerald-50 text-emerald-800' : ($vehicle->isPending() ? 'bg-[#fff9e8] text-[#8b6b22]' : 'bg-rose-50 text-rose-700') }}">
                                {{ ucfirst($vehicle->registration_status?->value ?? 'pending') }}
                            </span>
                        </div>

                        <dl class="mt-5 grid gap-4 border-t border-[#eee7da] pt-5 sm:grid-cols-2">
                            <div><dt class="text-[10px] font-semibold uppercase text-[#766a6d]">Make and model</dt><dd class="mt-1 text-sm">{{ $vehicle->make }} {{ $vehicle->model }}</dd></div>
                            <div><dt class="text-[10px] font-semibold uppercase text-[#766a6d]">Vehicle type</dt><dd class="mt-1 text-sm">{{ $vehicle->vehicle_type }}</dd></div>
                            <div><dt class="text-[10px] font-semibold uppercase text-[#766a6d]">Color</dt><dd class="mt-1 text-sm">{{ $vehicle->color }}</dd></div>
                            <div><dt class="text-[10px] font-semibold uppercase text-[#766a6d]">Documents</dt><dd class="mt-1 text-sm">{{ $vehicle->documents_count }} uploaded</dd></div>
                            <div class="sm:col-span-2">
                                <dt class="text-[10px] font-semibold uppercase text-[#766a6d]">Registration expires</dt>
                                <dd class="mt-1 text-sm font-semibold text-[#35101a]">
                                    {{ $effectiveExpiryDate ? \Illuminate\Support\Carbon::parse($effectiveExpiryDate)->format('M d, Y') : 'Not available' }}
                                </dd>
                                <p class="mt-1 text-xs text-[#766a6d]">Based on the earlier of your OR/CR expiry and campus registration validity.</p>
                            </div>
                        </dl>

                        @if ($vehicle->isApproved())
                            <div class="mt-5 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-[#e7d7ad] bg-[#fff9e8] p-4">
                                <div>
                                    <h4 class="text-sm font-semibold text-[#35101a]">Registration renewal</h4>
                                    @if ($pendingRenewal)
                                        <p class="mt-1 text-xs text-[#766a6d]">A renewal is awaiting administrator review.</p>
                                    @endif
                                </div>
                                @unless ($pendingRenewal)
                                    <button type="button" @click="renewalModalOpen = true" class="min-h-11 cursor-pointer rounded-xl bg-[#800000] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#5b1725]">
                                        Renew vehicle
                                    </button>
                                @endunless
                            </div>

                            {{-- Renewal modal --}}
                            @unless ($pendingRenewal)
                                @php
                                    $hasRenewalErrors = $errors->any() && (int) old('renew_vehicle_id') === $vehicle->id;
                                    $expiry = $effectiveExpiryDate ? \Illuminate\Support\Carbon::parse($effectiveExpiryDate)->startOfDay() : null;
                                    $daysLeft = $expiry ? (int) now()->startOfDay()->diffInDays($expiry, false) : null;

                                    if ($daysLeft === null) {
                                        $expiryTone = 'border-[#e8dfce] bg-[#fbf8f1] text-[#35101a]';
                                        $expiryNote = 'No expiry date on record';
                                    } elseif ($daysLeft < 0) {
                                        $expiryTone = 'border-rose-200 bg-rose-50 text-rose-900';
                                        $expiryNote = 'Expired '.abs($daysLeft).' '.\Illuminate\Support\Str::plural('day', abs($daysLeft)).' ago';
                                    } elseif ($daysLeft <= 30) {
                                        $expiryTone = 'border-amber-200 bg-amber-50 text-amber-950';
                                        $expiryNote = $daysLeft === 0 ? 'Expires today' : 'Expires in '.$daysLeft.' '.\Illuminate\Support\Str::plural('day', $daysLeft);
                                    } else {
                                        $expiryTone = 'border-emerald-200 bg-emerald-50 text-emerald-900';
                                        $expiryNote = 'Valid for '.$daysLeft.' more days';
                                    }

                                    $fieldClass = 'min-h-11 w-full rounded-xl border bg-white px-3 py-2.5 text-sm text-[#241a1d] outline-none transition focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/25';
                                @endphp

                                <template x-teleport="body">
                                    <div x-show="renewalModalOpen" x-cloak
                                         x-transition:enter="transition-opacity ease-out duration-150 motion-reduce:transition-none"
                                         x-transition:enter-start="opacity-0"
                                         x-transition:enter-end="opacity-100"
                                         x-transition:leave="transition-opacity ease-in duration-100 motion-reduce:transition-none"
                                         x-transition:leave-start="opacity-100"
                                         x-transition:leave-end="opacity-0"
                                         x-effect="document.body.classList.toggle('overflow-hidden', renewalModalOpen); if (renewalModalOpen) $nextTick(() => document.getElementById('renew-or-{{ $vehicle->id }}')?.focus())"
                                         @keydown.escape.window="renewalModalOpen = false"
                                         class="fixed inset-0 z-[70] flex items-end justify-center bg-[#241a1d]/55 backdrop-blur-sm sm:items-center sm:p-4"
                                         role="dialog" aria-modal="true" aria-labelledby="renewal-modal-title-{{ $vehicle->id }}">

                                        <div @click.self="renewalModalOpen = false" class="flex max-h-full w-full items-end justify-center overflow-y-auto sm:items-center">
                                            <div x-show="renewalModalOpen"
                                                 x-transition:enter="transition ease-out duration-200 motion-reduce:transition-none"
                                                 x-transition:enter-start="translate-y-4 opacity-0 sm:translate-y-2 sm:scale-95"
                                                 x-transition:enter-end="translate-y-0 opacity-100 sm:scale-100"
                                                 class="w-full max-w-xl overflow-hidden rounded-t-2xl border border-[#e8dfce] bg-white shadow-2xl sm:rounded-2xl">

                                                {{-- Header --}}
                                                <div class="flex items-start justify-between gap-4 border-b border-[#eee7da] px-6 py-5 sm:px-8">
                                                    <div class="min-w-0">
                                                        <h3 id="renewal-modal-title-{{ $vehicle->id }}" class="text-lg font-semibold text-[#35101a]">Renew {{ $vehicle->plate_number }}</h3>
                                                        <p class="mt-0.5 truncate text-sm text-[#766a6d]">{{ $vehicle->make }} {{ $vehicle->model }} &middot; {{ $vehicle->vehicle_type }}</p>
                                                    </div>
                                                    <button type="button" @click="renewalModalOpen = false"
                                                            class="-mr-2 -mt-1 flex h-10 w-10 shrink-0 cursor-pointer items-center justify-center rounded-lg text-[#766a6d] transition hover:bg-[#fbf8f1] hover:text-[#35101a] focus:outline-none focus:ring-4 focus:ring-[#d9b451]/30"
                                                            aria-label="Close renewal form">
                                                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true"><path d="M5 5l10 10M15 5L5 15"/></svg>
                                                    </button>
                                                </div>

                                                <form method="POST"
                                                      action="{{ route('vehicle-owner.vehicles.renew', $vehicle) }}"
                                                      enctype="multipart/form-data"
                                                      novalidate
                                                      x-data="{
                                                          fileName: '',
                                                          fileSize: '',
                                                          fileError: '',
                                                          dragging: false,
                                                          submitting: false,
                                                          maxBytes: 5 * 1024 * 1024,
                                                          allowed: ['application/pdf', 'image/jpeg', 'image/png'],
                                                          format(bytes) {
                                                              return bytes >= 1048576 ? (bytes / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(bytes / 1024)) + ' KB';
                                                          },
                                                          pick(file) {
                                                              this.fileError = '';
                                                              if (!file) { this.fileName = ''; this.fileSize = ''; return; }
                                                              if (!this.allowed.includes(file.type)) {
                                                                  this.fileError = 'Use a PDF, JPG, or PNG file.';
                                                              } else if (file.size > this.maxBytes) {
                                                                  this.fileError = 'This file is ' + this.format(file.size) + '. The limit is 5 MB.';
                                                              }
                                                              if (this.fileError) {
                                                                  this.$refs.file.value = '';
                                                                  this.fileName = '';
                                                                  this.fileSize = '';
                                                                  return;
                                                              }
                                                              this.fileName = file.name;
                                                              this.fileSize = this.format(file.size);
                                                          },
                                                          drop(event) {
                                                              this.dragging = false;
                                                              const file = event.dataTransfer.files[0];
                                                              if (!file) return;
                                                              const transfer = new DataTransfer();
                                                              transfer.items.add(file);
                                                              this.$refs.file.files = transfer.files;
                                                              this.pick(file);
                                                          },
                                                          clear() {
                                                              this.$refs.file.value = '';
                                                              this.pick(null);
                                                          }
                                                      }"
                                                      @submit="if (fileError || !$refs.file.files.length) { $event.preventDefault(); fileError = fileError || 'Attach your new OR/CR.'; return; } submitting = true"
                                                      class="px-6 py-6 sm:px-8">
                                                    @csrf
                                                    <input type="hidden" name="renew_vehicle_id" value="{{ $vehicle->id }}">

                                                    {{-- Current registration --}}
                                                    <div class="flex items-center justify-between gap-4 rounded-xl border px-4 py-3 {{ $expiryTone }}">
                                                        <div>
                                                            <p class="text-xs opacity-80">Current registration expires</p>
                                                            <p class="mt-0.5 text-sm font-semibold">{{ $expiry ? $expiry->format('M d, Y') : 'Not available' }}</p>
                                                        </div>
                                                        <p class="text-right text-xs font-semibold">{{ $expiryNote }}</p>
                                                    </div>

                                                    @if ($hasRenewalErrors)
                                                        <div role="alert" class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                                                            Your renewal wasn't submitted. Fix the highlighted fields and try again.
                                                        </div>
                                                    @endif

                                                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                                                        <div>
                                                            <label for="renew-or-{{ $vehicle->id }}" class="mb-1.5 block text-sm font-medium text-[#35101a]">OR number</label>
                                                            <input id="renew-or-{{ $vehicle->id }}" name="or_number" required maxlength="50" autocomplete="off"
                                                                   value="{{ $hasRenewalErrors ? old('or_number') : '' }}"
                                                                   aria-describedby="renew-or-hint-{{ $vehicle->id }}"
                                                                   class="{{ $fieldClass }} {{ $hasRenewalErrors && $errors->has('or_number') ? 'border-rose-400' : 'border-[#e4daca]' }}">
                                                            @if ($hasRenewalErrors && $errors->has('or_number'))
                                                                <p id="renew-or-hint-{{ $vehicle->id }}" class="mt-1.5 text-xs text-rose-700">{{ $errors->first('or_number') }}</p>
                                                            @else
                                                                <p id="renew-or-hint-{{ $vehicle->id }}" class="mt-1.5 text-xs text-[#766a6d]">Printed on the new official receipt.</p>
                                                            @endif
                                                        </div>

                                                        <div>
                                                            <label for="renew-expiry-{{ $vehicle->id }}" class="mb-1.5 block text-sm font-medium text-[#35101a]">New OR/CR expiry date</label>
                                                            <input id="renew-expiry-{{ $vehicle->id }}" type="date" name="or_expiry_date" required
                                                                   min="{{ now()->addDay()->toDateString() }}"
                                                                   value="{{ $hasRenewalErrors ? old('or_expiry_date') : '' }}"
                                                                   aria-describedby="renew-expiry-hint-{{ $vehicle->id }}"
                                                                   class="{{ $fieldClass }} {{ $hasRenewalErrors && $errors->has('or_expiry_date') ? 'border-rose-400' : 'border-[#e4daca]' }}">
                                                            @if ($hasRenewalErrors && $errors->has('or_expiry_date'))
                                                                <p id="renew-expiry-hint-{{ $vehicle->id }}" class="mt-1.5 text-xs text-rose-700">{{ $errors->first('or_expiry_date') }}</p>
                                                            @else
                                                                <p id="renew-expiry-hint-{{ $vehicle->id }}" class="mt-1.5 text-xs text-[#766a6d]">Must be a future date.</p>
                                                            @endif
                                                        </div>

                                                        {{-- File drop zone --}}
                                                        <div class="sm:col-span-2">
                                                            <span class="mb-1.5 block text-sm font-medium text-[#35101a]">New OR/CR</span>

                                                            <label for="renew-document-{{ $vehicle->id }}"
                                                                   @dragover.prevent="dragging = true"
                                                                   @dragleave.prevent="dragging = false"
                                                                   @drop.prevent="drop($event)"
                                                                   :class="[
                                                                       dragging ? 'border-[#8b6b22] bg-[#fff9e8]' : 'border-[#d9c9a3] bg-[#fbf8f1] hover:border-[#8b6b22] hover:bg-[#fff9e8]',
                                                                       fileError ? '!border-rose-400' : ''
                                                                   ]"
                                                                   class="flex cursor-pointer flex-col items-center justify-center gap-1 rounded-xl border-2 border-dashed px-4 py-6 text-center transition focus-within:ring-4 focus-within:ring-[#d9b451]/25">
                                                                <svg class="h-7 w-7 text-[#8b6b22]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 16V5m0 0l-4 4m4-4l4 4M5 19h14"/></svg>
                                                                <span class="text-sm font-medium text-[#35101a]" x-show="!fileName">Drop your file here or <span class="text-[#800000] underline">browse</span></span>
                                                                <span class="text-xs text-[#766a6d]" x-show="!fileName">PDF, JPG, or PNG, up to 5 MB</span>

                                                                <span x-show="fileName" x-cloak class="max-w-full truncate text-sm font-medium text-[#35101a]" x-text="fileName"></span>
                                                                <span x-show="fileName" x-cloak class="text-xs text-[#766a6d]" x-text="fileSize"></span>

                                                                <input id="renew-document-{{ $vehicle->id }}" x-ref="file" type="file" name="document"
                                                                       accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" required
                                                                       @change="pick($event.target.files[0])"
                                                                       class="sr-only">
                                                            </label>

                                                            <div class="mt-1.5 flex items-center justify-between gap-3 text-xs">
                                                                <p x-show="fileError" x-cloak class="text-rose-700" role="alert" x-text="fileError"></p>
                                                                @if ($hasRenewalErrors && $errors->has('document'))
                                                                    <p x-show="!fileError" class="text-rose-700" role="alert">{{ $errors->first('document') }}</p>
                                                                @endif
                                                                <button type="button" x-show="fileName" x-cloak @click="clear()" class="ml-auto cursor-pointer font-semibold text-[#800000] underline hover:text-[#5b1725]">Remove file</button>
                                                            </div>
                                                            <p class="mt-1 text-xs text-[#766a6d]">Make sure the plate number and expiry date are readable.</p>
                                                        </div>
                                                    </div>

                                                    {{-- Actions --}}
                                                    <div class="mt-6 flex flex-col-reverse gap-3 border-t border-[#eee7da] pt-5 sm:flex-row sm:items-center sm:justify-between">
                                                        <p class="text-xs text-[#766a6d]">An administrator will review your renewal.</p>
                                                        <div class="flex gap-3">
                                                            <button type="button" @click="renewalModalOpen = false"
                                                                    class="min-h-11 flex-1 cursor-pointer rounded-xl border border-[#d9b451] px-4 py-2.5 text-sm font-semibold text-[#5b1725] transition hover:bg-[#fff9e8] focus:outline-none focus:ring-4 focus:ring-[#d9b451]/30 sm:flex-none">Cancel</button>
                                                            <button type="submit" :disabled="submitting"
                                                                    class="inline-flex min-h-11 flex-1 cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#800000] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#5b1725] focus:outline-none focus:ring-4 focus:ring-[#d9b451]/40 disabled:cursor-not-allowed disabled:opacity-70 sm:flex-none">
                                                                <svg x-show="submitting" x-cloak class="h-4 w-4 animate-spin motion-reduce:animate-none" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity=".3" stroke-width="3"/><path d="M21 12a9 9 0 00-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                                                                <span x-text="submitting ? 'Submitting' : 'Submit renewal'">Submit renewal</span>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            @endunless
                        @endif

                        @if ($vehicle->documents->isNotEmpty())
                            <div class="mt-4 border-t border-[#eee7da] pt-4">
                                <p class="text-xs font-semibold text-[#35101a]">Uploaded documents</p>
                                <ul class="mt-2 space-y-1">
                                    @foreach ($vehicle->documents as $document)
                                        <li><a href="{{ route('vehicle-owner.documents.view', $document) }}" target="_blank" rel="noopener" class="text-xs font-medium text-[#800000] underline hover:text-[#5b1725]">{{ $document->file_name }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if ($vehicle->isApproved() && $vehicle->qr_code_reference)
                            <div class="mt-5 rounded-xl border border-[#e7d7ad] bg-[#fff9e8] p-4 text-center">
                                <p class="text-xs font-semibold text-[#5b1725]">Vehicle QR Code</p>
                                <img src="{{ route('vehicle-owner.qr-code', $vehicle) }}" alt="QR code for {{ $vehicle->plate_number }}" class="mx-auto mt-3 h-64 w-64 bg-white p-3">
                                <a href="{{ route('vehicle-owner.qr-code', $vehicle) }}" download="{{ $vehicle->plate_number }}-qr.png" class="mt-3 inline-block cursor-pointer rounded-xl bg-[#800000] px-4 py-2.5 text-xs font-semibold text-white hover:bg-[#5b1725]">Download QR Code</a>
                            </div>
                        @elseif ($vehicle->isPending())
                            <p class="mt-5 rounded-xl bg-[#fbf8f1] p-3 text-xs text-[#766a6d]">Your registration is still under admin review. A QR code will appear after approval.</p>
                        @else
                            <p class="mt-5 rounded-xl bg-red-50 p-3 text-xs text-red-700">A QR code is not available for this vehicle.</p>
                        @endif
                    </article>
                @empty
                    <p class="rounded-xl bg-[#fbf8f1] p-4 text-sm text-[#766a6d]">No vehicle registration found.</p>
                @endforelse

                <button type="button" onclick="document.getElementById('vehicle-registration-modal').showModal()" class="group flex min-h-[16rem] cursor-pointer flex-col items-center justify-center gap-3 rounded-2xl border-2 border-dashed border-[#d9c9a3] bg-[#fbf8f1] p-6 text-center transition hover:border-[#8b6b22] hover:bg-[#fff9e8] focus:outline-none focus:ring-4 focus:ring-[#d9b451]/30">
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-[#f3ead3] text-[#800000] transition duration-200 group-hover:scale-110 group-hover:bg-[#800000] group-hover:text-white">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                    </span>
                    <span class="text-sm font-semibold text-[#35101a]">Add another vehicle</span>
                    <span class="max-w-[16rem] text-xs leading-5 text-[#766a6d]">An administrator reviews it before it gets a QR code.</span>
                </button>
            </div>
        </section>

        <section x-show="activeSection === 'renewal'" x-cloak x-transition.opacity.duration.200ms class="space-y-5">
            <div>
                <h2 class="text-2xl font-semibold tracking-tight text-[#35101a]">Renewal Application</h2>
                <p class="mt-1 text-sm text-[#766a6d]">Review your renewal requirement and prepare the required document.</p>
            </div>
            <livewire:renewal-application />
        </section>

<section x-show="activeSection === 'documents'" x-cloak x-transition.opacity.duration.200ms class="space-y-5"><div><h2 class="text-2xl font-semibold tracking-tight text-[#35101a]">My Documents</h2><p class="mt-1 text-sm text-[#766a6d]">Documents grouped by vehicle to keep each OR/CR easy to identify.</p></div><section x-show="activeSection === 'documents'" x-cloak x-transition.opacity.duration.200ms class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm"><div class="border-b border-[#eee7da] pb-3"><h3 class="mt-1 text-lg font-semibold text-[#35101a]">One-time identity documents</h3><p class="mt-1 text-xs text-[#766a6d]">These documents are uploaded once for your account and are view-only.</p></div><div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">@forelse ($user->documents()->get() as $document)<article class="rounded-xl border border-[#eee7da] bg-[#fbf8f1] p-4"><p class="text-xs font-semibold uppercase text-[#5b1725]">{{ str_replace('_', ' ', $document->document_type) }}</p><a href="{{ route('vehicle-owner.documents.view', $document) }}" target="_blank" rel="noopener" class="mt-2 block truncate text-xs font-medium text-[#800000] underline hover:text-[#5b1725]" title="{{ $document->file_name }}">{{ $document->file_name }}</a><p class="mt-1 text-[11px] text-[#766a6d]">View only</p></article>@empty<p class="text-sm text-[#766a6d]">No account documents were uploaded.</p>@endforelse</div></section><div class="space-y-5">@forelse ($vehicles as $vehicle)<section class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm"><div class="border-b border-[#eee7da] pb-3"><h3 class="mt-1 text-lg font-semibold text-[#35101a]">{{ $vehicle->plate_number }}</h3><p class="mt-1 text-xs text-[#766a6d]">{{ $vehicle->make }} {{ $vehicle->model }} -· {{ $vehicle->vehicle_type }}</p></div><div class="mt-4 grid gap-3 sm:grid-cols-2">@forelse ($vehicle->documents as $document)<article class="rounded-xl border border-[#eee7da] bg-[#fbf8f1] p-4"><p class="text-xs font-semibold uppercase text-[#5b1725]">{{ str_replace('_', ' ', $document->document_type) }}</p><a href="{{ route('vehicle-owner.documents.view', $document) }}" target="_blank" rel="noopener" class="mt-2 block truncate text-xs font-medium text-[#800000] underline hover:text-[#5b1725]" title="{{ $document->file_name }}">{{ $document->file_name }}</a><p class="mt-1 text-[11px] text-[#766a6d]">View only</p></article>@empty<p class="text-sm text-[#766a6d]">No documents uploaded for this vehicle.</p>@endforelse</div></section>@empty<div class="rounded-2xl border border-dashed border-[#d9b451] bg-[#fff9e8] p-6 text-sm text-[#766a6d]">No vehicle documents were found.</div>@endforelse</div></section>

        <section x-show="activeSection === 'history'" x-cloak x-transition.opacity.duration.200ms class="space-y-5"><div><h2 class="text-2xl font-semibold tracking-tight text-[#35101a]">Entry/Exit History</h2><p class="mt-1 text-sm text-[#766a6d]">Your recorded vehicle movements.</p></div><div class="overflow-hidden rounded-2xl border border-[#e8dfce] bg-white shadow-sm"><div class="overflow-x-auto"><table class="min-w-full text-left text-xs"><thead class="bg-[#fbf8f1] text-[10px] uppercase tracking-wider text-[#766a6d]"><tr><th class="px-5 py-3">Date and time</th><th class="px-5 py-3">Plate</th><th class="px-5 py-3">Movement</th><th class="px-5 py-3">Result</th></tr></thead><tbody class="divide-y divide-[#eee7da]">@forelse ($accessLogs as $log)<tr><td class="px-5 py-4">{{ $log->scanned_at?->format('M d, Y h:i A') }}</td><td class="px-5 py-4 font-semibold">{{ $log->vehicle?->plate_number ?? '-' }}</td><td class="px-5 py-4">{{ ucfirst($log->event_type?->value ?? $log->event_type ?? '-') }}</td><td class="px-5 py-4">{{ ucfirst($log->verification_outcome?->value ?? $log->verification_outcome ?? '-') }}</td></tr>@empty<tr><td colspan="4" class="px-5 py-8 text-center text-[#766a6d]">No access history is available yet.</td></tr>@endforelse</tbody></table></div></div></section>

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
 <div><label for="owner-vehicle-color" class="mb-2 block text-sm font-medium">Color</label><input id="owner-vehicle-color" name="vehicle_color" required maxlength="50" placeholder="e.g. Pearl White" class="w-full rounded-xl border border-[#e4daca] px-4 py-3 text-sm outline-none focus:border-[#8b6b22]"></div>
 <div><label for="owner-or-expiry-date" class="mb-2 block text-sm font-medium">OR/CR expiration date</label><input id="owner-or-expiry-date" name="or_expiry_date" type="date" min="{{ now()->addDay()->toDateString() }}" required class="w-full rounded-xl border border-[#e4daca] px-4 py-3 text-sm outline-none focus:border-[#8b6b22]"><p class="mt-1 text-xs text-[#766a6d]">Enter the date printed on your OR/CR. Admin will verify it against the uploaded copy.</p></div>
        </div>
        <div class="mt-6 border-t border-[#eee7da] pt-5"><h3 class="font-semibold text-[#35101a]">Required documents</h3><p class="mt-1 text-xs text-[#766a6d]">Upload the vehicle's OR/CR as a PDF or image up to 5 MB.</p><div class="mt-4 grid gap-4 sm:grid-cols-2"><div class="flex flex-col rounded-xl border border-[#e8dfce] bg-[#fbf8f1] p-4 text-sm font-semibold"><label for="owner-or-cr-file">OR/CR photocopy</label><p id="owner-or-cr-file-status" aria-live="polite" class="mt-1 truncate text-xs font-normal text-[#766a6d]">No file selected</p><input id="owner-or-cr-file" type="file" name="documents[or_cr]" accept=".pdf,image/*" required class="mt-2 block w-full text-xs font-normal"><div id="owner-or-cr-preview" hidden class="mt-3 space-y-2"><img id="owner-or-cr-image-preview" alt="Preview of selected OR/CR image" class="hidden max-h-56 w-full rounded-lg border border-[#e8dfce] bg-white object-contain"><iframe id="owner-or-cr-pdf-preview" title="Preview of selected OR/CR PDF" class="hidden h-56 w-full rounded-lg border border-[#e8dfce] bg-white"></iframe><a id="owner-or-cr-view-link" href="#" target="_blank" rel="noopener" class="inline-flex text-xs font-semibold text-[#800000] underline hover:text-[#5b1725]">Open uploaded file</a></div></div></div></div>
        <div class="mt-6 flex justify-end gap-3 border-t border-[#eee7da] pt-5"><button type="button" onclick="document.getElementById('vehicle-registration-modal').close()" class="cursor-pointer rounded-xl border border-[#d9b451] px-4 py-2.5 text-sm font-semibold text-[#5b1725] hover:bg-[#fff9e8]">Cancel</button><button type="submit" class="cursor-pointer rounded-xl bg-[#800000] px-5 py-2.5 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-[#5b1725]">Submit for review</button></div>
    </form>
</dialog>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const modal = document.getElementById('vehicle-registration-modal');
        const orCrInput = document.getElementById('owner-or-cr-file');
        const orCrStatus = document.getElementById('owner-or-cr-file-status');
        const orCrPreview = document.getElementById('owner-or-cr-preview');
        const orCrImagePreview = document.getElementById('owner-or-cr-image-preview');
        const orCrPdfPreview = document.getElementById('owner-or-cr-pdf-preview');
        const orCrViewLink = document.getElementById('owner-or-cr-view-link');
        let orCrObjectUrl = null;

        const clearOrCrPreview = () => {
            if (orCrObjectUrl) {
                URL.revokeObjectURL(orCrObjectUrl);
                orCrObjectUrl = null;
            }

            orCrPreview.hidden = true;
            orCrImagePreview.removeAttribute('src');
            orCrPdfPreview.removeAttribute('src');
            orCrImagePreview.classList.add('hidden');
            orCrPdfPreview.classList.add('hidden');
            orCrViewLink.href = '#';
        };

        const updateOrCrPreview = () => {
            clearOrCrPreview();
            const file = orCrInput.files[0];
            const browseButton = orCrInput.parentElement.querySelector('[data-file-picker]');

            if (!file) {
                orCrStatus.textContent = 'No file selected';
                browseButton.textContent = 'Browse file';
                return;
            }

            orCrStatus.textContent = `Selected: ${file.name}`;
            browseButton.textContent = 'Change file';
            orCrObjectUrl = URL.createObjectURL(file);
            orCrPreview.hidden = false;
            orCrViewLink.href = orCrObjectUrl;

            if (file.type === 'application/pdf') {
                orCrPdfPreview.src = orCrObjectUrl;
                orCrPdfPreview.classList.remove('hidden');
            } else if (file.type.startsWith('image/')) {
                orCrImagePreview.src = orCrObjectUrl;
                orCrImagePreview.classList.remove('hidden');
            }
        };

        orCrInput.addEventListener('change', updateOrCrPreview);
        modal.addEventListener('close', () => {
            clearOrCrPreview();
            orCrInput.value = '';
            orCrStatus.textContent = 'No file selected';
            const browseButton = orCrInput.parentElement.querySelector('[data-file-picker]');
            browseButton.textContent = 'Browse file';
        });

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
            browseButton.dataset.filePicker = '';
            browseButton.className = 'mt-2 ml-auto inline-flex shrink-0 cursor-pointer rounded-lg border border-[#d9b451] px-3 py-2 text-xs font-semibold text-[#5b1725] transition hover:-translate-y-0.5 hover:bg-[#fff9e8] hover:shadow-sm active:translate-y-0';
            browseButton.addEventListener('click', () => input.click());
            input.parentElement.insertBefore(browseButton, input);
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
                    .replaceAll('â', ' - ')
                    .replaceAll('â¢', ' - ');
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