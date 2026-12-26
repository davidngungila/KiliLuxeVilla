@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')
@section('subheading', 'Search visibility control centre')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @php
            $cards = [
                ['label' => 'Public pages', 'value' => $pageCount, 'icon' => 'globe', 'hint' => 'Pages with SEO settings'],
                ['label' => 'Configured', 'value' => $configuredPages, 'icon' => 'check', 'hint' => 'Saved SEO records'],
                ['label' => 'Keywords tracked', 'value' => $keywordCount, 'icon' => 'tag', 'hint' => 'Across all groups'],
                ['label' => 'With metrics', 'value' => $rankedCount, 'icon' => 'chart', 'hint' => 'Keywords with ranking data'],
            ];
        @endphp

        @foreach ($cards as $card)
            <div class="rounded-2xl border border-black/5 bg-white p-5 shadow-soft">
                <div class="flex items-start justify-between">
                    <span class="grid h-11 w-11 place-items-center rounded-xl bg-brand/10 text-brand">
                        <x-admin.icon :name="$card['icon']" class="h-5 w-5" />
                    </span>
                    <span class="font-display text-3xl font-bold text-ink">{{ $card['value'] }}</span>
                </div>
                <p class="mt-4 text-sm font-bold text-ink">{{ $card['label'] }}</p>
                <p class="mt-0.5 text-xs text-ink/50">{{ $card['hint'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        {{-- Search Console status --}}
        <div class="rounded-2xl border border-black/5 bg-white p-6 shadow-soft lg:col-span-2">
            <div class="flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-brand/10 text-brand">
                        <x-admin.icon name="search" class="h-5 w-5" />
                    </span>
                    <div>
                        <h2 class="font-display text-base font-bold text-ink">Google Search Console</h2>
                        <p class="text-xs text-ink/50">Real ranking, impressions, clicks &amp; CTR — never manual figures.</p>
                    </div>
                </div>
                @if ($gscConfigured)
                    <span class="chip">Connected</span>
                @else
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-700">
                        <x-admin.icon name="warning" class="h-3.5 w-3.5" /> Not configured
                    </span>
                @endif
            </div>

            @if ($gscConfigured)
                <dl class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-xl bg-sand px-4 py-3">
                        <dt class="text-xs font-semibold uppercase tracking-wide text-ink/50">Last sync</dt>
                        <dd class="mt-1 font-display text-lg font-bold text-ink">{{ $lastSync ?? 'Never' }}</dd>
                    </div>
                    <div class="rounded-xl bg-sand px-4 py-3">
                        <dt class="text-xs font-semibold uppercase tracking-wide text-ink/50">Keywords ranked</dt>
                        <dd class="mt-1 font-display text-lg font-bold text-ink">{{ $rankedCount }} / {{ $keywordCount }}</dd>
                    </div>
                </dl>

                <form method="POST" action="{{ route('admin.keywords.sync') }}" class="mt-5">
                    @csrf
                    <button type="submit" class="btn btn-green">
                        <x-admin.icon name="sync" class="h-4 w-4" /> Sync keyword metrics now
                    </button>
                </form>
            @else
                <div class="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                    <p class="font-semibold">Search Console is not connected yet.</p>
                    <p class="mt-1 text-amber-700/90">
                        Add <code class="rounded bg-white/70 px-1.5 py-0.5 font-mono text-xs">GOOGLE_GSC_SITE</code> and
                        <code class="rounded bg-white/70 px-1.5 py-0.5 font-mono text-xs">GOOGLE_SERVICE_ACCOUNT_JSON</code>
                        to your environment to pull real keyword metrics. Keyword phrases will keep working without it —
                        only the ranking data requires the connection.
                    </p>
                </div>
            @endif
        </div>

        {{-- Quick actions --}}
        <div class="rounded-2xl border border-black/5 bg-white p-6 shadow-soft">
            <h2 class="font-display text-base font-bold text-ink">Quick actions</h2>
            <div class="mt-4 space-y-2">
                <a href="{{ route('admin.seo.index') }}"
                   class="flex items-center justify-between rounded-xl border border-black/5 px-4 py-3 text-sm font-bold text-ink transition hover:border-brand/40 hover:bg-sand">
                    <span class="flex items-center gap-2"><x-admin.icon name="search" class="h-4 w-4 text-brand" /> Manage page SEO</span>
                    <x-admin.icon name="chevron" class="h-4 w-4 -rotate-90 text-ink/30" />
                </a>
                <a href="{{ route('admin.keywords.create') }}"
                   class="flex items-center justify-between rounded-xl border border-black/5 px-4 py-3 text-sm font-bold text-ink transition hover:border-brand/40 hover:bg-sand">
                    <span class="flex items-center gap-2"><x-admin.icon name="plus" class="h-4 w-4 text-brand" /> Add a keyword</span>
                    <x-admin.icon name="chevron" class="h-4 w-4 -rotate-90 text-ink/30" />
                </a>
                <a href="{{ route('admin.keywords.index') }}"
                   class="flex items-center justify-between rounded-xl border border-black/5 px-4 py-3 text-sm font-bold text-ink transition hover:border-brand/40 hover:bg-sand">
                    <span class="flex items-center gap-2"><x-admin.icon name="tag" class="h-4 w-4 text-brand" /> Keyword groups</span>
                    <x-admin.icon name="chevron" class="h-4 w-4 -rotate-90 text-ink/30" />
                </a>
            </div>
        </div>
    </div>
@endsection
