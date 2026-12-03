<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\CompetitionTeam;
use App\Models\Division;
use App\Models\LabProfile;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        $profile = LabProfile::firstOrFail();

        $stats = [
            ['value' => now()->year - $profile->founded_year, 'suffix' => '+', 'label' => 'Tahun Berkarya'],
            ['value' => Division::count(), 'suffix' => '', 'label' => 'Divisi Riset'],
            ['value' => CompetitionTeam::count(), 'suffix' => '', 'label' => 'Tim Lomba'],
            ['value' => Achievement::count(), 'suffix' => '+', 'label' => 'Prestasi'],
        ];

        return view('profile', compact('profile', 'stats'));
    }
}
