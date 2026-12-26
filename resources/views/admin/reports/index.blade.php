@extends('admin.layouts.app')

@section('title', 'Reports & analytics')
@section('heading', 'Reports & analytics')
@section('subheading', 'Occupancy, revenue, guests and operations')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($reports as $key => $report)
            <a href="{{ route('admin.reports.show', $key) }}"
               class="group flex flex-col rounded-2xl border border-black/5 bg-white p-5 shadow-soft transition hover:border-brand/30 hover:shadow-card">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-brand/10 text-brand">
                    <x-admin.icon :name="$report['icon']" class="h-5 w-5" />
                </span>
                <h2 class="mt-4 font-display text-base font-bold text-ink">{{ $report['label'] }}</h2>
                <p class="mt-1 flex-1 text-sm text-ink/55">{{ $report['description'] }}</p>
                <span class="mt-4 inline-flex items-center gap-1 text-xs font-bold text-brand">Open report <x-admin.icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-0.5" /></span>
            </a>
        @endforeach
    </div>
@endsection
