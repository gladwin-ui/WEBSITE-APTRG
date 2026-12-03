<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use Illuminate\View\View;

class AchievementController extends Controller
{
    public function index(): View
    {
        $achievements = Achievement::with('competitionTeam')
            ->orderByDesc('year')
            ->get();

        $byYear = $achievements->groupBy('year');
        $competitions = $achievements->pluck('competition')->unique()->sort()->values();

        $stats = [
            ['value' => $achievements->count(), 'label' => 'Total Prestasi'],
            ['value' => $achievements->where('rank', 'Juara 1')->count(), 'label' => 'Juara 1'],
            ['value' => $competitions->count(), 'label' => 'Ajang Kompetisi'],
            ['value' => $byYear->count(), 'label' => 'Tahun Berprestasi'],
        ];

        return view('achievements.index', compact('byYear', 'competitions', 'stats'));
    }
}
