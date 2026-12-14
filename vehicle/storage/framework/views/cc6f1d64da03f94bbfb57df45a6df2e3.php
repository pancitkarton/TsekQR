<?php # [BlazeVersion]:{v3} ?>
<div wire:poll.30s class="space-y-5">
    <div>
        <h2 class="text-2xl font-semibold tracking-tight text-[#35101a]">Report Violation</h2>
        <p class="mt-1 text-sm text-[#766a6d]">Record an incident for administrator review.</p>
    </div>

    <div class="rounded-2xl border border-[#e8dfce] bg-white p-5 shadow-sm sm:p-6">
        <label class="block text-xs font-semibold text-[#35101a]">Find vehicle or temporary pass</label>
        <div class="mt-2 flex gap-2">
            <input wire:model="lookup" type="search" placeholder="Scan token, enter plate, or search owner" class="min-w-0 flex-1 rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm">
            <button type="button" wire:click="findSubject" class="cursor-pointer rounded-xl bg-[#800000] px-4 py-2.5 text-xs font-semibold text-white">Find</button>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($searchResults) > 1): ?>
            <div class="mt-4 rounded-xl border border-[#e7d7ad] bg-[#fff9e8] p-3">
                <p class="text-xs font-semibold text-[#5b1725]">Multiple records found. Select the exact vehicle:</p>
                <div class="mt-2 space-y-2">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $searchResults; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $result): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <button type="button" wire:click="selectSearchResult('<?php echo e($result['kind']); ?>', <?php echo e($result['id']); ?>)" class="flex w-full cursor-pointer items-center justify-between rounded-lg bg-white px-3 py-2 text-left text-xs transition hover:bg-[#fbf8f1]"><span><strong class="text-[#35101a]"><?php echo e($result['label']); ?></strong><span class="ml-2 text-[#766a6d]"><?php echo e($result['description']); ?></span></span><span class="font-semibold text-[#800000]">Select</span></button>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($subjectLabel): ?>
            <p class="mt-3 rounded-xl bg-[#fff9e8] p-3 text-sm font-semibold text-[#5b1725]">Report subject: <?php echo e($subjectLabel); ?></p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($message): ?>
            <p class="mt-3 rounded-xl p-3 text-sm font-semibold <?php echo e($messageType === 'success' ? 'bg-emerald-50 text-emerald-800' : 'bg-red-50 text-red-700'); ?>"><?php echo e($message); ?></p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <form wire:submit="submitReport" class="mt-5 space-y-4">
            <label class="block text-xs font-semibold text-[#35101a]">Violation type<select wire:model="violationType" class="mt-1 w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm" required><option value="">Select violation type</option><option>Invalid or expired registration</option><option>Unauthorized vehicle</option><option>Misuse of temporary pass</option><option>Traffic or safety violation</option><option>Other</option></select></label>
            <label class="block text-xs font-semibold text-[#35101a]">Incident details<textarea wire:model="details" rows="5" placeholder="Describe what happened, including relevant observations." class="mt-1 w-full rounded-xl border border-[#e4daca] px-3 py-2.5 text-sm" required></textarea></label>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="rounded-xl bg-red-50 p-3 text-xs font-semibold text-red-700"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <div class="flex justify-end"><button type="submit" class="cursor-pointer rounded-xl bg-[#800000] px-5 py-3 text-xs font-semibold text-white" wire:loading.attr="disabled">Submit violation report</button></div>
        </form>
    </div>
</div>
<?php /**PATH C:\Users\Username\Desktop\proj\vehicle\vehicle\resources\views/livewire/security-violation-report.blade.php ENDPATH**/ ?>