@extends('layouts.app')

@section('content')
    <div class="flex min-h-[calc(100vh-4rem)] items-center justify-center">
        <div class="grid w-full max-w-5xl gap-8 lg:grid-cols-[0.95fr_1.05fr]">
            <section class="rounded-[32px] border border-slate-200/60 bg-white/85 p-8 shadow-[0_28px_70px_rgba(22,50,79,0.18)] backdrop-blur sm:p-10 lg:order-2">
                <div class="mb-8">
                    <p class="text-sm font-semibold uppercase tracking-[0.25em] text-slate-400">Create account</p>
                    <h1 class="mt-2 text-3xl font-semibold text-slate-800">Register</h1>
                    <p class="mt-3 text-sm leading-6 text-slate-500">Open your personal space for links, notes, and quick follow-up later.</p>
                </div>

                @if ($errors->any())
                    <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('register.store') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="name" class="mb-2 block text-sm font-medium text-slate-600">Full name</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50/90 px-4 py-3 text-slate-800 outline-none transition focus:border-teal-500 focus:bg-white focus:ring-4 focus:ring-teal-100">
                    </div>

                    <div>
                        <label for="email" class="mb-2 block text-sm font-medium text-slate-600">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50/90 px-4 py-3 text-slate-800 outline-none transition focus:border-teal-500 focus:bg-white focus:ring-4 focus:ring-teal-100">
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="password" class="mb-2 block text-sm font-medium text-slate-600">Password</label>
                            <input id="password" name="password" type="password" required
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50/90 px-4 py-3 text-slate-800 outline-none transition focus:border-teal-500 focus:bg-white focus:ring-4 focus:ring-teal-100">
                        </div>

                        <div>
                            <label for="password_confirmation" class="mb-2 block text-sm font-medium text-slate-600">Confirm password</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" required
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50/90 px-4 py-3 text-slate-800 outline-none transition focus:border-teal-500 focus:bg-white focus:ring-4 focus:ring-teal-100">
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full rounded-2xl bg-[linear-gradient(135deg,_#0f7b6c,_#0a5e53)] px-5 py-3.5 text-sm font-semibold text-white shadow-[0_18px_35px_rgba(15,123,108,0.24)] transition hover:-translate-y-0.5">
                        Create account
                    </button>
                </form>

                <p class="mt-6 text-sm text-slate-500">
                    Already have an account?
                    <a href="{{ route('login') }}" class="font-semibold text-slate-800 transition hover:text-teal-700">Login here</a>
                </p>
            </section>

            <section class="rounded-[32px] border border-white/15 bg-[linear-gradient(135deg,_rgba(11,52,94,0.96),_rgba(15,123,108,0.92))] p-8 text-white shadow-[0_28px_70px_rgba(22,50,79,0.25)] sm:p-10 lg:order-1">
                <p class="mb-4 text-xs font-semibold uppercase tracking-[0.35em] text-white/70">Your workspace</p>
                <h2 class="max-w-xl text-4xl font-semibold leading-tight sm:text-5xl">Bring extension saves into a dashboard that feels polished.</h2>
                <p class="mt-5 max-w-2xl text-sm leading-7 text-white/80 sm:text-base">
                    Use the same visual language as the browser extension, with calm gradients, rounded surfaces, and a focused layout built for daily use.
                </p>

                <div class="mt-10 space-y-4">
                    <div class="rounded-3xl border border-white/15 bg-white/10 p-5 backdrop-blur">
                        <p class="text-sm font-semibold">One place for every saved page</p>
                        <p class="mt-2 text-sm text-white/70">Track links, notes, and save time when you come back later.</p>
                    </div>
                    <div class="rounded-3xl border border-white/15 bg-white/10 p-5 backdrop-blur">
                        <p class="text-sm font-semibold">Made to match the extension</p>
                        <p class="mt-2 text-sm text-white/70">The web app keeps the same teal, blue, and glassy modern feel.</p>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection
