<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'TsekQR — Administrator Dashboard' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-slate-100 text-slate-800 antialiased selection:bg-emerald-500 selection:text-white"
      x-data="{
          mobileSidebarOpen: false,
          desktopSidebarCollapsed: false,
          notifOpen: false,
          activeSection: 'overview'
      }"
      x-on:section-changed.window   ="activeSection = $event.detail.section; mobileSidebarOpen = false">

    <div class="flex h-screen overflow-hidden">
        <!-- Mobile Backdrop -->
        <div x-show="mobileSidebarOpen"
             x-transition.opacity
             @click="mobileSidebarOpen = false"
             class="fixed inset-0 z-30 bg-slate-900/60 backdrop-blur-xs lg:hidden"
             style="display: none;"></div>

        <!-- Sidebar Navigation -->
        <aside :class="[
                   mobileSidebarOpen ? 'translate-x-0' : '-translate-x-full',
                   desktopSidebarCollapsed ? 'lg:w-20' : 'lg:w-64'
               ]"
               class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col bg-slate-900 text-slate-200 transition-all duration-200 lg:static lg:translate-x-0">

            <!-- Brand Header -->
            <div class="flex h-16 shrink-0 items-center justify-between border-b border-slate-800 px-5">
                <div class="flex items-center gap-3 overflow-hidden">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-500/15 text-emerald-400 font-bold ring-1 ring-emerald-500/30">
                        TQ
                    </div>
                    <div x-show="!desktopSidebarCollapsed" class="truncate">
                        <p class="text-sm font-bold tracking-wide text-white">TsekQR</p>
                        <p class="text-[11px] text-slate-400">PUPQC Vehicle Access</p>
                    </div>
                </div>
                <button @click="mobileSidebarOpen = false" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-800 hover:text-white lg:hidden" aria-label="Close menu">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 space-y-6 overflow-y-auto px-3 py-5 text-sm">
                <!-- Group 1: Monitoring -->
                <div>
                    <p x-show="!desktopSidebarCollapsed" class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        Monitoring
                    </p>
                    <ul class="mt-2 space-y-1">
                        <li>
                            <button type="button"
                                    @click="$dispatch('switch-tab', { tab: 'overview' }); activeSection = 'overview'; mobileSidebarOpen = false"
                                    :class="activeSection === 'overview' ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white'"
                                    class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left transition">
                                <svg class="h-5 w-5 shrink-0 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg>
                                <span x-show="!desktopSidebarCollapsed" class="truncate">Main Overview</span>
                            </button>
                        </li>
                        <li>
                            <button type="button"
                                    @click="$dispatch('switch-tab', { tab: 'logs' }); activeSection = 'logs'; mobileSidebarOpen = false"
                                    :class="activeSection === 'logs' ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white'"
                                    class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left transition">
                                <svg class="h-5 w-5 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                                <span x-show="!desktopSidebarCollapsed" class="truncate">Gate Entry/Exit Logs</span>
                            </button>
                        </li>
                        <li>
                            <button type="button"
                                    @click="$dispatch('switch-tab', { tab: 'visitors' }); activeSection = 'visitors'; mobileSidebarOpen = false"
                                    :class="activeSection === 'visitors' ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white'"
                                    class="flex w-full items-center justify-between rounded-xl px-3 py-2.5 text-left transition">
                                <span class="flex items-center gap-3 truncate">
                                    <svg class="h-5 w-5 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span x-show="!desktopSidebarCollapsed" class="truncate">Temporary Visitors</span>
                                </span>
                                <span x-show="!desktopSidebarCollapsed" class="rounded-full bg-amber-500/20 px-2 py-0.5 text-xs font-semibold text-amber-300">2</span>
                            </button>
                        </li>
                    </ul>
                </div>

                <!-- Group 2: Approvals & Enforcement -->
                <div>
                    <p x-show="!desktopSidebarCollapsed" class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        Approvals & Enforcement
                    </p>
                    <ul class="mt-2 space-y-1">
                        <li>
                            <button type="button"
                                    @click="$dispatch('switch-tab', { tab: 'approvals' }); activeSection = 'approvals'; mobileSidebarOpen = false"
                                    :class="activeSection === 'approvals' ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white'"
                                    class="flex w-full items-center justify-between rounded-xl px-3 py-2.5 text-left transition">
                                <span class="flex items-center gap-3 truncate">
                                    <svg class="h-5 w-5 shrink-0 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span x-show="!desktopSidebarCollapsed" class="truncate">Registration Approvals</span>
                                </span>
                                <span x-show="!desktopSidebarCollapsed" class="rounded-full bg-blue-500/20 px-2 py-0.5 text-xs font-semibold text-blue-300">5</span>
                            </button>
                        </li>
                        <li>
                            <button type="button"
                                    @click="$dispatch('switch-tab', { tab: 'vehicles' }); activeSection = 'vehicles'; mobileSidebarOpen = false"
                                    :class="activeSection === 'vehicles' ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white'"
                                    class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left transition">
                                <svg class="h-5 w-5 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                </svg>
                                <span x-show="!desktopSidebarCollapsed" class="truncate">Vehicles & Co-Drivers</span>
                            </button>
                        </li>
                        <li>
                            <button type="button"
                                    @click="$dispatch('switch-tab', { tab: 'violations' }); activeSection = 'violations'; mobileSidebarOpen = false"
                                    :class="activeSection === 'violations' ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white'"
                                    class="flex w-full items-center justify-between rounded-xl px-3 py-2.5 text-left transition">
                                <span class="flex items-center gap-3 truncate">
                                    <svg class="h-5 w-5 shrink-0 text-rose-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                    <span x-show="!desktopSidebarCollapsed" class="truncate">Violations & Suspensions</span>
                                </span>
                                <span x-show="!desktopSidebarCollapsed" class="rounded-full bg-rose-500/20 px-2 py-0.5 text-xs font-semibold text-rose-300">3</span>
                            </button>
                        </li>
                    </ul>
                </div>

                <!-- Group 3: Governance -->
                <div>
                    <p x-show="!desktopSidebarCollapsed" class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        Governance
                    </p>
                    <ul class="mt-2 space-y-1">
                        <li>
                            <button type="button"
                                    @click="$dispatch('switch-tab', { tab: 'calendar' }); activeSection = 'calendar'; mobileSidebarOpen = false"
                                    :class="activeSection === 'calendar' ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white'"
                                    class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left transition">
                                <svg class="h-5 w-5 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span x-show="!desktopSidebarCollapsed" class="truncate">Academic Cutoffs</span>
                            </button>
                        </li>
                        <li>
                            <button type="button"
                                    @click="$dispatch('switch-tab', { tab: 'audit' }); activeSection = 'audit'; mobileSidebarOpen = false"
                                    :class="activeSection === 'audit' ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white'"
                                    class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left transition">
                                <svg class="h-5 w-5 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <span x-show="!desktopSidebarCollapsed" class="truncate">Audit Trail</span>
                            </button>
                        </li>
                        <li>
                            <button type="button"
                                    @click="$dispatch('switch-tab', { tab: 'fsm' }); activeSection = 'fsm'; mobileSidebarOpen = false"
                                    :class="activeSection === 'fsm' ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white'"
                                    class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left transition">
                                <svg class="h-5 w-5 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                </svg>
                                <span x-show="!desktopSidebarCollapsed" class="truncate">FSM Status Control</span>
                            </button>
                        </li>
                        <li>
                            <button type="button"
                                    @click="$dispatch('switch-tab', { tab: 'reports' }); activeSection = 'reports'; mobileSidebarOpen = false"
                                    :class="activeSection === 'reports' ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white'"
                                    class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left transition">
                                <svg class="h-5 w-5 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <span x-show="!desktopSidebarCollapsed" class="truncate">Reports Generator</span>
                            </button>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Sidebar Footer -->
            <div class="border-t border-slate-800 p-4 text-xs text-slate-400">
                <div x-show="!desktopSidebarCollapsed" class="flex items-center justify-between">
                    <span>Two-Layer FSM</span>
                    <span class="rounded bg-emerald-500/15 px-2 py-0.5 text-[11px] font-medium text-emerald-400">Enforced</span>
                </div>
            </div>
        </aside>

        <!-- Right Workspace Column -->
        <div class="flex min-w-0 flex-1 flex-col overflow-hidden">
            <!-- Top Navigation Bar (Matches Reference Layout, Corrected for TsekQR Scope) -->
            <header class="sticky top-0 z-20 flex h-16 shrink-0 items-center justify-between border-b border-slate-200 bg-white px-4 sm:px-6">
                <!-- Left Cluster: Hamburger Toggle + System Title & Active Term Sub-row -->
                <div class="flex min-w-0 items-center gap-3 sm:gap-4">
                    <!-- Mobile Hamburger -->
                    <button type="button"
                            @click="mobileSidebarOpen = !mobileSidebarOpen"
                            class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden"
                            aria-label="Open navigation">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <!-- Desktop Sidebar Collapse Toggle -->
                    <button type="button"
                            @click="desktopSidebarCollapsed = !desktopSidebarCollapsed"
                            class="hidden rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:inline-flex"
                            aria-label="Toggle sidebar width">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <!-- Title & Academic Term / Timestamp Sub-row -->
                    <div class="min-w-0">
                        <h1 class="truncate text-sm font-bold text-slate-900 sm:text-base">
                            TsekQR — Campus Vehicle Access &amp; Security Management
                        </h1>
                        <div class="mt-0.5 flex items-center gap-2 text-xs">
                            <span class="inline-flex items-center gap-1.5 font-medium text-emerald-600">
                                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                AY 2026–2027 • 1st Sem
                            </span>
                            <span class="hidden text-slate-300 sm:inline">|</span>
                            <span class="hidden font-mono text-slate-500 sm:inline">
                                {{ now()->format('M d, Y • h:i A') }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Right Cluster: Notification Bell + Divider + Administrator Profile -->
                <div class="flex shrink-0 items-center gap-3 sm:gap-4">
                    <!-- Notification Bell Dropdown -->
                    <div class="relative" @click.outside="notifOpen = false">
                        <button type="button"
                                @click="notifOpen = !notifOpen"
                                class="relative rounded-lg p-2 text-slate-600 hover:bg-slate-100 focus:outline-none"
                                aria-label="Notifications">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            <span class="absolute top-1.5 right-1.5 h-2.5 w-2.5 rounded-full bg-rose-500 ring-2 ring-white"></span>
                        </button>

                        <!-- Notification Popover -->
                        <div x-show="notifOpen"
                             x-transition
                             class="absolute right-0 mt-2 w-80 rounded-xl border border-slate-200 bg-white p-3 shadow-lg"
                             style="display: none;">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                                <span class="text-xs font-semibold text-slate-800">Governance Alerts</span>
                                <span class="rounded-full bg-rose-50 px-2 py-0.5 text-[11px] font-medium text-rose-600">3 Unread</span>
                            </div>
                            <ul class="mt-2 divide-y divide-slate-100 text-xs">
                                <li class="py-2">
                                    <p class="font-medium text-slate-800">5 Pending Vehicle Registrations</p>
                                    <p class="text-slate-500">Awaiting OR/CR and LTO restriction verification.</p>
                                </li>
                                <li class="py-2">
                                    <p class="font-medium text-slate-800">3 Violation Reports Submitted</p>
                                    <p class="text-slate-500">Flagged by gate security for driver suspension review.</p>
                                </li>
                                <li class="py-2">
                                    <p class="font-medium text-slate-800">2 Temporary Visitor Logs Edited</p>
                                    <p class="text-slate-500">Gate officer updated visitor plate details (logged in audit trail).</p>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Vertical Divider -->
                    <div class="hidden h-8 w-px bg-slate-200 sm:block"></div>

                    <!-- Admin Profile & Initials Badge -->
                    <div class="flex items-center gap-3">
                        <div class="hidden text-right leading-tight sm:block">
                            <p class="text-sm font-semibold text-slate-900">
                                {{ auth()->user()->name ?? 'Juan Dela Cruz' }}
                            </p>
                            <p class="text-xs text-slate-500">Administrator</p>
                        </div>
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-900 text-xs font-bold tracking-wider text-emerald-400 shadow-xs">
                            {{ collect(explode(' ', auth()->user()->name ?? 'Juan Dela Cruz'))->map(fn ($n) => strtoupper(substr($n, 0, 1)))->take(3)->implode('') }}
                        </div>
                    </div>
                </div>
            </header>

            <!-- Scrollable Main Workspace -->
            <main class="flex-1 overflow-y-auto p-4 sm:p-6">
                <div class="mx-auto max-w-[1600px]">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>

    @livewireScripts
</body>
</html>
