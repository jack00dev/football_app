<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Player extends Model
{
    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'sexe',
        'nationalite',
        'position',
        'pied_fort',
        'age',
        'numero_maillot',
        'taille',
        'poids',
        'vitesse',
        'photo',
        'team_id'
    ];

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function goals(): HasMany
    {
        return $this->hasMany(Goal::class);
    }

}
