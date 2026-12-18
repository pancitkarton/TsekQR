<div x-data="{ showReportConfirm: false }" wire:poll.30s class="space-y-5">
    <div>
        <h2 class="text-2xl font-semibold tracking-tight text-[#35101a]">Report Violation</h2>
        <p class="mt-1 text-sm text-[#766a6d]">Record an incident for administrator review.</p>
    </div>

    <div class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm sm:p-6">
        <label class="block text-xs font-semibold text-[#35101a]">Find vehicle or temporary pass</label>

        <div class="mt-2 flex gap-2">
            <input
                wire:model.live.debounce.300ms="lookup"
                wire:keydown.enter.prevent="findSubject"
                type="search"
                placeholder="Scan token, enter plate, or search owner"
                class="min-w-0 flex-1 rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm"
            >
            <button
                type="button"
                wire:click="findSubject"
                class="cursor-pointer rounded-xl bg-[#800000] px-4 py-2.5 text-xs font-semibold text-white"
            >
                Find
            </button>
        </div>

        @if (count($searchResults) > 0)
            <div class="mt-4 rounded-xl border border-[#e7d7ad] bg-[#fff9e8] p-3">
                <p class="text-xs font-semibold text-[#5b1725]">Matching records. Select the exact vehicle:</p>

                <div class="mt-2 space-y-2">
                    @foreach ($searchResults as $result)
                        <button
                            type="button"
                            wire:click="selectSearchResult('{{ $result['kind'] }}', {{ $result['id'] }})"
                            class="flex w-full cursor-pointer items-center justify-between rounded-lg bg-white px-3 py-2 text-left text-xs transition hover:bg-[#fbf8f1]"
                        >
                            <span>
                                <strong class="text-[#35101a]">{{ $result['label'] }}</strong>
                                <span class="ml-2 text-[#766a6d]">{{ $result['description'] }}</span>
                            </span>
                            <span class="font-semibold text-[#800000]">Select</span>
                        </button>
                    @endforeach
                </div>

                @if ($hasMoreResults)
                    <button
                        type="button"
                        wire:click="seeMoreResults"
                        class="mt-3 w-full cursor-pointer rounded-lg border border-[#d9b451] bg-white px-3 py-2 text-xs font-semibold text-[#5b1725]"
                    >
                        See More
                    </button>
                @endif
            </div>
        @endif

        @if ($subjectLabel)
            <p class="mt-3 rounded-xl bg-[#fff9e8] p-3 text-sm font-semibold text-[#5b1725]">
                Report subject: {{ $subjectLabel }}
            </p>
        @endif

        @if ($message)
            <p class="mt-3 rounded-xl p-3 text-sm font-semibold {{ $messageType === 'success' ? 'bg-emerald-50 text-emerald-800' : 'bg-red-50 text-red-700' }}">
                {{ $message }}
            </p>
        @endif

        <form @submit.prevent="showReportConfirm = true" class="mt-5 space-y-4">
            <label class="block text-xs font-semibold text-[#35101a]">
                Violation type
                <select wire:model="violationType" class="mt-1 w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm" required>
                    <option value="">Select violation type</option>
                    <option>Invalid or expired registration</option>
                    <option>Unauthorized vehicle</option>
                    <option>Misuse of temporary pass</option>
                    <option>Traffic or safety violation</option>
                    <option>Other</option>
                </select>
            </label>

            <label class="block text-xs font-semibold text-[#35101a]">
                Incident details
                <textarea
                    wire:model="details"
                    rows="5"
                    placeholder="Describe what happened, including relevant observations."
                    class="mt-1 w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm"
                    required
                ></textarea>
            </label>

            <div>
                <label class="block text-xs font-semibold text-[#35101a]" for="proof-images">
                    Proof photos <span class="font-normal text-[#766a6d]">(optional, up to 5 images)</span>
                </label>
                <input
                    id="proof-images"
                    wire:model="proofImages"
                    type="file"
                    accept="image/jpeg,image/png,image/webp"
                    multiple
                    class="mt-1 block w-full cursor-pointer rounded-xl border border-[#e4daca] bg-white px-3 py-2.5 text-sm text-[#3d3033] file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-[#fff9e8] file:px-3 file:py-2 file:text-xs file:font-semibold file:text-[#5b1725]"
                >
                <p class="mt-1 text-xs text-[#766a6d]">Upload clear photos that support the report. Each image must be 5 MB or smaller.</p>

                @error('proofImages.*')
                    <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p>
                @enderror

                @if (count($proofImages) > 0)
                    <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3">
                        @foreach ($proofImages as $index => $proofImage)
                            <div class="relative overflow-hidden rounded-xl border border-[#e8dfce] bg-[#fbf8f1] p-2">
                                <img src="{{ $proofImage->temporaryUrl() }}" alt="Selected proof photo {{ $index + 1 }}" class="h-28 w-full rounded-lg object-cover">
                                <button
                                    type="button"
                                    wire:click="removeProofImage({{ $index }})"
                                    class="mt-2 w-full cursor-pointer rounded-lg border border-red-200 bg-red-50 px-2 py-1.5 text-[11px] font-semibold text-red-700 transition hover:bg-red-100"
                                >
                                    Remove photo
                                </button>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            @error('*')
                <p class="rounded-xl bg-red-50 p-3 text-xs font-semibold text-red-700">{{ $message }}</p>
            @enderror

            <div class="flex justify-end">
                <button
                    type="submit"
                    class="cursor-pointer rounded-xl bg-[#800000] px-5 py-3 text-xs font-semibold text-white"
                    wire:loading.attr="disabled"
                >
                    Submit violation report
                </button>
            </div>
        </form>
    </div>

    <div x-show="showReportConfirm" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-[#241a1d]/20 p-4 backdrop-blur-sm">
        <div @click.stop class="w-full max-w-md rounded-2xl border border-[#e8dfce] bg-white p-6 shadow-2xl">
            <h3 class="text-lg font-semibold text-[#35101a]">Submit violation report?</h3>
            <p class="mt-2 text-sm leading-6 text-[#766a6d]">Please confirm that the selected vehicle, incident details, and proof photos are correct.</p>
            <div class="mt-5 flex justify-end gap-3">
                <button type="button" @click="showReportConfirm = false" class="cursor-pointer rounded-xl border border-[#d9b451] px-4 py-2.5 text-xs font-semibold text-[#5b1725] hover:bg-[#fff9e8]">Cancel</button>
                <button type="button" wire:click="submitReport" @click="showReportConfirm = false" wire:loading.attr="disabled" class="cursor-pointer rounded-xl bg-[#800000] px-4 py-2.5 text-xs font-semibold text-white hover:bg-[#5b1725]">Confirm report</button>
            </div>
        </div>
    </div>
</div>

