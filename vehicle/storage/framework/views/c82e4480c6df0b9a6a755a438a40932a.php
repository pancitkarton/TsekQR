<?php # [BlazeVersion]:{v3} ?>
<?php if (isset($component)) { $__componentOriginal6107cafe1a6b2bb3ae2fbdc60a313162 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6107cafe1a6b2bb3ae2fbdc60a313162 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.auth','data' => ['title' => 'Sign in | J-CARES']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.auth'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Sign in | J-CARES']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <div class="mb-4">
        <h2 class="mt-2 text-4xl font-semibold tracking-tight text-[#35101a]">Sign in to J-CARES</h2>
        <p class="mt-2 text-sm leading-6 text-[#766a6d]">Log in to continue.</p>
    </div>

    <div class="mb-7 grid grid-cols-2 rounded-xl border border-[#e8dfce] bg-white/70 p-1.5 text-sm">
        <a href="<?php echo e(route('login')); ?>" aria-current="page" class="rounded-lg bg-[var(--red)] px-4 py-2.5 text-center font-semibold text-white decoration-2 underline-offset-4 shadow-sm">Sign in</a>
        <a href="<?php echo e(route('signup')); ?>" class="rounded-lg px-4 py-2.5 text-center font-medium text-[#766a6d] decoration-2 underline-offset-4 transition hover:bg-[#f3ead3] hover:text-[#5b1725]">Create account</a>
    </div>

    <form method="POST" action="<?php echo e(route('login.store')); ?>" class="space-y-5">
    <?php echo csrf_field(); ?>
        <div>
            <label for="email" class="mb-2 block text-sm font-medium text-[#3d3033]">Email</label>
            <input id="email" name="email" type="email" autocomplete="email" placeholder="example@gmail.com" required class="w-full rounded-xl border border-[#e4daca] bg-white px-4 py-3 text-sm outline-none transition placeholder:text-[#aa9fa1] hover:border-[#c8b47a] focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/15">
        </div>

        <div>
            <div class="mb-2 flex items-center justify-between gap-3">
                <label for="password" class="block text-sm font-medium text-[#3d3033]">Password</label>
                <a href="#" class="text-xs font-semibold text-[#8b6b22] transition hover:text-[#5b1725]">Forgot password?</a>
            </div>
            <input id="password" name="password" type="password" autocomplete="current-password" placeholder="Enter your password" required class="w-full rounded-xl border border-[#e4daca] bg-white px-4 py-3 text-sm outline-none transition placeholder:text-[#aa9fa1] hover:border-[#c8b47a] focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/15">
        </div>

        <label class="flex cursor-pointer items-center gap-2.5 text-sm text-[#766a6d]">
            <input type="checkbox" name="remember" class="h-4 w-4 rounded border-[#cfc3ae] accent-[#5b1725]">
            Remember me
        </label>

        <button type="submit" class="group flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-[var(--red)] px-4 py-3.5 text-sm font-semibold text-white shadow-lg shadow-[#5b1725]/15 transition duration-200 hover:-translate-y-0.5 hover:bg-[#45111d] hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-[#d9b451]/30">
            Sign in
            <span aria-hidden="true" class="transition-transform group-hover:translate-x-1">→</span>
        </button>
    </form>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
        <dialog id="login-errors-modal" aria-labelledby="login-errors-title" class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-[#e8dfce] bg-white p-0 text-[#241a1d] shadow-2xl backdrop:bg-[#241a1d]/60">
            <div class="p-6 sm:p-8">
                <p class="text-xs font-semibold tracking-[.16em] text-[#800000]">SIGN-IN ISSUE</p>
                <h2 id="login-errors-title" class="mt-2 text-2xl font-semibold tracking-tight text-[#35101a]">We couldn't sign you in</h2>
                <ul class="mt-3 list-inside list-disc space-y-1 text-sm leading-6 text-[#5b1725]">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <li><?php echo e($error); ?></li>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </ul>
                <button type="button" onclick="document.getElementById('login-errors-modal').close()" class="mt-6 w-full cursor-pointer rounded-xl bg-[#5b1725] px-4 py-3 text-sm font-semibold text-white shadow-md transition duration-200 ease-out hover:-translate-y-0.5 hover:bg-[#45111d] hover:shadow-lg active:translate-y-0 active:scale-[.98] focus:outline-none focus:ring-4 focus:ring-[#d9b451]/30">Try again</button>
            </div>
        </dialog>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                document.getElementById('login-errors-modal')?.showModal();
            });
        </script>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <br>
    <p class="text-center text-sm text-[#766a6d]">New to J-CARES? <a href="<?php echo e(route('signup')); ?>" class="font-semibold text-[#6b1e2d] underline decoration-[#d9b451] decoration-2 underline-offset-4 transition hover:text-[#8b6b22]">Create an account</a></p>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6107cafe1a6b2bb3ae2fbdc60a313162)): ?>
<?php $attributes = $__attributesOriginal6107cafe1a6b2bb3ae2fbdc60a313162; ?>
<?php unset($__attributesOriginal6107cafe1a6b2bb3ae2fbdc60a313162); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6107cafe1a6b2bb3ae2fbdc60a313162)): ?>
<?php $component = $__componentOriginal6107cafe1a6b2bb3ae2fbdc60a313162; ?>
<?php unset($__componentOriginal6107cafe1a6b2bb3ae2fbdc60a313162); ?>
<?php endif; ?>
<?php /**PATH C:\Users\Username\Desktop\proj\vehicle\vehicle\resources\views/auth/login.blade.php ENDPATH**/ ?>