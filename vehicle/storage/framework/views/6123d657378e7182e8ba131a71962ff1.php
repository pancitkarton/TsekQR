<?php # [BlazeVersion]:{v3} ?>
<?php
    $activeTab = $activeTab === 'scenarios' ? 'overview' : $activeTab;
?>
<div x-data="{ showStatusConfirm: false, statusTarget: '' }" wire:poll.15s="refreshDashboard" class="space-y-6">
    <style>
        @keyframes fade-in {
            from { opacity: 0; transform: translateY(5px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session()->has('message')): ?>
        <div class="rounded-xl border border-[#e7d7ad] bg-[#fff9e8] px-4 py-3 text-sm font-medium text-[#5b1725] shadow-2xs">
            <?php echo e(session('message')); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeTab === 'overview'): ?>
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-[#35101a]">
 Welcome back, <?php echo e(auth()->user()?->name ?? 'Administrator'); ?>!
            </h1>
            <p class="mt-1 text-sm text-[#766a6d]">Here is your campus vehicle access overview for today.</p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-emerald-300">
            <p class="text-sm font-semibold text-[#766a6d]">Active Vehicles</p>
                <p class="mt-2 text-3xl font-semibold tracking-tight text-emerald-700"><?php echo e($kpis['active_vehicles']); ?></p>
            </div>
            <div class="rounded-2xl border border-amber-200 bg-amber-50/70 p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-amber-300">
            <p class="text-sm font-semibold text-[#766a6d]">Pending Approvals</p>
                <p class="mt-2 text-3xl font-semibold tracking-tight text-[#8b6b22]"><?php echo e($kpis['pending_approvals']); ?></p>
            </div>
            <div class="rounded-2xl border border-rose-200 bg-rose-50/70 p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-rose-300">
            <p class="text-sm font-semibold text-[#766a6d]">Suspended User Accounts</p>
                <p class="mt-2 text-3xl font-semibold tracking-tight text-[#800000]"><?php echo e($kpis['suspended_users']); ?></p>
            </div>
            <div class="rounded-2xl border border-sky-200 bg-sky-50/80 p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-sky-300">
            <p class="text-sm font-semibold text-[#766a6d]">Vehicles Registered on Campus</p>
                <p class="mt-2 text-3xl font-semibold tracking-tight text-[#5b1725]"><?php echo e($kpis['approved_vehicles']); ?> <span class="text-xs font-medium text-[#766a6d]">of <?php echo e($kpis['total_vehicles']); ?></span></p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
            <div class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="mt-1 text-base font-semibold text-[#35101a]">Recent actions</h2>
                    </div>
                    <button type="button" wire:click="switchTab('audit')" class="cursor-pointer rounded-lg border border-[#e4daca] px-3 py-1.5 text-xs font-semibold text-[#5b1725] transition hover:border-[#d9b451] hover:bg-[#fff9e8]">Audit trail</button>
                </div>
                <div class="mt-4 space-y-2">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = array_slice($auditLogs, 0, 4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $audit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div class="flex items-start justify-between gap-3 rounded-xl border border-[#eee7da] px-3 py-2.5">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-[#35101a]"><?php echo e($audit['action']); ?></p>
                                <p class="truncate text-xs text-[#766a6d]"><?php echo e($audit['target']); ?></p>
                            </div>
                            <span class="shrink-0 text-[10px] text-[#766a6d]"><?php echo e($audit['timestamp']); ?></span>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <p class="rounded-xl bg-[#fbf8f1] px-3 py-4 text-sm text-[#766a6d]">Recent administrator actions will appear here.</p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <div class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm">
                <h2 class="mt-1 text-base font-semibold text-[#35101a]">Registration status</h2>
                <div class="mt-4 grid grid-cols-2 gap-3">
                    <div class="rounded-xl bg-[#f0fdf4] p-3"><p class="text-xs text-emerald-700">Approved vehicles</p><p class="mt-1 text-xl font-semibold text-emerald-900"><?php echo e($kpis['approved_vehicles']); ?></p></div>
                    <div class="rounded-xl bg-[#eff6ff] p-3"><p class="text-xs text-blue-700">Total records</p><p class="mt-1 text-xl font-semibold text-blue-900"><?php echo e($kpis['total_vehicles']); ?></p></div>
                    <div class="rounded-xl bg-[#fff9e8] p-3"><p class="text-xs text-amber-700">Pending review</p><p class="mt-1 text-xl font-semibold text-amber-900"><?php echo e($kpis['pending_approvals']); ?></p></div>
                    <div class="rounded-xl bg-[#fff1f2] p-3"><p class="text-xs text-rose-700">Suspended accounts</p><p class="mt-1 text-xl font-semibold text-rose-900"><?php echo e($kpis['suspended_users']); ?></p></div>
                </div>
            </div>
        </div>

        
        <div class="space-y-3 rounded-2xl border border-[#e8dfce] bg-white p-4 shadow-sm">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                    </div>
                    <h2 class="mt-1 text-sm font-semibold tracking-tight text-[#35101a]">Campus Vehicle Volume Forecast</h2>
                    <p class="mt-1 text-xs text-[#766a6d]">Example: use previous vehicle-entry volumes to estimate the next month's traffic.</p>
                </div>
                <span class="inline-flex items-center rounded-xl border border-[#e7d7ad] bg-[#fff9e8] px-3 py-1.5 text-xs font-semibold text-[#5b1725]">
                    Projected Next Month: <?php echo e($forecastData['next_prediction']); ?> entries
                </span>
            </div>

            <div class="rounded-xl border border-[#e7d7ad] bg-[#fff9e8] px-4 py-3 text-xs leading-5 text-[#5b1725]">
                <strong class="font-semibold">Operational Advisory:</strong> <?php echo e($forecastData['advisory']); ?>

            </div>

            <div class="rounded-xl border border-[#eee7da] bg-[#fbf8f1] p-4">
                <div class="mb-4 flex items-center justify-between text-xs">
                    <span class="font-semibold text-[#35101a]">Monthly vehicle-entry volume</span>
                    <span class="text-[#766a6d]">Next estimate: <strong class="text-[#800000]"><?php echo e($forecastData['next_prediction']); ?></strong></span>
                </div>
                <div class="flex h-24 items-end gap-3 sm:gap-5">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $forecastData['series']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $point): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div class="flex min-w-0 flex-1 flex-col items-center gap-2">
                            <span class="text-[10px] font-semibold text-[#5b1725]"><?php echo e($point['actual']); ?></span>
                            <div class="flex h-14 w-full items-end justify-center gap-1">
                                <div class="w-1/2 rounded-t-md bg-[#800000]" style="height: <?php echo e(max(8, ($point['actual'] / $forecastData['chart_max']) * 100)); ?>%" title="Actual: <?php echo e($point['actual']); ?>"></div>
                                <div class="w-1/2 rounded-t-md bg-[#d9b451]" style="height: <?php echo e(max(8, ($point['forecast'] / $forecastData['chart_max']) * 100)); ?>%" title="Forecast: <?php echo e($point['forecast']); ?>"></div>
                            </div>
                            <span class="truncate text-[10px] text-[#766a6d]"><?php echo e(str_replace(' (Baseline)', '', $point['month'])); ?></span>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
                <div class="mt-3 flex justify-center gap-4 text-[10px] text-[#766a6d]">
                    <span><i class="mr-1 inline-block h-2 w-2 rounded-sm bg-[#800000]"></i>Actual</span>
                    <span><i class="mr-1 inline-block h-2 w-2 rounded-sm bg-[#d9b451]"></i>Smoothed forecast</span>
                </div>
            </div>

        </div>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
            <div class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="mt-1 text-base font-semibold text-[#35101a]">Pending applications</h2>
                    </div>
                    <button type="button" wire:click="switchTab('approvals')" class="cursor-pointer rounded-lg border border-[#e4daca] px-3 py-1.5 text-xs font-semibold text-[#5b1725] transition hover:border-[#d9b451] hover:bg-[#fff9e8]">View all</button>
                </div>
                <div class="mt-4 space-y-2">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = array_slice($pendingRecords, 0, 4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <button type="button" wire:click="openVerificationModal(<?php echo e($record['id']); ?>)" class="flex w-full cursor-pointer items-center justify-between rounded-xl border border-[#eee7da] px-3 py-2.5 text-left transition hover:border-[#d9b451] hover:bg-[#fffaf0]">
                            <span class="min-w-0">
                                <span class="block truncate text-sm font-semibold text-[#35101a]"><?php echo e($record['owner_name']); ?></span>
                                <span class="block text-xs text-[#766a6d]"><?php echo e($record['plate_number']); ?> - <?php echo e($record['vehicle_type']); ?></span>
                            </span>
                            <span class="ml-3 shrink-0 rounded-lg bg-[#fff9e8] px-2 py-1 text-[10px] font-bold uppercase text-[#8b6b22]">Review</span>
                        </button>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <p class="rounded-xl bg-[#fbf8f1] px-3 py-4 text-sm text-[#766a6d]">No applications are waiting for review.</p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <div class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm">
                <h2 class="mt-1 text-base font-semibold text-[#35101a]">Registration activity</h2>
                <div class="mt-4 grid grid-cols-2 gap-3">
                    <div class="rounded-xl bg-[#f0fdf4] p-3">
                        <p class="text-xs text-emerald-700">Approved vehicles</p>
                        <p class="mt-1 text-xl font-semibold text-emerald-900"><?php echo e($kpis['approved_vehicles']); ?></p>
                    </div>
                    <div class="rounded-xl bg-[#eff6ff] p-3">
                        <p class="text-xs text-blue-700">Total records</p>
                        <p class="mt-1 text-xl font-semibold text-blue-900"><?php echo e($kpis['total_vehicles']); ?></p>
                    </div>
                    <div class="rounded-xl bg-[#fff1f2] p-3">
                        <p class="text-xs text-rose-700">Suspended accounts</p>
                        <p class="mt-1 text-xl font-semibold text-rose-900"><?php echo e($kpis['suspended_users']); ?></p>
                    </div>
                    <div class="rounded-xl bg-[#fffbeb] p-3">
                        <p class="text-xs text-amber-700">Visitors inside</p>
                        <p class="mt-1 text-xl font-semibold text-amber-900"><?php echo e($kpis['visitors_inside']); ?></p>
                    </div>
                </div>
                <button type="button" wire:click="switchTab('vehicles')" class="mt-4 w-full cursor-pointer rounded-xl border border-[#e4daca] px-3 py-2.5 text-xs font-semibold text-[#5b1725] transition hover:border-[#d9b451] hover:bg-[#fff9e8]">Open vehicle registry</button>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeTab === 'logs'): ?>
        <div x-data="{ logSearch: '', logMovement: 'ALL' }" class="overflow-hidden rounded-2xl border border-[#e8dfce] bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-[#eee7da] px-6 py-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                <h2 class="mt-0.5 text-lg font-semibold tracking-tight text-[#35101a]">Gate Entry/Exit Logs</h2>
                </div>
                <div class="flex flex-col gap-2 sm:flex-row">
                    <input x-model="logSearch" type="search" placeholder="Search plate or owner..." class="rounded-xl border border-[#e4daca] px-3 py-2 text-xs outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15">
                    <select x-model="logMovement" class="rounded-xl border border-[#e4daca] px-3 py-2 text-xs outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15"><option value="ALL">All movements</option><option value="IN">Entry</option><option value="OUT">Exit</option></select>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#eee7da] text-left text-xs">
                    <thead class="bg-[#fbf8f1] font-semibold uppercase tracking-wider text-[#766a6d]">
                        <tr>
                            <th class="px-5 py-3">Timestamp</th>
                            <th class="px-5 py-3">Plate Number</th>
                            <th class="px-5 py-3">Registered Owner</th>
                            <th class="px-5 py-3">Role</th>
                            <th class="px-5 py-3">Direction</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#eee7da]">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $accessLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <tr x-show="(logSearch === '' || <?php echo e(Js::from(strtolower($log['plate_number'].' '.$log['owner_name'].' '.$log['role']))); ?>.includes(logSearch.toLowerCase())) && (logMovement === 'ALL' || logMovement === <?php echo e(Js::from($log['direction'])); ?>)" class="transition hover:bg-[#fbf8f1]/70">
                                <td class="px-5 py-3.5 text-[#766a6d]"><?php echo e($log['timestamp']); ?></td>
                                <td class="px-5 py-3.5 font-semibold text-[#35101a]"><?php echo e($log['plate_number']); ?></td>
                                <td class="px-5 py-3.5 text-[#241a1d]"><?php echo e($log['owner_name']); ?></td>
                                <td class="px-5 py-3.5 text-[#766a6d]"><?php echo e($log['role']); ?></td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex rounded-lg px-2.5 py-1 text-[11px] font-semibold <?php echo e($log['direction'] === 'IN' ? 'border border-emerald-200 bg-emerald-50 text-emerald-800' : 'border border-[#e4daca] bg-[#fbf8f1] text-[#5a4d50]'); ?>">
                                        <?php echo e($log['direction']); ?>

                                    </span>
                                </td>
                            </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeTab === 'visitors'): ?>
        <div class="overflow-hidden rounded-2xl border border-[#e8dfce] bg-white shadow-sm">
            <div class="border-b border-[#eee7da] px-6 py-4">
                <h2 class="mt-0.5 text-lg font-semibold tracking-tight text-[#35101a]">Temporary Visitor Gate Records</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#eee7da] text-left text-xs">
                    <thead class="bg-[#fbf8f1] font-semibold uppercase tracking-wider text-[#766a6d]">
                        <tr>
                            <th class="px-5 py-3">Visitor Name</th>
                            <th class="px-5 py-3">Plate Number</th>
                            <th class="px-5 py-3">Purpose</th>
                            <th class="px-5 py-3">Time In</th>
                            <th class="px-5 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#eee7da]">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $visitors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $visitor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <tr class="transition hover:bg-[#fbf8f1]/70">
                                <td class="px-5 py-3.5 font-semibold text-[#35101a]"><?php echo e($visitor['visitor_name']); ?></td>
                                <td class="px-5 py-3.5 font-semibold text-[#35101a]"><?php echo e($visitor['plate_number']); ?></td>
                                <td class="px-5 py-3.5 text-[#766a6d]"><?php echo e($visitor['purpose']); ?></td>
                                <td class="px-5 py-3.5 text-[#766a6d]"><?php echo e($visitor['time_in']); ?></td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex rounded-lg px-2.5 py-1 text-[11px] font-semibold <?php echo e(in_array($visitor['status'], ['Inside Campus', 'Pass Active'], true) ? 'border border-emerald-200 bg-emerald-50 text-emerald-800' : 'border border-[#e4daca] bg-[#fbf8f1] text-[#5a4d50]'); ?>">
                                        <?php echo e($visitor['status']); ?>

                                    </span>
                                </td>
                            </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeTab === 'account-approvals'): ?>
        <div class="overflow-hidden rounded-2xl border border-[#e8dfce] bg-white shadow-sm">
            <div class="border-b border-[#eee7da] px-6 py-4">
                <h2 class="mt-0.5 text-lg font-semibold tracking-tight text-[#35101a]">Pending Account Approvals</h2>
                <p class="mt-1 text-xs text-[#766a6d]">Review the applicant account and its submitted vehicle application together.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#eee7da] text-left text-xs">
                    <thead class="bg-[#fbf8f1] font-semibold uppercase tracking-wider text-[#766a6d]"><tr><th class="px-5 py-3">Applicant</th><th class="px-5 py-3">Email</th><th class="px-5 py-3">Vehicle</th><th class="px-5 py-3 text-right">Action</th></tr></thead>
                    <tbody class="divide-y divide-[#eee7da]">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $pendingAccountRecords; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <tr class="transition hover:bg-[#fbf8f1]/70"><td class="px-5 py-3.5 font-semibold text-[#35101a]"><?php echo e($record['owner_name']); ?></td><td class="px-5 py-3.5 text-[#766a6d]"><?php echo e($record['email']); ?></td><td class="px-5 py-3.5 font-semibold text-[#5b1725]"><?php echo e($record['plate_number']); ?> <span class="font-normal text-[#766a6d]">(<?php echo e($record['vehicle_type']); ?>)</span></td><td class="px-5 py-3.5 text-right"><button type="button" wire:click="openVerificationModal(<?php echo e($record['id']); ?>)" class="cursor-pointer rounded-xl bg-[#800000] px-3.5 py-2 text-xs font-semibold text-white transition hover:-translate-y-0.5 hover:bg-[#45111d]">Review Account</button></td></tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <tr><td colspan="4" class="px-5 py-8 text-center text-[#766a6d]">No pending account approvals.</td></tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeTab === 'vehicle-approvals'): ?>
        <div class="overflow-hidden rounded-2xl border border-[#e8dfce] bg-white shadow-sm">
            <div class="border-b border-[#eee7da] px-6 py-4">
                <h2 class="mt-0.5 text-lg font-semibold tracking-tight text-[#35101a]">Pending Vehicle Approvals</h2>
                <p class="mt-1 text-xs text-[#766a6d]">Review vehicle details and uploaded documents before activating campus access.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#eee7da] text-left text-xs">
                    <thead class="bg-[#fbf8f1] font-semibold uppercase tracking-wider text-[#766a6d]"><tr><th class="px-5 py-3">Owner</th><th class="px-5 py-3">Plate Number</th><th class="px-5 py-3">Vehicle Type</th><th class="px-5 py-3 text-right">Action</th></tr></thead>
                    <tbody class="divide-y divide-[#eee7da]">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $pendingVehicleRecords; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <tr class="transition hover:bg-[#fbf8f1]/70"><td class="px-5 py-3.5 font-semibold text-[#35101a]"><?php echo e($record['owner_name']); ?></td><td class="px-5 py-3.5 font-semibold text-[#5b1725]"><?php echo e($record['plate_number']); ?></td><td class="px-5 py-3.5 text-[#3d3033]"><?php echo e($record['vehicle_type']); ?></td><td class="px-5 py-3.5 text-right"><button type="button" wire:click="openVerificationModal(<?php echo e($record['id']); ?>)" class="cursor-pointer rounded-xl bg-[#800000] px-3.5 py-2 text-xs font-semibold text-white transition hover:-translate-y-0.5 hover:bg-[#45111d]">Review Vehicle</button></td></tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <tr><td colspan="4" class="px-5 py-8 text-center text-[#766a6d]">No pending vehicle approvals.</td></tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeTab === 'vehicles'): ?>
        <div class="overflow-hidden rounded-2xl border border-[#e8dfce] bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-[#eee7da] px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="mt-0.5 text-lg font-semibold tracking-tight text-[#35101a]">Registered Vehicles &amp; Owners</h2>
                </div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <input type="text"
                           wire:model.live.debounce.300ms="search"
                           placeholder="Search plate or owner..."
                           class="rounded-xl border border-[#e4daca] bg-white px-4 py-2.5 text-xs text-[#241a1d] outline-none transition placeholder:text-[#aa9fa1] hover:border-[#c8b47a] focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/15" />
                    <select wire:model.live="statusFilter" class="rounded-xl border border-[#e4daca] bg-white px-3.5 py-2.5 text-xs text-[#3d3033] outline-none transition hover:border-[#c8b47a] focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/15">
                        <option value="ALL">All Statuses</option>
                        <option value="ACTIVE">ACTIVE</option>
                        <option value="INACTIVE">INACTIVE</option>
                    </select>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#eee7da] text-left text-xs">
                    <thead class="bg-[#fbf8f1] font-semibold uppercase tracking-wider text-[#766a6d]">
                        <tr>
                            <th class="px-5 py-3">Plate Number</th>
                            <th class="px-5 py-3">Registered Owner</th>
                            <th class="px-5 py-3">Vehicle Type</th>
                            <th class="px-5 py-3">OR Expiry</th>
                            <th class="px-5 py-3">User Account</th>
                            <th class="px-5 py-3">Vehicle Status</th>
                            <th class="px-5 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#eee7da]">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $filteredRecords; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <tr class="transition hover:bg-[#fbf8f1]/70">
                                <td class="px-5 py-3.5 font-semibold text-[#35101a]"><?php echo e($record['plate_number']); ?></td>
                                <td class="px-5 py-3.5">
                                    <div class="font-semibold text-[#241a1d]"><?php echo e($record['owner_name']); ?></div>
                                    <div class="text-[11px] text-[#766a6d]"><?php echo e($record['role']); ?></div>
                                </td>
                                <td class="px-5 py-3.5 text-[#3d3033]"><?php echo e($record['vehicle_type']); ?></td>
                                <td class="px-5 py-3.5 text-[#766a6d]"><?php echo e($record['or_expiry'] ?? 'Not provided'); ?></td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex rounded-lg px-2.5 py-1 text-[11px] font-semibold <?php echo e($record['account_status'] === 'Active' ? 'border border-emerald-200 bg-emerald-50 text-emerald-800' : ($record['account_status'] === 'Suspended' ? 'border border-rose-200 bg-rose-50 text-[#800000]' : 'border border-[#e7d7ad] bg-[#fff9e8] text-[#8b6b22]')); ?>">
                                        <?php echo e($record['account_status']); ?>

                                    </span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex rounded-lg px-2.5 py-1 text-[11px] font-semibold <?php echo e($record['vehicle_status'] === 'ACTIVE' ? 'border border-emerald-200 bg-emerald-50 text-emerald-800' : 'border border-[#e4daca] bg-[#fbf8f1] text-[#766a6d]'); ?>">
                                        <?php echo e($record['vehicle_status']); ?>

                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right"><button type="button" wire:click="openVehicleEditor(<?php echo e($record['id']); ?>)" class="cursor-pointer rounded-xl bg-[#800000] px-3.5 py-2 text-xs font-semibold text-white transition hover:-translate-y-0.5 hover:bg-[#45111d]">Edit vehicle</button></td>
                            </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <tr>
                                <td colspan="7" class="px-5 py-8 text-center text-[#766a6d]">No matching records found.</td>
                            </tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeTab === 'vehicles' && $editingVehicleId): ?>
        <template x-teleport="body">
        <div class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto overscroll-contain bg-[#241a1d]/20 p-4 backdrop-blur-sm sm:p-6" style="backdrop-filter: blur(3px); -webkit-backdrop-filter: blur(1px);">
            <div @click.stop class="my-4 max-h-[90vh] w-full max-w-5xl space-y-6 overflow-y-auto rounded-3xl border border-[#e8dfce] bg-white p-6 text-[#241a1d] shadow-2xl sm:my-8 sm:p-8 lg:p-10">
                <div class="flex items-center justify-between"><div><h3 class="mt-1 text-base font-semibold text-[#35101a]">Edit vehicle information</h3></div><button type="button" wire:click="closeVehicleEditor" class="cursor-pointer rounded-lg px-2 py-1 text-sm text-[#766a6d] hover:bg-[#fbf8f1]">&times;</button></div>
            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">Plate number</label><input wire:model.defer="editingVehiclePlateNumber" type="text" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15"></div>
                <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">Vehicle type</label><input wire:model.defer="editingVehicleType" type="text" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15"></div>
                <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">Make</label><input wire:model.defer="editingVehicleMake" type="text" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15"></div>
                <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">Model</label><input wire:model.defer="editingVehicleModel" type="text" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15"></div>
                <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">Color</label><input wire:model.defer="editingVehicleColor" type="text" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15"></div>
                <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">OR/CR expiry</label><input wire:model.defer="editingVehicleOrExpiry" type="date" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15"></div>
            </div>
                <div class="mt-5 flex justify-end gap-3"><button type="button" wire:click="closeVehicleEditor" class="cursor-pointer rounded-xl border border-[#d9b451] px-4 py-2.5 text-xs font-semibold text-[#5b1725] hover:bg-[#fff9e8]">Cancel</button><button type="button" wire:click="saveVehicleEdit" wire:loading.attr="disabled" class="cursor-pointer rounded-xl bg-[#800000] px-4 py-2.5 text-xs font-semibold text-white hover:bg-[#45111d] disabled:cursor-not-allowed disabled:opacity-60">Save changes</button></div>
            </div>
        </div>
        </template>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeTab === 'users'): ?>
        <div class="space-y-5">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="mt-0.5 text-lg font-semibold tracking-tight text-[#35101a]">Registered Users</h2>
                    <p class="mt-1 text-xs text-[#766a6d]">View registered vehicle owners and update basic account details.</p>
                </div>
                <span class="rounded-xl border border-[#e7d7ad] bg-[#fff9e8] px-3 py-1.5 text-xs font-semibold text-[#8b6b22]"><?php echo e(count($users)); ?> users</span>
            </div>

            <div class="overflow-hidden rounded-2xl border border-[#e8dfce] bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#eee7da] text-left text-xs">
                        <thead class="bg-[#fbf8f1] font-semibold uppercase tracking-wider text-[#766a6d]"><tr><th class="px-5 py-3">User</th><th class="px-5 py-3">ID Number</th><th class="px-5 py-3">Affiliation</th><th class="px-5 py-3">Vehicles</th><th class="px-5 py-3">Account Status</th><th class="px-5 py-3 text-right">Action</th></tr></thead>
                        <tbody class="divide-y divide-[#eee7da]">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <tr class="transition hover:bg-[#fbf8f1]/70">
                                    <td class="px-5 py-3.5"><div class="font-semibold text-[#35101a]"><?php echo e($user['name']); ?></div><div class="text-[11px] text-[#766a6d]"><?php echo e($user['email']); ?></div></td>
                                    <td class="px-5 py-3.5 text-[#3d3033]"><?php echo e($user['id_number'] ?: 'Not provided'); ?></td>
                                    <td class="px-5 py-3.5 text-[#766a6d]"><?php echo e(ucfirst($user['affiliation'])); ?></td>
                                    <td class="px-5 py-3.5 font-semibold text-[#5b1725]"><?php echo e($user['vehicle_count']); ?></td>
                                    <td class="px-5 py-3.5"><span class="inline-flex rounded-lg border px-2.5 py-1 text-[11px] font-semibold uppercase <?php echo e($user['driver_status'] === 'suspended' ? 'border-rose-200 bg-rose-50 text-[#800000]' : ($user['account_status'] === 'active' ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : ($user['account_status'] === 'disabled' ? 'border-gray-300 bg-gray-100 text-gray-600' : 'border-[#e7d7ad] bg-[#fff9e8] text-[#8b6b22]'))); ?>"><?php echo e($user['driver_status'] === 'suspended' ? 'Suspended' : $user['account_status']); ?></span></td>
                                    <td class="px-5 py-3.5 text-right"><button type="button" wire:click="openUserEditor(<?php echo e($user['id']); ?>)" class="cursor-pointer rounded-xl bg-[#800000] px-3.5 py-2 text-xs font-semibold text-white transition hover:-translate-y-0.5 hover:bg-[#45111d]">Edit profile</button></td>
                                </tr>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                <tr><td colspan="6" class="px-5 py-8 text-center text-[#766a6d]">No registered vehicle owners found.</td></tr>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(false && $editingVehicleId): ?>
                <div class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm sm:p-6">
                    <div class="flex items-center justify-between"><div><h3 class="mt-1 text-base font-semibold text-[#35101a]">Edit vehicle information</h3></div><button type="button" wire:click="closeVehicleEditor" class="cursor-pointer rounded-lg px-2 py-1 text-sm text-[#766a6d] hover:bg-[#fbf8f1]">&times;</button></div>
                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">Plate number</label><input wire:model.defer="editingVehiclePlateNumber" type="text" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15"></div>
                        <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">Vehicle type</label><input wire:model.defer="editingVehicleType" type="text" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15"></div>
                        <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">Make</label><input wire:model.defer="editingVehicleMake" type="text" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15"></div>
                        <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">Model</label><input wire:model.defer="editingVehicleModel" type="text" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15"></div>
                        <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">Color</label><input wire:model.defer="editingVehicleColor" type="text" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15"></div>
                        <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">OR/CR expiry</label><input wire:model.defer="editingVehicleOrExpiry" type="date" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15"></div>
                    </div>
                    <div class="mt-5 flex justify-end gap-3"><button type="button" wire:click="closeVehicleEditor" class="cursor-pointer rounded-xl border border-[#d9b451] px-4 py-2.5 text-xs font-semibold text-[#5b1725] hover:bg-[#fff9e8]">Cancel</button><button type="button" wire:click="saveVehicleEdit" wire:loading.attr="disabled" class="cursor-pointer rounded-xl bg-[#800000] px-4 py-2.5 text-xs font-semibold text-white hover:bg-[#45111d] disabled:cursor-not-allowed disabled:opacity-60">Save changes</button></div>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($editingUserId): ?>
                <template x-teleport="body">
                <div class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto overscroll-contain bg-[#241a1d]/20 p-4 backdrop-blur-sm sm:p-6" style="backdrop-filter: blur(3px); -webkit-backdrop-filter: blur(1px);">
                    <div @click.stop class="my-4 max-h-[90vh] w-full max-w-5xl space-y-6 overflow-y-auto rounded-3xl border border-[#e8dfce] bg-white p-6 text-[#241a1d] shadow-2xl sm:my-8 sm:p-8 lg:p-10">
                        <div class="flex items-center justify-between"><div><h3 class="mt-1 text-base font-semibold text-[#35101a]">Edit user profile</h3></div><button type="button" wire:click="closeUserEditor" class="cursor-pointer rounded-lg px-2 py-1 text-sm text-[#766a6d] hover:bg-[#fbf8f1]">&times;</button></div>
                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">Full name</label><input wire:model.defer="editingUserName" type="text" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['editingUserName'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-red-700"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
                        <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">Email</label><input wire:model.defer="editingUserEmail" type="email" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['editingUserEmail'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-red-700"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
                        <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">ID number</label><input wire:model.defer="editingUserIdNumber" type="text" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['editingUserIdNumber'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-red-700"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
                        <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">Account status</label><select wire:model.defer="editingUserAccountStatus" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15"><option value="pending">Pending</option><option value="active">Active</option><option value="disabled">Disabled</option></select><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['editingUserAccountStatus'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-red-700"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
                    </div>
                        <div class="mt-5 flex justify-end gap-3"><button type="button" wire:click="closeUserEditor" class="cursor-pointer rounded-xl border border-[#d9b451] px-4 py-2.5 text-xs font-semibold text-[#5b1725] hover:bg-[#fff9e8]">Cancel</button><button type="button" wire:click="saveUserEdit" wire:loading.attr="disabled" class="cursor-pointer rounded-xl bg-[#800000] px-4 py-2.5 text-xs font-semibold text-white hover:bg-[#45111d] disabled:cursor-not-allowed disabled:opacity-60">Save changes</button></div>
                    </div>
                </div>
                </template>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeTab === 'profile'): ?>
        <section x-data="{ editingProfile: false }" class="space-y-5">
            <div>
                <h2 class="mt-0.5 text-2xl font-semibold tracking-tight text-[#35101a]">My Profile</h2>
                <p class="mt-1 text-sm text-[#766a6d]">Update your administrator account information and profile picture.</p>
            </div>

            <form wire:submit="saveAdminProfile" enctype="multipart/form-data" class="max-w-3xl rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm sm:p-6">
                <div class="flex flex-col gap-5 border-b border-[#eee7da] pb-5 sm:flex-row sm:items-center">
                    <div class="flex h-24 w-24 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-[#e7d7ad] bg-[#fff9e8]">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($profilePhoto): ?>
                            <img src="<?php echo e($profilePhoto->temporaryUrl()); ?>" alt="New profile preview" class="h-full w-full object-cover">
                        <?php elseif(auth()->user()?->photo_path): ?>
                            <img src="<?php echo e(asset('storage/' . auth()->user()->photo_path)); ?>" alt="Administrator profile photo" class="h-full w-full object-cover">
                        <?php else: ?>
                            <img src="<?php echo e(asset('images/pfp.jpg')); ?>" alt="Default profile photo" class="h-full w-full object-cover">
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <div>
                        <h3 class="font-semibold text-[#35101a]">Profile picture</h3>
                        <p class="mt-1 text-xs text-[#766a6d]">Use a JPG, PNG, or WEBP image up to 5 MB.</p>
                        <input type="file" wire:model="profilePhoto" accept="image/*" :disabled="!editingProfile" class="mt-3 block w-full cursor-pointer text-xs text-[#5b1725] file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-[#800000] file:px-3 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-[#45111d] disabled:cursor-not-allowed disabled:opacity-60">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['profilePhoto'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-red-700"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>

                <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">Full name</label><input wire:model="profileName" type="text" :disabled="!editingProfile" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15 disabled:cursor-not-allowed disabled:bg-[#fbf8f1] disabled:text-[#766a6d]"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['profileName'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-red-700"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
                    <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">Email</label><input wire:model="profileEmail" type="email" :disabled="!editingProfile" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15 disabled:cursor-not-allowed disabled:bg-[#fbf8f1] disabled:text-[#766a6d]"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['profileEmail'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-red-700"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
                    <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">ID number</label><input wire:model="profileIdNumber" type="text" :disabled="!editingProfile" class="w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15 disabled:cursor-not-allowed disabled:bg-[#fbf8f1] disabled:text-[#766a6d]"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['profileIdNumber'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-red-700"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
                    <div><label class="mb-1.5 block text-xs font-semibold text-[#3d3033]">Role</label><input value="Administrator" disabled class="w-full rounded-xl border border-[#e4daca] bg-[#fbf8f1] px-3 py-2.5 text-sm text-[#766a6d]"></div>
                </div>
                <div class="mt-5 flex justify-end gap-3"><button type="button" x-show="!editingProfile" @click="editingProfile = true" class="cursor-pointer rounded-xl bg-[#800000] px-4 py-2.5 text-xs font-semibold text-white transition hover:-translate-y-0.5 hover:bg-[#45111d]">Edit Profile</button><span x-show="editingProfile" class="flex gap-3"><button type="button" @click="editingProfile = false" class="cursor-pointer rounded-xl border border-[#d9b451] px-4 py-2.5 text-xs font-semibold text-[#5b1725] transition hover:bg-[#fff9e8]">Cancel</button><button type="submit" wire:loading.attr="disabled" class="cursor-pointer rounded-xl bg-[#800000] px-4 py-2.5 text-xs font-semibold text-white transition hover:-translate-y-0.5 hover:bg-[#45111d] disabled:cursor-not-allowed disabled:opacity-60">Save profile changes</button></span></div>
            </form>
        </section>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeTab === 'violations'): ?>
        <div class="overflow-hidden rounded-2xl border border-[#e8dfce] bg-white shadow-sm">
            <div class="border-b border-[#eee7da] px-6 py-4">
                <h2 class="mt-0.5 text-lg font-semibold tracking-tight text-[#35101a]">Violations &amp; User Account Suspensions</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#eee7da] text-left text-xs">
                    <thead class="bg-[#fbf8f1] font-semibold uppercase tracking-wider text-[#766a6d]">
                        <tr>
                            <th class="px-5 py-3">Plate Number</th>
                            <th class="px-5 py-3">Offending Owner</th>
                            <th class="px-5 py-3">Reported By</th>
                            <th class="px-5 py-3">Violation</th>
                            <th class="px-5 py-3">Account Enforcement</th>
                            <th class="px-5 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#eee7da]">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $violations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $violation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <tr class="transition hover:bg-[#fbf8f1]/70">
                                <td class="px-5 py-3.5 font-semibold text-[#35101a]"><?php echo e($violation['plate_number']); ?></td>
                                <td class="px-5 py-3.5 text-[#241a1d]"><?php echo e($violation['owner_name']); ?></td>
                                <td class="px-5 py-3.5 text-[#766a6d]"><?php echo e($violation['reported_by']); ?></td>
                                <td class="px-5 py-3.5 text-[#3d3033]"><?php echo e($violation['description']); ?></td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex rounded-lg px-2.5 py-1 text-[11px] font-semibold <?php echo e($violation['status'] === 'Suspended' ? 'border border-rose-200 bg-rose-50 text-[#800000]' : 'border border-[#e7d7ad] bg-[#fff9e8] text-[#8b6b22]'); ?>">
                                        <?php echo e($violation['status']); ?>

                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <button type="button"
                                            wire:click="openViolationReview(<?php echo e($violation['id']); ?>)"
                                            class="cursor-pointer rounded-xl bg-[#800000] px-3.5 py-2 text-xs font-semibold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-[#45111d]">
                                        Review report
                                    </button>
                                </td>
                            </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                <tr><td colspan="6" class="px-5 py-8 text-center text-[#766a6d]">No violation reports have been submitted.</td></tr>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($this->reviewingViolation): ?>
        <template x-teleport="body">
        <?php
            $reportedVehicleDocuments = collect($this->reviewingViolation->vehicle?->documents ?? []);
            $reportedUserDocuments = collect($this->reviewingViolation->offendingDriver?->documents ?? []);
            $reportedDriver = $this->reviewingViolation->offendingDriver;
        ?>
        <div class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto overscroll-contain bg-[#241a1d]/20 p-4 backdrop-blur-sm sm:p-6" style="backdrop-filter: blur(3px); -webkit-backdrop-filter: blur(3px);">
            <div class="my-4 max-h-[90vh] w-full max-w-5xl space-y-6 overflow-y-auto rounded-3xl border border-[#e8dfce] bg-white p-6 text-[#241a1d] shadow-2xl sm:my-8 sm:p-8 lg:p-10">
                <div class="flex items-start justify-between border-b border-[#eee7da] pb-4">
                    <div>
                        <h3 class="mt-1 text-xl font-semibold text-[#35101a]">
                            <?php echo e($this->reviewingViolation->vehicle?->plate_number ?? $this->reviewingViolation->temporaryVisitor?->vehicle_plate ?? 'Temporary pass'); ?>

                        </h3>
                    </div>
                    <button type="button" wire:click="closeViolationReview" class="cursor-pointer rounded-lg px-2 py-1 text-lg text-[#766a6d] hover:bg-[#fbf8f1]">&times;</button>
                </div>

                <div class="mt-5 grid gap-4 text-sm sm:grid-cols-2">
                    <div class="rounded-xl border border-[#e8dfce] bg-[#fbf8f1] p-4">
                        <p class="mt-2 font-semibold text-[#35101a]"><?php echo e($this->reviewingViolation->vehicle?->plate_number ?? $this->reviewingViolation->temporaryVisitor?->vehicle_plate ?? 'Temporary pass'); ?></p>
                        <p class="mt-1 text-[#766a6d]"><?php echo e($this->reviewingViolation->vehicle?->vehicle_type ?? $this->reviewingViolation->temporaryVisitor?->vehicle_type ?? 'Temporary vehicle pass'); ?></p>
                        <p class="mt-1 text-[#766a6d]"><?php echo e($this->reviewingViolation->vehicle?->make); ?> <?php echo e($this->reviewingViolation->vehicle?->model); ?></p>
                        <p class="mt-1 text-[#766a6d]">Color: <?php echo e($this->reviewingViolation->vehicle?->color ?? $this->reviewingViolation->temporaryVisitor?->vehicle_color ?? 'Not provided'); ?></p>
                    </div>
                    <div class="rounded-xl border border-[#e8dfce] bg-[#fbf8f1] p-4">
                        <p class="mt-2 font-semibold text-[#35101a]"><?php echo e($reportedDriver?->name ?? $this->reviewingViolation->temporaryVisitor?->owner_name ?? 'Temporary pass holder'); ?></p>
                        <p class="mt-1 text-[#766a6d]"><?php echo e($reportedDriver?->email ?? $this->reviewingViolation->temporaryVisitor?->owner_contact ?? 'No account linked'); ?></p>
                        <p class="mt-1 text-[#766a6d]">Reported by: <?php echo e($this->reviewingViolation->reportingOfficer?->name ?? 'Unknown officer'); ?></p>
                    </div>
                </div>

                <div class="mt-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-900">
                    <p class="font-semibold">Violation details</p>
                    <p class="mt-1"><?php echo e($this->reviewingViolation->violation_details); ?></p>
                </div>

                <div class="mt-6 space-y-5">
                    <div>
                        <h4 class="text-sm font-semibold text-[#35101a]">One-time user documents</h4>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($reportedUserDocuments->isEmpty()): ?>
                            <p class="mt-2 rounded-xl border border-dashed border-[#d9b451] bg-[#fff9e8] p-3 text-xs text-[#766a6d]">No personal documents were uploaded.</p>
                        <?php else: ?>
                            <div class="mt-3 grid gap-3 sm:grid-cols-2">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $reportedUserDocuments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $document): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <?php $documentUrl = route('admin.documents.view', $document->id); ?>
                                    <a href="<?php echo e($documentUrl); ?>" target="_blank" rel="noopener" class="rounded-xl border border-[#e8dfce] bg-[#fbf8f1] p-3 transition hover:border-[#d9b451]">
                                        <p class="text-xs font-semibold uppercase text-[#5b1725]"><?php echo e(str_replace('_', ' ', $document->document_type)); ?></p>
                                        <p class="mt-1 truncate text-xs text-[#766a6d]"><?php echo e($document->file_name); ?></p>
                                        <p class="mt-2 text-xs font-semibold text-[#800000]">View document</p>
                                    </a>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div>
                        <h4 class="text-sm font-semibold text-[#35101a]">Documents for this reported vehicle</h4>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($reportedVehicleDocuments->isEmpty()): ?>
                            <p class="mt-2 rounded-xl border border-dashed border-[#d9b451] bg-[#fff9e8] p-3 text-xs text-[#766a6d]">No vehicle documents were uploaded.</p>
                        <?php else: ?>
                            <div class="mt-3 grid gap-3 sm:grid-cols-2">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $reportedVehicleDocuments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $document): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <?php $documentUrl = route('admin.documents.view', $document->id); ?>
                                    <a href="<?php echo e($documentUrl); ?>" target="_blank" rel="noopener" class="rounded-xl border border-[#e8dfce] bg-[#fbf8f1] p-3 transition hover:border-[#d9b451]">
                                        <p class="text-xs font-semibold uppercase text-[#5b1725]"><?php echo e(str_replace('_', ' ', $document->document_type)); ?></p>
                                        <p class="mt-1 truncate text-xs text-[#766a6d]"><?php echo e($document->file_name); ?></p>
                                        <p class="mt-2 text-xs font-semibold text-[#800000]">View document</p>
                                    </a>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap justify-end gap-3 border-t border-[#eee7da] pt-5">
                    <button type="button" wire:click="closeViolationReview" class="cursor-pointer rounded-xl border border-[#d9b451] px-4 py-2.5 text-xs font-semibold text-[#5b1725] hover:bg-[#fff9e8]">Close</button>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($reportedDriver): ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($reportedDriver->driver_status?->value === 'suspended'): ?>
                            <button type="button" wire:click="liftViolationSuspension(<?php echo e($this->reviewingViolation->id); ?>)" class="cursor-pointer rounded-xl border border-[#d9b451] bg-[#fff9e8] px-4 py-2.5 text-xs font-semibold text-[#5b1725] hover:bg-[#f3ead3]">Lift suspension</button>
                        <?php else: ?>
                            <button type="button" wire:click="suspendUserForViolation(<?php echo e($this->reviewingViolation->id); ?>)" class="cursor-pointer rounded-xl bg-[#800000] px-4 py-2.5 text-xs font-semibold text-white hover:bg-[#45111d]">Suspend user</button>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php else: ?>
                        <span class="rounded-xl bg-[#fbf8f1] px-4 py-2.5 text-xs text-[#766a6d]">No registered user to suspend</span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>
        </template>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeTab === 'status'): ?>
        <div class="overflow-hidden rounded-2xl border border-[#e8dfce] bg-white shadow-sm">
            <div class="border-b border-[#eee7da] px-6 py-4">
                <h2 class="mt-0.5 text-lg font-semibold tracking-tight text-[#35101a]">Vehicle Status Overview (Active / Inactive)</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#eee7da] text-left text-xs">
                    <thead class="bg-[#fbf8f1] font-semibold uppercase tracking-wider text-[#766a6d]">
                        <tr>
                            <th class="px-5 py-3">Plate Number</th>
                            <th class="px-5 py-3">Registered Owner</th>
                            <th class="px-5 py-3">User Account Status</th>
                            <th class="px-5 py-3">Vehicle Status</th>
                            <th class="px-5 py-3 text-right">Status Update</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#eee7da]">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $records; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <tr class="transition hover:bg-[#fbf8f1]/70">
                                <td class="px-5 py-3.5 font-semibold text-[#35101a]"><?php echo e($record['plate_number']); ?></td>
                                <td class="px-5 py-3.5 text-[#241a1d]"><?php echo e($record['owner_name']); ?></td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex rounded-lg px-2.5 py-1 text-[11px] font-semibold <?php echo e($record['account_status'] === 'Active' ? 'border border-emerald-200 bg-emerald-50 text-emerald-800' : ($record['account_status'] === 'Suspended' ? 'border border-rose-200 bg-rose-50 text-[#800000]' : 'border border-[#e7d7ad] bg-[#fff9e8] text-[#8b6b22]')); ?>">
                                        <?php echo e($record['account_status']); ?>

                                    </span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex rounded-lg px-2.5 py-1 text-[11px] font-semibold <?php echo e($record['vehicle_status'] === 'ACTIVE' ? 'border border-emerald-200 bg-emerald-50 text-emerald-800' : 'border border-[#e4daca] bg-[#fbf8f1] text-[#766a6d]'); ?>">
                                        <?php echo e($record['vehicle_status']); ?>

                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($record['vehicle_status'] === 'ACTIVE'): ?>
                                        <button type="button"
 wire:click="prepareStatusChange(<?php echo e($record['id']); ?>, 'INACTIVE')" @click="statusTarget = 'INACTIVE'; showStatusConfirm = true"
                                                class="cursor-pointer rounded-xl border border-[#e7d7ad] bg-[#fff9e8] px-3.5 py-2 text-xs font-semibold text-[#8b6b22] transition hover:bg-[#f3ead3]">
                                            Set INACTIVE
                                        </button>
                                    <?php else: ?>
                                        <button type="button"
 wire:click="prepareStatusChange(<?php echo e($record['id']); ?>, 'ACTIVE')" @click="statusTarget = 'ACTIVE'; showStatusConfirm = true"
                                                class="cursor-pointer rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-2 text-xs font-semibold text-emerald-800 transition hover:bg-emerald-100">
                                            Set ACTIVE
                                        </button>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                            </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<div x-show="showStatusConfirm" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-[#241a1d]/20 p-4 backdrop-blur-md">
  <div @click.stop class="w-full max-w-md rounded-2xl border border-[#e8dfce] bg-white p-6 shadow-2xl">
    <h3 class="text-lg font-semibold text-[#35101a]">Change vehicle status?</h3>
    <p class="mt-2 text-sm leading-6 text-[#766a6d]">
      Are you sure you want to set this vehicle to
      <strong class="text-[#800000]" x-text="statusTarget"></strong>?
    </p>
    <div class="mt-5 flex justify-end gap-3">
      <button type="button" wire:click="cancelStatusChange" @click="showStatusConfirm = false" class="cursor-pointer rounded-xl border border-[#d9b451] px-4 py-2.5 text-xs font-semibold text-[#5b1725] transition hover:bg-[#fff9e8]">Cancel</button>
      <button type="button" wire:click="confirmStatusChange" @click="showStatusConfirm = false" wire:loading.attr="disabled" class="cursor-pointer rounded-xl bg-[#800000] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#45111d] disabled:cursor-not-allowed disabled:opacity-60">Confirm change</button>
    </div>
  </div>
</div>


    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeTab === 'reports'): ?>
        <div class="space-y-5 rounded-2xl border border-[#e8dfce] bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="mt-0.5 text-lg font-semibold tracking-tight text-[#35101a]">Administrative Reports Generator</h2>
                    <p class="mt-1 text-xs text-[#766a6d]">Exports owner-vehicle registry, gate access logs, user suspensions, and Exponential Smoothing forecast.</p>
                </div>
                <button type="button"
                        wire:click="exportReport"
                        wire:loading.attr="disabled"
                        class="no-print cursor-pointer rounded-xl bg-[#800000] px-4 py-2.5 text-xs font-semibold text-white shadow-md shadow-[#5b1725]/15 transition duration-200 hover:-translate-y-0.5 hover:bg-[#45111d] focus:outline-none focus:ring-4 focus:ring-[#d9b451]/30 disabled:cursor-not-allowed disabled:opacity-60">
                    <span wire:loading.remove wire:target="exportReport">Download CSV Report</span>
                    <span wire:loading wire:target="exportReport">Preparing report...</span>
                </button>
            </div>
            <div class="grid grid-cols-1 gap-4 text-xs sm:grid-cols-3">
                <div class="rounded-xl border border-[#e8dfce] bg-[#fbf8f1]/60 p-4">
                    <p class="font-semibold text-[#35101a]">Vehicle Registry</p>
                    <p class="mt-1 text-[#766a6d]"><?php echo e(count($records)); ?> total records ready for export.</p>
                </div>
                <div class="rounded-xl border border-[#e8dfce] bg-[#fbf8f1]/60 p-4">
                    <p class="font-semibold text-[#35101a]">Gate Entry/Exit Summary</p>
                    <p class="mt-1 text-[#766a6d]"><?php echo e(count($accessLogs)); ?> logged movements.</p>
                </div>
                <div class="rounded-xl border border-[#e7d7ad] bg-[#fff9e8] p-4">
                    <p class="font-semibold text-[#5b1725]">Projected Traffic Next Month</p>
                    <p class="mt-1 text-[#8b6b22]"><?php echo e($forecastData['next_prediction']); ?> vehicles (&alpha;=<?php echo e($forecastData['alpha']); ?>).</p>
                </div>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeTab === 'calendar'): ?>
        <div class="max-w-xl space-y-5 rounded-2xl border border-[#e8dfce] bg-white p-6 shadow-sm">
            <div>
                <h2 class="mt-0.5 text-lg font-semibold tracking-tight text-[#35101a]">Academic Validity Cutoffs (AY 2026-2027)</h2>
            </div>
            <div class="grid grid-cols-1 gap-4 text-xs sm:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium text-[#3d3033]">Student Semester Cutoff</label>
                    <input type="date" wire:model="semesterCutoff" class="w-full rounded-xl border border-[#e4daca] bg-white px-4 py-3 text-sm text-[#241a1d] outline-none transition hover:border-[#c8b47a] focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/15" />
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-[#3d3033]">Faculty / Staff School Year Cutoff</label>
                    <input type="date" wire:model="schoolYearCutoff" class="w-full rounded-xl border border-[#e4daca] bg-white px-4 py-3 text-sm text-[#241a1d] outline-none transition hover:border-[#c8b47a] focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/15" />
                </div>
            </div>
            <button type="button"
                    wire:click="saveCutoffs"
                    class="cursor-pointer rounded-xl bg-[#800000] px-5 py-3 text-xs font-semibold text-white shadow-md shadow-[#5b1725]/15 transition duration-200 hover:-translate-y-0.5 hover:bg-[#45111d] focus:outline-none focus:ring-4 focus:ring-[#d9b451]/30">
                Save Academic Cutoffs
            </button>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeTab === 'audit'): ?>
        <div class="overflow-hidden rounded-2xl border border-[#e8dfce] bg-white shadow-sm">
            <div class="border-b border-[#eee7da] px-6 py-4">
                <h2 class="mt-0.5 text-lg font-semibold tracking-tight text-[#35101a]">Immutable Administrative Audit Trail</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#eee7da] text-left text-xs">
                    <thead class="bg-[#fbf8f1] font-semibold uppercase tracking-wider text-[#766a6d]">
                        <tr>
                            <th class="px-5 py-3">Timestamp</th>
                            <th class="px-5 py-3">Admin</th>
                            <th class="px-5 py-3">Action</th>
                            <th class="px-5 py-3">Target</th>
                            <th class="px-5 py-3">Transition</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#eee7da]">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $auditLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $audit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <tr class="transition hover:bg-[#fbf8f1]/70">
                                <td class="px-5 py-3.5 text-[#766a6d]"><?php echo e($audit['timestamp']); ?></td>
                                <td class="px-5 py-3.5 text-[#241a1d]"><?php echo e($audit['admin']); ?></td>
                                <td class="px-5 py-3.5 font-semibold text-[#5b1725]"><?php echo e($audit['action']); ?></td>
                                <td class="px-5 py-3.5 text-[#3d3033]"><?php echo e($audit['target']); ?></td>
                                <td class="px-5 py-3.5 font-mono text-[#766a6d]"><?php echo e($audit['transition']); ?></td>
                            </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($this->reviewingRecord): ?>
        <template x-teleport="body">
 <div x-data="{ showDeclinePrompt: false }"
      class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto overscroll-contain bg-[#241a1d]/20 p-4 backdrop-blur-sm sm:p-6"
      style="backdrop-filter: blur(3px); -webkit-backdrop-filter: blur(1px);">
        <div class="my-4 max-h-[90vh] w-full max-w-5xl space-y-6 overflow-y-auto rounded-3xl border border-[#e8dfce] bg-white p-6 text-[#241a1d] shadow-2xl sm:my-8 sm:p-8 lg:p-10" style="border-radius: 1.5rem;">
                    <div class="flex items-start justify-between border-b border-[#eee7da] pb-4">
                        <div>
                            <h3 class="mt-1 text-xl font-semibold tracking-tight text-[#35101a]">
                                Verify Registration - <?php echo e($this->reviewingRecord['plate_number']); ?>

                            </h3>
                        </div>
                        <button type="button" wire:click="closeVerificationModal" class="cursor-pointer rounded-lg p-1 text-lg leading-none text-[#766a6d] transition hover:bg-[#fbf8f1] hover:text-[#35101a]">&times;</button>
                    </div>

                    <div class="space-y-2.5 text-sm text-[#3d3033]">
                        <p><strong class="font-semibold text-[#35101a]">Registered Owner:</strong> <?php echo e($this->reviewingRecord['owner_name']); ?> (<?php echo e($this->reviewingRecord['role']); ?>)</p>
                        <p><strong class="font-semibold text-[#35101a]">Vehicle Type:</strong> <?php echo e($this->reviewingRecord['vehicle_type']); ?></p>
                    <div>
                        <label for="reviewing-or-expiry" class="font-semibold text-[#35101a]">OR/CR Expiration Date:</label>
                        <input id="reviewing-or-expiry" type="date" wire:model="reviewingOrExpiry" required class="mt-2 block w-full rounded-xl border border-[#e4daca] bg-white px-3 py-2.5 text-sm text-[#241a1d] outline-none transition focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['reviewingOrExpiry'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-1 text-xs font-semibold text-red-700"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                        <p class="rounded-xl border border-[#e7d7ad] bg-[#fff9e8] p-3.5 text-xs leading-5 text-[#5b1725]">
                            Confirm that the LTO Driver's License (front &amp; back) restriction code matches the vehicle type and that OR/CR and COR/Employee ID are valid.
                        </p>
                    </div>

                    <div class="border-t border-[#eee7da] pt-4">
                        <h4 class="text-sm font-semibold text-[#35101a]">Uploaded Documents</h4>

                        <?php
                            $uploadedDocuments = collect($this->reviewingVehicle?->documents ?? []);
                    $violationEvidence = collect($this->reviewingViolation->documents ?? []);
                            if ($activeTab === 'account-approvals') {
                                $uploadedDocuments = $uploadedDocuments->merge($this->reviewingVehicle?->driver?->documents ?? []);
                            }
                        ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($uploadedDocuments->isEmpty()): ?>
                            <p class="mt-3 rounded-xl border border-dashed border-[#d9b451] bg-[#fff9e8] p-4 text-sm text-[#766a6d]">
                                No uploaded documents were found for this registration.
                            </p>
                        <?php else: ?>
                            <div class="mt-3 grid gap-4 sm:grid-cols-2">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $uploadedDocuments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $document): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <?php
                                        $documentUrl = route('admin.documents.view', $document->id);
                                        $isImage = str_starts_with((string) $document->mime_type, 'image/');
                                    ?>

                                    <div class="overflow-hidden rounded-xl border border-[#e8dfce] bg-[#fbf8f1]">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isImage): ?>
                                            <a href="<?php echo e($documentUrl); ?>" target="_blank" rel="noopener">
                                                <img src="<?php echo e($documentUrl); ?>" alt="<?php echo e($document->document_type); ?>" class="h-40 w-full object-contain bg-white p-2">
                                            </a>
                                        <?php else: ?>
                                            <div class="flex h-40 items-center justify-center bg-[#fff9e8] text-sm font-semibold text-[#800000]">
                                                <?php echo e(strtoupper(pathinfo($document->file_name, PATHINFO_EXTENSION) ?: 'FILE')); ?> document
                                            </div>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                        <div class="space-y-1 p-3">
                                            <p class="truncate text-xs text-[#766a6d]" title="<?php echo e($document->file_name); ?>"><?php echo e($document->file_name); ?></p>
                                            <a href="<?php echo e($documentUrl); ?>" target="_blank" rel="noopener" class="inline-block pt-1 text-xs font-semibold text-[#800000] underline hover:text-[#45111d]">
                                                Open document
                                            </a>
                                        </div>
                                    </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div class="border-t border-[#eee7da] pt-4">
                    <h4 class="text-sm font-semibold text-[#35101a]">Proof photos</h4>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($violationEvidence->isEmpty()): ?>
                        <p class="mt-2 rounded-xl border border-dashed border-[#d9b451] bg-[#fff9e8] p-3 text-xs text-[#766a6d]">
                            No proof photos were attached to this report.
                        </p>
                    <?php else: ?>
                        <div class="mt-3 grid gap-3 sm:grid-cols-2">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $violationEvidence; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $document): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <?php
                                    $documentUrl = route('admin.documents.view', $document->id);
                                ?>
                                <a href="<?php echo e($documentUrl); ?>" target="_blank" rel="noopener" class="overflow-hidden rounded-xl border border-[#e8dfce] bg-[#fbf8f1] transition hover:border-[#d9b451]">
                                    <img src="<?php echo e($documentUrl); ?>" alt="<?php echo e($document->file_name); ?>" class="h-40 w-full object-contain bg-white p-2">
                                    <span class="block truncate px-3 py-2 text-xs font-semibold text-[#800000]"><?php echo e($document->file_name); ?></span>
                                </a>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="flex justify-end gap-3 border-t border-[#eee7da] pt-4">
                        <button type="button"
                                wire:click="closeVerificationModal"
                                class="cursor-pointer rounded-xl border border-[#d9b451] px-4 py-2.5 text-xs font-semibold text-[#5b1725] transition hover:bg-[#fff9e8]">
                            Cancel
                        </button>
                        <button type="button"
                                @click="showDeclinePrompt = true"
                                wire:loading.attr="disabled"
                                class="cursor-pointer rounded-xl border border-red-300 px-4 py-2.5 text-xs font-semibold text-red-700 transition hover:bg-red-50 disabled:cursor-not-allowed disabled:opacity-60">
                            Decline
                        </button>
                        <button type="button"
                                wire:click="approveRegistration(<?php echo e($this->reviewingRecord['id']); ?>)"
                                wire:loading.attr="disabled"
                                class="cursor-pointer rounded-xl bg-[#800000] px-5 py-2.5 text-xs font-semibold text-white shadow-md shadow-[#5b1725]/15 transition duration-200 hover:-translate-y-0.5 hover:bg-[#45111d] focus:outline-none focus:ring-4 focus:ring-[#d9b451]/30">
                            <?php echo e($activeTab === 'account-approvals' ? 'Approve Account & Vehicle' : 'Approve Vehicle'); ?>

                        </button>
                    </div>

                    <div x-show="showDeclinePrompt" x-cloak x-transition.opacity class="fixed inset-0 z-[60] flex items-center justify-center bg-[#241a1d]/20 p-4 backdrop-blur-sm">
                        <div @click.stop class="w-full max-w-lg rounded-2xl border border-[#e8dfce] bg-white p-7 shadow-2xl sm:p-8">
                            <h4 class="mt-1 text-lg font-semibold text-[#35101a]">Provide a decline message</h4>
                            <p class="mt-1 text-xs leading-5 text-[#766a6d]">Explain what the applicant needs to correct before submitting again.</p>
                            <textarea id="rejection-reason" wire:model="rejectionReason" rows="4" placeholder="Example: Please upload a clearer copy of the OR/CR." class="mt-4 w-full rounded-xl border border-[#d9b451] bg-white px-3 py-2.5 text-sm text-[#35101a] outline-none transition focus:border-[#800000] focus:ring-2 focus:ring-[#d9b451]/30"></textarea>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['rejectionReason'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-xs font-semibold text-red-700"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <div class="mt-4 flex justify-end gap-3">
                                <button type="button" @click="showDeclinePrompt = false" class="cursor-pointer rounded-xl border border-[#d9b451] px-4 py-2.5 text-xs font-semibold text-[#5b1725] transition hover:bg-[#fff9e8]">Cancel</button>
                                <button type="button" wire:click="declineRegistration(<?php echo e($this->reviewingRecord['id']); ?>)" wire:loading.attr="disabled" class="cursor-pointer rounded-xl bg-red-700 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-red-800 disabled:cursor-not-allowed disabled:opacity-60">Confirm decline</button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
    </template>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>



















<?php /**PATH C:\Users\Username\Desktop\proj\vehicle\vehicle\resources\views/livewire/admin-dashboard.blade.php ENDPATH**/ ?>