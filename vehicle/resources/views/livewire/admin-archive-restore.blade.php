<div class="w-full space-y-5">
    <div>
        <h2 class="text-lg font-semibold tracking-tight text-[#35101a]">Archive &amp; Restore</h2>
        <p class="mt-1 text-xs leading-5 text-[#766a6d]">
            Review archived records and restore them without changing their previous status.
        </p>
    </div>

    @if (session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800" role="status">
            {{ session('success') }}
        </div>
    @endif

    <section class="overflow-hidden rounded-2xl border border-[#e8dfce] bg-white shadow-sm">
        <div class="border-b border-[#eee7da] px-4 py-3 sm:px-6">
            <div class="inline-flex flex-wrap gap-1 rounded-xl bg-[#f5f0e6] p-1" role="tablist" aria-label="Archived record type">
                @foreach (['vehicles' => 'Archived vehicles', 'users' => 'Archived users'] as $key => $label)
                    <button
                        type="button"
                        wire:key="tab-{{ $key }}"
                        wire:click="$set('inventory', '{{ $key }}')"
                        role="tab"
                        aria-selected="{{ $inventory === $key ? 'true' : 'false' }}"
                        class="min-h-10 cursor-pointer rounded-lg px-4 text-sm font-semibold transition focus:outline-none focus:ring-4 focus:ring-[#d9b451]/30 {{ $inventory === $key ? 'bg-[#800000] text-white shadow-sm' : 'text-[#5b1725] hover:bg-white' }}"
                    >
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="flex flex-wrap items-end gap-3 border-b border-[#eee7da] bg-[#fbf8f1]/60 px-4 py-4 sm:px-6">
            <label class="block w-full text-xs font-semibold text-[#3d3033] md:w-auto md:min-w-[220px] md:flex-1">
                Search
                <input
                    wire:model.live.debounce.300ms="search"
                    type="search"
                    placeholder="Name, email, ID, or plate"
                    class="mt-1.5 h-11 w-full rounded-xl border border-[#e4daca] bg-white px-3.5 text-sm font-normal text-[#241a1d] outline-none transition placeholder:text-[#9b9090] focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/20"
                >
            </label>

            @foreach (['dateFrom' => 'Archived from', 'dateTo' => 'Archived to'] as $model => $label)
                <label class="block w-full text-xs font-semibold text-[#3d3033] sm:w-44">
                    {{ $label }}
                    <input
                        wire:model.live="{{ $model }}"
                        type="date"
                        class="mt-1.5 h-11 w-full rounded-xl border border-[#e4daca] bg-white px-3 text-sm font-normal text-[#241a1d] outline-none transition focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/20"
                    >
                </label>
            @endforeach

            <button
                type="button"
                wire:click="clearFilters"
                class="h-11 cursor-pointer rounded-xl px-3 text-sm font-semibold text-[#800000] transition hover:bg-[#f5f0e6] focus:outline-none focus:ring-4 focus:ring-[#d9b451]/30"
            >
                Clear filters
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-sm">
                <thead class="border-b border-[#eee7da] bg-[#fbf8f1] text-[11px] font-semibold uppercase tracking-wide text-[#766a6d]">
                    <tr>
                        <th scope="col" class="px-4 py-3 sm:px-6">{{ $inventory === 'users' ? 'User' : 'Vehicle' }}</th>
                        <th scope="col" class="px-4 py-3">{{ $inventory === 'users' ? 'Email / role' : 'Type / details' }}</th>
                        <th scope="col" class="px-4 py-3">Date archived</th>
                        <th scope="col" class="px-4 py-3">Reason</th>
                        <th scope="col" class="px-4 py-3 text-right sm:px-6">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#eee7da]">
                    @forelse ($archived as $record)
                        <tr wire:key="{{ $inventory }}-{{ $record->id }}" class="transition hover:bg-[#fbf8f1]/70">
                            <td class="px-4 py-3 font-semibold text-[#35101a] sm:px-6">
                                {{ $inventory === 'users' ? $record->name : $record->plate_number }}
                            </td>
                            <td class="px-4 py-3 text-[#766a6d]">
                                @if ($inventory === 'users')
                                    {{ $record->email }}<span class="px-1.5 text-[#aa9fa1]">-</span>{{ $record->role?->value ?? $record->role }}
                                @else
                                    {{ $record->vehicle_type }}<span class="px-1.5 text-[#aa9fa1]">-</span>{{ trim(($record->make ?? '') . ' ' . ($record->model ?? '')) ?: 'Details not provided' }}
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-[#766a6d]">
                                {{ optional($record->deleted_at)->format('M d, Y h:i A') }}
                            </td>
                            <td class="max-w-xs px-4 py-3 text-[#766a6d]">
                                <span class="line-clamp-2">{{ $record->archive_reason ?: 'Not provided' }}</span>
                            </td>
                            <td class="px-4 py-3 text-right sm:px-6">
                                <button
                                    type="button"
                                    wire:click="confirmRestore('{{ $inventory === 'users' ? 'user' : 'vehicle' }}', {{ $record->id }})"
                                    class="min-h-10 cursor-pointer rounded-xl bg-[#800000] px-4 text-sm font-semibold text-white transition hover:bg-[#45111d] focus:outline-none focus:ring-4 focus:ring-[#d9b451]/30"
                                >
                                    Restore
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-12 text-center sm:px-6">
                                <p class="text-sm font-semibold text-[#35101a]">No archived {{ $inventory }} found</p>
                                <p class="mt-1 text-xs text-[#766a6d]">Try adjusting your search or date filters.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($archived->hasPages())
            <div class="border-t border-[#eee7da] px-4 py-4 sm:px-6">
                {{ $archived->links() }}
            </div>
        @endif
    </section>

    @if ($action)
        <template x-teleport="body">
        <div
            class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-[#241a1d]/20 p-4 backdrop-blur-sm sm:p-6"
            role="dialog"
            aria-modal="true"
            aria-labelledby="archive-action-title"
            style="backdrop-filter: blur(3px); -webkit-backdrop-filter: blur(1px);"
        >
            <div class="my-auto max-h-[calc(100vh-2rem)] w-full max-w-lg overflow-y-auto rounded-2xl border border-[#e8dfce] bg-white p-5 text-[#241a1d] shadow-2xl sm:p-6">
                <h2 id="archive-action-title" class="text-lg font-semibold tracking-tight text-[#35101a]">
                    {{ ucfirst($action) }} record?
                </h2>
                <p class="mt-2 text-sm leading-6 text-[#766a6d]">
                    {{ $action === 'restore' ? 'Restoring keeps the record’s previous status. Related archived records are checked first.' : 'Archiving hides the record from active lists but preserves its history.' }}
                </p>

                <label class="mt-5 block text-xs font-semibold text-[#3d3033]">
                    Reason
                    <textarea
                        wire:model.defer="reason"
                        rows="4"
                        required
                        class="mt-1.5 min-h-28 w-full rounded-xl border border-[#e4daca] bg-white px-3.5 py-3 text-sm font-normal text-[#241a1d] outline-none transition focus:border-[#800000] focus:ring-4 focus:ring-[#d9b451]/20"
                    ></textarea>
                </label>
                @foreach (['reason', 'restore', 'archive'] as $field)
                    @error($field)
                        <p class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
                    @enderror
                @endforeach

                <div class="mt-6 flex flex-col-reverse gap-2 border-t border-[#eee7da] pt-4 sm:flex-row sm:justify-end sm:gap-3">
                    <button
                        type="button"
                        wire:click="closeAction"
                        class="min-h-11 cursor-pointer rounded-xl border border-[#e4daca] px-4 py-2.5 text-sm font-semibold text-[#5b1725] transition hover:bg-[#fbf8f1] focus:outline-none focus:ring-4 focus:ring-[#d9b451]/30"
                    >
                        Cancel
                    </button>
                    <button
                        type="button"
                        wire:click="{{ $action }}"
                        wire:loading.attr="disabled"
                        class="min-h-11 cursor-pointer rounded-xl bg-[#800000] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#45111d] focus:outline-none focus:ring-4 focus:ring-[#d9b451]/30 disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        <span wire:loading.remove>{{ ucfirst($action) }}</span>
                        <span wire:loading>Working...</span>
                    </button>
                </div>
            </div>
        </div>
        </template>
    @endif
</div>
