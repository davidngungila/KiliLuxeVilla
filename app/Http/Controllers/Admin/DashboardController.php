<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Keyword;
use App\Models\KeywordMetric;
use App\Models\SeoMeta;
use App\Services\SearchConsole\KeywordMetricsSyncer;
use App\Services\Seo\SeoManager;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(KeywordMetricsSyncer $syncer): View
    {
        return view('admin.dashboard', [
            'pageCount' => count(SeoManager::pageKeys()),
            'configuredPages' => SeoMeta::count(),
            'keywordCount' => Keyword::count(),
            'rankedCount' => Keyword::whereHas('metrics')->count(),
            'lastSync' => KeywordMetric::max('date'),
            'gscConfigured' => $syncer->configured(),
        ]);
    }
}
