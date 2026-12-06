<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Achievement extends Model
{
    protected $fillable = [
        'title',
        'competition',
        'year',
        'rank',
        'category',
        'level',
        'competition_team_id',
        'team_label',
        'description',
    ];

    /** Nama tim yang ditampilkan: label tersimpan, lalu tim terkait, lalu APTRG. */
    public function teamName(): string
    {
        return $this->team_label
            ?: ($this->competitionTeam ? $this->competitionTeam->team_name : 'Tim APTRG');
    }

    public function competitionTeam(): BelongsTo
    {
        return $this->belongsTo(CompetitionTeam::class);
    }
}
