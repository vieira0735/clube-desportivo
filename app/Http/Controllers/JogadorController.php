<?php

namespace App\Http\Controllers;

use App\Models\Jogador;
use Illuminate\Http\Request;

class JogadorController extends Controller
{
    public function index(Request $request)
    {
        $posicoes = ['Guarda-redes', 'Defesa', 'Médio', 'Avançado'];
        $posicao = $request->query('posicao');
        $posicao = in_array($posicao, $posicoes, true) ? $posicao : null;

        $jogadores = Jogador::with('equipa')
            ->when($posicao, fn ($query) => $query->where('posicao', $posicao))
            ->orderBy('nome')
            ->get();

        return view('jogadores.index', compact('jogadores', 'posicoes', 'posicao'));
    }

    public function show(Jogador $jogador)
    {
        return view('jogadores.show', compact('jogador'));
    }
}
