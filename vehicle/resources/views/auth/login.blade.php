<x-layouts.auth title="Sign in | TsekQR">
    <div class="mb-4">
        <h2 class="mt-2 text-4xl font-semibold tracking-tight text-[#35101a]">Sign in to TsekQR</h2>
        <p class="mt-2 text-sm leading-6 text-[#766a6d]">Log in to continue.</p>
    </div>

    <div class="mb-7 grid grid-cols-2 rounded-xl border border-[#e8dfce] bg-white/70 p-1.5 text-sm">
        <a href="{{ route('login') }}" aria-current="page" class="rounded-lg bg-[var(--red)] px-4 py-2.5 text-center font-semibold text-white decoration-2 underline-offset-4 shadow-sm">Sign in</a>
        <a href="{{ route('signup') }}" class="rounded-lg px-4 py-2.5 text-center font-medium text-[#766a6d] decoration-2 underline-offset-4 transition hover:bg-[#f3ead3] hover:text-[#5b1725]">Create account</a>
    </div>

                @if (session('status'))
                    <div role="status" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
    @csrf
        <div>
            <label for="email" class="mb-2 block text-sm font-medium text-[#3d3033]">Email</label>
            <input id="email" name="email" type="email" autocomplete="email" placeholder="example@gmail.com" required class="w-full rounded-xl border border-[#e4daca] bg-white px-4 py-3 text-sm outline-none transition placeholder:text-[#aa9fa1] hover:border-[#c8b47a] focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/15">
        </div>

        <div>
            <div class="mb-2 flex items-center justify-between gap-3">
                <label for="password" class="block text-sm font-medium text-[#3d3033]">Password</label>
                            <a href="{{ route('password.request') }}" class="text-xs font-semibold text-[#8b6b22] transition hover:text-[#5b1725]">Forgot password?</a>
            </div>
                <div class="relative">
                    <input id="password" name="password" type="password" autocomplete="current-password" placeholder="Enter your password" required class="w-full rounded-xl border border-[#e4daca] bg-white px-4 py-3 pr-12 text-sm outline-none transition placeholder:text-[#aa9fa1] hover:border-[#c8b47a] focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/15">
                    <button type="button" onclick="togglePasswordVisibility('password', this)" aria-label="Show password" aria-pressed="false" aria-controls="password" class="group absolute inset-y-0 right-0 flex w-11 cursor-pointer items-center justify-center rounded-r-xl text-[#766a6d] transition-colors hover:bg-[#fbf8f1] hover:text-[#5b1725] focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[#d9b451] active:scale-95">
                        <span class="relative flex h-5 w-5 items-center justify-center" aria-hidden="true">
                            <svg data-eye-open class="absolute h-5 w-5 origin-center scale-100 opacity-100 transition duration-200 ease-out motion-reduce:transition-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7-9.75-7-9.75-7z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg data-eye-closed class="absolute h-5 w-5 origin-center scale-75 -rotate-12 opacity-0 transition duration-200 ease-out motion-reduce:transition-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.6 10.6a2 2 0 002.8 2.8M9.9 5.2A10.7 10.7 0 0112 5c6.25 0 9.75 7 9.75 7a16 16 0 01-3.2 4.1M6.2 6.2C3.7 7.8 2.25 12 2.25 12s3.5 7 9.75 7a10.7 10.7 0 004.1-.8"/></svg>
                        </span>
                    </button>
                </div>
        </div>

        <label class="flex cursor-pointer items-center gap-2.5 text-sm text-[#766a6d]">
            <input type="checkbox" name="remember" class="h-4 w-4 rounded border-[#cfc3ae] accent-[#5b1725]">
            Remember me
        </label>

        <button type="submit" class="group flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-[var(--red)] px-4 py-3.5 text-sm font-semibold text-white shadow-lg shadow-[#5b1725]/15 transition duration-200 hover:-translate-y-0.5 hover:bg-[#45111d] hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-[#d9b451]/30">
            Sign in
        </button>
        </form>
        <script>
            function togglePasswordVisibility(inputId, button) {
                const input = document.getElementById(inputId);
                const isRevealing = input.type === 'password';
                const eyeOpen = button.querySelector('[data-eye-open]');
                const eyeClosed = button.querySelector('[data-eye-closed]');

                input.type = isRevealing ? 'text' : 'password';
                button.setAttribute('aria-label', isRevealing ? 'Hide password' : 'Show password');
                button.setAttribute('aria-pressed', String(isRevealing));

                eyeOpen.classList.toggle('scale-100', !isRevealing);
                eyeOpen.classList.toggle('opacity-100', !isRevealing);
                eyeOpen.classList.toggle('scale-75', isRevealing);
                eyeOpen.classList.toggle('opacity-0', isRevealing);
                eyeOpen.classList.toggle('rotate-12', isRevealing);
                eyeOpen.classList.toggle('rotate-0', !isRevealing);

                eyeClosed.classList.toggle('scale-100', isRevealing);
                eyeClosed.classList.toggle('opacity-100', isRevealing);
                eyeClosed.classList.toggle('-rotate-12', !isRevealing);
                eyeClosed.classList.toggle('rotate-0', isRevealing);
                eyeClosed.classList.toggle('scale-75', !isRevealing);
                eyeClosed.classList.toggle('opacity-0', !isRevealing);
            }
        </script>

    @if ($errors->any())
        <dialog id="login-errors-modal" aria-labelledby="login-errors-title" class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-[#e8dfce] bg-white p-0 text-[#241a1d] shadow-2xl backdrop:bg-[#241a1d]/60">
            <div class="p-6 sm:p-8">
                <p class="text-xs font-semibold tracking-[.16em] text-[#800000]">SIGN-IN ISSUE</p>
                <h2 id="login-errors-title" class="mt-2 text-2xl font-semibold tracking-tight text-[#35101a]">We couldn't sign you in</h2>
                <ul class="mt-3 list-inside list-disc space-y-1 text-sm leading-6 text-[#5b1725]">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" onclick="document.getElementById('login-errors-modal').close()" class="mt-6 w-full cursor-pointer rounded-xl bg-[#5b1725] px-4 py-3 text-sm font-semibold text-white shadow-md transition duration-200 ease-out hover:-translate-y-0.5 hover:bg-[#45111d] hover:shadow-lg active:translate-y-0 active:scale-[.98] focus:outline-none focus:ring-4 focus:ring-[#d9b451]/30">Try again</button>
            </div>
        </dialog>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                document.getElementById('login-errors-modal')?.showModal();
            });
        </script>
    @endif

    <br>
    <p class="text-center text-sm text-[#766a6d]">New to TsekQR? <a href="{{ route('signup') }}" class="font-semibold text-[#6b1e2d] underline decoration-[#d9b451] decoration-2 underline-offset-4 transition hover:text-[#8b6b22]">Create an account</a></p>
</x-layouts.auth>
