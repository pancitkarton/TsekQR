<x-layouts.admin title="TsekQR — Administrator Dashboard">
    <div
        x-data="{ activeTab: @js(request()->query('tab', 'overview')) }"
        x-on:switch-tab.window="activeTab = $event.detail.tab"
        x-effect="
            $dispatch('section-changed', { section: activeTab });
            document.querySelectorAll('aside nav a').forEach((link) => {
                if (!link.textContent.includes('Archive & Restore')) return;

                link.classList.add('cursor-pointer');
                const icon = link.querySelector('svg');
                if (icon && !icon.dataset.archiveIcon) {
                    const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
                    path.setAttribute('stroke-linecap', 'round');
                    path.setAttribute('stroke-linejoin', 'round');
                    path.setAttribute('d', 'M3 7.5h18v12H3zM3 7.5l2-4h14l2 4M9 12h6m-6 3h6M8 10v2m8-2v2');
                    icon.replaceChildren(path);
                    icon.dataset.archiveIcon = 'true';
                }

                const active = activeTab === 'restore';
                [
                    'bg-white/12',
                    'text-white',
                    'font-semibold',
                    'border-l-3',
                    'border-[#d9b451]'
                ].forEach((className) => link.classList.toggle(className, active));
                [
                    'text-[#f3ead3]/80',
                    'hover:bg-white/8',
                    'hover:text-white',
                    'border-transparent'
                ].forEach((className) => link.classList.toggle(className, !active));
            });
        "
    >
        <div x-show="activeTab !== 'restore'" x-cloak>
            <livewire:admin-dashboard :active-tab="request()->query('tab', 'overview')" />
        </div>

        <div x-show="activeTab === 'restore'" x-cloak>
            <livewire:admin-archive-restore />
        </div>
    </div>
</x-layouts.admin>
