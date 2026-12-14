<?php # [BlazeVersion]:{v3} ?>
<div wire:poll.10s class="rounded-2xl border border-[#e8dfce] bg-white p-5 text-[#241a1d] shadow-sm sm:p-6">
    <div class="flex items-start justify-between gap-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[.16em] text-[#800000]">Security verification</p>
            <h3 class="mt-1 text-lg font-semibold text-[#35101a]">Scan vehicle QR code</h3>
            <p class="mt-1 text-sm text-[#766a6d]">Scan the vehicle QR code, then visually confirm the driver before recording movement.</p>
        </div>
        <span class="rounded-full bg-[#fff9e8] px-2.5 py-1 text-[10px] font-semibold text-[#8b6b22]">Camera</span>
    </div>

    <div id="qr-reader" wire:ignore class="mt-5 flex min-h-64 items-center justify-center overflow-hidden rounded-xl border-2 border-dashed border-[#d9b451]/70 bg-[#fbf8f1] p-6 text-center">
        <div class="space-y-2 text-[#766a6d]">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-[#800000] shadow-sm">
                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4h5v5H4zM15 4h5v5h-5zM4 15h5v5H4zM15 15h2v2h-2zM19 15v5M15 19h2" />
                </svg>
            </div>
            <p class="font-semibold text-[#35101a]">QR camera preview</p>
            <p class="max-w-sm text-xs leading-5">Click <strong class="text-[#800000]">Start camera</strong> to scan a vehicle QR code, or enter its token manually below.</p>
        </div>
    </div>

    <div class="mt-4 flex flex-wrap gap-2">
        <button type="button" onclick="window.startVehicleQrScanner?.()" class="cursor-pointer rounded-xl bg-[#800000] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#5b1725]">Start camera</button>
        <button type="button" onclick="window.stopVehicleQrScanner?.()" class="cursor-pointer rounded-xl border border-[#d9b451] px-4 py-2.5 text-xs font-semibold text-[#5b1725] transition hover:bg-[#fff9e8]">Stop camera</button>
    </div>

    <div class="mt-5 border-t border-[#eee7da] pt-5">
        <label for="qrToken" class="block text-xs font-semibold text-[#35101a]">Or enter a QR token manually</label>
        <div class="mt-2 flex gap-2">
            <input wire:model="qrToken" id="qrToken" type="text" class="min-w-0 flex-1 rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#d9b451] focus:ring-2 focus:ring-[#d9b451]/20" placeholder="Vehicle QR token">
            <button wire:click="scanVehicle" type="button" class="cursor-pointer rounded-xl bg-[#800000] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#5b1725]">Find</button>
        </div>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($vehiclePlate): ?>
        <div class="mt-5 rounded-xl border border-[#e7d7ad] bg-[#fff9e8] p-4">
            <p class="text-[10px] font-semibold uppercase tracking-wide text-[#8b6b22]">Vehicle found</p>
            <div class="mt-3 grid items-start gap-5 md:grid-cols-[minmax(0,1fr)_9rem]">
                <dl class="grid grid-cols-2 gap-3 text-xs">
                    <div><dt class="text-[#766a6d]">Plate number</dt><dd class="mt-1 text-lg font-semibold text-[#35101a]"><?php echo e($vehiclePlate); ?></dd></div>
                    <div><dt class="text-[#766a6d]">Vehicle status</dt><dd class="mt-1 font-semibold text-emerald-800"><?php echo e($vehicleStatus); ?></dd></div>
                    <div><dt class="text-[#766a6d]">Vehicle type</dt><dd class="mt-1 font-semibold text-[#35101a]"><?php echo e($vehicleType); ?></dd></div>
                    <div><dt class="text-[#766a6d]">Make and model</dt><dd class="mt-1 font-semibold text-[#35101a]"><?php echo e($vehicleMakeModel); ?></dd></div>
                    <div><dt class="text-[#766a6d]">Color</dt><dd class="mt-1 font-semibold text-[#35101a]"><?php echo e($vehicleColor); ?></dd></div>
                </dl>

                <div class="order-first rounded-2xl border border-[#e7d7ad] bg-white p-3 text-center shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md md:order-last">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($driverPhotoUrl): ?>
                        <img src="<?php echo e($driverPhotoUrl); ?>" alt="Identification photo of <?php echo e($driverName); ?>" class="mx-auto aspect-square h-28 w-28 rounded-xl object-cover ring-2 ring-[#d9b451]/40">
                    <?php else: ?>
                        <div class="flex aspect-square h-28 w-28 items-center justify-center rounded-xl bg-[#fbf8f1] text-[10px] text-[#766a6d]">No photo</div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <p class="mt-2 text-[10px] font-semibold uppercase tracking-wide text-[#8b6b22]">Driver photo</p>
                </div>
            </div>

            <div class="mt-4 border-t border-[#e7d7ad] pt-4">
                <p class="text-sm font-semibold text-[#35101a]"><?php echo e($driverName); ?></p>
                <p class="mt-1 text-xs text-[#766a6d]"><?php echo e($driverEmail); ?></p>
                <div class="mt-2 flex flex-wrap gap-2 text-[10px] font-semibold"><span class="rounded-full bg-white px-2.5 py-1 text-[#5b1725]"><?php echo e($driverAffiliation); ?></span><span class="rounded-full bg-emerald-50 px-2.5 py-1 text-emerald-800">Driver: <?php echo e($driverStatus); ?></span></div>
            </div>

            <div class="mt-5 grid gap-3 sm:grid-cols-2">
                <button wire:click="$set('eventType', 'entry')" type="button" aria-label="Record entry" class="cursor-pointer rounded-xl bg-emerald-600 px-4 py-3 text-sm font-bold tracking-wide text-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:bg-emerald-700 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-emerald-300">ENTRY</button>
                <button wire:click="$set('eventType', 'exit')" type="button" aria-label="Record exit" class="cursor-pointer rounded-xl bg-red-600 px-4 py-3 text-sm font-bold tracking-wide text-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:bg-red-700 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-red-300">EXIT</button>
            </div>

            <p class="mt-3 text-center text-xs text-[#766a6d]">Movement: <strong class="<?php echo e($eventType === 'entry' ? 'text-emerald-700' : 'text-red-700'); ?>"><?php echo e(strtoupper($eventType)); ?></strong></p>
            <button wire:click="processScan" type="button" class="mt-3 w-full cursor-pointer rounded-xl bg-[#800000] px-4 py-3 text-xs font-bold text-white shadow-md shadow-[#5b1725]/20 transition duration-200 hover:-translate-y-0.5 hover:bg-[#5b1725] hover:shadow-lg focus:outline-none focus:ring-4 focus:ring-[#d9b451]/40">Verify and record <?php echo e(strtoupper($eventType)); ?></button>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($scanResult): ?>
        <p class="mt-4 rounded-xl p-4 text-sm font-semibold <?php echo e($statusColor === 'green' ? 'bg-emerald-100 text-emerald-800' : ($statusColor === 'amber' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800')); ?>"><?php echo e($scanResult); ?></p>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

</div>

    <?php
        $__scriptKey = '2411887245-0';
        ob_start();
    ?>
<script>
    let vehicleQrScanner = null;

    window.startVehicleQrScanner = async () => {
        if (vehicleQrScanner) return;

        try {
            vehicleQrScanner = new Html5Qrcode('qr-reader');
            await vehicleQrScanner.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 250, height: 250 } },
                async (decodedText) => {
                    await window.stopVehicleQrScanner();
                    await $wire.set('qrToken', decodedText);
                    await $wire.call('scanVehicle');
                },
                () => {}
            );
        } catch (error) {
            vehicleQrScanner = null;
            await $wire.set('scanResult', 'Camera access was denied or unavailable. You can enter the QR token manually.');
            await $wire.set('statusColor', 'red');
        }
    };

    window.stopVehicleQrScanner = async () => {
        if (!vehicleQrScanner) return;
        await vehicleQrScanner.stop();
        vehicleQrScanner.clear();
        vehicleQrScanner = null;
    };
</script>
    <?php
        $__output = ob_get_clean();

        \Livewire\store($this)->push('scripts', $__output, $__scriptKey)
    ?>
<?php /**PATH C:\Users\Username\Desktop\proj\vehicle\vehicle\resources\views/livewire/gate-scanner.blade.php ENDPATH**/ ?>