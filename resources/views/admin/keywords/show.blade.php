@extends('admin.layouts.app')

@section('title', 'Keyword · '.$keyword->phrase)
@section('heading', $keyword->phrase)
@section('subheading', 'Ranking history & performance')

@section('content')
    @php
        $latest = $metrics->sortByDesc(fn ($m) => $m->date)->first();
        $maxImpressions = max(1, (int) $metrics->max('impressions'));
        $intentStyles = [
            'informational' => 'bg-blue-100 text-blue-700',
            'commercial' => 'bg-brand/10 text-brand-dark',
            'transactional' => 'bg-purple-100 text-purple-700',
            'navigational' => 'bg-slate-200 text-slate-700',
        ];
    @endphp

    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.keywords.index') }}" class="text-xs font-bold text-ink/50 transition hover:text-brand">← All keywords</a>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.keywords.edit', $keyword) }}" class="btn btn-ink-outline px-4 py-2.5 text-xs">
                <x-admin.icon name="edit" class="h-4 w-4" /> Edit
            </a>
            <form method="POST" action="{{ route('admin.keywords.destroy', $keyword) }}"
                  onsubmit="return confirm('Remove this keyword?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn px-4 py-2.5 text-xs text-red-600" style="border:2px solid rgba(220,38,38,.3)">
                    <x-admin.icon name="trash" class="h-4 w-4" /> Delete
                </button>
            </form>
        </div>
    </div>

    <div class="mb-5 flex flex-wrap items-center gap-2">
        <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $intentStyles[$keyword->intent] ?? 'bg-black/5 text-ink/60' }}">
            {{ ucfirst($keyword->intent) }} intent
        </span>
        <span class="chip">{{ \App\Models\Keyword::groups()[$keyword->group] ?? ucfirst($keyword->group) }}</span>
        <span class="inline-flex rounded-full bg-black/5 px-3 py-1 text-xs font-bold text-ink/60">
            {{ ucfirst($keyword->priority) }} priority
        </span>
        @if ($keyword->target_page)
            <span class="inline-flex rounded-full bg-sand px-3 py-1 text-xs font-bold text-ink/70">
                Targets: {{ config('seo.pages.'.$keyword->target_page.'.label', $keyword->target_page) }}
            </span>
        @endif
    </div>

    @unless ($gscConfigured)
        <div class="mb-5 flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
            <x-admin.icon name="warning" class="mt-0.5 h-4 w-4 shrink-0" />
            <p>Search Console is not connected, so ranking data cannot be shown. Metrics are only ever sourced from a
                connected data provider.</p>
        </div>
    @endunless

    {{-- Latest metrics --}}
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @php
            $stats = [
                ['label' => 'Position', 'value' => $latest ? number_format($latest->position, 1) : '—', 'icon' => 'chart'],
                ['label' => 'Impressions', 'value' => $latest ? number_format($latest->impressions) : '—', 'icon' => 'eye'],
                ['label' => 'Clicks', 'value' => $latest ? number_format($latest->clicks) : '—', 'icon' => 'external'],
                ['label' => 'CTR', 'value' => $latest ? number_format($latest->ctr * 100, 2).'%' : '—', 'icon' => 'globe'],
            ];
        @endphp
        @foreach ($stats as $stat)
            <div class="rounded-2xl border border-black/5 bg-white p-5 shadow-soft">
                <div class="flex items-center justify-between">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-brand/10 text-brand">
                        <x-admin.icon :name="$stat['icon']" class="h-5 w-5" />
                    </span>
                    <span class="font-display text-2xl font-bold text-ink">{{ $stat['value'] }}</span>
                </div>
                <p class="mt-3 text-sm font-bold text-ink">{{ $stat['label'] }}</p>
                <p class="text-xs text-ink/45">{{ $latest ? 'Latest snapshot · '.$latest->date->toDateString() : 'No data yet' }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-[1.4fr_1fr]">
        {{-- History chart + table --}}
        <section class="rounded-2xl border border-black/5 bg-white p-5 shadow-soft">
            <h2 class="font-display text-base font-bold text-ink">Impressions over time</h2>

            @if ($metrics->isEmpty())
                <p class="mt-4 text-sm text-ink/45">No ranking snapshots yet. Once Search Console is connected and synced,
                    history will appear here.</p>
            @else
                <div class="mt-5 flex h-40 items-end gap-2 overflow-x-auto pb-1">
                    @foreach ($metrics as $metric)
                        <div class="group flex h-full min-w-[2.25rem] flex-1 flex-col items-center justify-end gap-1"
                             title="{{ $metric->date->toDateString() }} · pos {{ number_format($metric->position, 1) }} · {{ number_format($metric->impressions) }} impr.">
                            <div class="w-full rounded-t-md bg-brand/80 transition group-hover:bg-brand"
                                 style="height: {{ max(4, round($metric->impressions / $maxImpressions * 100)) }}%"></div>
                            <span class="whitespace-nowrap text-[0.6rem] text-ink/40">{{ $metric->date->format('d/m') }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="mt-5 overflow-x-auto">
                    <table class="w-full min-w-[520px] text-left text-sm">
                        <thead>
                            <tr class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                                <th class="py-2.5 font-semibold">Date</th>
                                <th class="py-2.5 text-right font-semibold">Position</th>
                                <th class="py-2.5 text-right font-semibold">Impressions</th>
                                <th class="py-2.5 text-right font-semibold">Clicks</th>
                                <th class="py-2.5 text-right font-semibold">CTR</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-black/5">
                            @foreach ($metrics->sortByDesc(fn ($m) => $m->date) as $metric)
                                <tr>
                                    <td class="py-2.5 font-mono text-xs text-ink/70">{{ $metric->date->toDateString() }}</td>
                                    <td class="py-2.5 text-right font-mono text-xs">{{ number_format($metric->position, 2) }}</td>
                                    <td class="py-2.5 text-right font-mono text-xs">{{ number_format($metric->impressions) }}</td>
                                    <td class="py-2.5 text-right font-mono text-xs">{{ number_format($metric->clicks) }}</td>
                                    <td class="py-2.5 text-right font-mono text-xs">{{ number_format($metric->ctr * 100, 2) }}%</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        {{-- Competitors --}}
        <section class="rounded-2xl border border-black/5 bg-white p-5 shadow-soft">
            <h2 class="font-display text-base font-bold text-ink">Competitor tracking</h2>
            <p class="mt-1 text-xs text-ink/45">Optional — brands or domains you monitor for this phrase.</p>

            @if (! empty($keyword->competitors))
                <ul class="mt-4 space-y-2">
                    @foreach ($keyword->competitors as $competitor)
                        <li class="flex items-center gap-2 rounded-xl bg-sand px-3.5 py-2.5 text-sm font-semibold text-ink">
                            <x-admin.icon name="globe" class="h-4 w-4 text-brand" />
                            {{ $competitor }}
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="mt-4 text-sm text-ink/40">No competitors tracked for this keyword.</p>
            @endif
        </section>
    </div>
@endsection
