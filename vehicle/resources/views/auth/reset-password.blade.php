<x-layouts.auth title="Choose a new password | TsekQR">
    <div class="mb-7">
        <h1 class="text-3xl font-semibold tracking-tight text-[#35101a]">Choose a new password</h1>
        <p class="mt-2 text-sm leading-6 text-[#766a6d]">Set a new password for your TsekQR account.</p>
    </div>

    @if ($errors->any())
        <div role="alert" class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div>
            <label for="email" class="mb-2 block text-sm font-medium text-[#3d3033]">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $email) }}" autocomplete="email" required autofocus class="w-full rounded-xl border border-[#e4daca] bg-white px-4 py-3 text-sm outline-none transition placeholder:text-[#aa9fa1] hover:border-[#c8b47a] focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/15">
        </div>
        <div>
            <label for="password" class="mb-2 block text-sm font-medium text-[#3d3033]">New password</label>
            <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required class="w-full rounded-xl border border-[#e4daca] bg-white px-4 py-3 text-sm outline-none transition placeholder:text-[#aa9fa1] hover:border-[#c8b47a] focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/15">
        </div>
        <div>
            <label for="password_confirmation" class="mb-2 block text-sm font-medium text-[#3d3033]">Confirm new password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required class="w-full rounded-xl border border-[#e4daca] bg-white px-4 py-3 text-sm outline-none transition placeholder:text-[#aa9fa1] hover:border-[#c8b47a] focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/15">
        </div>
        <button type="submit" class="min-h-11 w-full cursor-pointer rounded-xl bg-[var(--red)] px-4 py-3 text-sm font-semibold text-white shadow-lg transition hover:-translate-y-0.5 hover:bg-[#45111d] focus:outline-none focus:ring-4 focus:ring-[#d9b451]/30">Reset password</button>
    </form>
</x-layouts.auth>
