<div class="min-h-screen bg-slate-100 px-6 py-10 text-slate-900">
    <div class="mx-auto max-w-4xl">
        <div class="mb-8 flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wider text-blue-600">Campus Vehicle System</p>
                <h1 class="mt-2 text-3xl font-bold">Gate Scanner</h1>
            </div>
            <a href="{{ route('dashboard') }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">Dashboard</a>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <section class="rounded-2xl bg-white p-6 shadow-xl">
                <h2 class="text-xl font-semibold">Scan vehicle QR code</h2>
                <p class="mt-1 text-sm text-slate-500">Enter the QR value while the webcam scanner is being connected.</p>

                <label for="qrToken" class="mt-6 block text-sm font-medium">QR token</label>
                <input wire:model="qrToken" id="qrToken" type="text" class="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2.5" placeholder="Scan or enter QR token">
                <button wire:click="scanVehicle" type="button" class="mt-4 w-full rounded-lg bg-blue-600 px-4 py-2.5 font-semibold text-white hover:bg-blue-700">Find vehicle</button>

                @if ($vehiclePlate)
                    <div class="mt-6 rounded-lg bg-slate-50 p-4">
                        <p class="text-sm text-slate-500">Vehicle</p>
                        <p class="text-lg font-bold">{{ $vehiclePlate }}</p>
                    </div>
                @endif
            </section>

            <section class="rounded-2xl bg-white p-6 shadow-xl">
                <h2 class="text-xl font-semibold">Select driver</h2>
                <p class="mt-1 text-sm text-slate-500">The guard must visually compare the driver with the displayed photo.</p>

                @if ($availableDrivers->isNotEmpty())
                    <div class="mt-6 space-y-3">
                        @foreach ($availableDrivers as $driver)
                            <label class="flex cursor-pointer items-center gap-3 rounded-lg border border-slate-200 p-3 hover:bg-slate-50">
                                <input wire:model="selectedDriverID" type="radio" name="selectedDriverID" value="{{ $driver->id }}">
                                <span>
                                    <span class="block font-medium">{{ $driver->name }}</span>
                                    <span class="block text-sm text-slate-500">{{ $driver->email }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>

                    <select wire:model="eventType" class="mt-5 w-full rounded-lg border border-slate-300 px-3 py-2.5">
                        <option value="entry">Entry</option>
                        <option value="exit">Exit</option>
                    </select>
                    <button wire:click="processScan" type="button" class="mt-4 w-full rounded-lg bg-emerald-600 px-4 py-2.5 font-semibold text-white hover:bg-emerald-700">Verify access</button>
                @else
                    <p class="mt-6 rounded-lg bg-slate-50 p-4 text-sm text-slate-500">Scan a vehicle to display its authorized drivers.</p>
                @endif

                @if ($scanResult)
                    <p class="mt-6 rounded-lg p-4 text-sm font-semibold {{ $statusColor === 'green' ? 'bg-emerald-100 text-emerald-800' : ($statusColor === 'amber' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800') }}">{{ $scanResult }}</p>
                @endif
            </section>
        </div>
    </div>
</div>
