<?php

namespace App\Http\Controllers;

use App\Models\CompetitionTeam;
use Illuminate\View\View;

class CompetitionTeamController extends Controller
{
    public function index(): View
    {
        $teams = CompetitionTeam::orderBy('order')->get();

        // Fallback media: foto lab yang sudah ada, digilir agar tiap tim beda latar
        $fallbacks = [
            'images/foto-mekanik.webp',
            'images/foto-sistem.webp',
            'images/foto-gcs.webp',
            'images/foto-nontech.webp',
            'images/foto-bersama.jpg',
        ];

        $teamsData = $teams->values()->map(function (CompetitionTeam $t, int $i) use ($fallbacks) {
            // Tanpa file_exists: di Vercel folder public/images tidak ikut ke fungsi PHP
            // (disajikan statis), jadi cek file selalu gagal dan foto tim jatuh ke fallback.
            $hasRealImage = $t->image_path
                && $t->image_path !== 'images/placeholder-uav.svg'; // placeholder generik, bukan foto tim
            $image = $hasRealImage ? $t->image_path : $fallbacks[$i % count($fallbacks)];

            return [
                'place'       => trim($t->krti_division . ' · ' . $t->krti_code),
                'title'       => strtoupper(preg_replace('/\s*TEAM$/i', '', $t->team_name)),
                'title2'      => 'TEAM',
                'description' => $t->description,
                'image'       => asset($image),
                'video'       => $t->video_path ? asset($t->video_path) : null,
                'href'        => route('teams.show', $t->slug),
            ];
        })->values();

        return view('teams.index', compact('teams', 'teamsData'));
    }

    public function show(string $slug): View
    {
        $team = CompetitionTeam::with(['achievements' => fn ($q) => $q->orderByDesc('year')])->where('slug', $slug)->firstOrFail();

        return view('teams.show', compact('team'));
    }
}
