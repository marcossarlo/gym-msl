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
     * Rotate the cache key whenever the domain, the content config or a page view changes.
     */
    private function cacheKey(): string
    {
        return 'sitemap.xml.'.md5(implode('|', [
            config('app.url'),
            json_encode(config('seo.pages')),
            json_encode(config('gym')),
            $this->latestModificationTime(),
        ]));
    }

    private function build(): Sitemap
    {
        $sitemap = Sitemap::create();

        foreach (config('seo.pages') as $routeName => $page) {
            $sitemap->add(
                Url::create(route($routeName))
                    ->setLastModificationDate($this->lastModifiedAt($page['view']))
                    ->setChangeFrequency($page['change_frequency'] ?? Url::CHANGE_FREQUENCY_MONTHLY)
                    ->setPriority((float) ($page['priority'] ?? 0.5)),
            );
        }

        return $sitemap;
    }

    /**
     * Use the newest view, config or SEO timestamp so <lastmod> reflects real content changes.
     */
    private function lastModifiedAt(string $view): Carbon
    {
        return Carbon::createFromTimestamp(
            max(
                $this->fileModificationTime($this->viewPath($view)),
                $this->contentModificationTime(),
            ),
            config('app.timezone'),
        );
    }

    private function latestModificationTime(): int
    {
        $viewTimes = array_map(
            fn (array $page): int => $this->fileModificationTime($this->viewPath($page['view'])),
            config('seo.pages'),
        );

        return max([$this->contentModificationTime(), ...$viewTimes]);
    }

    /**
     * Translate the dotted view name used in config/seo.php into a file path.
     */
    private function viewPath(string $view): string
    {
        return resource_path('views/'.str_replace('.', '/', $view).'.blade.php');
    }

    private function contentModificationTime(): int
    {
        return max(
            $this->fileModificationTime(config_path('gym.php')),
            $this->fileModificationTime(config_path('seo.php')),
        );
    }

    private function fileModificationTime(string $path): int
    {
        return file_exists($path) ? (int) filemtime($path) : 0;
    }
}
