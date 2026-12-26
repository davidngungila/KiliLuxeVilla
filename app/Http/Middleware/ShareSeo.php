<?php

namespace App\Http\Middleware;

use App\Services\Seo\SeoManager;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ShareSeo
{
    public function __construct(private SeoManager $seo) {}

    public function handle(Request $request, Closure $next): Response
    {
        $route = $request->route()?->getName();

        if ($this->seo->isManageablePage($route)) {
            view()->share('seo', $this->seo->resolve($route));
        }

        return $next($request);
    }
}
