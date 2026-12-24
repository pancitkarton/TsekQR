<x-layouts.auth title="Reset password | TsekQR">
    <div class="mb-7">
        <a href="{{ route('login') }}" class="text-sm font-semibold text-[#800000] underline underline-offset-4 hover:text-[#5b1725]">Back to sign in</a>
        <h1 class="mt-5 text-3xl font-semibold tracking-tight text-[#35101a]">Forgot your password?</h1>
        <p class="mt-2 text-sm leading-6 text-[#766a6d]">Enter the email address on your account and we’ll send a password reset link if the account exists.</p>
    </div>

    @if (session('status'))
        <div role="status" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div role="alert" class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf
        <div>
            <label for="email" class="mb-2 block text-sm font-medium text-[#3d3033]">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus class="w-full rounded-xl border border-[#e4daca] bg-white px-4 py-3 text-sm outline-none transition placeholder:text-[#aa9fa1] hover:border-[#c8b47a] focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/15">
        </div>
        <button type="submit" class="min-h-11 w-full cursor-pointer rounded-xl bg-[var(--red)] px-4 py-3 text-sm font-semibold text-white shadow-lg transition hover:-translate-y-0.5 hover:bg-[#45111d] focus:outline-none focus:ring-4 focus:ring-[#d9b451]/30">Email me a reset link</button>
    </form>
</x-layouts.auth>
