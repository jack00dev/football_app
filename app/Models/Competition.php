<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Competition extends Model
{
    protected $fillable = [
        'home_team_id',
        'away_team_id',
        'date_match',
        'heure_match',
        'score_home_team',
        'score_away_team',
        'status',
    ];



    public function homeTeam(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'home_team_id');
    }

    public function awayTeam(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'away_team_id');
    }

    public function goals(): HasMany
    {
        return $this->hasMany(Goal::class);
    }

}

