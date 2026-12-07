<?php

namespace App\Http\Controllers;

use App\Models\CompetitionTeam;
use App\Models\Division;
use App\Models\Member;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DivisionController extends Controller
{
    public function index(): View
    {
        $divisions = Division::with('coordinator')->orderBy('order')->get();

        // Data untuk galeri Timed Cards (desktop)
        $divisionsData = $divisions->values()->map(function (Division $d) {
            $clean = trim(str_ireplace('Divisi ', '', $d->name));
            $words = explode(' ', $clean);

            // Nama panjang (≥3 kata) dipecah dua baris; selain itu baris 2 = "DIVISION"
            if (count($words) >= 3) {
                $title  = strtoupper(implode(' ', array_slice($words, 0, -1)));
                $title2 = strtoupper(end($words));
            } else {
                $title  = strtoupper($clean);
                if ($title === 'MEKANIK') {
                    $title = 'MECHANIC';
                } elseif ($title === 'SISTEM') {
                    $title = 'SYSTEM';
                }
                $title2 = 'DIVISION';
            }

            // Tanpa file_exists: di Vercel public/images tidak ada di fungsi PHP (disajikan statis)
            $image = $d->image_path ?: 'images/foto-bersama.jpg';

            return [
                'place'       => 'APTRG',
                'title'       => $title,
                'title2'      => $title2,
                'description' => $d->short_description,
                'image'       => asset($image),
                'video'       => null,
                'href'        => route('divisions.show', $d->slug),
            ];
        })->values();

        return view('divisions.index', compact('divisions', 'divisionsData'));
    }

    public function show(string $slug): View
    {
        $division = Division::where('slug', $slug)->firstOrFail();

        // Koordinator divisi ini (level 4 = Koordinator)
        $members = Member::where('division_id', $division->id)
            ->where('level', 4)
            ->get();
        $coordinator = $members->first();

        $responsibilities = is_array($division->responsibilities)
            ? $division->responsibilities
            : (json_decode($division->responsibilities, true) ?? []);

        // Anggota divisi diambil dari roster tim lomba (kolom 'division' roster = nama pendek divisi).
        // Satu orang bisa ada di beberapa tim: digabung per nama, timnya dikumpulkan.
        $koorName = $coordinator ? Str::lower($coordinator->name) : null;
        $personnel = CompetitionTeam::orderBy('order')->get()
            ->flatMap(fn (CompetitionTeam $t) => collect($t->roster ?? [])
                ->filter(fn ($p) => Str::slug($p['division'] ?? '') === $division->slug)
                ->map(fn ($p) => $p + ['team' => $t->team_name, 'team_slug' => $t->slug]))
            ->groupBy('name')
            ->map(function ($rows) use ($koorName) {
                $p = $rows->first();
                $p['teams'] = $rows->map(fn ($r) => ['name' => $r['team'], 'slug' => $r['team_slug']])->values();
                // Nama koordinator di tabel pengurus kadang versi pendek ("Khulafa Arrasyid")
                $p['is_coordinator'] = $koorName && str_contains(Str::lower($p['name']), $koorName);

                return $p;
            })
            ->sortBy(fn ($p) => [$p['is_coordinator'] ? 0 : 1, empty($p['role']) ? 1 : 0])
            ->values();

        // Divisi lain untuk navigasi di akhir halaman; divisi berikutnya (berputar) jadi tautan utama
        $all = Division::orderBy('order')->get();
        $pos = $all->search(fn (Division $d) => $d->id === $division->id);
        $next = $all[($pos + 1) % $all->count()];
        $others = $all->reject(fn (Division $d) => $d->id === $division->id)->values();

        return view('divisions.show', compact('division', 'coordinator', 'members', 'responsibilities', 'next', 'others', 'personnel'));
    }
}
