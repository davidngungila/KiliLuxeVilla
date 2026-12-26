@props(['title' => null, 'subtitle' => null, 'padding' => null])

@php $flush = $padding === 'p-0'; @endphp

<section {{ $attributes->merge(['class' => 'panel']) }}>
    @if ($title)
        <div class="panel-head">
            <div>
                <h3>{{ $title }}</h3>
                @if ($subtitle)
                    <p style="font-size:12.5px;color:var(--ink-soft);margin-top:3px;">{{ $subtitle }}</p>
                @endif
            </div>
            @isset($actions)
                <div style="display:flex;gap:8px;flex:none;">{{ $actions }}</div>
            @endisset
        </div>
    @elseif (isset($actions))
        <div class="panel-head">
            <div></div>
            <div style="display:flex;gap:8px;flex:none;">{{ $actions }}</div>
        </div>
    @endif
    <div class="panel-body {{ $flush ? 'is-flush' : '' }}">{{ $slot }}</div>
</section>
