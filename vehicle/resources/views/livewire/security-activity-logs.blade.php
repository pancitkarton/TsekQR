<div wire:poll.15s class="space-y-5">
    <div>
        <h2 class="text-2xl font-semibold tracking-tight text-[#35101a]">Entry/Exit Activity</h2>
        <p class="mt-1 text-sm text-[#766a6d]">Click a record to view its verification details.</p>
    </div>

    <div class="overflow-hidden rounded-2xl border border-[#e8dfce] bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-xs">
                <thead class="bg-[#fbf8f1] text-[10px] uppercase tracking-wider text-[#766a6d]"><tr><th class="px-5 py-3">Date and time</th><th class="px-5 py-3">Plate</th><th class="px-5 py-3">Driver/Owner</th><th class="px-5 py-3">Movement</th><th class="px-5 py-3">Result</th></tr></thead>
                <tbody class="divide-y divide-[#eee7da]">
                    @forelse ($logs as $log)
                        <tr wire:click="openLog({{ $log->id }})" class="cursor-pointer transition hover:bg-[#fff9e8]">
                            <td class="px-5 py-4">{{ $log->scanned_at?->format('M d, Y h:i A') }}</td>
                            <td class="px-5 py-4 font-semibold">{{ $log->vehicle?->plate_number ?? $log->temporaryVisitor?->vehicle_plate ?? '—' }}</td>
                            <td class="px-5 py-4">{{ $log->driver?->name ?? $log->temporaryVisitor?->owner_name ?? 'Temporary vehicle owner' }}</td>
                            <td class="px-5 py-4">{{ ucfirst($log->event_type?->value ?? '—') }}</td>
                            <td class="px-5 py-4 {{ $log->isAllowed() ? 'text-emerald-800' : 'text-rose-700' }}">{{ ucfirst($log->verification_outcome?->value ?? '—') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-8 text-center text-[#766a6d]">No access logs found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($selectedLog)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-[#241a1d]/30 p-4 backdrop-blur-sm" role="dialog" aria-modal="true">
            <div class="w-full max-w-lg rounded-3xl border border-[#e8dfce] bg-white p-6 shadow-2xl sm:p-8">
                <div class="flex items-start justify-between border-b border-[#eee7da] pb-4"><div><p class="text-xs font-semibold uppercase tracking-[.16em] text-[#800000]">Access record</p><h3 class="mt-1 text-xl font-semibold text-[#35101a]">{{ $selectedLog['plate'] }}</h3></div><button type="button" wire:click="closeLog" class="cursor-pointer rounded-xl p-2 text-[#766a6d] hover:bg-[#fbf8f1] hover:text-[#800000]" aria-label="Close details">✕</button></div>
                <dl class="mt-5 grid grid-cols-2 gap-4 text-sm"><div><dt class="text-xs text-[#766a6d]">Driver/owner</dt><dd class="mt-1 font-semibold">{{ $selectedLog['owner'] }}</dd></div><div><dt class="text-xs text-[#766a6d]">Contact</dt><dd class="mt-1 font-semibold">{{ $selectedLog['contact'] }}</dd></div><div><dt class="text-xs text-[#766a6d]">Vehicle</dt><dd class="mt-1 font-semibold">{{ $selectedLog['vehicle'] }}</dd></div><div><dt class="text-xs text-[#766a6d]">Movement</dt><dd class="mt-1 font-semibold">{{ $selectedLog['movement'] }}</dd></div><div><dt class="text-xs text-[#766a6d]">Result</dt><dd class="mt-1 font-semibold">{{ $selectedLog['result'] }}</dd></div><div><dt class="text-xs text-[#766a6d]">Gate</dt><dd class="mt-1 font-semibold">{{ $selectedLog['gate'] }}</dd></div><div class="col-span-2"><dt class="text-xs text-[#766a6d]">Date and time</dt><dd class="mt-1 font-semibold">{{ $selectedLog['timestamp'] }}</dd></div>@if ($selectedLog['reason'])<div class="col-span-2"><dt class="text-xs text-[#766a6d]">Reason for visit</dt><dd class="mt-1 font-semibold">{{ $selectedLog['reason'] }}</dd></div>@endif</dl>
                <div class="mt-6 flex justify-end"><button type="button" wire:click="closeLog" class="cursor-pointer rounded-xl bg-[#800000] px-4 py-2.5 text-xs font-semibold text-white">Close</button></div>
            </div>
        </div>
    @endif
</div>
