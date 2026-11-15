<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Sign in | Vehicle Registration System</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-100 text-slate-900">
        <main class="flex min-h-screen items-center justify-center px-6 py-12">
            <section class="w-full max-w-md rounded-2xl bg-white p-8 shadow-xl">
                <p class="text-sm font-semibold uppercase tracking-wider text-blue-600">Campus Vehicle System</p>
                <h1 class="mt-2 text-3xl font-bold">Sign in</h1>
                <p class="mt-2 text-sm text-slate-500">Use your university account to continue.</p>

                <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="mb-2 block text-sm font-medium">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                        @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password" class="mb-2 block text-sm font-medium">Password</label>
                        <input id="password" name="password" type="password" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                        @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <label class="flex items-center gap-2 text-sm text-slate-600">
                        <input name="remember" type="checkbox" value="1" class="rounded border-slate-300 text-blue-600"> Remember me
                    </label>
                    <button type="submit" class="w-full rounded-lg bg-blue-600 px-4 py-2.5 font-semibold text-white hover:bg-blue-700">Sign in</button>
                </form>
            </section>
        </main>
    </body>
</html>
