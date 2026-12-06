<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Nama tim/grup peraih prestasi apa adanya (mis. "Tim Raven", "Grup Ararkula"),
    // karena banyak tim lama tidak ada di tabel competition_teams.
    public function up(): void
    {
        Schema::table('achievements', function (Blueprint $table) {
            $table->string('team_label')->nullable()->after('competition_team_id');
        });
    }

    public function down(): void
    {
        Schema::table('achievements', function (Blueprint $table) {
            $table->dropColumn('team_label');
        });
    }
};
