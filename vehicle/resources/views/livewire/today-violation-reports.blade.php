<section wire:poll.30s class="overflow-hidden rounded-2xl border border-[#e8dfce] bg-white shadow-sm">
    <div class="flex items-center justify-between gap-3 border-b border-[#eee7da] px-5 py-4">
        <div>
            <h3 class="font-semibold text-[#35101a]">Reported Violations</h3>
            <p class="mt-1 text-xs text-[#766a6d]">Reports submitted by you today.</p>
        </div>
        <button
            type="button"
            @click="$dispatch('section-changed', { section: 'violations' })"
            class="shrink-0 cursor-pointer rounded-xl bg-[#800000] px-3.5 py-2 text-xs font-semibold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-[#5b1725] focus:outline-none focus:ring-4 focus:ring-[#d9b451]/30"
        >
            Report
        </button>
    </div>

    <div class="divide-y divide-[#eee7da]">
        @forelse ($reports as $report)
            @php
                $plateNumber = $report->vehicle?->plate_number
                    ?? $report->temporaryVisitor?->vehicle_plate
                    ?? '-';

                preg_match('/^\[(.*?)\]\s*(.*)$/s', $report->violation_details, $details);
                $violationType = $details[1] ?? 'Not specified';
                $status = ucfirst(str_replace('_', ' ', $report->status?->value ?? 'reported'));
            @endphp

            <div class="px-5 py-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-[#35101a]">{{ $plateNumber }}</p>
                        <p class="mt-1 text-xs text-[#766a6d]">{{ $violationType }}</p>
                    </div>
                    <span class="shrink-0 rounded-lg border border-[#e7d7ad] bg-[#fff9e8] px-2 py-1 text-[10px] font-bold text-[#5b1725]">
                        {{ $status }}
                    </span>
                </div>
                <p class="mt-2 text-[11px] text-[#766a6d]">
                    {{ $report->recorded_at?->format('M d, Y h:i A') ?? 'Time not recorded' }}
                </p>
            </div>
        @empty
            <p class="px-5 py-8 text-center text-sm text-[#766a6d]">No violations reported today.</p>
        @endforelse
    </div>
</section>
