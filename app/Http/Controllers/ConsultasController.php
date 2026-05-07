<?php

namespace App\Http\Controllers;

use App\Models\Team; // importamos Team
use App\Models\Game; // importamos Game
use App\Models\Player; // importamos Player

class ConsultasController extends Controller
{

    public function equipos(){ // método para mostrar equipos

        return Team::with('players','president')->get();

        // trae:
        // equipos
        // jugadores del equipo
        // presidente del equipo
    }


    public function partidos(){ // método para mostrar partidos

        return Game::with('teams','goals')->get();

        // trae:
        // partidos
        // equipos del partido
        // goles del partido
    }


    public function jugadores(){ // método para mostrar jugadores

        return Player::with('team','goals')->get();

        // trae:
        // jugador
        // equipo
        // goles
    }

}