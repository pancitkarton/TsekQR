<div x-data="{ notifOpen: false }" wire:poll.30s @click.outside="notifOpen = false" class="relative">
    <button type="button"
            @click="notifOpen = !notifOpen"
            class="relative cursor-pointer rounded-xl border border-[#e4daca] bg-white p-2.5 text-[#5b1725] transition hover:border-[#c8b47a] hover:bg-[#fff9e8] focus:outline-none focus:ring-4 focus:ring-[#d9b451]/20"
            aria-label="Notifications">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
        </svg>
        @if ($count > 0)
            <span class="absolute -top-1.5 -right-1.5 flex min-h-4 min-w-4 items-center justify-center rounded-md bg-[#d9b451] px-1 text-[10px] font-bold text-[#35101a]">
                {{ $count > 99 ? '99+' : $count }}
            </span>
        @endif
    </button>

    <div x-show="notifOpen"
         x-transition
         class="absolute right-0 mt-2 w-80 rounded-2xl border border-[#e8dfce] bg-white p-4 shadow-2xl"
         style="display: none;">
        <div class="flex items-center justify-between border-b border-[#eee7da] pb-2.5">
            <span class="text-xs font-semibold tracking-[.12em] text-[#800000] uppercase">Governance Alerts</span>
            <span class="rounded-lg bg-[#f3ead3] px-2 py-0.5 text-[10px] font-bold text-[#5b1725]">{{ $count }} {{ $count === 1 ? 'item' : 'items' }}</span>
        </div>
        <ul class="mt-2 divide-y divide-[#eee7da] text-xs">
            @forelse ($items as $item)
                <li>
                    <button type="button"
                            @click="notifOpen = false; $dispatch('switch-tab', { tab: '{{ $item['tab'] }}' })"
                            class="block w-full cursor-pointer py-2.5 text-left transition hover:bg-[#fbf8f1]">
                        <div class="flex items-center justify-between gap-3">
                            <p class="font-semibold text-[#35101a]">{{ $item['label'] }}</p>
                            <span class="rounded-md bg-[#f3ead3] px-1.5 py-0.5 text-[10px] font-bold text-[#5b1725]">{{ $item['count'] }}</span>
                        </div>
                        <p class="mt-0.5 text-[#766a6d]">{{ $item['message'] }}</p>
                    </button>
                </li>
            @empty
                <li class="py-2.5 text-[#766a6d]">No current governance alerts.</li>
            @endforelse
        </ul>
    </div>
</div>
