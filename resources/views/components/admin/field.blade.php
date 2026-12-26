@props(['label', 'name' => null, 'hint' => null, 'required' => false, 'for' => null])

<div class="field">
    <label @if ($for) for="{{ $for }}" @endif>
        {{ $label }}@if ($required)<span style="color:var(--danger)"> *</span>@endif
    </label>
    {{ $slot }}
    @if ($hint)
        <p class="field-hint">{{ $hint }}</p>
    @endif
    @if ($name)
        @error($name)
            <p class="field-error">{{ $message }}</p>
        @enderror
    @endif
</div>
