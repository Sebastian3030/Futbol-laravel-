<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model; // importamos Model

class Team extends Model
{
    use HasFactory;

    public function president(){ // un equipo pertenece a UN presidente
        return $this->belongsTo(President::class);
    }

    public function players(){ // un equipo tiene MUCHOS jugadores
        return $this->hasMany(Player::class);
    }

    public function games(){ // un equipo juega MUCHOS partidos
        return $this->belongsToMany(Game::class, 'team_game');
    }
}