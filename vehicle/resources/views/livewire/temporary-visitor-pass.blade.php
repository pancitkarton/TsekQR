<div wire:poll.30s class="space-y-5">
    <div class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm sm:p-6">
        <h3 class="mt-1 text-lg font-semibold text-[#35101a]">
            Generate temporary vehicle pass
        </h3>
        <p class="mt-1 text-sm text-[#766a6d]">
            Create a time-limited QR pass for a vehicle owner.
        </p>

        <form wire:submit="createPass" class="mt-5 grid gap-4 sm:grid-cols-2">
            <label class="text-xs font-semibold text-[#35101a]">
                Vehicle owner
                <input wire:model="ownerName" type="text" class="mt-1 w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm" required>
            </label>

            <label class="text-xs font-semibold text-[#35101a]">
                Owner contact
                <input wire:model="ownerContact" type="text" class="mt-1 w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm">
            </label>

            <label class="text-xs font-semibold text-[#35101a] sm:col-span-2">
                Reason for visit
                <textarea wire:model="reasonForVisit" rows="2" class="mt-1 w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm" placeholder="Example: Office appointment, delivery, meeting" required></textarea>
            </label>

            <label class="text-xs font-semibold text-[#35101a]">
                Vehicle plate
                <input wire:model="vehiclePlate" type="text" class="mt-1 w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm" required>
            </label>

            <label class="text-xs font-semibold text-[#35101a]">
                Vehicle type
                <select wire:model.live="vehicleType" class="mt-1 w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm">
                    <option>Car</option>
                    <option>Motorcycle</option>
                    <option>SUV</option>
                    <option>Van</option>
                    <option>Truck</option>
                    <option>Other</option>
                </select>
                @if ($vehicleType === 'Other')
                    <input wire:model="customVehicleType" type="text" class="mt-2 w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm" placeholder="Enter vehicle type" required>
                @endif
            </label>

            <label class="text-xs font-semibold text-[#35101a]">
                Make
                <input wire:model="vehicleMake" type="text" class="mt-1 w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm">
            </label>

            <label class="text-xs font-semibold text-[#35101a]">
                Model
                <input wire:model="vehicleModel" type="text" class="mt-1 w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm">
            </label>

            <label class="text-xs font-semibold text-[#35101a]">
                Color
                <input wire:model="vehicleColor" type="text" class="mt-1 w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm">
            </label>

            <label class="text-xs font-semibold text-[#35101a]">
                Pass duration
                <select wire:model="durationHours" class="mt-1 w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm">
                    <option value="within_day">Within the day (until 9:00 PM)</option>
                    <option value="1">1 hour</option>
                    <option value="4">4 hours</option>
                    <option value="8">8 hours</option>
                    <option value="24">24 hours</option>
                    <option value="48">48 hours</option>
                </select>
            </label>

            <div class="flex items-end sm:col-span-2">
                <button type="submit" class="w-full cursor-pointer rounded-xl bg-[#800000] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#5b1725]" wire:loading.attr="disabled">
                    Generate QR pass
                </button>
            </div>
        </form>

        @error('*')
            <p class="mt-3 rounded-xl bg-red-50 p-3 text-xs font-semibold text-red-700">
                {{ $message }}
            </p>
        @enderror
    </div>

    @if ($createdVisitor)
        <div x-data x-cloak x-show="true" class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto overscroll-contain bg-[#241a1d]/20 p-4 backdrop-blur-sm sm:items-center sm:p-6" role="dialog" aria-modal="true" aria-labelledby="pass-created-title">
            <div class="relative my-auto flex max-h-[calc(100vh-3rem)] w-full max-w-5xl flex-col overflow-hidden rounded-3xl border border-[#d9b451] bg-[#fff9e8] shadow-2xl">
                <button type="button" wire:click="$set('createdVisitor', null)" class="absolute right-4 top-4 cursor-pointer rounded-xl p-2 text-[#766a6d] hover:bg-white hover:text-[#800000]" aria-label="Close generated pass">-</button>

                <div class="shrink-0 p-5 pr-16 sm:p-7 sm:pr-20">
                    <h4 id="pass-created-title" class="mt-1 text-2xl font-semibold text-[#35101a]">Temporary vehicle pass</h4>
                    <p class="mt-1 text-sm text-[#766a6d]">The QR pass is ready to print or download.</p>
                </div>

                <div class="min-h-0 flex-1 overflow-y-auto px-5 pb-5 sm:px-7 sm:pb-7">
                    <div class="flex flex-col gap-6 sm:flex-row sm:items-center">
                    <img src="{{ route('temporary-visitor.qr', $createdVisitor) }}" alt="Temporary vehicle QR code" class="mx-auto h-52 w-52 rounded-xl bg-white p-2 shadow-sm sm:mx-0">

                    <dl class="grid min-w-0 flex-1 grid-cols-2 gap-4 text-sm">
                        <div><dt class="text-xs text-[#766a6d]">Vehicle owner</dt><dd class="mt-1 font-semibold">{{ $createdVisitor->owner_name }}</dd></div>
                        <div><dt class="text-xs text-[#766a6d]">Owner contact</dt><dd class="mt-1 font-semibold">{{ $createdVisitor->owner_contact ?: '-' }}</dd></div>
                        <div><dt class="text-xs text-[#766a6d]">Reason for visit</dt><dd class="mt-1 font-semibold">{{ $createdVisitor->reason_for_visit }}</dd></div>
                        <div><dt class="text-xs text-[#766a6d]">Plate number</dt><dd class="mt-1 font-semibold">{{ $createdVisitor->vehicle_plate }}</dd></div>
                        <div><dt class="text-xs text-[#766a6d]">Vehicle</dt><dd class="mt-1 font-semibold">{{ $createdVisitor->vehicle_type }} - {{ trim($createdVisitor->vehicle_make.' '.$createdVisitor->vehicle_model) ?: '-' }}</dd></div>
                        <div><dt class="text-xs text-[#766a6d]">Color</dt><dd class="mt-1 font-semibold">{{ $createdVisitor->vehicle_color ?: '-' }}</dd></div>
                        <div class="col-span-2"><dt class="text-xs text-[#766a6d]">Valid until</dt><dd class="mt-1 font-semibold">{{ $createdVisitor->expires_at->format('M d, Y h:i A') }}</dd></div>
                    </dl>
                    </div>
                </div>

                <div class="flex shrink-0 flex-col-reverse gap-2 border-t border-[#e7d7ad] p-5 sm:flex-row sm:justify-end sm:p-7">
                    <button type="button" wire:click="$set('createdVisitor', null)" class="cursor-pointer rounded-xl border border-[#d9b451] bg-white px-4 py-2.5 text-xs font-semibold text-[#5b1725]">Close</button>
                    <a href="{{ route('temporary-visitor.receipt', $createdVisitor) }}" target="_blank" class="rounded-xl bg-[#800000] px-4 py-2.5 text-center text-xs font-semibold text-white">Print / Save PDF</a>
                    <a href="{{ route('temporary-visitor.qr', $createdVisitor) }}" download class="rounded-xl border border-[#d9b451] bg-white px-4 py-2.5 text-center text-xs font-semibold text-[#5b1725]">Download QR image</a>
                </div>
            </div>
        </div>
    @endif
</div>

<script>
    document.addEventListener('click', (event) => {
        const button = event.target.closest('button');

        if (!button || (button.getAttribute('aria-label') !== 'Close generated pass' && button.textContent.trim() !== 'Close')) {
            return;
        }

        const component = button.closest('[wire\\:id]');
        const livewireComponent = component ? window.Livewire?.find(component.getAttribute('wire:id')) : null;

        if (livewireComponent) {
            event.preventDefault();
            event.stopPropagation();
            livewireComponent.$set('createdVisitor', null);
        }
    });
</script>
<script>
    document.addEventListener('click', (event) => {
        const button = event.target.closest('button');

        if (!button || (button.getAttribute('aria-label') !== 'Close generated pass' && button.textContent.trim() !== 'Close')) {
            return;
        }

        const dialog = button.closest('[role="dialog"]');

        if (dialog) {
            dialog.remove();
        }
    }, true);
</script>
