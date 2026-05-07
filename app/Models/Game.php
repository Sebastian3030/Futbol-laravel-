<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    public function teams(){ // un partido tiene muchos equipos
        return $this->belongsToMany(Team::class, 'team_game');
    }

    public function goals(){ // un partido tiene muchos goles
        return $this->hasMany(Goal::class);
    }
}