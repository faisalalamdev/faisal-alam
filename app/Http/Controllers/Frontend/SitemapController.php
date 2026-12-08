<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Project;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * XML sitemap of every public page.
     */
    public function __invoke(): Response
    {
        $urls = collect([
            ['loc' => route('home'), 'priority' => '1.0'],
            ['loc' => route('about'), 'priority' => '0.8'],
            ['loc' => route('services'), 'priority' => '0.8'],
            ['loc' => route('pricing'), 'priority' => '0.8'],
            ['loc' => route('projects'), 'priority' => '0.9'],
            ['loc' => route('experience'), 'priority' => '0.7'],
            ['loc' => route('blog'), 'priority' => '0.8'],
            ['loc' => route('contact'), 'priority' => '0.6'],
        ]);

        Project::query()->visible()->ordered()->get(['slug', 'updated_at'])->each(fn ($p) => $urls->push([
            'loc' => route('projects.show', $p->slug), 'lastmod' => $p->updated_at?->toAtomString(), 'priority' => '0.7',
        ]));

        Post::query()->published()->latestFirst()->get(['slug', 'updated_at'])->each(fn ($p) => $urls->push([
            'loc' => route('blog.show', $p->slug), 'lastmod' => $p->updated_at?->toAtomString(), 'priority' => '0.6',
        ]));

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
        foreach ($urls as $url) {
            $xml .= '  <url><loc>'.e($url['loc']).'</loc>'
                .(! empty($url['lastmod']) ? '<lastmod>'.$url['lastmod'].'</lastmod>' : '')
                .'<priority>'.$url['priority'].'</priority></url>'."\n";
        }
        $xml .= '</urlset>'."\n";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    /**
     * robots.txt with the absolute sitemap URL for the current domain.
     */
    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /admin/',
            'Disallow: /analytics/',
            'Allow: /',
            '',
            'Sitemap: '.route('sitemap'),
        ];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
