<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Response;

/**
 * متحكم تحسين محركات البحث (SeoController)
 * يولّد ملف sitemap.xml و robots.txt ديناميكياً لجميع الصفحات العامة والمشاريع المنشورة.
 */
class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $projects = Project::query()
            ->published()
            ->orderByDesc('updated_at')
            ->get();

        $staticPages = [
            ['loc' => route('portfolio.home'), 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => route('portfolio.about'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('portfolio.projects'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => route('portfolio.skills'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('portfolio.education'), 'priority' => '0.7', 'changefreq' => 'yearly'],
            ['loc' => route('portfolio.experience'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('portfolio.certificates'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('portfolio.contact'), 'priority' => '0.8', 'changefreq' => 'monthly'],
        ];

        $urls = array_map(fn ($p) => [
            'loc' => $p['loc'],
            'lastmod' => now()->toAtomString(),
            'changefreq' => $p['changefreq'],
            'priority' => $p['priority'],
        ], $staticPages);

        foreach ($projects as $project) {
            $urls[] = [
                'loc' => route('portfolio.project', $project->slug),
                'lastmod' => ($project->updated_at ?? now())->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.8',
            ];
        }

        $xml = view('seo.sitemap', compact('urls'))->render();

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /admin/*',
            'Disallow: /login',
            'Sitemap: ' . url('/sitemap.xml'),
        ];

        return response(implode("\n", $lines) . "\n", 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
