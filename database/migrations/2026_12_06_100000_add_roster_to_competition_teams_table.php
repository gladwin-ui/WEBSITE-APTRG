<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Daftar anggota tim lomba: [{name, role, photo}], ditampilkan di halaman detail tim
    public function up(): void
    {
        Schema::table('competition_teams', function (Blueprint $table) {
            $table->json('roster')->nullable()->after('specs');
        });
    }

    public function down(): void
    {
        Schema::table('competition_teams', function (Blueprint $table) {
            $table->dropColumn('roster');
        });
    }
};
