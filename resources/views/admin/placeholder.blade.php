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
    @if (($siblings ?? collect())->isNotEmpty())
        {{-- Section links — one line, scrolls horizontally when they don't all fit. --}}
        <div class="section-nav">
            @foreach ($siblings as $sibling)
                <a href="{{ $sibling['url'] }}" class="section-nav-link {{ $sibling['active'] ? 'active' : '' }}">
                    {{ $sibling['label'] }}
                </a>
            @endforeach
        </div>
    @endif

    <div class="panel">
        <div class="empty-state">
            <span class="empty-ico"><x-admin.icon :name="$icon ?? 'sparkles'" /></span>
            <h4>{{ $title ?? 'Module' }}</h4>
            <p>This page is in progress. The data, filters and actions for this module will appear here.</p>
        </div>
    </div>
@endsection
