@props(['tone' => 'ink'])

@php
    $tones = [
        'brand' => 'tag-terracotta',
        'gold' => 'tag-gold',
        'green' => 'tag-green',
        'red' => 'tag-red',
        'amber' => 'tag-gold',
        'blue' => 'tag-terracotta',
        'purple' => 'tag-terracotta',
        'slate' => 'tag-grey',
        'ink' => 'tag-grey',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'tag ' . ($tones[$tone] ?? 'tag-grey')]) }}>
    {{ $slot }}
</span>
