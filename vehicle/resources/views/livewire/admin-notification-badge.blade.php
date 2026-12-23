<span wire:poll.30s>
    @if ($count > 0)
        <span x-show="!desktopSidebarCollapsed"
              class="rounded-md {{ $tab === 'violations' ? 'bg-[#800000] ring-1 ring-[#d9b451]/40' : 'bg-white/15' }} px-1.5 py-0.5 text-[10px] font-bold text-[#f4df9c]">
            {{ $count }}
        </span>
    @endif
</span>
