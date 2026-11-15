<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Dashboard | Vehicle Registration System</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-100 text-slate-900">
        <main class="mx-auto max-w-5xl px-6 py-12">
            <div class="rounded-2xl bg-white p-8 shadow-xl">
                <p class="text-sm font-semibold uppercase tracking-wider text-blue-600">Vehicle Registration System</p>
                <h1 class="mt-2 text-3xl font-bold">Welcome, {{ auth()->user()->name }}</h1>
                <p class="mt-2 text-slate-600">Your role is {{ auth()->user()->role->value }}.</p>
                <form method="POST" action="{{ route('logout') }}" class="mt-8">
                    @csrf
                    <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2.5 font-semibold text-white hover:bg-slate-700">Sign out</button>
                </form>
            </div>
        </main>
    </body>
</html>
