<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\View\View;

class StructureController extends Controller
{
    /** Nama tingkat menurut level anggota */
    private const TIER_LABELS = [
        2 => 'Wakil Kapten',
        3 => 'Sekretaris & Bendahara',
        4 => 'Koordinator Divisi',
    ];

    public function index(): View
    {
        $members = Member::with('division')->orderBy('level')->orderBy('order')->get();
        $childrenOf = $members->groupBy(fn ($m) => $m->parent_id ?? 0);

        // Pimpinan = anggota tanpa atasan
        $leader = $childrenOf->get(0, collect())->first();

        // Tingkat di bawah pimpinan: bawahan langsung dikelompokkan per level, dan bawahan
        // mereka (mis. Sekretariat di bawah Wakil Internal) ditampilkan tepat setelahnya
        $tiers = collect();
        if ($leader) {
            foreach ($childrenOf->get($leader->id, collect())->groupBy('level') as $level => $group) {
                $tiers->push(['label' => self::TIER_LABELS[$level] ?? 'Pengurus', 'reportsTo' => $leader, 'members' => $group]);

                foreach ($group as $head) {
                    $subs = $childrenOf->get($head->id, collect());
                    if ($subs->isNotEmpty()) {
                        $tiers->push(['label' => self::TIER_LABELS[$subs->first()->level] ?? 'Pengurus', 'reportsTo' => $head, 'members' => $subs]);
                    }
                }
            }
        }

        $stats = [
            ['value' => $members->count(), 'label' => 'Pengurus Inti'],
            ['value' => $tiers->count() + ($leader ? 1 : 0), 'label' => 'Tingkat Struktur'],
            ['value' => $members->whereNotNull('division_id')->count(), 'label' => 'Koordinator Divisi'],
        ];

        return view('structure.index', compact('leader', 'tiers', 'stats'));
    }
}
