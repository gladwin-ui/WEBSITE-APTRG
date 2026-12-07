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
        // Halaman divisi hanya fokus ke divisi: info tim (nama tim, ketua tim) tidak dibawa.
        // Satu orang bisa ada di beberapa tim → unik per nama.
        $roster = CompetitionTeam::orderBy('order')->get()
            ->flatMap(fn (CompetitionTeam $t) => $t->roster ?? [])
            ->filter(fn ($p) => Str::slug($p['division'] ?? '') === $division->slug)
            ->unique('name');

        // Nama koordinator di tabel pengurus kadang versi pendek ("Khulafa Arrasyid"), jadi dicocokkan dengan "mengandung"
        $koorName = $coordinator ? Str::lower($coordinator->name) : null;
        [$koorRows, $personnel] = $roster->partition(fn ($p) => $koorName && str_contains(Str::lower($p['name']), $koorName));
        $personnel = $personnel->values();
        // Foto potret roster (4:5) lebih cocok untuk kartu besar; jatuh ke foto pengurus bila koordinator tak ada di roster
        $coordinatorPhoto = $koorRows->first()['photo'] ?? $coordinator?->photo_path;

        // Divisi lain untuk navigasi di akhir halaman; divisi berikutnya (berputar) jadi tautan utama
        $all = Division::orderBy('order')->get();
        $pos = $all->search(fn (Division $d) => $d->id === $division->id);
        $next = $all[($pos + 1) % $all->count()];
        $others = $all->reject(fn (Division $d) => $d->id === $division->id)->values();

        return view('divisions.show', compact('division', 'coordinator', 'members', 'responsibilities', 'next', 'others', 'personnel', 'coordinatorPhoto'));
    }
}
