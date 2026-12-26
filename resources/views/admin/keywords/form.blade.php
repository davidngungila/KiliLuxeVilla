@extends('admin.layouts.app')

@php
    $isEdit = $keyword->exists;
    $action = $isEdit ? route('admin.keywords.update', $keyword) : route('admin.keywords.store');
@endphp

@section('title', $isEdit ? 'Edit keyword' : 'Add keyword')
@section('heading', $isEdit ? 'Edit keyword' : 'Add keyword')
@section('subheading', $isEdit ? $keyword->phrase : 'Track a new search phrase')

@section('content')
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('admin.keywords.index') }}" class="text-xs font-bold text-ink/50 transition hover:text-brand">← All keywords</a>

        <form method="POST" action="{{ $action }}" class="mt-4 rounded-2xl border border-black/5 bg-white p-6 shadow-soft sm:p-8">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="space-y-5">
                <div>
                    <label class="mb-1.5 block text-sm font-bold text-ink">Keyword phrase</label>
                    <input type="text" name="phrase" value="{{ old('phrase', $keyword->phrase) }}" required maxlength="255"
                           class="input @error('phrase') is-invalid @enderror" placeholder="e.g. luxury villa Tanzania">
                    @error('phrase')<p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-bold text-ink">Group</label>
                        <select name="group" class="input">
                            @foreach ($groups as $val => $lab)
                                <option value="{{ $val }}" @selected(old('group', $keyword->group) === $val)>{{ $lab }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-bold text-ink">Search intent</label>
                        <select name="intent" class="input">
                            @foreach ($intents as $val => $lab)
                                <option value="{{ $val }}" @selected(old('intent', $keyword->intent) === $val)>{{ $lab }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-bold text-ink">Priority</label>
                        <select name="priority" class="input">
                            @foreach ($priorities as $val => $lab)
                                <option value="{{ $val }}" @selected(old('priority', $keyword->priority) === $val)>{{ $lab }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-bold text-ink">Target page</label>
                        <select name="target_page" class="input">
                            <option value="">— none —</option>
                            @foreach ($pages as $pageKey)
                                <option value="{{ $pageKey }}" @selected(old('target_page', $keyword->target_page) === $pageKey)>
                                    {{ config('seo.pages.'.$pageKey.'.label', $pageKey) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-bold text-ink">Competitors (optional)</label>
                    <input type="text" name="competitors" value="{{ old('competitors', implode(', ', (array) $keyword->competitors)) }}"
                           maxlength="1000" class="input" placeholder="comma, separated, domains or names">
                    <p class="mt-1.5 text-xs text-ink/45">Optional competitor tracking — domains or brand names you monitor.</p>
                </div>
            </div>

            <div class="mt-7 flex items-center gap-3">
                <button type="submit" class="btn btn-green">
                    <x-admin.icon name="check" class="h-4 w-4" /> {{ $isEdit ? 'Save changes' : 'Add keyword' }}
                </button>
                <a href="{{ route('admin.keywords.index') }}" class="btn btn-ink-outline">Cancel</a>
            </div>
        </form>
    </div>
@endsection
