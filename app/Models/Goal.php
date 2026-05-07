<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Goal extends Model
{
    use HasFactory;

    public function player(){ // un gol pertenece a un jugador
        return $this->belongsTo(Player::class);
    }

    public function game(){ // un gol pertenece a un partido
        return $this->belongsTo(Game::class);
    }
}
