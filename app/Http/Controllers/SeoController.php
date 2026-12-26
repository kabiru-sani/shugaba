<?php

namespace App\Http\Controllers;

use App\Models\Dispatch;
use App\Models\Initiative;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Schema;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $now = now()->toAtomString();

        $urls = [
            ['loc' => route('home'), 'lastmod' => $now, 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['loc' => route('about'), 'lastmod' => $now, 'changefreq' => 'monthly', 'priority' => '0.9'],
            ['loc' => route('initiatives'), 'lastmod' => $now, 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => route('bulletin'), 'lastmod' => $now, 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => route('contact'), 'lastmod' => $now, 'changefreq' => 'monthly', 'priority' => '0.7'],
        ];

        if (Schema::hasTable('initiatives')) {
            $initiatives = Initiative::query()
                ->where('is_published', true)
                ->orderBy('sort_order')
                ->get(['id', 'updated_at']);

            foreach ($initiatives as $item) {
                $urls[] = [
                    'loc' => route('initiatives', ['item' => $item->id]),
                    'lastmod' => ($item->updated_at ?? now())->toAtomString(),
                    'changefreq' => 'monthly',
                    'priority' => '0.8',
                ];
            }
        }

        if (Schema::hasTable('dispatches')) {
            $dispatches = Dispatch::query()
                ->where('is_published', true)
                ->orderBy('sort_order')
                ->get(['id', 'updated_at']);

            foreach ($dispatches as $dispatch) {
                $urls[] = [
                    'loc' => route('bulletin', ['dispatch' => $dispatch->id]),
                    'lastmod' => ($dispatch->updated_at ?? now())->toAtomString(),
                    'changefreq' => 'monthly',
                    'priority' => '0.8',
                ];
            }
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
        foreach ($urls as $u) {
            $xml .= "    <url>\n";
            $xml .= '        <loc>'.e($u['loc'])."</loc>\n";
            $xml .= '        <lastmod>'.e($u['lastmod'])."</lastmod>\n";
            $xml .= '        <changefreq>'.e($u['changefreq'])."</changefreq>\n";
            $xml .= '        <priority>'.e($u['priority'])."</priority>\n";
            $xml .= "    </url>\n";
        }
        $xml .= "</urlset>\n";

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
