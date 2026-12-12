<?php

namespace App\Http\Controllers;

use App\Models\Equipa;

class EquipaController extends Controller
{
    public function index()
    {
        $equipas = Equipa::withCount('jogadores')->orderBy('id')->get();

        return view('equipas.index', compact('equipas'));
    }

    public function show(Equipa $equipa)
    {
        $jogadores = $equipa->jogadores()->orderBy('numero')->get();

        return view('equipas.show', compact('equipa', 'jogadores'));
    }
}
