<div class="rounded-2xl border border-[#e8dfce] bg-white p-5 text-[#241a1d] shadow-sm sm:p-6">
    <div class="flex items-start justify-between gap-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[.16em] text-[#800000]">Security verification</p>
            <h3 class="mt-1 text-lg font-semibold text-[#35101a]">Scan vehicle QR code</h3>
            <p class="mt-1 text-sm text-[#766a6d]">Scan the vehicle QR code, then visually confirm the driver before recording movement.</p>
        </div>
        <span class="rounded-full bg-[#fff9e8] px-2.5 py-1 text-[10px] font-semibold text-[#8b6b22]">Camera</span>
    </div>

    <div id="qr-reader" wire:ignore class="mt-5 min-h-64 overflow-hidden rounded-xl border-2 border-dashed border-[#d9b451]/70 bg-[#fbf8f1]"></div>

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

    @if ($vehiclePlate)
        <div class="mt-5 rounded-xl border border-[#e7d7ad] bg-[#fff9e8] p-4">
            <p class="text-[10px] font-semibold uppercase tracking-wide text-[#8b6b22]">Vehicle found</p>
            <p class="mt-1 text-lg font-semibold text-[#35101a]">{{ $vehiclePlate }}</p>
            <p class="text-sm text-[#766a6d]">Driver: {{ $driverName }}</p>

            <div class="mt-4 grid gap-2 sm:grid-cols-2">
                <button wire:click="$set('eventType', 'entry')" type="button" class="cursor-pointer rounded-xl border border-emerald-300 px-4 py-2.5 text-xs font-semibold text-emerald-800 transition hover:bg-emerald-50">Entry selected</button>
                <button wire:click="$set('eventType', 'exit')" type="button" class="cursor-pointer rounded-xl border border-sky-300 px-4 py-2.5 text-xs font-semibold text-sky-800 transition hover:bg-sky-50">Exit selected</button>
            </div>

            <p class="mt-3 text-xs text-[#766a6d]">Selected movement: <strong>{{ ucfirst($eventType) }}</strong></p>
            <button wire:click="processScan" type="button" class="mt-3 w-full cursor-pointer rounded-xl bg-[#800000] px-4 py-3 text-xs font-semibold text-white transition hover:bg-[#5b1725]">Verify and record {{ ucfirst($eventType) }}</button>
        </div>
    @endif

    @if ($scanResult)
        <p class="mt-4 rounded-xl p-4 text-sm font-semibold {{ $statusColor === 'green' ? 'bg-emerald-100 text-emerald-800' : ($statusColor === 'amber' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800') }}">{{ $scanResult }}</p>
    @endif

    <p class="mt-4 text-[11px] leading-5 text-[#766a6d]">The guard must visually compare the driver. No automated face recognition is used.</p>
</div>

@script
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
@endscript
