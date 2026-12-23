<div class="space-y-3">
    <div class="flex gap-2">
        <input
            id="plateLookup"
            wire:model.live.debounce.300ms="plateLookup"
            wire:keydown.enter.prevent="findPlate"
            type="text"
            autocomplete="off"
            enterkeyhint="search"
            placeholder="Plate number"
            class="min-w-0 flex-1 rounded-xl border border-[#e4daca] bg-white px-3.5 py-3 text-sm outline-none transition focus:border-[#d9b451] focus:ring-2 focus:ring-[#d9b451]/30"
        >
        <button
            type="button"
            wire:click="findPlate"
            class="cursor-pointer rounded-xl bg-[#800000] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#5b1725]"
        >
            Find
        </button>
    </div>

    @if ($plateLookup !== '')
        @if (count($plateResults) > 0)
            <div class="rounded-xl border border-[#e7d7ad] bg-[#fff9e8] p-3">
                <div class="space-y-2">
                    @foreach ($plateResults as $result)
                        <button
                            type="button"
                            wire:click="selectPlate({{ $result['id'] }})"
                            class="flex w-full cursor-pointer items-center justify-between gap-3 rounded-lg bg-white px-3.5 py-3 text-left text-sm transition hover:bg-[#fbf8f1]"
                        >
                            <span class="min-w-0">
                                <strong class="font-mono tracking-wider text-[#35101a]">{{ $result['plate_number'] }}</strong>
                                <span class="ml-2 text-xs text-[#766a6d]">{{ $result['description'] }}</span>
                            </span>
                            <span class="shrink-0 text-xs font-semibold text-[#800000]">Select</span>
                        </button>
                    @endforeach
                </div>

                @if ($plateHasMore)
                    <button
                        type="button"
                        wire:click="seeMorePlateResults"
                        class="mt-3 w-full cursor-pointer rounded-lg border border-[#d9b451] bg-white px-3 py-2.5 text-xs font-semibold text-[#5b1725] transition hover:bg-[#fff9e8]"
                    >
                        See more
                    </button>
                @endif
            </div>
        @else
            <p class="rounded-xl bg-red-50 p-3 text-xs font-semibold text-red-700">No vehicles match this plate number.</p>
        @endif
    @endif
</div>