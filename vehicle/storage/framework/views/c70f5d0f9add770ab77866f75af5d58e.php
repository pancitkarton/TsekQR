<?php # [BlazeVersion]:{v3} ?>
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['dashboardType' => 'admin']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['dashboardType' => 'admin']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
    $dashboardType = $dashboardType ?? 'admin';
    $isSecurityDashboard = $dashboardType === 'security';
    $isVehicleOwnerDashboard = $dashboardType === 'owner';
    $dashboardRole = $isSecurityDashboard ? 'Security Personnel' : ($isVehicleOwnerDashboard ? 'Vehicle Owner' : 'Administration');
    $notificationCount = 0;
    $notificationItems = [];
    $pendingRegistrationCount = 0;
    $pendingAccountCount = 0;
    $pendingVehicleCount = 0;
    $openViolationCount = 0;
    $temporaryVisitorCount = 0;
    $notificationLabel = $isSecurityDashboard ? 'Recent Security Alerts' : ($isVehicleOwnerDashboard ? 'Registration Alerts' : 'Governance Alerts');
    $ownerDriverPhoto = $isVehicleOwnerDashboard && auth()->check()
        ? auth()->user()->documents()->where('document_type', 'driver_photo')->latest('created_at')->first()
        : null;
    $ownerDriverPhotoUrl = $ownerDriverPhoto
        ? route('vehicle-owner.documents.view', $ownerDriverPhoto)
        : null;

    if (auth()->check()) {
        if ($isSecurityDashboard) {
            $notificationCount = \App\Models\AccessLog::query()
                ->where('scanned_by_user_id', auth()->id())
                ->where('verification_outcome', 'denied')
                ->where('scanned_at', '>=', now()->subDay())
                ->count();
            if ($notificationCount > 0) {
                $notificationItems[] = [
                    'label' => 'Denied scans',
                    'tab' => 'activity',
                    'count' => $notificationCount,
                    'message' => 'Recorded in the last 24 hours.',
                ];
            }
        } elseif ($isVehicleOwnerDashboard) {
            $notificationCount = auth()->user()->drivenVehicles()
                ->where('registration_status', 'rejected')
                ->count();
            if ($notificationCount > 0) {
                $notificationItems[] = [
                    'label' => 'Rejected registrations',
                    'tab' => 'status',
                    'count' => $notificationCount,
                    'message' => 'Review the rejection details and update your registration.',
                ];
            }
        } else {
            $pendingRegistrationCount = \App\Models\Vehicle::query()
                ->where('registration_status', 'pending')
                ->count();
            $pendingVehicleCount = $pendingRegistrationCount;
            $pendingAccountCount = \App\Models\User::query()
                ->where('account_status', 'pending')
                ->where('role', 'user')
                ->count();
            $openViolationCount = \App\Models\ViolationLog::query()
                ->whereIn('status', ['reported', 'under_review', 'confirmed'])
                ->count();
            $notificationCount = $pendingAccountCount + $pendingVehicleCount + $openViolationCount;

            if ($pendingAccountCount > 0) {
                $notificationItems[] = [
                    'label' => 'Account approvals',
                    'tab' => 'account-approvals',
                    'count' => $pendingAccountCount,
                    'message' => 'User account' . ($pendingAccountCount === 1 ? ' is' : 's are') . ' waiting for review.',
                ];
            }

            if ($pendingVehicleCount > 0) {
                $notificationItems[] = [
                    'label' => 'Vehicle approvals',
                    'tab' => 'vehicle-approvals',
                    'count' => $pendingVehicleCount,
                    'message' => 'Vehicle registration' . ($pendingVehicleCount === 1 ? ' is' : 's are') . ' waiting for review.',
                ];
            }

            if ($openViolationCount > 0) {
                $notificationItems[] = [
                    'label' => 'Violations',
                    'tab' => 'violations',
                    'count' => $openViolationCount,
                    'message' => 'Violation record' . ($openViolationCount === 1 ? ' needs' : 's need') . ' attention.',
                ];
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#5b1725">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">
    <title><?php echo e($title ?? ($isSecurityDashboard ? 'TsekQR ÃÂ¢ÃÂÃÂ Security Dashboard' : ($isVehicleOwnerDashboard ? 'TsekQR ÃÂ¢ÃÂÃÂ Vehicle Owner Dashboard' : 'TsekQR ÃÂ¢ÃÂÃÂ Administrator Dashboard'))); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

    <style>
        [x-cloak] { display: none !important; }

        :root {
            color-scheme: light;
            --maroon: #5b1725;
            --red: #800000;
            --deep: #35101a;
            --gold: #d9b451;
            --cream: #fbf8f1;
        }

        .admin-sidebar-bg {
            background: linear-gradient(160deg, var(--maroon), var(--deep));
        }

        .dashboard-shell button:not(:disabled) {
            transition-property: color, background-color, border-color, box-shadow, transform, opacity;
            transition-duration: 220ms;
            transition-timing-function: cubic-bezier(.2, .75, .25, 1);
        }

        .dashboard-shell button:not(:disabled):active { transform: scale(.98); }

        .dashboard-content { animation: dashboard-enter 320ms cubic-bezier(.2, .75, .25, 1) both; }

        .security-kpis > article:nth-child(1) { border-color: #bae6fd; background: #f0f9ff; }
        .security-kpis > article:nth-child(2) { border-color: #c4b5fd; background: #f5f3ff; }
        .security-kpis > article:nth-child(3) { border-color: #fde68a; background: #fffbeb; }
        .security-kpis > article:nth-child(4) { border-color: #fecdd3; background: #fff1f2; }
        .owner-kpis > article:nth-child(1) { border-color: #bfdbfe; background: #eff6ff; }
        .owner-kpis > article:nth-child(2) { border-color: #bbf7d0; background: #f0fdf4; }
        .owner-kpis > article:nth-child(3) { border-color: #ddd6fe; background: #f5f3ff; }
        .owner-kpis > article:nth-child(4) { border-color: #fed7aa; background: #fff7ed; }

        @keyframes dashboard-enter {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .dashboard-shell main .rounded-2xl.border.bg-white {
            transition: transform 240ms cubic-bezier(.2, .75, .25, 1), box-shadow 240ms ease, border-color 240ms ease;
        }

        @media (hover: hover) and (prefers-reduced-motion: no-preference) {
            .dashboard-shell main .rounded-2xl.border.bg-white:hover {
                transform: translateY(-2px);
                box-shadow: 0 12px 26px rgb(53 16 26 / 7%);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .dashboard-shell *, .dashboard-shell *::before, .dashboard-shell *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }

        .admin-sidebar-collapsed nav button {
            justify-content: center !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
        }

        .admin-sidebar-collapsed nav button > svg,
        .admin-sidebar-collapsed nav button > span {
            transform: translateX(-2px);
        }

        @media print {
            aside, header, .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body class="dashboard-shell bg-[#fbf8f1] text-[#241a1d] antialiased selection:bg-[#800000] selection:text-white"
      x-data="{
          mobileSidebarOpen: false,
          desktopSidebarCollapsed: false,
          notifOpen: false,
          activeSection: 'overview',
          dashboardType: <?php echo \Illuminate\Support\Js::from($dashboardType)->toHtml() ?>,
          profileName: <?php echo \Illuminate\Support\Js::from(auth()->user()->name ?? 'Juan Dela Cruz')->toHtml() ?>,
          profilePhotoUrl: <?php echo \Illuminate\Support\Js::from(auth()->user()?->photo_path ? asset('storage/' . auth()->user()->photo_path) : asset('images/pfp.jpg'))->toHtml() ?>
      }"
      x-on:section-changed.window="activeSection = $event.detail.section; mobileSidebarOpen = false"
      x-on:admin-profile-updated.window="profileName = $event.detail.name; profilePhotoUrl = $event.detail.photoUrl">

    <div class="flex h-screen overflow-hidden">
        <!-- Mobile Backdrop -->
        <div x-show="mobileSidebarOpen"
             x-transition.opacity.duration.200ms
             @click="mobileSidebarOpen = false"
             class="fixed inset-0 z-30 bg-[#241a1d]/60 lg:hidden"
             style="display: none;"></div>

        <!-- Sidebar Navigation -->
        <aside :class="[
                   mobileSidebarOpen ? 'translate-x-0' : '-translate-x-full',
                   desktopSidebarCollapsed ? 'admin-sidebar-collapsed' : '',
                   desktopSidebarCollapsed ? 'lg:w-16' : 'lg:w-64'
               ]"
               class="admin-sidebar-bg fixed inset-y-0 left-0 z-40 flex w-64 flex-col border-r border-[#35101a] text-[#f3ead3] transition-all duration-200 lg:static lg:translate-x-0">

            <!-- Brand Header -->
            <div
                class="flex h-16 shrink-0 items-center justify-between border-b border-white/10"
                :class="desktopSidebarCollapsed ? 'px-2' : 'px-5'"
            >
                <div
                    class="flex items-center gap-3 overflow-hidden"
                    :class="desktopSidebarCollapsed ? 'w-full justify-center' : ''"
                >
                    <div
                        class="flex shrink-0 items-center justify-center overflow-hidden"
                        x-show="!desktopSidebarCollapsed"
                        x-cloak
                        :class="desktopSidebarCollapsed ? 'h-8 w-8' : 'h-9 w-9'"
                    >
                        <img src="<?php echo e(asset('images/logo.png')); ?>" alt="TsekQR logo" class="h-full w-full object-contain" />
                    </div>
                    <div x-show="!desktopSidebarCollapsed" class="truncate">
                        <p class="text-sm font-bold leading-tight text-white">TsekQR</p>
                        <p class="text-[10px] font-medium uppercase tracking-[.16em] text-[#f4df9c]/80"><?php echo e($dashboardRole); ?></p>
                    </div>
                    <button type="button" x-show="desktopSidebarCollapsed" x-cloak @click="desktopSidebarCollapsed = false" class="flex h-8 w-8 shrink-0 cursor-pointer items-center justify-center rounded-xl border border-[#d9b451]/40 text-[#f3ead3] transition hover:bg-white/10 hover:text-white" aria-label="Expand sidebar">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" /></svg>
                    </button>
                </div>
                <button type="button" @click="mobileSidebarOpen = false" class="rounded-lg p-1.5 text-[#f3ead3]/80 hover:bg-white/10 hover:text-white lg:hidden" aria-label="Close menu">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 space-y-6 overflow-y-auto py-5 text-[13px]">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isSecurityDashboard): ?>
                    <div>
                        <p x-show="!desktopSidebarCollapsed" class="px-5 text-[10px] font-semibold uppercase tracking-[.16em] text-[#f4df9c]/70">Monitoring</p>
                        <ul class="mt-2 space-y-0.5">
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [['overview', 'Overview'], ['scan', 'Scan Vehicle QR'], ['activity', 'Entry/Exit Activity'], ['visitors', 'Temporary Vehicle Passes'], ['violations', 'Report Violation']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$section, $label]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <li><button type="button" @click="activeSection = '<?php echo e($section); ?>'; mobileSidebarOpen = false" :class="activeSection === '<?php echo e($section); ?>' ? 'bg-white/12 text-white font-semibold border-l-3 border-[#d9b451]' : 'text-[#f3ead3]/80 hover:bg-white/8 hover:text-white border-l-3 border-transparent'" class="flex w-full cursor-pointer items-center gap-3 px-4 py-2.5 text-left transition"><span class="flex h-4 w-4 shrink-0 items-center justify-center text-[#f4df9c]"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($section === 'overview'): ?><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" /></svg><?php elseif($section === 'scan'): ?><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4h5v5H4zM15 4h5v5h-5zM4 15h5v5H4zM15 15h2v2h-2zM19 15v5M15 19h2" /></svg><?php elseif($section === 'activity'): ?><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5h16v14H4zM8 9h8M8 13h5" /></svg><?php elseif($section === 'visitors'): ?><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg><?php elseif($section === 'violations'): ?><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg><?php else: ?><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h10" /></svg><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></span><span x-show="!desktopSidebarCollapsed" class="truncate"><?php echo e($label); ?></span></button></li>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </ul>
                    </div>
                    <div>
                        <p x-show="!desktopSidebarCollapsed" class="px-5 text-[10px] font-semibold uppercase tracking-[.16em] text-[#f4df9c]/70">Account</p>
                        <ul class="mt-2 space-y-0.5">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [['profile', 'My Profile']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$section, $label]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <li><button type="button" @click="activeSection = '<?php echo e($section); ?>'; mobileSidebarOpen = false" :class="activeSection === '<?php echo e($section); ?>' ? 'bg-white/12 text-white font-semibold border-l-3 border-[#d9b451]' : 'text-[#f3ead3]/80 hover:bg-white/8 hover:text-white border-l-3 border-transparent'" class="flex w-full cursor-pointer items-center gap-3 px-4 py-2.5 text-left transition"><svg class="h-4 w-4 shrink-0 text-[#f3ead3]/70" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($section === 'notifications'): ?><path stroke-linecap="round" stroke-linejoin="round" d="M18 8a6 6 0 00-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4" /><?php else: ?><path stroke-linecap="round" stroke-linejoin="round" d="M20 21a8 8 0 00-16 0M12 13a4 4 0 100-8 4 4 0 000 8z" /><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></svg><span x-show="!desktopSidebarCollapsed" class="truncate"><?php echo e($label); ?></span></button></li>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </ul>
                    </div>
                <?php elseif($isVehicleOwnerDashboard): ?>
                    <div>
                        <p x-show="!desktopSidebarCollapsed" class="px-5 text-[10px] font-semibold uppercase tracking-[.16em] text-[#f4df9c]/70">My Campus Access</p>
                        <ul class="mt-2 space-y-0.5">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [['overview', 'Overview'], ['vehicle', 'My Vehicle'], ['documents', 'My Documents'], ['history', 'Entry/Exit History'], ['status', 'Status & Notices']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$section, $label]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <li><button type="button" @click="activeSection = '<?php echo e($section); ?>'; mobileSidebarOpen = false" :class="activeSection === '<?php echo e($section); ?>' ? 'bg-white/12 text-white font-semibold border-l-3 border-[#d9b451]' : 'text-[#f3ead3]/80 hover:bg-white/8 hover:text-white border-l-3 border-transparent'" class="flex w-full cursor-pointer items-center gap-3 px-4 py-2.5 text-left transition"><svg class="h-4 w-4 shrink-0 text-[#f3ead3]/70" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($section === 'overview'): ?><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" /><?php elseif($section === 'vehicle'): ?><path stroke-linecap="round" stroke-linejoin="round" d="M3 13l1.5-4.5A2 2 0 016.4 7h11.2a2 2 0 011.9 1.5L21 13m-18 0v5h3v-2h12v2h3v-5M5 13h14M7 16h.01M17 16h.01" /><?php elseif($section === 'documents'): ?><path stroke-linecap="round" stroke-linejoin="round" d="M10.125 2.25h-4.5c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125v-9M10.125 2.25h.375a9 9 0 0 1 9 9v.375M10.125 2.25A3.375 3.375 0 0 1 13.5 5.625v1.5c0 .621.504 1.125 1.125 1.125h1.5a3.375 3.375 0 0 1 3.375 3.375M9 15l2.25 2.25L15 12" /><?php elseif($section === 'history'): ?><path stroke-linecap="round" stroke-linejoin="round" d="M3 12a9 9 0 109-9 9.75 9.75 0 00-6.74 2.74L3 8m0-5v5h5m4-1v5l4 2" /><?php else: ?><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 4h.01M10.3 3.86L2.8 17a2 2 0 001.74 3h14.92a2 2 0 001.74-3l-7.5-13.14a2 2 0 00-3.4 0z" /><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></svg><span x-show="!desktopSidebarCollapsed" class="truncate"><?php echo e($label); ?></span></button></li>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </ul>
                    </div>
                    <div>
                        <p x-show="!desktopSidebarCollapsed" class="px-5 text-[10px] font-semibold uppercase tracking-[.16em] text-[#f4df9c]/70">Account</p>
                        <ul class="mt-2 space-y-0.5">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [['profile', 'My Profile']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$section, $label]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <li><button type="button" @click="activeSection = '<?php echo e($section); ?>'; mobileSidebarOpen = false" :class="activeSection === '<?php echo e($section); ?>' ? 'bg-white/12 text-white font-semibold border-l-3 border-[#d9b451]' : 'text-[#f3ead3]/80 hover:bg-white/8 hover:text-white border-l-3 border-transparent'" class="flex w-full cursor-pointer items-center gap-3 px-4 py-2.5 text-left transition"><svg class="h-4 w-4 shrink-0 text-[#f3ead3]/70" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($section === 'notifications'): ?><path stroke-linecap="round" stroke-linejoin="round" d="M18 8a6 6 0 00-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4" /><?php else: ?><path stroke-linecap="round" stroke-linejoin="round" d="M20 21a8 8 0 00-16 0M12 13a4 4 0 100-8 4 4 0 000 8z" /><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></svg><span x-show="!desktopSidebarCollapsed" class="truncate"><?php echo e($label); ?></span></button></li>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </ul>
                    </div>
                <?php else: ?>
                <!-- Group 1: Monitoring -->
                <div>
                    <p x-show="!desktopSidebarCollapsed" class="px-5 text-[10px] font-semibold uppercase tracking-[.16em] text-[#f4df9c]/70">
                        Monitoring
                    </p>
                    <ul class="mt-2 space-y-0.5">
                        <li>
                            <button type="button"
                                    @click="$dispatch('switch-tab', { tab: 'overview' }); activeSection = 'overview'; mobileSidebarOpen = false"
                                    :class="activeSection === 'overview' ? 'bg-white/12 text-white font-semibold border-l-3 border-[#d9b451]' : 'text-[#f3ead3]/80 hover:bg-white/8 hover:text-white border-l-3 border-transparent'"
                                    class="flex w-full cursor-pointer items-center gap-3 px-4 py-2.5 text-left transition">
                                <svg class="h-4 w-4 shrink-0" :class="activeSection === 'overview' ? 'text-[#f4df9c]' : 'text-[#f3ead3]/65'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                                </svg>
                                <span x-show="!desktopSidebarCollapsed" class="truncate">Overview</span>
                            </button>
                        </li>
                        <li>
                            <button type="button"
                                    @click="$dispatch('switch-tab', { tab: 'logs' }); activeSection = 'logs'; mobileSidebarOpen = false"
                                    :class="activeSection === 'logs' ? 'bg-white/12 text-white font-semibold border-l-3 border-[#d9b451]' : 'text-[#f3ead3]/80 hover:bg-white/8 hover:text-white border-l-3 border-transparent'"
                                    class="flex w-full cursor-pointer items-center gap-3 px-4 py-2.5 text-left transition">
                                <svg class="h-4 w-4 shrink-0" :class="activeSection === 'logs' ? 'text-[#f4df9c]' : 'text-[#f3ead3]/65'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                                <span x-show="!desktopSidebarCollapsed" class="truncate">Gate Entry/Exit Logs</span>
                            </button>
                        </li>
                        <li>
                            <button type="button"
                                    @click="$dispatch('switch-tab', { tab: 'visitors' }); activeSection = 'visitors'; mobileSidebarOpen = false"
                                    :class="activeSection === 'visitors' ? 'bg-white/12 text-white font-semibold border-l-3 border-[#d9b451]' : 'text-[#f3ead3]/80 hover:bg-white/8 hover:text-white border-l-3 border-transparent'"
                                    class="flex w-full cursor-pointer items-center justify-between px-4 py-2.5 text-left transition">
                                <span class="flex items-center gap-3 truncate">
                                    <svg class="h-4 w-4 shrink-0" :class="activeSection === 'visitors' ? 'text-[#f4df9c]' : 'text-[#f3ead3]/65'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span x-show="!desktopSidebarCollapsed" class="truncate">Temporary Visitors</span>
                                </span>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($temporaryVisitorCount > 0): ?>
                                    <span x-show="!desktopSidebarCollapsed" class="rounded-md bg-[#d9b451] px-1.5 py-0.5 text-[10px] font-bold text-[#35101a]"><?php echo e($temporaryVisitorCount); ?></span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </button>
                        </li>
                    </ul>
                </div>

                <!-- Group 2: Approvals & Enforcement -->
                <div>
                    <p x-show="!desktopSidebarCollapsed" class="px-5 text-[10px] font-semibold uppercase tracking-[.16em] text-[#f4df9c]/70">
                        Approvals &amp; Enforcement
                    </p>
                    <ul class="mt-2 space-y-0.5">
                        <li>
    <button type="button" @click="$dispatch('switch-tab', { tab: 'account-approvals' }); activeSection = 'account-approvals'; mobileSidebarOpen = false" :class="activeSection === 'account-approvals' ? 'bg-white/12 text-white font-semibold border-l-3 border-[#d9b451]' : 'text-[#f3ead3]/80 hover:bg-white/8 hover:text-white border-l-3 border-transparent'" class="flex w-full cursor-pointer items-center justify-between px-4 py-2.5 text-left transition">
        <span class="flex items-center gap-3 truncate"><svg class="h-4 w-4 shrink-0 text-[#f3ead3]/70" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5h6m-7 0H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2m-5 6h5m-5 4h3" /></svg><span x-show="!desktopSidebarCollapsed" class="truncate">Account Approvals</span></span>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pendingAccountCount > 0): ?><span x-show="!desktopSidebarCollapsed" class="rounded-md bg-white/15 px-1.5 py-0.5 text-[10px] font-bold text-[#f4df9c]"><?php echo e($pendingAccountCount); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </button>
</li>
<li>
    <button type="button" @click="$dispatch('switch-tab', { tab: 'vehicle-approvals' }); activeSection = 'vehicle-approvals'; mobileSidebarOpen = false" :class="activeSection === 'vehicle-approvals' ? 'bg-white/12 text-white font-semibold border-l-3 border-[#d9b451]' : 'text-[#f3ead3]/80 hover:bg-white/8 hover:text-white border-l-3 border-transparent'" class="flex w-full cursor-pointer items-center justify-between px-4 py-2.5 text-left transition">
        <span class="flex items-center gap-3 truncate"><svg class="h-4 w-4 shrink-0 text-[#f3ead3]/70" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13l1.5-4.5A2 2 0 0 1 6.4 7h11.2a2 2 0 0 1 1.9 1.5L21 13m-18 0v5h3v-2h12v2h3v-5M5 13h14M7 16h.01M17 16h.01" /></svg><span x-show="!desktopSidebarCollapsed" class="truncate">Vehicle Approvals</span></span>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pendingVehicleCount > 0): ?><span x-show="!desktopSidebarCollapsed" class="rounded-md bg-white/15 px-1.5 py-0.5 text-[10px] font-bold text-[#f4df9c]"><?php echo e($pendingVehicleCount); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </button>
</li>
                        <li>
                            <button type="button"
                                    @click="$dispatch('switch-tab', { tab: 'violations' }); activeSection = 'violations'; mobileSidebarOpen = false"
                                    :class="activeSection === 'violations' ? 'bg-white/12 text-white font-semibold border-l-3 border-[#d9b451]' : 'text-[#f3ead3]/80 hover:bg-white/8 hover:text-white border-l-3 border-transparent'"
                                    class="flex w-full cursor-pointer items-center justify-between px-4 py-2.5 text-left transition">
                                <span class="flex items-center gap-3 truncate">
                                    <svg class="h-4 w-4 shrink-0" :class="activeSection === 'violations' ? 'text-[#f4df9c]' : 'text-[#f3ead3]/65'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                    <span x-show="!desktopSidebarCollapsed" class="truncate">Violations &amp; Suspensions</span>
                                </span>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($openViolationCount > 0): ?>
                                    <span x-show="!desktopSidebarCollapsed" class="rounded-md bg-[#800000] px-1.5 py-0.5 text-[10px] font-bold text-[#f4df9c] ring-1 ring-[#d9b451]/40"><?php echo e($openViolationCount); ?></span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </button>
                        </li>
                    </ul>
                </div>

                <!-- Group 3: Governance -->
                <div>
                    <p x-show="!desktopSidebarCollapsed" class="px-5 text-[10px] font-semibold uppercase tracking-[.16em] text-[#f4df9c]/70">
                        Governance &amp; Records
                    </p>
                    <ul class="mt-2 space-y-0.5">
                        <li>
                            <button type="button"
                                    @click="$dispatch('switch-tab', { tab: 'vehicles' }); activeSection = 'vehicles'; mobileSidebarOpen = false"
                                    :class="activeSection === 'vehicles' ? 'bg-white/12 text-white font-semibold border-l-3 border-[#d9b451]' : 'text-[#f3ead3]/80 hover:bg-white/8 hover:text-white border-l-3 border-transparent'"
                                    class="flex w-full cursor-pointer items-center gap-3 px-4 py-2.5 text-left transition">
                                <svg class="h-4 w-4 shrink-0" :class="activeSection === 'vehicles' ? 'text-[#f4df9c]' : 'text-[#f3ead3]/65'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13l1.5-4.5A2 2 0 016.4 7h11.2a2 2 0 011.9 1.5L21 13m-18 0v5h3v-2h12v2h3v-5M5 13h14M7 16h.01M17 16h.01" />
                                </svg>
                                <span x-show="!desktopSidebarCollapsed" class="truncate">Registered Vehicles</span>
                            </button>
                        </li>
                        <li>
                            <button type="button"
                                    @click="$dispatch('switch-tab', { tab: 'users' }); activeSection = 'users'; mobileSidebarOpen = false"
                                    :class="activeSection === 'users' ? 'bg-white/12 text-white font-semibold border-l-3 border-[#d9b451]' : 'text-[#f3ead3]/80 hover:bg-white/8 hover:text-white border-l-3 border-transparent'"
                                    class="flex w-full cursor-pointer items-center gap-3 px-4 py-2.5 text-left transition">
                                <svg class="h-4 w-4 shrink-0" :class="activeSection === 'users' ? 'text-[#f4df9c]' : 'text-[#f3ead3]/65'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19a4 4 0 10-6 0M12 13a4 4 0 100-8 4 4 0 000 8z" />
                                </svg>
                                <span x-show="!desktopSidebarCollapsed" class="truncate">Registered Users</span>
                            </button>
                        </li>
                        <li>
                            <button type="button"
                                    @click="$dispatch('switch-tab', { tab: 'status' }); activeSection = 'status'; mobileSidebarOpen = false"
                                    :class="activeSection === 'status' ? 'bg-white/12 text-white font-semibold border-l-3 border-[#d9b451]' : 'text-[#f3ead3]/80 hover:bg-white/8 hover:text-white border-l-3 border-transparent'"
                                    class="flex w-full cursor-pointer items-center gap-3 px-4 py-2.5 text-left transition">
                                <svg class="h-4 w-4 shrink-0" :class="activeSection === 'status' ? 'text-[#f4df9c]' : 'text-[#f3ead3]/65'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h10M4 18h16M17 10l3 2-3 2" />
                                </svg>
                                <span x-show="!desktopSidebarCollapsed" class="truncate">Vehicle Status</span>
                            </button>
                        </li>
                        <li>
                            <button type="button"
                                    @click="$dispatch('switch-tab', { tab: 'reports' }); activeSection = 'reports'; mobileSidebarOpen = false"
                                    :class="activeSection === 'reports' ? 'bg-white/12 text-white font-semibold border-l-3 border-[#d9b451]' : 'text-[#f3ead3]/80 hover:bg-white/8 hover:text-white border-l-3 border-transparent'"
                                    class="flex w-full cursor-pointer items-center gap-3 px-4 py-2.5 text-left transition">
                                <svg class="h-4 w-4 shrink-0" :class="activeSection === 'reports' ? 'text-[#f4df9c]' : 'text-[#f3ead3]/65'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <span x-show="!desktopSidebarCollapsed" class="truncate">Export Reports</span>
                            </button>
                        </li>
                        <li>
                            <button type="button"
                                    @click="$dispatch('switch-tab', { tab: 'calendar' }); activeSection = 'calendar'; mobileSidebarOpen = false"
                                    :class="activeSection === 'calendar' ? 'bg-white/12 text-white font-semibold border-l-3 border-[#d9b451]' : 'text-[#f3ead3]/80 hover:bg-white/8 hover:text-white border-l-3 border-transparent'"
                                    class="flex w-full cursor-pointer items-center gap-3 px-4 py-2.5 text-left transition">
                                <svg class="h-4 w-4 shrink-0" :class="activeSection === 'calendar' ? 'text-[#f4df9c]' : 'text-[#f3ead3]/65'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span x-show="!desktopSidebarCollapsed" class="truncate">Academic Cutoffs</span>
                            </button>
                        </li>
                        <li>
                            <button type="button"
                                    @click="$dispatch('switch-tab', { tab: 'scenarios' }); activeSection = 'scenarios'; mobileSidebarOpen = false"
                                    :class="activeSection === 'scenarios' ? 'bg-white/12 text-white font-semibold border-l-3 border-[#d9b451]' : 'text-[#f3ead3]/80 hover:bg-white/8 hover:text-white border-l-3 border-transparent'"
                                    class="flex w-full cursor-pointer items-center gap-3 px-4 py-2.5 text-left transition">
                                <svg class="h-4 w-4 shrink-0" :class="activeSection === 'scenarios' ? 'text-[#f4df9c]' : 'text-[#f3ead3]/65'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.75h4.5l.75 2.25h2.25A1.5 1.5 0 0118.75 7.5v10.75a2 2 0 01-2 2H7.25a2 2 0 01-2-2V7.5a1.5 1.5 0 011.5-1.5H9l.75-2.25zM9 11.25h6M9 15h4.5" />
                                </svg>
                                <span x-show="!desktopSidebarCollapsed" class="truncate">Test Scenarios</span>
                            </button>
                        </li>
                        <li>
                            <button type="button"
                                    @click="$dispatch('switch-tab', { tab: 'audit' }); activeSection = 'audit'; mobileSidebarOpen = false"
                                    :class="activeSection === 'audit' ? 'bg-white/12 text-white font-semibold border-l-3 border-[#d9b451]' : 'text-[#f3ead3]/80 hover:bg-white/8 hover:text-white border-l-3 border-transparent'"
                                    class="flex w-full cursor-pointer items-center gap-3 px-4 py-2.5 text-left transition">
                                <svg class="h-4 w-4 shrink-0" :class="activeSection === 'audit' ? 'text-[#f4df9c]' : 'text-[#f3ead3]/65'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <span x-show="!desktopSidebarCollapsed" class="truncate">Audit Trail</span>
                            </button>
                        </li>
                    </ul>
                </div>

                <!-- Group 4: Administrator Account -->
                <div>
                    <p x-show="!desktopSidebarCollapsed" class="px-5 text-[10px] font-semibold uppercase tracking-[.16em] text-[#f4df9c]/70">
                        Administrator Account
                    </p>
                    <ul class="mt-2 space-y-0.5">
                        <li>
                            <button type="button"
                                    @click="$dispatch('switch-tab', { tab: 'profile' }); activeSection = 'profile'; mobileSidebarOpen = false"
                                    :class="activeSection === 'profile' ? 'bg-white/12 text-white font-semibold border-l-3 border-[#d9b451]' : 'text-[#f3ead3]/80 hover:bg-white/8 hover:text-white border-l-3 border-transparent'"
                                    class="flex w-full cursor-pointer items-center gap-3 px-4 py-2.5 text-left transition">
                                <svg class="h-4 w-4 shrink-0" :class="activeSection === 'profile' ? 'text-[#f4df9c]' : 'text-[#f3ead3]/65'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 21a8 8 0 00-16 0M12 13a4 4 0 100-8 4 4 0 000 8z" />
                                </svg>
                                <span x-show="!desktopSidebarCollapsed" class="truncate">My Profile</span>
                            </button>
                        </li>
                    </ul>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </nav>

            <!-- Bottom Profile & Logout Footer -->
            <div class="border-t border-white/10 p-4">
                <div class="flex items-center gap-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($ownerDriverPhotoUrl): ?>
                        <img src="<?php echo e($ownerDriverPhotoUrl); ?>" alt="Driver 2x2 photo" class="h-9 w-9 shrink-0 rounded-xl border border-[#d9b451]/40 object-cover shadow-sm" :class="desktopSidebarCollapsed ? 'h-8 w-8' : 'h-9 w-9'">
                    <?php elseif(auth()->user()?->photo_path): ?>
                        <img src="<?php echo e(asset('storage/' . auth()->user()->photo_path)); ?>" alt="Profile photo" class="h-9 w-9 shrink-0 rounded-xl border border-[#d9b451]/40 object-cover shadow-sm" :class="desktopSidebarCollapsed ? 'h-8 w-8' : 'h-9 w-9'">
                    <?php else: ?>
                        <img src="<?php echo e(asset('images/pfp.jpg')); ?>" alt="Default profile photo" class="h-9 w-9 shrink-0 rounded-xl object-cover" :class="desktopSidebarCollapsed ? 'h-8 w-8' : 'h-9 w-9'">
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <div x-show="!desktopSidebarCollapsed" class="min-w-0 flex-1">
                <p x-text="profileName" class="truncate text-xs font-semibold text-white"><?php echo e(auth()->user()->name ?? 'Juan Dela Cruz'); ?></p>
                        <p class="truncate text-[11px] text-[#f4df9c]/75"><?php echo e($dashboardRole === 'Administration' ? 'Administrator' : $dashboardRole); ?></p>
                    </div>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(\Illuminate\Support\Facades\Route::has('logout')): ?>
                    <form method="POST" action="<?php echo e(route('logout')); ?>" class="mt-3">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="flex w-full cursor-pointer items-center gap-2.5 rounded-xl px-2.5 py-2 text-xs font-medium text-[#f3ead3]/80 transition hover:bg-white/10 hover:text-white">
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                            <span x-show="!desktopSidebarCollapsed">Logout</span>
                        </button>
                    </form>
                <?php else: ?>
                    <a href="<?php echo e(url('/')); ?>"
                       class="mt-3 flex w-full items-center gap-2.5 rounded-xl px-2.5 py-2 text-xs font-medium text-[#f3ead3]/80 transition hover:bg-white/10 hover:text-white">
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span x-show="!desktopSidebarCollapsed">Logout</span>
                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </aside>

        <!-- Right Workspace Column -->
        <div class="flex min-w-0 flex-1 flex-col overflow-hidden">
            <!-- Top Navigation Bar -->
            <header class="sticky top-0 z-20 flex h-16 shrink-0 items-center justify-between border-b border-[#e8dfce] bg-white px-4 sm:px-6">
                <div class="flex min-w-0 items-center gap-3">
                    <button type="button"
                            @click="mobileSidebarOpen = !mobileSidebarOpen"
                            class="cursor-pointer rounded-xl border border-[#e4daca] bg-white p-2 text-[#5b1725] transition hover:border-[#c8b47a] hover:bg-[#fff9e8] lg:hidden"
                            aria-label="Open navigation">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <button type="button"
                            x-show="!desktopSidebarCollapsed"
                            x-cloak
                            @click="desktopSidebarCollapsed = !desktopSidebarCollapsed"
                            class="hidden cursor-pointer rounded-xl border border-[#e4daca] bg-white p-2 text-[#5b1725] transition hover:border-[#c8b47a] hover:bg-[#fff9e8] lg:inline-flex"
                            aria-label="Toggle sidebar width">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <div class="min-w-0">
                        <h1 class="truncate text-base font-semibold tracking-tight text-[#35101a] sm:text-lg">
                            <?php echo e($isSecurityDashboard ? 'Security Dashboard' : ($isVehicleOwnerDashboard ? 'Vehicle Owner Dashboard' : 'Administrator Dashboard')); ?>

                        </h1>
                        <div class="flex items-center gap-3 text-[11px] text-[#766a6d]">
                            <span><?php echo e(now()->format('D, M j, Y ÃÂ¢ÃÂÃÂ¢ g:i A')); ?></span>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! $isSecurityDashboard && ! $isVehicleOwnerDashboard): ?>
                                <span class="hidden text-[#8b6b22] sm:inline">ÃÂ¢ÃÂÃÂ¢ Term: AY 2026ÃÂ¢ÃÂÃÂ2027 (1st Sem)</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Right Cluster -->
                <div class="flex shrink-0 items-center gap-2.5">
                    <div class="relative" @click.outside="notifOpen = false">
                        <button type="button"
                                @click="notifOpen = !notifOpen"
                                class="relative cursor-pointer rounded-xl border border-[#e4daca] bg-white p-2.5 text-[#5b1725] transition hover:border-[#c8b47a] hover:bg-[#fff9e8] focus:outline-none focus:ring-4 focus:ring-[#d9b451]/20"
                                aria-label="Notifications">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($notificationCount > 0): ?>
                                <span class="absolute -top-1.5 -right-1.5 flex min-h-4 min-w-4 items-center justify-center rounded-md bg-[#d9b451] px-1 text-[10px] font-bold text-[#35101a]"><?php echo e($notificationCount > 99 ? '99+' : $notificationCount); ?></span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </button>

                        <div x-show="notifOpen"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="translate-y-1 opacity-0"
                             x-transition:enter-end="translate-y-0 opacity-100"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="translate-y-0 opacity-100"
                             x-transition:leave-end="translate-y-1 opacity-0"
                             class="absolute right-0 mt-2 w-80 rounded-2xl border border-[#e8dfce] bg-white p-4 shadow-2xl"
                             style="display: none;">
                            <div class="flex items-center justify-between border-b border-[#eee7da] pb-2.5">
                                <span class="text-xs font-semibold tracking-[.12em] text-[#800000] uppercase"><?php echo e($notificationLabel); ?></span>
                                <span class="rounded-lg bg-[#f3ead3] px-2 py-0.5 text-[10px] font-bold text-[#5b1725]"><?php echo e($notificationCount); ?> <?php echo e($notificationCount === 1 ? 'item' : 'items'); ?></span>
                            </div>
                            <ul class="mt-2 divide-y divide-[#eee7da] text-xs">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $notificationItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <li>
                                        <button type="button"
                                                @click="activeSection = '<?php echo e($item['tab']); ?>'; notifOpen = false; $dispatch('switch-tab', { tab: '<?php echo e($item['tab']); ?>' })"
                                                class="block w-full cursor-pointer py-2.5 text-left transition hover:bg-[#fbf8f1]">
                                            <div class="flex items-center justify-between gap-3">
                                                <p class="font-semibold text-[#35101a]"><?php echo e($item['label']); ?></p>
                                                <span class="rounded-md bg-[#f3ead3] px-1.5 py-0.5 text-[10px] font-bold text-[#5b1725]"><?php echo e($item['count']); ?></span>
                                            </div>
                                            <p class="mt-0.5 text-[#766a6d]"><?php echo e($item['message']); ?></p>
                                        </button>
                                    </li>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    <li class="py-2.5">
                                        <p class="font-semibold text-[#35101a]">All caught up</p>
                                        <p class="mt-0.5 text-[#766a6d]">There are no items requiring attention.</p>
                                    </li>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </ul>
                        </div>
                    </div>

                    <div x-data="{ profileOpen: false }" class="relative" @click.outside="profileOpen = false">
                        <button type="button" @click="profileOpen = !profileOpen" class="flex cursor-pointer items-center gap-2 rounded-xl border border-[#e4daca] bg-white p-1.5 text-[#5b1725] transition hover:border-[#c8b47a] hover:bg-[#fff9e8] focus:outline-none focus:ring-4 focus:ring-[#d9b451]/20" aria-label="Open user profile menu">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($ownerDriverPhotoUrl): ?>
                                <img src="<?php echo e($ownerDriverPhotoUrl); ?>" alt="Driver 2x2 photo" class="h-8 w-8 rounded-lg object-cover">
                            <?php elseif(auth()->user()?->photo_path): ?>
                                <img src="<?php echo e(asset('storage/' . auth()->user()->photo_path)); ?>" alt="Profile photo" class="h-8 w-8 rounded-lg object-cover">
                            <?php else: ?>
                                <img src="<?php echo e(asset('images/pfp.jpg')); ?>" alt="Default profile photo" class="h-8 w-8 rounded-lg object-cover">
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <svg class="mr-1 h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" /></svg>
                        </button>
                        <div x-show="profileOpen" x-cloak x-transition.opacity class="absolute right-0 mt-2 w-48 rounded-xl border border-[#e8dfce] bg-white p-1.5 shadow-xl">
<button type="button" @click="profileOpen = false; if (dashboardType === 'admin') { $dispatch('switch-tab', { tab: 'profile' }); } else { activeSection = 'profile' }" class="block w-full cursor-pointer rounded-lg px-3 py-2 text-left text-xs font-medium text-[#35101a] transition hover:bg-[#fbf8f1]">My Profile</button>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(\Illuminate\Support\Facades\Route::has('logout')): ?>
                                <form method="POST" action="<?php echo e(route('logout')); ?>">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="block w-full cursor-pointer rounded-lg px-3 py-2 text-left text-xs font-medium text-[#800000] transition hover:bg-[#fff1f1]">Log out</button>
                                </form>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Scrollable Main Workspace -->
            <main class="flex-1 overflow-y-auto p-4 sm:p-6">
                <div class="dashboard-content mx-auto max-w-[1600px]">
                    <?php echo e($slot); ?>

                </div>
            </main>
        </div>
    </div>

    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

<script>
    document.querySelectorAll('nav button').forEach((button) => {
        if (button.textContent.trim() === 'Test Scenarios') {
            button.closest('li')?.remove();
        }
    });
</script>
</body>
</html>




<?php /**PATH C:\Users\Username\Desktop\proj\vehicle\vehicle\resources\views/components/layouts/admin.blade.php ENDPATH**/ ?>