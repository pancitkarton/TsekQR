<?php # [BlazeVersion]:{v3} ?>
<?php if (isset($component)) { $__componentOriginalc8c9fd5d7827a77a31381de67195f0c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.admin','data' => ['dashboardType' => 'security','title' => 'J-CARES — Security Dashboard']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['dashboard-type' => 'security','title' => 'J-CARES — Security Dashboard']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <?php
        $todayLogs = auth()->user()->accessLogsAsOfficer()->whereDate('scanned_at', today())->get();
        $recentLogs = auth()->user()->accessLogsAsOfficer()->with(['vehicle', 'driver'])->latest('scanned_at')->take(20)->get();
        $entriesToday = $todayLogs->filter(fn ($log) => $log->event_type === \App\Enums\AccessEventType::Entry)->count();
        $exitsToday = $todayLogs->filter(fn ($log) => $log->event_type === \App\Enums\AccessEventType::Exit)->count();
        $allowedToday = $todayLogs->filter(fn ($log) => $log->isAllowed())->count();
        $deniedToday = $todayLogs->filter(fn ($log) => $log->isDenied())->count();
    ?>

    <div class="space-y-6">
        <section x-show="activeSection === 'overview'" x-cloak x-transition.opacity.duration.200ms class="space-y-6">
            <div><h2 class="text-2xl font-semibold tracking-tight text-[#35101a]">Welcome, <?php echo e(auth()->user()->name); ?>!</h2><p class="mt-1 text-sm text-[#766a6d]">Monitor vehicle movement and review your security activity.</p></div>
            <div class="security-kpis grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4"><article class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm"><p class="text-xs text-[#766a6d]">Entries today</p><p class="mt-2 text-3xl font-semibold text-[#800000]"><?php echo e($entriesToday); ?></p></article><article class="rounded-2xl border border-sky-200 bg-white p-5 shadow-sm"><p class="text-xs text-[#766a6d]">Exits today</p><p class="mt-2 text-3xl font-semibold text-sky-700"><?php echo e($exitsToday); ?></p></article><article class="rounded-2xl border border-emerald-200 bg-white p-5 shadow-sm"><p class="text-xs text-[#766a6d]">Allowed today</p><p class="mt-2 text-3xl font-semibold text-emerald-700"><?php echo e($allowedToday); ?></p></article><article class="rounded-2xl border border-rose-200 bg-white p-5 shadow-sm"><p class="text-xs text-[#766a6d]">Denied today</p><p class="mt-2 text-3xl font-semibold text-rose-700"><?php echo e($deniedToday); ?></p></article></div>

            <section class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm"><h3 class="font-semibold text-[#35101a]">Quick action</h3><p class="mt-2 text-sm text-[#766a6d]">Scan a vehicle QR code and record entry or exit after visual confirmation.</p><button type="button" @click="activeSection = 'scan'" class="mt-5 w-full cursor-pointer rounded-xl bg-[#800000] px-4 py-3 text-sm font-semibold text-white hover:bg-[#5b1725]">Scan QR code</button></section>

            <section class="overflow-hidden rounded-2xl border border-[#e8dfce] bg-white shadow-sm"><div class="flex items-center justify-between border-b border-[#eee7da] px-5 py-4"><div><h3 class="font-semibold text-[#35101a]">Recent vehicle activity</h3><p class="mt-1 text-xs text-[#766a6d]">Your latest recorded scans</p></div><button type="button" @click="activeSection = 'activity'" class="cursor-pointer text-xs font-semibold text-[#800000] hover:underline">View logs</button></div><div class="overflow-x-auto"><table class="min-w-full text-left text-xs"><thead class="bg-[#fbf8f1] text-[10px] uppercase tracking-wider text-[#766a6d]"><tr><th class="px-5 py-3">Time</th><th class="px-5 py-3">Plate</th><th class="px-5 py-3">Movement</th><th class="px-5 py-3">Result</th></tr></thead><tbody class="divide-y divide-[#eee7da]"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $recentLogs->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?><tr><td class="px-5 py-3.5"><?php echo e($log->scanned_at?->format('M d, h:i A')); ?></td><td class="px-5 py-3.5 font-semibold"><?php echo e($log->vehicle?->plate_number ?? '—'); ?></td><td class="px-5 py-3.5"><?php echo e(ucfirst($log->event_type?->value ?? '—')); ?></td><td class="px-5 py-3.5 <?php echo e($log->isAllowed() ? 'text-emerald-800' : 'text-rose-700'); ?>"><?php echo e(ucfirst($log->verification_outcome?->value ?? '—')); ?></td></tr><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?><tr><td colspan="4" class="px-5 py-8 text-center text-[#766a6d]">No scans have been recorded yet.</td></tr><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></tbody></table></div></section>
        </section>

        <section x-show="activeSection === 'scan'" x-cloak x-transition.opacity.duration.200ms class="space-y-5"><div><h2 class="text-2xl font-semibold tracking-tight text-[#35101a]">Scan Vehicle QR</h2><p class="mt-1 text-sm text-[#766a6d]">Scan the code, review the vehicle and driver information, then record movement.</p></div><?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('gate-scanner', []);

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-4162995848-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key, $__componentSlots);

echo $__html;

unset($__html);
unset($__key);
$__key = $__keyOuter;
unset($__keyOuter);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
?></section>

        <section x-show="activeSection === 'activity'" x-cloak x-transition.opacity.duration.200ms class="space-y-5" x-data="{ logSearch: '', logMovement: 'ALL' }"><div><h2 class="text-2xl font-semibold tracking-tight text-[#35101a]">Entry/Exit Activity</h2><p class="mt-1 text-sm text-[#766a6d]">Live access records attributed to your account.</p></div><div class="flex flex-col gap-2 sm:flex-row"><input x-model="logSearch" type="search" placeholder="Search plate or driver..." class="rounded-xl border border-[#e4daca] px-3 py-2 text-xs outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15"><select x-model="logMovement" class="rounded-xl border border-[#e4daca] px-3 py-2 text-xs outline-none focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/15"><option value="ALL">All movements</option><option value="entry">Entry</option><option value="exit">Exit</option></select></div><div class="overflow-hidden rounded-2xl border border-[#e8dfce] bg-white shadow-sm"><div class="overflow-x-auto"><table class="min-w-full text-left text-xs"><thead class="bg-[#fbf8f1] text-[10px] uppercase tracking-wider text-[#766a6d]"><tr><th class="px-5 py-3">Date and time</th><th class="px-5 py-3">Plate</th><th class="px-5 py-3">Driver</th><th class="px-5 py-3">Movement</th><th class="px-5 py-3">Result</th></tr></thead><tbody class="divide-y divide-[#eee7da]"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $recentLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?><tr x-show="(logSearch === '' || <?php echo e(Js::from(strtolower(($log->vehicle?->plate_number ?? '').' '.($log->driver?->name ?? '')))); ?>.includes(logSearch.toLowerCase())) && (logMovement === 'ALL' || logMovement === <?php echo e(Js::from($log->event_type?->value ?? '')); ?>)"><td class="px-5 py-4"><?php echo e($log->scanned_at?->format('M d, Y h:i A')); ?></td><td class="px-5 py-4 font-semibold"><?php echo e($log->vehicle?->plate_number ?? '—'); ?></td><td class="px-5 py-4"><?php echo e($log->driver?->name ?? '—'); ?></td><td class="px-5 py-4"><?php echo e(ucfirst($log->event_type?->value ?? '—')); ?></td><td class="px-5 py-4 <?php echo e($log->isAllowed() ? 'text-emerald-800' : 'text-rose-700'); ?>"><?php echo e(ucfirst($log->verification_outcome?->value ?? '—')); ?></td></tr><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?><tr><td colspan="5" class="px-5 py-8 text-center text-[#766a6d]">No access logs found.</td></tr><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></tbody></table></div></div></section>

        <section x-show="activeSection === 'profile'" x-cloak x-transition.opacity.duration.200ms class="space-y-5"><div><h2 class="text-2xl font-semibold tracking-tight text-[#35101a]">My Profile</h2><p class="mt-1 text-sm text-[#766a6d]">Your security personnel account information.</p></div><div class="max-w-2xl rounded-2xl border border-[#e8dfce] bg-white p-6 shadow-sm"><div class="border-b border-[#eee7da] pb-5"><h3 class="font-semibold text-[#35101a]"><?php echo e(auth()->user()->name); ?></h3><p class="mt-1 text-xs text-[#766a6d]">Security Personnel</p></div><dl class="grid gap-4 py-5 sm:grid-cols-2"><div><dt class="text-[10px] font-semibold uppercase tracking-wide text-[#766a6d]">Email</dt><dd class="mt-1 text-sm text-[#35101a]"><?php echo e(auth()->user()->email); ?></dd></div><div><dt class="text-[10px] font-semibold uppercase tracking-wide text-[#766a6d]">Affiliation</dt><dd class="mt-1 text-sm text-[#351a1d]"><?php echo e(ucfirst(auth()->user()->affiliation?->value ?? '—')); ?></dd></div><div><dt class="text-[10px] font-semibold uppercase tracking-wide text-[#766a6d]">Account status</dt><dd class="mt-1 text-sm text-emerald-700"><?php echo e(ucfirst(auth()->user()->account_status?->value ?? 'active')); ?></dd></div></dl></div></section>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3)): ?>
<?php $attributes = $__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3; ?>
<?php unset($__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc8c9fd5d7827a77a31381de67195f0c3)): ?>
<?php $component = $__componentOriginalc8c9fd5d7827a77a31381de67195f0c3; ?>
<?php unset($__componentOriginalc8c9fd5d7827a77a31381de67195f0c3); ?>
<?php endif; ?>
<?php /**PATH C:\Users\Username\Desktop\proj\vehicle\vehicle\resources\views/security-dashboard/index.blade.php ENDPATH**/ ?>