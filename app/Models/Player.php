<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    use HasFactory;

    public function team(){ // un jugador pertenece a un equipo
        return $this->belongsTo(Team::class);
    }

    public function goals(){ // un jugador tiene muchos goles
        return $this->hasMany(Goal::class);
    }
}
