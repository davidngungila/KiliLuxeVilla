@props(['label', 'value', 'hint' => null, 'icon' => 'chart', 'tone' => 'brand'])

@php
    $tones = [
        'brand' => ['bg' => 'var(--terracotta-100)', 'fg' => 'var(--terracotta-600)'],
        'gold' => ['bg' => 'var(--gold-100)', 'fg' => '#8a6418'],
        'green' => ['bg' => 'var(--acacia-100)', 'fg' => 'var(--acacia-600)'],
        'red' => ['bg' => 'var(--danger-100)', 'fg' => 'var(--danger)'],
        'amber' => ['bg' => 'var(--gold-100)', 'fg' => '#8a6418'],
        'blue' => ['bg' => 'var(--terracotta-100)', 'fg' => 'var(--terracotta-600)'],
        'purple' => ['bg' => 'var(--acacia-100)', 'fg' => 'var(--acacia-600)'],
        'ink' => ['bg' => 'var(--sand-200)', 'fg' => 'var(--coffee-700)'],
    ];
    $c = $tones[$tone] ?? $tones['brand'];
@endphp

<div class="stat-card">
    <div class="stat-top">
        <div class="stat-icon" style="--stat-tint: {{ $c['bg'] }}; --stat-fg: {{ $c['fg'] }};">
            <x-admin.icon :name="$icon" />
        </div>
    </div>
    <div class="stat-value">{{ $value }}</div>
    <div class="stat-label">
        {{ $label }}
        @if ($hint)
            <span style="display:block;font-size:12px;color:var(--ink-soft);margin-top:2px;">{{ $hint }}</span>
        @endif
    </div>
</div>
