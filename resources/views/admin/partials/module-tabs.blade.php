{{--
    Module tab bar. Each consolidated page (see config/nav.php) carries a "tabs"
    list; this renders it as a single scrollable row. A tab either switches the
    page in place (?view=…) or links out to another route.
--}}
@php
    use Illuminate\Support\Facades\Route;

    $currentRoute = Route::currentRouteName();

    if (! isset($tabs)) {
        $navItem = collect(config('nav.groups'))
            ->flatMap(fn ($group) => $group['items'])
            ->firstWhere('route', $currentRoute);
        $tabs = $navItem['tabs'] ?? [];
    }

    $activeTab = request('view') ?: ($tabs[0]['view'] ?? null);
@endphp

@if (! empty($tabs))
    <div class="status-tabs module-tabs">
        @foreach ($tabs as $tab)
            @php
                $isLink = isset($tab['route']);
                $url = $isLink ? route($tab['route']) : route($currentRoute, ['view' => $tab['view']]);
                $isActive = $isLink ? request()->routeIs($tab['route']) : $activeTab === $tab['view'];
            @endphp
            <a href="{{ $url }}" class="btn btn-sm {{ $isActive ? 'btn-green' : 'btn-soft' }}">{{ $tab['label'] }}</a>
        @endforeach
    </div>
@endif
