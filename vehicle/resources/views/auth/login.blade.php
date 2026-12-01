<x-layouts.auth title="Sign in | TsekQR">
    <div class="mb-4">
        <h2 class="mt-2 text-4xl font-semibold tracking-tight text-[#35101a]">Sign in to TsekQR</h2>
        <p class="mt-2 text-sm leading-6 text-[#766a6d]">Log in to continue.</p>
    </div>

    <div class="mb-7 grid grid-cols-2 rounded-xl border border-[#e8dfce] bg-white/70 p-1.5 text-sm">
        <a href="{{ route('login') }}" aria-current="page" class="rounded-lg bg-[var(--red)] px-4 py-2.5 text-center font-semibold text-white shadow-sm">Sign in</a>
        <a href="{{ route('signup') }}" class="rounded-lg px-4 py-2.5 text-center font-medium text-[#766a6d] transition hover:bg-[#f3ead3] hover:text-[#5b1725]">Create account</a>
    </div>

    <form class="space-y-5" onsubmit="event.preventDefault(); document.getElementById('login-preview-notice').hidden = false;">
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
    <br>
    <p class="text-center text-sm text-[#766a6d]">New to TsekQR? <a href="{{ route('signup') }}" class="font-semibold text-[#6b1e2d] underline decoration-[#d9b451] decoration-2 underline-offset-4 transition hover:text-[#8b6b22]">Create an account</a></p>
</x-layouts.auth>
