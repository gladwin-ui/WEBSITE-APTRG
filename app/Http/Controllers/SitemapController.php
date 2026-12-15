<?php

namespace App\Http\Controllers;

use App\Models\CompetitionTeam;
use App\Models\Division;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = collect(['home', 'profile', 'divisions.index', 'teams.index', 'achievements.index', 'structure', 'services'])
            ->map(fn ($name) => route($name))
            ->merge(Division::orderBy('order')->pluck('slug')->map(fn ($s) => route('divisions.show', $s)))
            ->merge(CompetitionTeam::orderBy('order')->pluck('slug')->map(fn ($s) => route('teams.show', $s)));

        // XML dirangkai langsung (bukan Blade): "<?xml" di view bentrok dengan PHP di runtime Vercel.
        $entries = $urls->map(fn ($url) => '<url><loc>'.e($url).'</loc></url>')->implode("\n");

        return response(
            '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n"
            .$entries."\n</urlset>\n",
            200,
            ['Content-Type' => 'application/xml; charset=UTF-8'],
        );
    }
}
