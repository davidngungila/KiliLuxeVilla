@extends('admin.layouts.app')

@section('title', $title ?? 'Module')
@section('heading', $title ?? 'Module')
@section('subheading', trim(($section ?? '') . ' · This module is in progress', ' ·'))

@section('actions')
    <a href="{{ route('admin.dashboard') }}" class="btn btn-soft btn-sm">
        <x-admin.icon name="arrow-left" />
        <span>Back to dashboard</span>
    </a>
@endsection

@section('content')
    @php
        $navItem = collect(config('nav.groups'))
            ->flatMap(fn ($group) => $group['items'])
            ->firstWhere('route', request()->route()->getName());
        $hasTabs = ! empty($navItem['tabs'] ?? []);
    @endphp

    @include('admin.partials.module-tabs')

    @unless ($hasTabs)
        @if (($siblings ?? collect())->isNotEmpty())
            {{-- Section pages — collapsed into a dropdown. --}}
            <div class="section-dd" x-data="{ open: false }" @click.outside="open = false">
                <button type="button" class="section-dd-btn" @click="open = !open" :aria-expanded="open.toString()">
                    <span>{{ $section ?? 'Section' }}</span>
                    <svg class="sb-caret" :class="open && 'open'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m6 9 6 6 6-6" />
                    </svg>
                </button>
                <div class="section-dd-menu" x-show="open" x-collapse x-cloak>
                    @foreach ($siblings as $sibling)
                        <a href="{{ $sibling['url'] }}" class="section-dd-item {{ $sibling['active'] ? 'active' : '' }}">
                            {{ $sibling['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    @endunless

    @include('admin.partials.in-progress')
@endsection
