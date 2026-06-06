@extends('layouts.app')

@section('content')
    <div class="flex min-h-[calc(100vh-4rem)] items-center justify-center">
        <div class="grid w-full max-w-5xl gap-8 lg:grid-cols-[1.15fr_0.85fr]">
            <section class="rounded-[32px] border border-white/15 bg-[linear-gradient(135deg,_rgba(11,52,94,0.96),_rgba(15,123,108,0.92))] p-8 text-white shadow-[0_28px_70px_rgba(22,50,79,0.25)] sm:p-10">
                <p class="mb-4 text-xs font-semibold uppercase tracking-[0.35em] text-white/70">Quick Link Saver</p>
                <h1 class="max-w-xl text-4xl font-semibold leading-tight sm:text-5xl">Modern access to your saved links and notes.</h1>
                <p class="mt-5 max-w-2xl text-sm leading-7 text-white/80 sm:text-base">
                    Sign in to manage the links saved from your Chrome extension. Everything stays in one calm dashboard with the same teal and blue identity.
                </p>

                <div class="mt-10 grid gap-4 sm:grid-cols-3">
                    <div class="rounded-3xl border border-white/15 bg-white/10 p-4 backdrop-blur">
                        <p class="text-sm font-semibold">Fast capture</p>
                        <p class="mt-2 text-sm text-white/70">Save pages from the extension in seconds.</p>
                    </div>
                    <div class="rounded-3xl border border-white/15 bg-white/10 p-4 backdrop-blur">
                        <p class="text-sm font-semibold">Clean notes</p>
                        <p class="mt-2 text-sm text-white/70">Keep useful context beside every saved URL.</p>
                    </div>
                    <div class="rounded-3xl border border-white/15 bg-white/10 p-4 backdrop-blur">
                        <p class="text-sm font-semibold">Private space</p>
                        <p class="mt-2 text-sm text-white/70">Each user sees only their own saved links.</p>
                    </div>
                </div>
            </section>

            <section class="rounded-[32px] border border-slate-200/60 bg-white/85 p-8 shadow-[0_28px_70px_rgba(22,50,79,0.18)] backdrop-blur sm:p-10">
                <div class="mb-8">
                    <p class="text-sm font-semibold uppercase tracking-[0.25em] text-slate-400">Welcome back</p>
                    <h2 class="mt-2 text-3xl font-semibold text-slate-800">Login</h2>
                    <p class="mt-3 text-sm leading-6 text-slate-500">Use your account to open the dashboard and review your saved pages.</p>
                </div>

                @if ($errors->any())
                    <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="mb-2 block text-sm font-medium text-slate-600">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50/90 px-4 py-3 text-slate-800 outline-none transition focus:border-teal-500 focus:bg-white focus:ring-4 focus:ring-teal-100">
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-sm font-medium text-slate-600">Password</label>
                        <input id="password" name="password" type="password" required
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50/90 px-4 py-3 text-slate-800 outline-none transition focus:border-teal-500 focus:bg-white focus:ring-4 focus:ring-teal-100">
                    </div>

                    <label class="flex items-center gap-3 rounded-2xl bg-slate-50 px-4 py-3 text-sm text-slate-600">
                        <input name="remember" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-teal-700 focus:ring-teal-500">
                        Remember me on this browser
                    </label>

                    <button type="submit"
                        class="w-full rounded-2xl bg-[linear-gradient(135deg,_#0f7b6c,_#0a5e53)] px-5 py-3.5 text-sm font-semibold text-white shadow-[0_18px_35px_rgba(15,123,108,0.24)] transition hover:-translate-y-0.5">
                        Login to dashboard
                    </button>
                </form>

                <p class="mt-6 text-sm text-slate-500">
                    New here?
                    <a href="{{ route('register') }}" class="font-semibold text-slate-800 transition hover:text-teal-700">Create an account</a>
                </p>
            </section>
        </div>
    </div>
@endsection
