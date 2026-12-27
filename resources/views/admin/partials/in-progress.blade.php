{{--
    "In progress" panel for a consolidated view that is not built yet. Resolves
    its title/icon from the active module tab so it always reads correctly.
--}}
@php
    use Illuminate\Support\Facades\Route;

    $navItem = collect(config('nav.groups'))
        ->flatMap(fn ($group) => $group['items'])
        ->firstWhere('route', Route::currentRouteName());

    $activeTab = collect($navItem['tabs'] ?? [])->firstWhere('view', request('view'))
        ?? ($navItem['tabs'][0] ?? null);

    $title = $activeTab['label'] ?? ($navItem['label'] ?? 'Module');
    $icon = $navItem['icon'] ?? 'sparkles';
@endphp

<div class="panel">
    <div class="empty-state">
        <span class="empty-ico"><x-admin.icon :name="$icon" /></span>
        <h4>{{ $title }}</h4>
        <p>This view is in progress. The data, filters and actions for it will appear here.</p>
    </div>
</div>
