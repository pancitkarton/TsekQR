<div x-data="{ showVerifyConfirm: false, showReportConfirm: false, cameraRunning: false, confirmMovement: 'entry' }" wire:poll.10s class="rounded-2xl border border-[#e8dfce] bg-white p-5 text-[#241a1d] shadow-sm sm:p-6">
    <div class="flex items-start justify-between gap-4"><div><h3 class="mt-1 text-lg font-semibold text-[#35101a]">Scan vehicle or temporary QR code</h3><p class="mt-1 text-sm text-[#766a6d]">Review the details, then record movement or report an incident.</p></div><span class="rounded-full bg-[#fff9e8] px-2.5 py-1 text-[10px] font-semibold text-[#8b6b22]">Camera</span></div>

    <div class="mt-5 grid gap-4 md:grid-cols-2">
        <div class="rounded-xl border border-[#eee7da] p-4">
            <label for="qrToken" class="block text-xs font-semibold text-[#35101a]">Enter QR Token</label>
            <div class="mt-2 flex gap-2">
                <input wire:model="qrToken" id="qrToken" type="text" class="min-w-0 flex-1 rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#d9b451]" placeholder="Vehicle or temporary-pass token">
                <button wire:click="scanVehicle" type="button" class="cursor-pointer rounded-xl bg-[#800000] px-4 py-2.5 text-xs font-semibold text-white">Find</button>
            </div>
        </div>
        <div class="rounded-xl border border-[#eee7da] p-4">
            <p class="mb-3 text-xs font-semibold text-[#35101a]">Search Plate Number</p>
            <livewire:plate-search :navigate-to-scanner="true" />
        </div>
    </div>

    <div id="qr-reader" wire:ignore class="mt-5 flex min-h-64 items-center justify-center overflow-hidden rounded-xl border-2 border-dashed border-[#d9b451]/70 bg-[#fbf8f1] p-6 text-center"><div class="space-y-2 text-[#766a6d]"><div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-[#800000] shadow-sm"><svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4h5v5H4zM15 4h5v5h-5zM4 15h5v5H4zM15 15h2v2h-2zM19 15v5M15 19h2" /></svg></div><p class="font-semibold text-[#35101a]">QR camera preview</p><p class="max-w-sm text-xs leading-5">Click <strong class="text-[#800000]">Start camera</strong> to scan a registered vehicle or temporary pass.</p></div></div>
    <div class="mt-4 flex flex-wrap gap-2"><button type="button" @click="cameraRunning = true" onclick="window.startVehicleQrScanner?.()" class="cursor-pointer rounded-xl bg-[#800000] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#5b1725]">Start camera</button><button type="button" x-show="cameraRunning" @click="cameraRunning = false" onclick="window.stopVehicleQrScanner?.()" class="cursor-pointer rounded-xl border border-[#d9b451] px-4 py-2.5 text-xs font-semibold text-[#5b1725] transition hover:bg-[#fff9e8]">Stop camera</button></div>

    @if ($vehiclePlate)
        <div class="mt-5 rounded-xl border border-[#e7d7ad] bg-[#fff9e8] p-4">
    <div class="grid items-start gap-5 md:grid-cols-[minmax(0,1fr)_9rem]">
        <div>
            <p class="text-xs font-semibold text-[#766a6d]">Driver information</p>
            <p class="mt-1 text-lg font-semibold text-[#35101a]">{{ $driverName }}</p>
            <p class="mt-1 text-xs text-[#766a6d]">{{ $driverEmail ?: 'No contact provided' }}</p>
            <div class="mt-2 flex flex-wrap gap-2 text-[10px] font-semibold">
                <span class="rounded-full bg-white px-2.5 py-1 text-[#5b1725]">{{ $driverAffiliation }}</span>
                <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-emerald-800">{{ $driverStatus }}</span>
            </div>
        </div>
        <div class="rounded-2xl border border-[#e7d7ad] bg-white p-3 text-center shadow-sm">
            @if ($driverPhotoUrl)
                <img src="{{ $driverPhotoUrl }}" alt="Identification photo of {{ $driverName }}" class="mx-auto aspect-square h-28 w-28 rounded-xl object-cover ring-2 ring-[#d9b451]/40">
            @else
                <div class="mx-auto flex aspect-square h-28 w-28 items-center justify-center rounded-xl bg-[#fbf8f1] text-[10px] text-[#766a6d]">No photo</div>
            @endif
        </div>
    </div>

    <div class="mt-4 border-t border-[#e7d7ad] pt-4">
        <p class="text-xs font-semibold text-[#766a6d]">Vehicle information</p>
        <dl class="mt-3 grid grid-cols-2 gap-3 text-xs">
            <div><dt class="text-[#766a6d]">Plate number</dt><dd class="mt-1 text-lg font-semibold text-[#35101a]">{{ $vehiclePlate }}</dd></div>
            <div><dt class="text-[#766a6d]">Status</dt><dd class="mt-1 font-semibold text-emerald-800">{{ $vehicleStatus }}</dd></div>
            <div><dt class="text-[#766a6d]">Vehicle type</dt><dd class="mt-1 font-semibold text-[#35101a]">{{ $vehicleType }}</dd></div>
            <div><dt class="text-[#766a6d]">Make and model</dt><dd class="mt-1 font-semibold text-[#35101a]">{{ $vehicleMakeModel ?: 'Not provided' }}</dd></div>
            <div><dt class="text-[#766a6d]">Color</dt><dd class="mt-1 font-semibold text-[#35101a]">{{ $vehicleColor ?: 'Not provided' }}</dd></div>
        </dl>
    </div>
    <div class="mt-5 grid gap-3 sm:grid-cols-2">
        <button @click="confirmMovement = 'entry'; $wire.set('eventType', 'entry').then(() => showVerifyConfirm = true)" type="button" class="cursor-pointer rounded-xl bg-emerald-600 px-4 py-3 text-sm font-bold tracking-wide text-white hover:bg-emerald-700">Record Entry</button>
        <button @click="confirmMovement = 'exit'; $wire.set('eventType', 'exit').then(() => showVerifyConfirm = true)" type="button" class="cursor-pointer rounded-xl bg-red-600 px-4 py-3 text-sm font-bold tracking-wide text-white hover:bg-red-700">Record Exit</button>
    </div>
    <div class="mt-3 flex justify-end">
        <button @click="showReportConfirm = true" type="button" class="cursor-pointer rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-[11px] font-semibold text-red-700 hover:bg-red-100">Report violation</button>
    </div>
</div>
    @endif
    @if ($scanResult)<p class="mt-4 rounded-xl p-4 text-sm font-semibold {{ $statusColor === 'green' ? 'bg-emerald-100 text-emerald-800' : ($statusColor === 'amber' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800') }}">{{ $scanResult }}</p>@endif
<div x-show="showVerifyConfirm || showReportConfirm" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-[#241a1d]/20 p-4 backdrop-blur-sm">
    <div @click.stop class="w-full max-w-md rounded-2xl border border-[#e8dfce] bg-white p-6 shadow-2xl">
        <template x-if="showVerifyConfirm">
            <div>
                <h3 class="text-lg font-semibold text-[#35101a]">Verify and record movement?</h3>
                <p class="mt-2 text-sm leading-6 text-[#766a6d]">Confirm that the vehicle and driver details were visually checked before recording this <span x-text="confirmMovement.toUpperCase()"></span>.</p>
                <div class="mt-5 flex justify-end gap-3">
                    <button type="button" @click="showVerifyConfirm = false" class="cursor-pointer rounded-xl border border-[#d9b451] px-4 py-2.5 text-xs font-semibold text-[#5b1725] hover:bg-[#fff9e8]">Cancel</button>
                    <button type="button" wire:click="processScan" @click="showVerifyConfirm = false" class="cursor-pointer rounded-xl bg-[#800000] px-4 py-2.5 text-xs font-semibold text-white hover:bg-[#5b1725]">Confirm verification</button>
                </div>
            </div>
        </template>
        <template x-if="showReportConfirm">
            <div>
                <h3 class="text-lg font-semibold text-[#35101a]">Report this vehicle?</h3>
                <p class="mt-2 text-sm leading-6 text-[#766a6d]">This will open the violation report form for the selected vehicle or temporary pass.</p>
                <div class="mt-5 flex justify-end gap-3">
                    <button type="button" @click="showReportConfirm = false" class="cursor-pointer rounded-xl border border-[#d9b451] px-4 py-2.5 text-xs font-semibold text-[#5b1725] hover:bg-[#fff9e8]">Cancel</button>
                    <button type="button" wire:click="openViolationReport" @click="showReportConfirm = false" class="cursor-pointer rounded-xl bg-[#800000] px-4 py-2.5 text-xs font-semibold text-white hover:bg-[#5b1725]">Continue to report</button>
                </div>
            </div>
        </template>
    </div>
</div>
 @script
<script>
    let vehicleQrScanner = null;
    window.startVehicleQrScanner = async () => {
        if (vehicleQrScanner) return;
        try {
            vehicleQrScanner = new Html5Qrcode('qr-reader');
            await vehicleQrScanner.start({ facingMode: 'environment' }, { fps: 10, qrbox: { width: 250, height: 250 } }, async (decodedText) => {
                await window.stopVehicleQrScanner();
                await $wire.set('qrToken', decodedText);
                await $wire.call('scanVehicle');
            }, () => {});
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


</div>






