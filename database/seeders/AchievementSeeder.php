<?php

namespace Database\Seeders;

use App\Models\Achievement;
use App\Models\CompetitionTeam;
use Illuminate\Database\Seeder;

class AchievementSeeder extends Seeder
{
    public function run(): void
    {
        $frigate = CompetitionTeam::where('slug', 'frigate')->value('id');
        $bangau  = CompetitionTeam::where('slug', 'bangau')->value('id');

        $krti = 'KRTI';
        $komurindo = 'KOMURINDO & KOMBAT';
        $roket = 'Kompetisi Muatan Roket';

        // [tahun, kompetisi, peringkat, kategori, nama tim, id tim lomba (jika ada)]
        $rows = [
            [2013, $krti, 'Juara 3', 'Kategori Perguruan Tinggi', 'Tim Bangau', $bangau],

            [2014, $krti, 'Juara 1', 'Kategori Umum Fixed Wing', 'Tim Ababil', null],
            [2014, $krti, 'Juara 1', 'Kategori Perguruan Tinggi Rotary Wing', 'Tim Bangau', $bangau],
            [2014, $krti, 'Juara 2', 'Kategori Umum Rotary Wing', 'Tim Bahjan', null],
            [2014, $krti, 'Juara 3', 'Kategori Perguruan Tinggi Fixed Wing', 'Tim Pterodrone', null],

            [2015, $komurindo, 'Juara 1', 'Kategori Kombat', 'Grup Ararkula', null],
            [2015, $komurindo, 'Desain Terbaik', 'Kategori EDF', 'Grup Bangau', $bangau],
            [2015, $komurindo, 'Juara 4', 'Divisi Muatan Roket', 'Grup Gatot Kaca', null],
            [2015, $krti, 'Juara 1', 'Kategori VTOL Dropping Water Base', 'Tim Raven', null],
            [2015, $krti, 'Juara 2', 'Kategori Fixed Wing Monitoring', 'Tim Bangau', $bangau],
            [2015, $krti, 'Juara 3', 'Kategori Fixed Wing Mapping', 'Tim Jalak Harupat', null],

            [2016, $krti, 'Best Idea', 'Kategori VTOL Fire Extinguished', 'Tim Raven', null],
            [2016, $krti, 'Best Idea', 'Kategori Technology Development', 'Tim Ababil', null],

            [2017, $komurindo, 'Juara 3', 'Komurindo Kombat', 'Tim Kasuari', null],

            [2019, $krti, 'Juara 2', 'Divisi Fixed Wing KRTI', 'Tim Bangau', $bangau],
            [2019, $roket, 'Juara 4', 'Kategori Muatan Roket', 'Tim Albatros', null],

            [2021, $krti, 'Juara 2', 'Divisi Racing Plane', 'Tim Frigate', $frigate],

            [2023, $krti, 'Juara 1', 'Seleksi Tingkat Wilayah I Divisi Fixed Wing', 'Tim Bangau', $bangau],
            [2023, $krti, 'Tim Favorit Nasional', 'Divisi Fixed Wing', 'Tim Bangau', $bangau],

            [2024, $krti, 'Finalis Nasional', 'KRTI 2024', 'Tim Frigate & Tim Raven', $frigate],
            [2025, $krti, 'Finalis Nasional', 'KRTI 2025 Divisi Racing Plane & Fixed Wing', null, null],
            [2026, $krti, 'Finalis Nasional', 'KRTI 2026 Divisi Racing Plane', 'Tim Frigate', $frigate],
        ];

        $ids = [];
        foreach ($rows as [$year, $competition, $rank, $category, $team, $teamId]) {
            $ids[] = Achievement::updateOrCreate(
                ['title' => "$rank $category", 'year' => $year],
                [
                    'competition' => $competition,
                    'rank' => $rank,
                    'category' => $category,
                    'level' => 'Nasional',
                    'competition_team_id' => $teamId,
                    'team_label' => $team,
                    'description' => null,
                ],
            )->id;
        }

        // Prestasi yang tidak ada di daftar ini dihapus.
        Achievement::whereNotIn('id', $ids)->delete();
    }
}
