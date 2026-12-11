<?php

namespace Database\Seeders;

use App\Models\Division;
use App\Models\Member;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Member::truncate();
        Schema::enableForeignKeyConstraints();

        $divMekanik = Division::where('slug', 'mekanik')->first();
        $divSistem  = Division::where('slug', 'sistem')->first();
        $divGcs     = Division::where('slug', 'gcs')->first();
        $divNonTech = Division::where('slug', 'non-technical')->first();

        // Level 1: Kapten
        $kapten = Member::create([
            'name' => 'Naufal Fadhilah Halimawan',
            'position' => 'Kapten',
            'level' => 1,
            'parent_id' => null,
            'division_id' => null,
            'study_program' => 'S1 Teknik Elektro',
            'batch' => '2024',
            'photo_path' => 'images/pengurus/naufal-2026.webp',
            'order' => 1,
        ]);

        // Level 2: Wakil Internal & Eksternal
        $wakilInternal = Member::create([
            'name' => 'Hosea Fransiskus Sinambela',
            'position' => 'Wakil Internal',
            'level' => 2,
            'parent_id' => $kapten->id,
            'division_id' => null,
            'study_program' => 'S1 Teknik Elektro',
            'batch' => '2024',
            'photo_path' => 'images/pengurus/hosea-2026.webp',
            'order' => 1,
        ]);

        $wakilEksternal = Member::create([
            'name' => 'Aditya Muhammad Iqbal',
            'position' => 'Wakil Eksternal',
            'level' => 2,
            'parent_id' => $kapten->id,
            'division_id' => null,
            'study_program' => 'S1 Teknik Telekomunikasi',
            'batch' => '2024',
            'photo_path' => 'images/pengurus/aditya-iqbal.webp',
            'order' => 2,
        ]);

        // Level 3: Sekretaris & Bendahara (parent ke Wakil Internal)
        Member::create([
            'name' => 'Achmad Raffa Adhiyaksa',
            'position' => 'Sekretaris 1',
            'level' => 3,
            'parent_id' => $wakilInternal->id,
            'division_id' => null,
            'study_program' => 'S1 Informatika',
            'batch' => '2024',
            'photo_path' => 'images/pengurus/raffa.webp',
            'order' => 1,
        ]);

        Member::create([
            'name' => 'Almer Zakie Anwary',
            'position' => 'Sekretaris 2',
            'level' => 3,
            'parent_id' => $wakilInternal->id,
            'division_id' => null,
            'study_program' => 'S1 Teknik Telekomunikasi',
            'batch' => '2024',
            'photo_path' => 'images/pengurus/almer.webp',
            'order' => 2,
        ]);

        Member::create([
            'name' => 'Muhammad Daffa Athaillah',
            'position' => 'Bendahara 1',
            'level' => 3,
            'parent_id' => $wakilInternal->id,
            'division_id' => null,
            'study_program' => 'S1 Teknik Telekomunikasi',
            'batch' => '2025',
            'photo_path' => 'images/pengurus/daffa.webp',
            'order' => 3,
        ]);

        Member::create([
            'name' => 'Zieta Khania Putri',
            'position' => 'Bendahara 2',
            'level' => 3,
            'parent_id' => $wakilInternal->id,
            'division_id' => null,
            'study_program' => 'S1 Teknik Elektro',
            'batch' => '2024',
            'photo_path' => 'images/pengurus/zieta.webp',
            'order' => 4,
        ]);

        // Level 4: Koordinator Divisi (parent ke Wakil Eksternal)
        Member::create([
            'name' => 'Mohamad Alfarizi',
            'position' => 'Koordinator Divisi Mekanik',
            'level' => 4,
            'parent_id' => $kapten->id, // Koordinator langsung di bawah Kapten
            'division_id' => $divMekanik?->id,
            'study_program' => 'S1 Teknik Komputer',
            'batch' => '2024',
            'photo_path' => 'images/pengurus/alfarizi-2026.webp',
            'order' => 1,
        ]);

        Member::create([
            'name' => 'Ninno Fathan A.R.',
            'position' => 'Koordinator Divisi Sistem',
            'level' => 4,
            'parent_id' => $kapten->id, // Koordinator langsung di bawah Kapten
            'division_id' => $divSistem?->id,
            'study_program' => 'S1 Teknik Telekomunikasi',
            'batch' => '2024',
            'photo_path' => 'images/pengurus/ninno.webp',
            'order' => 2,
        ]);

        Member::create([
            'name' => 'Azriel Khoerudin',
            'position' => 'Koordinator Divisi Ground Control Station',
            'level' => 4,
            'parent_id' => $kapten->id, // Koordinator langsung di bawah Kapten
            'division_id' => $divGcs?->id,
            'study_program' => 'S1 Teknik Telekomunikasi',
            'batch' => '2025',
            'photo_path' => 'images/pengurus/azriel.webp',
            'order' => 3,
        ]);

        Member::create([
            'name' => 'Ahmad `Afif Afsaruddin Al `Arofie',
            'position' => 'Koordinator Divisi Non-Technical',
            'level' => 4,
            'parent_id' => $kapten->id, // Koordinator langsung di bawah Kapten
            'division_id' => $divNonTech?->id,
            'study_program' => 'S1 Sistem Informasi',
            'batch' => '2024',
            'photo_path' => 'images/pengurus/afif.webp',
            'order' => 4,
        ]);
    }
}
