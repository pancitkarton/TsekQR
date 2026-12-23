<div class="space-y-5" x-data="{ replacementFile: false }">
    <div class="grid gap-5 lg:grid-cols-2">
        <section class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm">
            <h3 class="text-lg font-semibold text-[#35101a]">Renewal Information</h3>
            <p class="mt-1 text-xs leading-5 text-[#766a6d]">Select the reason for renewal and the associated vehicle.</p>

            <dl class="mt-5 grid gap-4 sm:grid-cols-2">
                <div>
                    <dt class="text-[10px] font-semibold uppercase tracking-wide text-[#766a6d]">Registered account name</dt>
                    <dd class="mt-1 text-sm font-semibold text-[#35101a]">{{ $user->name }}</dd>
                </div>
                <div>
                    <dt class="text-[10px] font-semibold uppercase tracking-wide text-[#766a6d]">Account type</dt>
                    <dd class="mt-1 text-sm font-semibold text-[#35101a]">{{ ucfirst($user->affiliation?->value ?? 'Not provided') }}</dd>
                </div>
                <div>
                    <dt class="text-[10px] font-semibold uppercase tracking-wide text-[#766a6d]">Account status</dt>
                    <dd class="mt-1 text-sm font-semibold text-[#35101a]">{{ ucfirst($user->account_status?->value ?? 'pending') }}</dd>
                </div>
                <div>
                    <dt class="text-[10px] font-semibold uppercase tracking-wide text-[#766a6d]">Vehicle status</dt>
                    <dd class="mt-1 text-sm font-semibold text-[#35101a]">{{ ucfirst($selectedVehicle?->status?->value ?? 'Not selected') }}</dd>
                </div>
            </dl>

            <div class="mt-5 space-y-4">
                <label class="block text-xs font-semibold text-[#35101a]">
                    Renewal type or reason
                    <select wire:model.live="renewalReason" class="mt-1 w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm">
                        <option value="">Select renewal reason</option>
                        <option value="academic_cutoff">Academic cutoff</option>
                        <option value="or_expiration">OR expiration</option>
                    </select>
                </label>
                @error('renewalReason')
                    <p class="text-xs font-semibold text-red-700">{{ $message }}</p>
                @enderror

                <label class="block text-xs font-semibold text-[#35101a]">
                    Associated vehicle
                    <select wire:model.live="vehicleId" class="mt-1 w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm">
                        <option value="">Select a vehicle</option>
                        @foreach ($vehicles as $vehicle)
                            <option value="{{ $vehicle->id }}">{{ $vehicle->plate_number }} · {{ $vehicle->make }} {{ $vehicle->model }}</option>
                        @endforeach
                    </select>
                </label>
                @error('vehicleId')
                    <p class="text-xs font-semibold text-red-700">{{ $message }}</p>
                @enderror
            </div>

            @if ($selectedVehicle)
                <dl class="mt-5 grid grid-cols-2 gap-3 rounded-xl bg-[#fbf8f1] p-4 text-xs">
                    <div><dt class="text-[#766a6d]">Plate number</dt><dd class="mt-1 font-semibold text-[#35101a]">{{ $selectedVehicle->plate_number }}</dd></div>
                    <div><dt class="text-[#766a6d]">Vehicle type</dt><dd class="mt-1 font-semibold text-[#35101a]">{{ $selectedVehicle->vehicle_type }}</dd></div>
                    <div><dt class="text-[#766a6d]">Make</dt><dd class="mt-1 font-semibold text-[#35101a]">{{ $selectedVehicle->make }}</dd></div>
                    <div><dt class="text-[#766a6d]">Model</dt><dd class="mt-1 font-semibold text-[#35101a]">{{ $selectedVehicle->model }}</dd></div>
                    <div class="col-span-2"><dt class="text-[#766a6d]">Vehicle registration status</dt><dd class="mt-1 font-semibold text-[#35101a]">{{ ucfirst($selectedVehicle->registration_status?->value ?? 'pending') }}</dd></div>
                </dl>
            @endif
        </section>

        <section class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm">
            <h3 class="text-lg font-semibold text-[#35101a]">Required Document</h3>

            @if ($requiredDocument)
                <div class="mt-4 rounded-xl border border-[#e7d7ad] bg-[#fff9e8] p-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-[#8b6b22]">Upload requirement</p>
                    <p class="mt-2 text-sm font-semibold text-[#35101a]">{{ $requiredDocument }}</p>
                    @if ($renewalReason === 'academic_cutoff' && $cutoff)
                        <p class="mt-2 text-xs leading-5 text-[#766a6d]">
                            {{ $user->affiliation?->value === 'student' ? 'Student semester cutoff' : 'School-year cutoff' }}:
                            {{ $user->affiliation?->value === 'student'
                                ? $cutoff->semester_cutoff?->format('M d, Y')
                                : $cutoff->school_year_cutoff?->format('M d, Y') }}
                        </p>
                    @endif
                    @if ($selectedVehicle?->or_expiry_date)
                        <p class="mt-2 text-xs leading-5 text-[#766a6d]">Current OR expiration: {{ $selectedVehicle->or_expiry_date->format('M d, Y') }}</p>
                    @endif
                </div>
            @else
                <p class="mt-4 rounded-xl bg-[#fbf8f1] p-4 text-sm text-[#766a6d]">Select a renewal reason to display the required document.</p>
            @endif

            <p class="mt-4 text-xs leading-5 text-[#766a6d]">Upload a clear PDF, JPG, JPEG, or PNG document up to 5 MB. Ensure the document name, number, and expiration date are readable.</p>

            <label for="renewal-document" class="mt-4 flex min-h-28 cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-[#d9b451]/70 bg-[#fbf8f1] px-4 py-5 text-center">
                <span class="text-sm font-semibold text-[#35101a]">
                    {{ $renewalDocument ? 'Selected: '.$renewalDocument->getClientOriginalName() : 'Choose renewal document' }}
                </span>
                <span class="mt-1 text-xs text-[#766a6d]">PDF, JPG, JPEG, or PNG · Maximum 5 MB</span>
            </label>
            <input
                id="renewal-document"
                wire:model="renewalDocument"
                type="file"
                accept=".pdf,.jpg,.jpeg,.png"
                class="sr-only"
            >

            @if ($renewalDocument)
                <button type="button" wire:click="removeDocument" class="mt-3 w-full cursor-pointer rounded-xl border border-[#d9b451] px-4 py-2.5 text-xs font-semibold text-[#5b1725] hover:bg-[#fff9e8]">Remove / replace file</button>
            @endif

            @error('renewalDocument')
                <p class="mt-3 text-xs font-semibold text-red-700">{{ $message }}</p>
            @enderror

            <button type="button" wire:click="submitApplication" wire:loading.attr="disabled" class="mt-5 w-full cursor-pointer rounded-xl bg-[#800000] px-5 py-3 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-[#5b1725] disabled:cursor-not-allowed disabled:opacity-60">
                Submit renewal application
            </button>

            @if ($submissionMessage)
                <p class="mt-3 rounded-xl border p-3 text-xs font-semibold {{ $submissionMessageType === 'success' ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-red-200 bg-red-50 text-red-700' }}">{{ $submissionMessage }}</p>
            @endif
        </section>
    </div>

    <section class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm">
        <h3 class="text-lg font-semibold text-[#35101a]">Application Status</h3>
        @forelse ($applications as $application)
            <div class="mt-4 flex flex-col gap-3 rounded-xl border border-[#eee7da] bg-[#fbf8f1] p-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm font-semibold text-[#35101a]">{{ $application->vehicle?->plate_number }} · {{ $application->renewal_reason?->value === 'academic_cutoff' ? 'Academic Cutoff' : 'OR Expiration' }}</p>
                    <p class="mt-1 text-xs text-[#766a6d]">Submitted {{ $application->created_at?->format('M d, Y h:i A') }}</p>
                    @if ($application->remarks)
                        <p class="mt-2 text-xs font-semibold text-[#5b1725]">Admin remarks: {{ $application->remarks }}</p>
                    @endif
                </div>
                <span class="w-fit rounded-full px-3 py-1 text-xs font-semibold {{ $application->status === \App\Enums\RenewalStatus::Approved ? 'bg-emerald-50 text-emerald-800' : ($application->status === \App\Enums\RenewalStatus::Rejected ? 'bg-red-50 text-red-700' : 'bg-[#fff9e8] text-[#8b6b22]') }}">{{ ucfirst($application->status?->value ?? 'pending') }}</span>
            </div>
        @empty
            <div class="mt-4 flex flex-col gap-3 rounded-xl bg-[#fbf8f1] p-4">
                <p class="text-sm font-semibold text-[#35101a]">No application submitted</p>
                <p class="mt-1 text-xs text-[#766a6d]">Your renewal applications and administrator remarks will appear here.</p>
            </div>
        @endforelse
    </section>
</div>
