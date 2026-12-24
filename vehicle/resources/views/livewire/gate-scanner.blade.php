<div
    x-data="{
        mode: 'camera',
        cameraRunning: false,
        usedCamera: false,
        showVerifyConfirm: false,
        showReportConfirm: false,
        confirmMovement: 'entry',
        startCamera() {
            this.usedCamera = true;
            this.cameraRunning = true;
            window.startVehicleQrScanner?.();
        },
        stopCamera() {
            this.cameraRunning = false;
            window.stopVehicleQrScanner?.();
        },
        async clearScan(restartCamera = false) {
            this.$wire.set('scanResult', null, false);
            this.$wire.set('statusColor', null, false);
            await this.$wire.call('resetScannerState');
            if (restartCamera && this.usedCamera) {
                this.mode = 'camera';
                this.$nextTick(() => this.startCamera());
            }
        },
    }"
    x-init="$wire.$watch('vehiclePlate', (value) => { if (value && cameraRunning) stopCamera(); })"
    @qr-camera-stopped.window="cameraRunning = false"
    @qr-camera-error.window="cameraRunning = false; mode = 'token'"
    wire:poll.10s
    class="relative mx-auto w-full max-w-2xl text-[#241a1d]"
>
    @php
        $msg = (string) $scanResult;
        $hasVehicle = filled($vehiclePlate);

        $screen = match (true) {
            $hasVehicle && $statusColor === 'green' => 'verified',
            $hasVehicle && $statusColor === 'amber' => 'review',
            $hasVehicle => 'blocked',
            str_starts_with($msg, 'AUTHORIZED') => 'recorded',
            str_starts_with($msg, 'DENIED') => 'denied',
            default => 'ready',
        };
        $isResult = $screen !== 'ready';
        $reason = str_contains($msg, ': ') ? \Illuminate\Support\Str::after($msg, ': ') : $msg;

        [$verdictBg, $eyebrow, $title, $icon] = match ($screen) {
            'verified' => ['bg-emerald-600', 'Verified', 'Access allowed', 'check'],
            'review' => ['bg-amber-500', 'Temporary pass', 'Check the pass', 'alert'],
            'blocked' => ['bg-red-600', 'Not eligible', 'Access denied', 'x'],
            'recorded' => ['bg-emerald-600', 'Recorded', ucfirst($eventType) . ' logged', 'check'],
            'denied' => ['bg-red-600', 'Scan result', 'Access denied', 'x'],
            default => ['', '', '', ''],
        };

        $driverOk = $screen === 'review' || strtolower((string) $driverStatus) === 'active';
        $vehicleStatusLower = strtolower((string) $vehicleStatus);
        $vehicleOk = str_contains($vehicleStatusLower, 'active') && ! str_contains($vehicleStatusLower, 'inactive');
        $initials = collect(explode(' ', trim((string) $driverName)))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
    @endphp

    <style>
        #qr-reader { min-height: 340px; }
        #qr-reader video { width: 100% !important; height: 340px !important; object-fit: cover; }
        #qr-reader__scan_region { min-height: 340px !important; }
        #qr-shaded-region { display: none !important; }
        @media (max-width: 640px) {
            #qr-reader { min-height: 300px; }
            #qr-reader video, #qr-reader__scan_region { height: 300px !important; min-height: 300px !important; }
        }
        @keyframes tsek-scan-line { 0% { top: 4%; } 100% { top: 96%; } }
        .tsek-scan-line { animation: tsek-scan-line 1.8s ease-in-out infinite alternate; }
    </style>

    {{-- Checking overlay --}}
    <div wire:loading.flex wire:target="scanVehicle,processScan" class="absolute inset-0 z-30 flex-col items-center justify-center gap-3 rounded-3xl bg-white/80 backdrop-blur-[2px]">
        <svg class="h-9 w-9 animate-spin text-[#800000]" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity=".2" stroke-width="3"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
        <p class="text-sm font-semibold text-[#35101a]">Checking...</p>
    </div>

    {{-- ============ STEP 1: READY TO SCAN ============ --}}
    <div class="{{ $isResult ? 'hidden' : '' }} rounded-3xl border border-[#e8dfce] bg-white p-4 shadow-sm sm:p-5">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h3 class="text-lg font-semibold text-[#35101a]">Ready to scan</h3>
                <p class="text-xs text-[#766a6d]">Main Gate</p>
            </div>
            <span x-show="cameraRunning" x-cloak class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-[11px] font-semibold text-emerald-700">
                <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-500"></span> Camera on
            </span>
        </div>

        @if ($screen === 'ready' && $msg !== '')
            <div role="status" class="mt-4 flex items-start gap-3 rounded-2xl border p-3.5 text-sm font-semibold {{ $statusColor === 'red' ? 'border-red-200 bg-red-50 text-red-800' : 'border-amber-200 bg-amber-50 text-amber-800' }}">
                <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v4"/><path d="M12 16h.01"/></svg>
                <p>{{ $msg }}</p>
            </div>
        @endif

        {{-- Mode tabs --}}
        <div class="mt-4 grid grid-cols-3 gap-1 rounded-2xl bg-[#f3ede1] p-1 text-xs font-semibold" role="tablist">
            <button type="button" @click="mode = 'camera'" :class="mode === 'camera' ? 'bg-white text-[#800000] shadow-sm' : 'text-[#766a6d] hover:text-[#35101a]'" class="cursor-pointer rounded-xl px-3 py-2.5 transition">Scan QR</button>
            <button type="button" @click="mode = 'plate'; stopCamera()" :class="mode === 'plate' ? 'bg-white text-[#800000] shadow-sm' : 'text-[#766a6d] hover:text-[#35101a]'" class="cursor-pointer rounded-xl px-3 py-2.5 transition">Plate number</button>
            <button type="button" @click="mode = 'token'; stopCamera()" :class="mode === 'token' ? 'bg-white text-[#800000] shadow-sm' : 'text-[#766a6d] hover:text-[#35101a]'" class="cursor-pointer rounded-xl px-3 py-2.5 transition">QR token</button>
        </div>

        {{-- Camera --}}
        <div x-show="mode === 'camera'" class="mt-4">
            <div class="relative overflow-hidden rounded-2xl bg-[#241a1d]">
                <div id="qr-reader" wire:ignore class="flex items-center justify-center text-center"></div>

                {{-- Viewfinder frame (always on top) --}}
                <div class="pointer-events-none absolute inset-0 z-10 flex items-center justify-center">
                    <div class="relative aspect-square h-[72%]">
                        <span class="absolute left-0 top-0 h-7 w-7 rounded-tl-xl border-l-4 border-t-4 border-[#d9b451]"></span>
                        <span class="absolute right-0 top-0 h-7 w-7 rounded-tr-xl border-r-4 border-t-4 border-[#d9b451]"></span>
                        <span class="absolute bottom-0 left-0 h-7 w-7 rounded-bl-xl border-b-4 border-l-4 border-[#d9b451]"></span>
                        <span class="absolute bottom-0 right-0 h-7 w-7 rounded-br-xl border-b-4 border-r-4 border-[#d9b451]"></span>
                        <span x-show="cameraRunning" x-cloak class="tsek-scan-line absolute inset-x-3 h-0.5 rounded-full bg-[#d9b451] shadow-[0_0_12px_2px_rgba(217,180,81,0.8)]"></span>
                    </div>
                </div>

                {{-- Idle cover --}}
                <div x-show="!cameraRunning" class="absolute inset-0 z-20 flex flex-col items-center justify-center gap-3 bg-[#241a1d]/85 p-6 text-center backdrop-blur-[2px]">
                    <svg class="h-10 w-10 text-[#d9b451]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"/><circle cx="12" cy="13" r="3"/></svg>
                    <p class="text-sm text-white/70">Point the camera at a vehicle or temporary pass QR code.</p>
                    <button type="button" @click="startCamera()" class="cursor-pointer rounded-2xl bg-[#d9b451] px-8 py-3.5 text-sm font-bold text-[#35101a] shadow-lg transition hover:bg-[#e6c466] active:scale-95">Start camera</button>
                </div>

                <p x-show="cameraRunning" x-cloak class="pointer-events-none absolute inset-x-0 bottom-3 z-20 text-center text-[11px] font-semibold text-white/90">Keep the QR code inside the frame</p>
            </div>

            <div x-show="cameraRunning" x-cloak class="mt-3 flex justify-center">
                <button type="button" @click="stopCamera()" class="cursor-pointer rounded-xl border border-[#e4daca] px-5 py-2 text-xs font-semibold text-[#5b1725] transition hover:bg-[#fbf8f1]">Stop camera</button>
            </div>
        </div>

        {{-- Plate search --}}
        <div x-show="mode === 'plate'" x-cloak class="mt-4 rounded-2xl bg-[#fbf8f1] p-4">
            <label for="plateLookup" class="text-sm font-semibold text-[#35101a]">Search by plate number</label>
            <p class="mb-3 mt-0.5 text-xs text-[#766a6d]">Type the plate, then choose the vehicle from the list.</p>
            <livewire:plate-search :navigate-to-scanner="true" />
        </div>

        {{-- Token --}}
        <div x-show="mode === 'token'" x-cloak class="mt-4 rounded-2xl bg-[#fbf8f1] p-4">
            <label for="qrToken" class="text-sm font-semibold text-[#35101a]">Enter QR token</label>
            <p class="mb-3 mt-0.5 text-xs text-[#766a6d]">Use this when the camera is not available, or with a handheld scanner.</p>
            <div class="flex gap-2">
                <input wire:model="qrToken" wire:keydown.enter="scanVehicle" id="qrToken" type="text" autocomplete="off" enterkeyhint="search" class="min-w-0 flex-1 rounded-xl border border-[#e4daca] bg-white px-3.5 py-3 text-sm outline-none transition focus:border-[#d9b451] focus:ring-2 focus:ring-[#d9b451]/30" placeholder="Vehicle or temporary-pass token">
                <button wire:click="scanVehicle" wire:loading.attr="disabled" wire:target="scanVehicle" type="button" class="cursor-pointer rounded-xl bg-[#800000] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#5b1725] disabled:opacity-60">Find</button>
            </div>
        </div>
    </div>

    {{-- ============ STEP 2: RESULT ============ --}}
    @if ($isResult)
        <div class="overflow-hidden rounded-3xl border border-[#e8dfce] bg-white shadow-lg">
            {{-- Verdict --}}
            <div role="status" aria-live="polite" class="{{ $verdictBg }} px-5 py-6 text-white sm:px-6">
                <div class="flex items-center gap-4">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-white/20">
                        @if ($icon === 'check')
                            <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                        @elseif ($icon === 'x')
                            <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                        @else
                            <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
                        @endif
                    </span>
                    <div class="min-w-0">
                        <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-white/80">{{ $eyebrow }}</p>
                        <p class="text-2xl font-extrabold leading-tight sm:text-3xl">{{ $title }}</p>
                    </div>
                </div>
                <p class="mt-3 text-sm leading-6 text-white/95">{{ $reason }}</p>
            </div>

            @if ($hasVehicle)
                {{-- Who is this --}}
                <div class="p-5 sm:p-6">
                    <div class="flex items-center gap-4 sm:gap-5">
                        @if ($driverPhotoUrl)
                            <img src="{{ $driverPhotoUrl }}" alt="Identification photo of {{ $driverName }}" class="h-28 w-28 shrink-0 rounded-2xl object-cover shadow ring-2 ring-[#d9b451]/60 sm:h-36 sm:w-36">
                        @else
                            <div class="flex h-28 w-28 shrink-0 flex-col items-center justify-center rounded-2xl bg-[#f3ede1] text-[#8b6b22] sm:h-36 sm:w-36">
                                <span class="text-3xl font-bold">{{ $initials }}</span>
                                <span class="mt-1 text-[10px] font-semibold uppercase tracking-wide text-[#766a6d]">No photo</span>
                            </div>
                        @endif
                        <div class="min-w-0">
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-[#766a6d]">Driver</p>
                            <p class="text-xl font-bold leading-tight text-[#35101a] sm:text-2xl">{{ $driverName }}</p>
                                        <p class="mt-0.5 break-words text-xs text-[#766a6d]">{{ $driverEmail ?: 'No contact provided' }}</p>
                                        @if ($driverIdNumber)
                                            <p class="mt-1 break-words text-xs text-[#766a6d]">University ID: {{ $driverIdNumber }}</p>
                                        @endif
                            <div class="mt-2 flex flex-wrap gap-1.5 text-[11px] font-semibold">
                                <span class="rounded-full bg-[#f3ede1] px-2.5 py-1 text-[#5b1725]">{{ $driverAffiliation }}</span>
                                <span class="rounded-full px-2.5 py-1 {{ $driverOk ? 'bg-emerald-50 text-emerald-800' : 'bg-red-50 text-red-800' }}">{{ $driverStatus }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Vehicle --}}
                    <div class="mt-5 rounded-2xl bg-[#fbf8f1] p-4">
                        <div class="flex items-center justify-between gap-3">
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-[#766a6d]">Vehicle</p>
                            <span class="rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $vehicleOk ? 'bg-emerald-50 text-emerald-800' : 'bg-red-50 text-red-800' }}">{{ $vehicleStatus }}</span>
                        </div>
                        <div class="mt-2 rounded-xl border-2 border-[#35101a]/70 bg-white px-4 py-3 text-center">
                            <p class="font-mono text-3xl font-extrabold tracking-[0.2em] text-[#35101a] sm:text-4xl">{{ $vehiclePlate }}</p>
                        </div>
                        <dl class="mt-4 grid grid-cols-2 gap-x-4 gap-y-3 text-xs sm:grid-cols-3">
                            <div><dt class="text-[#766a6d]">Type</dt><dd class="mt-0.5 text-sm font-semibold text-[#35101a]">{{ $vehicleType }}</dd></div>
                            <div><dt class="text-[#766a6d]">Make and model</dt><dd class="mt-0.5 text-sm font-semibold text-[#35101a]">{{ $vehicleMakeModel ?: 'Not provided' }}</dd></div>
                            <div><dt class="text-[#766a6d]">Color</dt><dd class="mt-0.5 text-sm font-semibold text-[#35101a]">{{ $vehicleColor ?: 'Not provided' }}</dd></div>
                            @if ($vehicleOrExpiry)
                                <div><dt class="text-[#766a6d]">OR expiry</dt><dd class="mt-0.5 text-sm font-semibold text-[#35101a]">{{ $vehicleOrExpiry }}</dd></div>
                            @endif
                        </dl>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="border-t border-[#eee7da] bg-[#fffdf8] p-5 sm:p-6">
                    @if ($screen === 'blocked')
                        <p class="mb-3 rounded-xl bg-red-50 px-3 py-2 text-xs font-medium text-red-800">Recording an entry or exit will log this attempt as denied.</p>
                    @else
                        <p class="mb-3 text-xs font-medium text-[#766a6d]">Check that the face and plate match, then record the movement.</p>
                    @endif

                    <div class="grid gap-3 sm:grid-cols-2">
                        <button @click="confirmMovement = 'entry'; $wire.set('eventType', 'entry').then(() => showVerifyConfirm = true)" type="button" class="flex min-h-[3.75rem] cursor-pointer items-center justify-center gap-2.5 rounded-2xl px-4 text-base font-bold shadow-sm transition active:scale-[0.98] {{ $screen === 'blocked' ? 'border-2 border-red-200 bg-white text-red-700 hover:bg-red-50' : 'bg-emerald-600 text-white hover:bg-emerald-700' }}">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><path d="m10 17 5-5-5-5"/><path d="M15 12H3"/></svg>
                            {{ $screen === 'blocked' ? 'Log denied entry' : 'Record entry' }}
                        </button>
                        <button @click="confirmMovement = 'exit'; $wire.set('eventType', 'exit').then(() => showVerifyConfirm = true)" type="button" class="flex min-h-[3.75rem] cursor-pointer items-center justify-center gap-2.5 rounded-2xl px-4 text-base font-bold shadow-sm transition active:scale-[0.98] {{ $screen === 'blocked' ? 'border-2 border-red-200 bg-white text-red-700 hover:bg-red-50' : 'bg-red-600 text-white hover:bg-red-700' }}">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/></svg>
                            {{ $screen === 'blocked' ? 'Log denied exit' : 'Record exit' }}
                        </button>
                    </div>

                    <div class="mt-3 grid grid-cols-2 gap-3">
                        <button @click="showReportConfirm = true" type="button" class="flex cursor-pointer items-center justify-center gap-2 rounded-xl border border-red-200 bg-red-50 px-3 py-3 text-xs font-semibold text-red-700 transition hover:bg-red-100">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><path d="M4 22v-7"/></svg>
                            Report violation
                        </button>
                        <button @click="clearScan(true)" type="button" class="cursor-pointer rounded-xl border border-[#e4daca] bg-white px-3 py-3 text-xs font-semibold text-[#5b1725] transition hover:bg-[#fbf8f1]">Cancel and scan another</button>
                    </div>
                </div>
            @else
                {{-- Finished: recorded or denied --}}
                <div class="p-5 sm:p-6">
                    <button @click="clearScan(true)" type="button" class="flex min-h-[3.5rem] w-full cursor-pointer items-center justify-center gap-2.5 rounded-2xl bg-[#800000] px-4 text-base font-bold text-white shadow-sm transition hover:bg-[#5b1725] active:scale-[0.98]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7V5a2 2 0 0 1 2-2h2"/><path d="M17 3h2a2 2 0 0 1 2 2v2"/><path d="M21 17v2a2 2 0 0 1-2 2h-2"/><path d="M7 21H5a2 2 0 0 1-2-2v-2"/><path d="M7 12h10"/></svg>
                        Scan next vehicle
                    </button>
                </div>
            @endif
        </div>
    @endif

    {{-- ============ Confirmation sheets ============ --}}
    <div x-show="showVerifyConfirm || showReportConfirm" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex items-end justify-center bg-[#241a1d]/50 p-0 backdrop-blur-sm sm:items-center sm:p-4">
        <div @click.stop class="w-full max-w-md rounded-t-3xl border border-[#e8dfce] bg-white p-6 shadow-2xl sm:rounded-3xl">
            <template x-if="showVerifyConfirm">
                <div>
                    <span class="inline-flex rounded-full px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-white" :class="confirmMovement === 'entry' ? 'bg-emerald-600' : 'bg-red-600'" x-text="confirmMovement"></span>
                    <h3 class="mt-3 text-lg font-semibold text-[#35101a]">Verify and record movement?</h3>
                    <p class="mt-2 text-sm leading-6 text-[#766a6d]">Confirm that the vehicle and driver details were visually checked before recording this <span class="font-bold text-[#35101a]" x-text="confirmMovement.toUpperCase()"></span>.</p>
                    <div class="mt-5 grid gap-2 sm:grid-cols-2">
                        <button type="button" @click="showVerifyConfirm = false" class="cursor-pointer rounded-xl border border-[#e4daca] px-4 py-3 text-sm font-semibold text-[#5b1725] hover:bg-[#fbf8f1] sm:order-1">Cancel</button>
                        <button type="button" wire:click="processScan" @click="showVerifyConfirm = false" class="cursor-pointer rounded-xl bg-[#800000] px-4 py-3 text-sm font-semibold text-white hover:bg-[#5b1725] sm:order-2">Confirm verification</button>
                    </div>
                </div>
            </template>
            <template x-if="showReportConfirm">
                <div>
                    <h3 class="text-lg font-semibold text-[#35101a]">Report this vehicle?</h3>
                    <p class="mt-2 text-sm leading-6 text-[#766a6d]">This will open the violation report form for the selected vehicle or temporary pass.</p>
                    <div class="mt-5 grid gap-2 sm:grid-cols-2">
                        <button type="button" @click="showReportConfirm = false" class="cursor-pointer rounded-xl border border-[#e4daca] px-4 py-3 text-sm font-semibold text-[#5b1725] hover:bg-[#fbf8f1]">Cancel</button>
                        <button type="button" wire:click="openViolationReport" @click="showReportConfirm = false" class="cursor-pointer rounded-xl bg-[#800000] px-4 py-3 text-sm font-semibold text-white hover:bg-[#5b1725]">Continue to report</button>
                    </div>
                </div>
            </template>
        </div>
    </div>

    @script
    <script>
        let vehicleQrScanner = null;
        let qrDecoded = false;
        const notifyCameraStopped = () => window.dispatchEvent(new CustomEvent('qr-camera-stopped'));

        window.startVehicleQrScanner = async () => {
            if (vehicleQrScanner) return;
            try {
                vehicleQrScanner = new Html5Qrcode('qr-reader');
                qrDecoded = false;
                await vehicleQrScanner.start(
                    { facingMode: { ideal: 'environment' } },
                    {
                        fps: 15,
                        aspectRatio: 1.7777778,
                        qrbox: (viewfinderWidth, viewfinderHeight) => {
                            const side = Math.floor(Math.min(viewfinderWidth, viewfinderHeight) * 0.72);
                            return { width: side, height: side };
                        },
                        videoConstraints: {
                            width: { ideal: 1280 },
                            height: { ideal: 720 },
                            facingMode: { ideal: 'environment' },
                        },
                    },
                    async (decodedText) => {
                        if (qrDecoded) return;
                        qrDecoded = true;
                        navigator.vibrate?.(80);
                        await $wire.set('scanResult', 'QR detected. Looking up vehicle...');
                        await $wire.set('statusColor', 'amber');
                        await $wire.call('scanVehicle', decodedText);
                        await window.stopVehicleQrScanner();
                    },
                    () => {}
                );
            } catch (error) {
                vehicleQrScanner = null;
                window.dispatchEvent(new CustomEvent('qr-camera-error'));
                await $wire.set('scanResult', 'Camera access was denied or unavailable. You can enter the QR token manually.');
                await $wire.set('statusColor', 'red');
            }
        };

        window.stopVehicleQrScanner = async () => {
            if (!vehicleQrScanner) return;
            try {
                await vehicleQrScanner.stop();
            } catch (error) {
                console.warn('QR scanner stop was already completed.', error);
            } finally {
                try {
                    vehicleQrScanner.clear();
                } catch (error) {
                    console.warn('QR scanner preview cleanup was incomplete.', error);
                }
                vehicleQrScanner = null;
                qrDecoded = false;
                notifyCameraStopped();
            }
        };
    </script>
    @endscript
</div>
