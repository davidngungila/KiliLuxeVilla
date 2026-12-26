@extends('admin.layouts.app')

@section('title', 'Keywords')
@section('heading', 'Keyword Research & Management')
@section('subheading', 'Groups, search intent, priority & real Search Console metrics')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <p class="max-w-2xl text-sm text-ink/55">
            Ranking position, impressions, clicks and CTR are pulled from Google Search Console —
            keyword phrases alone are never treated as evidence of volume or ranking.
        </p>
        <div class="flex flex-wrap items-center gap-2">
            <form method="POST" action="{{ route('admin.keywords.sync') }}">
                @csrf
                <button type="submit" class="btn btn-ink-outline px-4 py-2.5 text-xs" @disabled(! $gscConfigured)>
                    <x-admin.icon name="sync" class="h-4 w-4" /> Sync metrics
                </button>
            </form>
            <a href="{{ route('admin.keywords.create') }}" class="btn btn-green px-4 py-2.5 text-xs">
                <x-admin.icon name="plus" class="h-4 w-4" /> Add keyword
            </a>
        </div>
    </div>

    @unless ($gscConfigured)
        <div class="mb-5 flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
            <x-admin.icon name="warning" class="mt-0.5 h-4 w-4 shrink-0" />
            <p>Search Console is not connected. Ranking, impressions, clicks and CTR will stay empty until you add the
                service-account credentials — metrics are never entered by hand.</p>
        </div>
    @endunless

    @php
        $intentStyles = [
            'informational' => 'bg-blue-100 text-blue-700',
            'commercial' => 'bg-brand/10 text-brand-dark',
            'transactional' => 'bg-purple-100 text-purple-700',
            'navigational' => 'bg-slate-200 text-slate-700',
        ];
        $priorityStyles = [
            'high' => 'bg-red-100 text-red-700',
            'medium' => 'bg-amber-100 text-amber-700',
            'low' => 'bg-black/5 text-ink/60',
        ];
    @endphp

    <div class="space-y-6">
        @foreach ($groups as $groupKey => $groupLabel)
            @php $items = $grouped[$groupKey] ?? collect(); @endphp
            <section class="rounded-2xl border border-black/5 bg-white shadow-soft">
                <div class="flex items-center justify-between border-b border-black/5 px-5 py-4">
                    <h2 class="font-display text-base font-bold text-ink">{{ $groupLabel }}</h2>
                    <span class="chip">{{ $items->count() }}</span>
                </div>

                @if ($items->isEmpty())
                    <p class="px-5 py-6 text-sm text-ink/45">No keywords in this group yet.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[900px] text-left text-sm">
                            <thead>
                                <tr class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                                    <th class="px-5 py-3 font-semibold">Keyword phrase</th>
                                    <th class="px-4 py-3 font-semibold">Intent</th>
                                    <th class="px-4 py-3 font-semibold">Priority</th>
                                    <th class="px-4 py-3 font-semibold">Target</th>
                                    <th class="px-4 py-3 text-right font-semibold">Position</th>
                                    <th class="px-4 py-3 text-right font-semibold">Impr.</th>
                                    <th class="px-4 py-3 text-right font-semibold">Clicks</th>
                                    <th class="px-4 py-3 text-right font-semibold">CTR</th>
                                    <th class="px-5 py-3 text-right font-semibold">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-black/5">
                                @foreach ($items as $keyword)
                                    @php $m = $keyword->metrics->sortByDesc(fn ($x) => $x->date)->first(); @endphp
                                    <tr class="transition hover:bg-sand/60">
                                        <td class="px-5 py-3">
                                            <a href="{{ route('admin.keywords.show', $keyword) }}" class="font-bold text-ink transition hover:text-brand">
                                                {{ $keyword->phrase }}
                                            </a>
                                            @if (! empty($keyword->competitors))
                                                <p class="mt-0.5 text-xs text-ink/40">{{ count($keyword->competitors) }} competitor(s) tracked</p>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold {{ $intentStyles[$keyword->intent] ?? 'bg-black/5 text-ink/60' }}">
                                                {{ ucfirst($keyword->intent) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold {{ $priorityStyles[$keyword->priority] ?? 'bg-black/5 text-ink/60' }}">
                                                {{ ucfirst($keyword->priority) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-ink/70">
                                            {{ $keyword->target_page ? config('seo.pages.'.$keyword->target_page.'.label', $keyword->target_page) : '—' }}
                                        </td>
                                        <td class="px-4 py-3 text-right font-mono text-xs {{ $m ? 'text-ink' : 'text-ink/30' }}">
                                            {{ $m ? number_format($m->position, 1) : '—' }}
                                        </td>
                                        <td class="px-4 py-3 text-right font-mono text-xs {{ $m ? 'text-ink' : 'text-ink/30' }}">
                                            {{ $m ? number_format($m->impressions) : '—' }}
                                        </td>
                                        <td class="px-4 py-3 text-right font-mono text-xs {{ $m ? 'text-ink' : 'text-ink/30' }}">
                                            {{ $m ? number_format($m->clicks) : '—' }}
                                        </td>
                                        <td class="px-4 py-3 text-right font-mono text-xs {{ $m ? 'text-ink' : 'text-ink/30' }}">
                                            {{ $m ? number_format($m->ctr * 100, 2).'%' : '—' }}
                                        </td>
                                        <td class="px-5 py-3">
                                            <div class="flex items-center justify-end gap-1">
                                                <a href="{{ route('admin.keywords.show', $keyword) }}" title="View"
                                                   class="grid h-8 w-8 place-items-center rounded-lg border border-black/10 text-ink/60 transition hover:border-brand/40 hover:text-brand">
                                                    <x-admin.icon name="eye" class="h-4 w-4" />
                                                </a>
                                                <a href="{{ route('admin.keywords.edit', $keyword) }}" title="Edit"
                                                   class="grid h-8 w-8 place-items-center rounded-lg border border-black/10 text-ink/60 transition hover:border-brand/40 hover:text-brand">
                                                    <x-admin.icon name="edit" class="h-4 w-4" />
                                                </a>
                                                <form method="POST" action="{{ route('admin.keywords.destroy', $keyword) }}"
                                                      onsubmit="return confirm('Remove &quot;{{ $keyword->phrase }}&quot;?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" title="Delete"
                                                            class="grid h-8 w-8 place-items-center rounded-lg border border-black/10 text-ink/60 transition hover:border-red-300 hover:text-red-600">
                                                        <x-admin.icon name="trash" class="h-4 w-4" />
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        @endforeach
    </div>
@endsection
