@extends('layouts.app')

@section('content')
    <header class="mb-8 flex flex-col gap-4 rounded-[32px] border border-white/15 bg-[linear-gradient(135deg,_rgba(11,52,94,0.96),_rgba(15,123,108,0.92))] px-6 py-7 text-white shadow-[0_28px_70px_rgba(22,50,79,0.22)] sm:px-8 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-white/70">Dashboard</p>
            <h1 class="mt-3 text-3xl font-semibold sm:text-4xl">Welcome back, {{ auth()->user()->name }}</h1>
            <p class="mt-3 max-w-2xl text-sm leading-7 text-white/80">
                Review every link saved from the extension in one modern workspace.
            </p>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('register') }}" class="rounded-2xl border border-white/20 bg-white/10 px-5 py-3 text-sm font-semibold text-white/90 backdrop-blur transition hover:bg-white/15">Add another user</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="rounded-2xl bg-white px-5 py-3 text-sm font-semibold text-slate-800 transition hover:-translate-y-0.5">Logout</button>
            </form>
        </div>
    </header>

    <section class="grid gap-5 md:grid-cols-3">
        <div class="rounded-[28px] border border-slate-200/60 bg-white/85 p-6 shadow-[0_20px_50px_rgba(22,50,79,0.12)] backdrop-blur">
            <p class="text-sm font-medium text-slate-500">Saved links</p>
            <p class="mt-3 text-4xl font-semibold text-slate-800">{{ $savedLinks->count() }}</p>
        </div>
        <div class="rounded-[28px] border border-slate-200/60 bg-white/85 p-6 shadow-[0_20px_50px_rgba(22,50,79,0.12)] backdrop-blur">
            <p class="text-sm font-medium text-slate-500">Latest save</p>
            <p class="mt-3 text-lg font-semibold text-slate-800">{{ optional($savedLinks->first())->created_at?->diffForHumans() ?? 'No links yet' }}</p>
        </div>
        <div class="rounded-[28px] border border-slate-200/60 bg-white/85 p-6 shadow-[0_20px_50px_rgba(22,50,79,0.12)] backdrop-blur">
            <p class="text-sm font-medium text-slate-500">Notes used</p>
            <p class="mt-3 text-4xl font-semibold text-slate-800">{{ $savedLinks->whereNotNull('note')->filter(fn ($link) => filled($link->note))->count() }}</p>
        </div>
    </section>

    <section class="mt-8 rounded-[32px] border border-slate-200/60 bg-white/88 p-4 shadow-[0_24px_60px_rgba(22,50,79,0.14)] backdrop-blur sm:p-6">
        <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-800">Saved Links</h2>
                <p class="mt-1 text-sm text-slate-500">Only your own saved pages appear here.</p>
            </div>

            <div class="w-full sm:max-w-xs">
                <label for="links-search" class="sr-only">Search saved links</label>
                <input
                    id="links-search"
                    type="search"
                    placeholder="Search title, link, note..."
                    data-links-search
                    class="w-full rounded-2xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-teal-500 focus:ring-4 focus:ring-teal-100"
                >
            </div>
        </div>

        @if ($savedLinks->isEmpty())
            <div class="rounded-[28px] border border-dashed border-slate-200 bg-slate-50/80 px-6 py-16 text-center">
                <h3 class="text-xl font-semibold text-slate-800">No links saved yet</h3>
                <p class="mx-auto mt-3 max-w-xl text-sm leading-7 text-slate-500">
                    Open the Chrome extension, login, and save a page. Your saved items will appear here automatically.
                </p>
            </div>
        @else
            <div class="mb-4 flex items-center justify-between gap-3 px-1 text-sm text-slate-500">
                <p><span data-links-visible-count>{{ $savedLinks->count() }}</span> of {{ $savedLinks->count() }} links</p>
                <p class="hidden text-red-500" data-links-no-results>No matching links found.</p>
            </div>

            <div class="overflow-hidden rounded-[28px] border border-slate-200/70 bg-white/92 shadow-[0_18px_42px_rgba(22,50,79,0.10)]">
                <div class="overflow-x-auto">
                    <table class="min-w-full table-fixed" data-links-table>
                        <thead class="hidden bg-slate-50/85 sm:table-header-group">
                            <tr class="border-b border-slate-200 text-left text-xs font-semibold uppercase tracking-[0.24em] text-slate-500">
                                <th class="w-[22%] px-6 py-4">Title</th>
                                <th class="w-[32%] px-6 py-4">Link</th>
                                <th class="w-[28%] px-6 py-4">Note</th>
                                <th class="w-[18%] px-6 py-4">Saved</th>
                            </tr>
                        </thead>
                        <tbody class="block divide-y divide-slate-100 sm:table-row-group">
                            @foreach ($savedLinks as $link)
                                <tr
                                    data-links-row
                                    data-search="{{ strtolower(($link->title ?: 'Untitled page').' '.$link->url.' '.($link->note ?: 'No note added').' '.$link->created_at?->format('M d, Y H:i')) }}"
                                    class="border-b border-slate-100 transition hover:bg-slate-50/70 last:border-b-0"
                                >
                                    <td class="px-4 py-3 align-top sm:px-6 sm:py-4">
                                        <span class="mb-1 block text-[11px] font-semibold uppercase tracking-[0.18em] text-slate-400 sm:hidden">Title</span>
                                        <p class="truncate text-sm font-semibold leading-6 text-slate-800" title="{{ $link->title ?: 'Untitled page' }}">
                                            {{ $link->title ?: 'Untitled page' }}
                                        </p>
                                    </td>

                                    <td class="px-4 py-3 align-top sm:px-6 sm:py-4">
                                        <span class="mb-1 block text-[11px] font-semibold uppercase tracking-[0.18em] text-slate-400 sm:hidden">Link</span>
                                        <a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer" title="{{ $link->url }}" class="block truncate text-sm font-medium leading-6 text-teal-700 transition hover:text-teal-900">
                                            {{ $link->url }}
                                        </a>
                                    </td>

                                    <td class="px-4 py-3 align-top sm:px-6 sm:py-4">
                                        <span class="mb-1 block text-[11px] font-semibold uppercase tracking-[0.18em] text-slate-400 sm:hidden">Note</span>
                                        <p class="truncate text-sm leading-6 text-slate-600" title="{{ $link->note ?: 'No note added' }}">
                                            {{ $link->note ?: 'No note added' }}
                                        </p>
                                    </td>

                                    <td class="px-4 py-3 align-top sm:px-6 sm:py-4">
                                        <span class="mb-1 block text-[11px] font-semibold uppercase tracking-[0.18em] text-slate-400 sm:hidden">Saved</span>
                                        <p class="text-sm leading-6 text-slate-500">
                                            {{ $link->created_at?->format('M d, Y') }}
                                        </p>
                                        <p class="text-xs text-slate-400">{{ $link->created_at?->format('H:i') }}</p>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const input = document.querySelector('[data-links-search]');

            if (!input) {
                return;
            }

            const rows = Array.from(document.querySelectorAll('[data-links-row]'));
            const visibleCount = document.querySelector('[data-links-visible-count]');
            const noResults = document.querySelector('[data-links-no-results]');

            function filterRows() {
                const term = input.value.trim().toLowerCase();
                let count = 0;

                rows.forEach(function (row) {
                    const haystack = row.dataset.search || '';
                    const matches = term === '' || haystack.includes(term);

                    row.classList.toggle('hidden', !matches);

                    if (matches) {
                        count += 1;
                    }
                });

                if (visibleCount) {
                    visibleCount.textContent = String(count);
                }

                if (noResults) {
                    noResults.classList.toggle('hidden', count !== 0);
                }
            }

            input.addEventListener('input', filterRows);
            filterRows();
        });
    </script>
@endsection
