<?php # [BlazeVersion]:{v3} ?>
<div wire:poll.30s class="space-y-5">
    <div class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm sm:p-6">
        <p class="text-xs font-semibold uppercase tracking-[.16em] text-[#800000]">
            Temporary access
        </p>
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
                <select wire:model="vehicleType" class="mt-1 w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm">
                    <option>Car</option>
                    <option>Motorcycle</option>
                    <option>SUV</option>
                    <option>Van</option>
                    <option>Truck</option>
                </select>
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

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <p class="mt-3 rounded-xl bg-red-50 p-3 text-xs font-semibold text-red-700">
                <?php echo e($message); ?>

            </p>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($createdVisitor): ?>
        <div x-data x-cloak x-show="true" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-[#241a1d]/35 p-4 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="pass-created-title">
            <div class="relative max-h-[calc(100vh-2rem)] w-full max-w-2xl overflow-y-auto rounded-3xl border border-[#d9b451] bg-[#fff9e8] p-5 shadow-2xl sm:p-7">
                <button type="button" wire:click="$set('createdVisitor', null)" class="absolute right-4 top-4 cursor-pointer rounded-xl p-2 text-[#766a6d] hover:bg-white hover:text-[#800000]" aria-label="Close generated pass">✕</button>

                <div class="pr-10">
                    <p class="text-xs font-semibold uppercase tracking-[.16em] text-[#8b6b22]">Pass created</p>
                    <h4 id="pass-created-title" class="mt-1 text-2xl font-semibold text-[#35101a]">Temporary vehicle pass</h4>
                    <p class="mt-1 text-sm text-[#766a6d]">The QR pass is ready to print or download.</p>
                </div>

                <div class="mt-6 flex flex-col gap-6 sm:flex-row sm:items-center">
                    <img src="<?php echo e(route('temporary-visitor.qr', $createdVisitor)); ?>" alt="Temporary vehicle QR code" class="mx-auto h-52 w-52 rounded-xl bg-white p-2 shadow-sm sm:mx-0">

                    <dl class="grid min-w-0 flex-1 grid-cols-2 gap-4 text-sm">
                        <div><dt class="text-xs text-[#766a6d]">Vehicle owner</dt><dd class="mt-1 font-semibold"><?php echo e($createdVisitor->owner_name); ?></dd></div>
                        <div><dt class="text-xs text-[#766a6d]">Owner contact</dt><dd class="mt-1 font-semibold"><?php echo e($createdVisitor->owner_contact ?: '—'); ?></dd></div>
                        <div><dt class="text-xs text-[#766a6d]">Reason for visit</dt><dd class="mt-1 font-semibold"><?php echo e($createdVisitor->reason_for_visit); ?></dd></div>
                        <div><dt class="text-xs text-[#766a6d]">Plate number</dt><dd class="mt-1 font-semibold"><?php echo e($createdVisitor->vehicle_plate); ?></dd></div>
                        <div><dt class="text-xs text-[#766a6d]">Vehicle</dt><dd class="mt-1 font-semibold"><?php echo e($createdVisitor->vehicle_type); ?> — <?php echo e(trim($createdVisitor->vehicle_make.' '.$createdVisitor->vehicle_model) ?: '—'); ?></dd></div>
                        <div><dt class="text-xs text-[#766a6d]">Color</dt><dd class="mt-1 font-semibold"><?php echo e($createdVisitor->vehicle_color ?: '—'); ?></dd></div>
                        <div class="col-span-2"><dt class="text-xs text-[#766a6d]">Valid until</dt><dd class="mt-1 font-semibold"><?php echo e($createdVisitor->expires_at->format('M d, Y h:i A')); ?></dd></div>
                    </dl>
                </div>

                <div class="mt-7 flex flex-col-reverse gap-2 border-t border-[#e7d7ad] pt-5 sm:flex-row sm:justify-end">
                    <button type="button" wire:click="$set('createdVisitor', null)" class="cursor-pointer rounded-xl border border-[#d9b451] bg-white px-4 py-2.5 text-xs font-semibold text-[#5b1725]">Close</button>
                    <a href="<?php echo e(route('temporary-visitor.receipt', $createdVisitor)); ?>" target="_blank" class="rounded-xl bg-[#800000] px-4 py-2.5 text-center text-xs font-semibold text-white">Print / Save PDF</a>
                    <a href="<?php echo e(route('temporary-visitor.qr', $createdVisitor)); ?>" download class="rounded-xl border border-[#d9b451] bg-white px-4 py-2.5 text-center text-xs font-semibold text-[#5b1725]">Download QR image</a>
                </div>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\Users\Username\Desktop\proj\vehicle\vehicle\resources\views/livewire/temporary-visitor-pass.blade.php ENDPATH**/ ?>