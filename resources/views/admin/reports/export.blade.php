@extends('pdf.layout')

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

@section('title', $meta['label'].' report · '.$from->format('j M Y').' – '.$to->format('j M Y'))
@section('doc-title', $meta['label'].' report')
@section('doc-date', $from->format('d M Y').' → '.$to->format('d M Y'))

@section('content')
    <h2>Period figures</h2>
    <table class="items">
        <tr>
            @foreach ($data['stats'] as $stat)
                <td>
                    <div class="k">{{ $stat['label'] }}</div>
                    <div class="v">{{ $fmt($stat['value'], $stat['format']) }}</div>
                </td>
                @if (($loop->iteration % 4) === 0 && ! $loop->last)
                    </tr><tr>
                @endif
            @endforeach
        </tr>
    </table>

    @if (! empty($data['notes']))
        <p class="note">{{ implode(' ', $data['notes']) }}</p>
    @endif

    @foreach ($data['tables'] as $table)
        <h2>{{ $table['title'] }}</h2>
        @if (empty($table['rows']))
            <p class="muted">No data for this period.</p>
        @else
            <table class="items">
                <thead>
                    <tr>
                        @foreach ($table['columns'] as $column)
                            <th class="{{ in_array($column['type'], ['money', 'number', 'percent'], true) ? 'num' : '' }}">{{ $column['label'] }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($table['rows'] as $row)
                        <tr class="{{ $loop->even ? 'alt' : '' }}">
                            @foreach ($table['columns'] as $i => $column)
                                <td class="{{ in_array($column['type'], ['money', 'number', 'percent'], true) ? 'num' : '' }}">{{ $fmt($row[$i] ?? '', $column['type']) }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
                @if (! empty($table['total']))
                    <tfoot>
                        <tr>
                            @foreach ($table['columns'] as $i => $column)
                                <td class="{{ in_array($column['type'], ['money', 'number', 'percent'], true) ? 'num' : '' }}">{{ $fmt($table['total'][$i] ?? '', $column['type']) }}</td>
                            @endforeach
                        </tr>
                    </tfoot>
                @endif
            </table>
        @endif
    @endforeach
@endsection
