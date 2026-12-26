<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Keyword;
use App\Services\SearchConsole\KeywordMetricsSyncer;
use App\Services\Seo\SeoManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KeywordController extends Controller
{
    public function index(KeywordMetricsSyncer $syncer): View
    {
        $grouped = Keyword::with('metrics')
            ->orderBy('phrase')
            ->get()
            ->groupBy('group');

        return view('admin.keywords.index', [
            'grouped' => $grouped,
            'groups' => Keyword::groups(),
            'gscConfigured' => $syncer->configured(),
        ]);
    }

    public function create(): View
    {
        return view('admin.keywords.form', [
            'keyword' => new Keyword(['group' => 'primary', 'intent' => 'commercial', 'priority' => 'medium', 'source' => 'search_console']),
            'groups' => Keyword::groups(),
            'intents' => Keyword::intents(),
            'priorities' => Keyword::priorities(),
            'pages' => SeoManager::pageKeys(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $keyword = Keyword::create($this->validated($request));

        return redirect()
            ->route('admin.keywords.index')
            ->with('success', 'Keyword "'.$keyword->phrase.'" added.');
    }

    public function show(Keyword $keyword): View
    {
        return view('admin.keywords.show', [
            'keyword' => $keyword,
            'metrics' => $keyword->metrics()->orderBy('date')->get(),
            'gscConfigured' => app(KeywordMetricsSyncer::class)->configured(),
        ]);
    }

    public function edit(Keyword $keyword): View
    {
        return view('admin.keywords.form', [
            'keyword' => $keyword,
            'groups' => Keyword::groups(),
            'intents' => Keyword::intents(),
            'priorities' => Keyword::priorities(),
            'pages' => SeoManager::pageKeys(),
        ]);
    }

    public function update(Request $request, Keyword $keyword): RedirectResponse
    {
        $keyword->update($this->validated($request));

        return redirect()
            ->route('admin.keywords.index')
            ->with('success', 'Keyword "'.$keyword->phrase.'" updated.');
    }

    public function destroy(Keyword $keyword): RedirectResponse
    {
        $phrase = $keyword->phrase;
        $keyword->delete();

        return redirect()
            ->route('admin.keywords.index')
            ->with('success', 'Keyword "'.$phrase.'" removed.');
    }

    public function sync(KeywordMetricsSyncer $syncer): RedirectResponse
    {
        $result = $syncer->sync();

        return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    /**
     * @return array<string, mixed>
     */
    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'phrase' => ['required', 'string', 'max:255'],
            'group' => ['required', Rule::in(array_keys(Keyword::groups()))],
            'intent' => ['required', Rule::in(array_keys(Keyword::intents()))],
            'priority' => ['required', Rule::in(array_keys(Keyword::priorities()))],
            'target_page' => ['nullable', Rule::in(SeoManager::pageKeys())],
            'competitors' => ['nullable', 'string', 'max:1000'],
        ]);

        $data['competitors'] = collect(explode(',', (string) $request->input('competitors')))
            ->map(fn ($c) => trim($c))
            ->filter()
            ->values()
            ->all();

        return $data;
    }
}
