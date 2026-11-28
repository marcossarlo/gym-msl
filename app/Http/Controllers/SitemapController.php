<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class SitemapController extends Controller
{
    /**
     * Serve a cached XML sitemap built with spatie/laravel-sitemap.
     */
    public function __invoke(): Response
    {
        $xml = Cache::remember($this->cacheKey(), now()->addHour(), fn (): string => $this->build()->render());

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    /**
     * Rotate the cache key whenever the domain, the SEO config or a page view changes.
     */
    private function cacheKey(): string
    {
        $lastViewEdit = max(array_map(function (array $page): int {
            $viewPath = resource_path('views/'.$page['view'].'.blade.php');

            return file_exists($viewPath) ? filemtime($viewPath) : 0;
        }, config('seo.pages')));

        return 'sitemap.xml.'.md5(config('app.url').$lastViewEdit.json_encode(config('seo.pages')));
    }

    private function build(): Sitemap
    {
        $sitemap = Sitemap::create();

        foreach (config('seo.pages') as $routeName => $page) {
            $sitemap->add(
                Url::create($this->urlFor($routeName))
                    ->setLastModificationDate($this->lastModifiedAt($page['view']))
                    ->setChangeFrequency($page['change_frequency'] ?? Url::CHANGE_FREQUENCY_MONTHLY)
                    ->setPriority((float) ($page['priority'] ?? 0.5)),
            );
        }

        return $sitemap;
    }

    /**
     * Build absolute URLs from APP_URL so the sitemap always uses the canonical domain.
     */
    private function urlFor(string $routeName): string
    {
        $path = route($routeName, absolute: false);

        return rtrim(config('app.url'), '/').($path === '/' ? '' : $path);
    }

    /**
     * Use the Blade view timestamp so <lastmod> reflects real content changes.
     */
    private function lastModifiedAt(string $view): Carbon
    {
        $viewPath = resource_path('views/'.$view.'.blade.php');

        return Carbon::createFromTimestamp(file_exists($viewPath) ? filemtime($viewPath) : time());
    }
}
