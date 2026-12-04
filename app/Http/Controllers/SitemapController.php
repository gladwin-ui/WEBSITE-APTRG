<?php

namespace App\Http\Controllers;

use App\Models\CompetitionTeam;
use App\Models\Division;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = collect(['home', 'profile', 'divisions.index', 'teams.index', 'achievements.index', 'structure'])
            ->map(fn ($name) => route($name))
            ->merge(Division::orderBy('order')->pluck('slug')->map(fn ($s) => route('divisions.show', $s)))
            ->merge(CompetitionTeam::orderBy('order')->pluck('slug')->map(fn ($s) => route('teams.show', $s)));

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
