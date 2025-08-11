<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Team extends Model
{
    protected $fillable = [
        'name',
        'number',
        'date_team',
        'description',
        'image',
    ];

    public function Competitions(): HasMany
    {
        return $this->hasMany(Competition::class, 'home_team_id');
    }

    public function awayCompetitions(): HasMany
    {
        return $this->hasMany(Competition::class, 'away_team_id');
    }

    public function players(): HasMany
    {
        return $this->hasMany(Player::class);
    }

    public function goals(): HasMany
    {
        return $this->hasMany(Goal::class);
    }


}
