<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class PlaceholderController extends Controller
{
    /**
     * Render the "in progress" page for a module that is exposed in the
     * sidebar but not built yet.
     *
     * The section (and its sibling links) is resolved from config/nav.php by
     * matching the current route name, so the page always mirrors the sidebar
     * without duplicating the navigation list.
     */
    public function show(): View
    {
        $current = request()->route()->getName();

        $group = collect(config('nav.groups'))->first(
            fn (array $group) => collect($group['items'])->contains(fn (array $item) => $item['route'] === $current)
        );

        $item = $group
            ? collect($group['items'])->firstWhere('route', $current)
            : null;

        $siblings = $group
            ? collect($group['items'])->map(fn (array $sibling) => [
                'label' => $sibling['label'],
                'url' => route($sibling['route']),
                'active' => $sibling['route'] === $current,
            ])
            : collect();

        return view('admin.placeholder', [
            'title' => $item['label'] ?? 'Module',
            'icon' => $item['icon'] ?? 'sparkles',
            'section' => $group['label'] ?? null,
            'siblings' => $siblings,
        ]);
    }
}
