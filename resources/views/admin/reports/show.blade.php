@extends('admin.layouts.app')

@section('title', $meta['label'].' report')
@section('heading', $meta['label'].' report')
@section('subheading', $from->format('j M Y').' → '.$to->format('j M Y'))

@section('actions')
    <a href="{{ route('admin.reports.export', ['report' => $report] + $filters + ['format' => 'csv']) }}" data-no-loader class="btn btn-soft"><x-admin.icon name="download" class="h-4 w-4" /> CSV</a>
    <a href="{{ route('admin.reports.export', ['report' => $report] + $filters + ['format' => 'pdf']) }}" data-no-loader class="btn btn-soft"><x-admin.icon name="file" class="h-4 w-4" /> PDF</a>
@endsection

@section('content')
    @php
        $fmt = function ($value, $type) {
            return match ($type) {
                'money' => money($value),
                'percent' => number_format((float) $value * 100, 1).'%',
                'number' => number_format((float) $value),
                'date' => $value instanceof \DateTimeInterface ? $value->format('j M Y') : (string) $value,
                default => (string) $value,
            };
        };
    @endphp

    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.reports.index') }}" class="text-xs font-bold text-ink/50 transition hover:text-brand">← All reports</a>
    </div>

    {{-- Filter bar --}}
    <x-admin.card :padding="'p-4'">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <select class="input w-auto" disabled>
                <option>{{ $meta['label'] }}</option>
            </select>
            <label class="flex items-center gap-2 text-xs font-bold text-ink/50">
                From
                <input type="date" name="from" value="{{ $filters['from'] }}" class="input w-auto">
            </label>
            <label class="flex items-center gap-2 text-xs font-bold text-ink/50">
                To
                <input type="date" name="to" value="{{ $filters['to'] }}" class="input w-auto">
            </label>
            @if ($report === 'revenue')
                <select name="group" class="input w-auto">
                    <option value="month" @selected($group === 'month')>By month</option>
                    <option value="season" @selected($group === 'season')>By season</option>
                    <option value="source" @selected($group === 'source')>By source</option>
                </select>
            @endif
            <button type="submit" class="btn btn-green"><x-admin.icon name="filter" class="h-4 w-4" /> Filter</button>
            <a href="{{ route('admin.reports.show', $report) }}" class="text-xs font-bold text-ink/50 hover:text-ink">Reset</a>
        </form>
    </x-admin.card>

    {{-- Period figures --}}
    <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($data['stats'] as $stat)
            <x-admin.stat :label="$stat['label']" :value="$fmt($stat['value'], $stat['format'])" :icon="$stat['icon']" :tone="$stat['tone']" />
        @endforeach
    </div>

    @if (! empty($data['notes']))
        <div class="mt-4 flex items-start gap-3 rounded-xl bg-sand px-4 py-3 text-sm text-ink/70">
            <x-admin.icon name="dot" class="mt-0.5 h-4 w-4 shrink-0 text-brand" />
            <p>{{ implode(' ', $data['notes']) }}</p>
        </div>
    @endif

    {{-- Chart --}}
    @if (! empty($data['chart']['bars']))
        @php
            $bars = $data['chart']['bars'];
            $max = 1;
            foreach ($bars as $bar) {
                $max = max($max, abs((float) $bar['value']));
            }
        @endphp
        <x-admin.card class="mt-6" :title="$data['chart']['title']">
            <div class="flex h-44 items-end gap-2 overflow-x-auto pb-1">
                @foreach ($bars as $bar)
                    @php
                        $value = (float) $bar['value'];
                        $height = max(3, round(abs($value) / $max * 100));
                    @endphp
                    <div class="group flex h-full min-w-[2.5rem] flex-1 flex-col items-center justify-end gap-1" title="{{ $bar['label'] }} · {{ $fmt($value, $data['chart']['format']) }}">
                        <div class="w-full rounded-t-md {{ $value < 0 ? 'bg-red-500' : 'bg-brand/80' }} transition" style="height: {{ $height }}%"></div>
                        <span class="whitespace-nowrap text-[0.6rem] text-ink/40">{{ $bar['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </x-admin.card>
    @endif

    {{-- Tables --}}
    @foreach ($data['tables'] as $table)
        <x-admin.card class="mt-6" :title="$table['title']" :padding="'p-0'">
            @if (empty($table['rows']))
                <div class="p-6"><x-admin.empty icon="chart" title="No data for this period" /></div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                            <tr>
                                @foreach ($table['columns'] as $column)
                                    <th class="px-5 py-3 font-bold {{ in_array($column['type'], ['money', 'number', 'percent'], true) ? 'text-right' : '' }}">{{ $column['label'] }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-black/5">
                            @foreach ($table['rows'] as $row)
                                <tr class="transition hover:bg-sand/60">
                                    @foreach ($table['columns'] as $i => $column)
                                        <td class="px-5 py-3 {{ in_array($column['type'], ['money', 'number', 'percent'], true) ? 'text-right font-mono text-xs text-ink' : 'text-ink/70' }}">
                                            {{ $fmt($row[$i] ?? '', $column['type']) }}
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                        @if (! empty($table['total']))
                            <tfoot class="border-t border-black/5 bg-sand/40">
                                <tr>
                                    @foreach ($table['columns'] as $i => $column)
                                        <td class="px-5 py-3 font-bold text-ink {{ in_array($column['type'], ['money', 'number', 'percent'], true) ? 'text-right font-mono text-xs' : '' }}">
                                            {{ $fmt($table['total'][$i] ?? '', $column['type']) }}
                                        </td>
                                    @endforeach
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            @endif
        </x-admin.card>
    @endforeach
@endsection
