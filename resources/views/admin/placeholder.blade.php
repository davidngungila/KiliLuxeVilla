@extends('admin.layouts.app')

@section('title', $title ?? 'Module')
@section('heading', $title ?? 'Module')
@section('subheading', $subtitle ?? 'This module is in progress')

@section('actions')
    <a href="{{ route('admin.dashboard') }}" class="btn btn-soft btn-sm">
        <x-admin.icon name="arrow-left" />
        Back to dashboard
    </a>
@endsection

@section('content')
    <div class="panel">
        <div class="empty-state">
            <span class="empty-ico"><x-admin.icon :name="$icon ?? 'sparkles'" /></span>
            <h4>{{ $title ?? 'Module' }}</h4>
            <p>This page is in progress. The data, filters and actions for this module will appear here.</p>
        </div>
    </div>
@endsection
