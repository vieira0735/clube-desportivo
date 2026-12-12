<?php

namespace Database\Seeders;

use App\Models\Equipa;
use Illuminate\Database\Seeder;

class JogadorSeeder extends Seeder
{
    public function run(): void
    {
        // nome, posição, número, nascimento, biografia
        $plantel = [
            ['Joan García', 'Guarda-redes', 1, '2001-05-04', 'Guarda-redes espanhol.'],
            ['João Cancelo', 'Defesa', 2, '1994-05-27', 'Defesa português.'],
            ['Alejandro Balde', 'Defesa', 3, '2003-10-18', 'Defesa espanhol.'],
            ['Pau Cubarsí', 'Defesa', 5, '2007-01-22', 'Defesa espanhol.'],
            ['Gavi', 'Médio', 6, '2004-08-05', 'Médio espanhol.'],
            ['Fermín López', 'Médio', 7, '2003-05-11', 'Médio espanhol.'],
            ['Pedri', 'Médio', 8, '2002-11-25', 'Médio espanhol.'],
            ['Gabriel Jesus', 'Avançado', 9, '1997-04-03', 'Avançado brasileiro.'],
            ['Lamine Yamal', 'Avançado', 10, '2007-07-13', 'Avançado espanhol.'],
            ['Raphinha', 'Avançado', 11, '1996-12-14', 'Avançado brasileiro.'],
            ['Andreas Christensen', 'Defesa', 15, '1996-04-10', 'Defesa dinamarquês.'],
            ['Rodri', 'Médio', 16, '1996-06-22', 'Médio espanhol.'],
            ['Anthony Gordon', 'Avançado', 17, '2001-02-24', 'Avançado inglês.'],
            ['Dani Olmo', 'Médio', 20, '1998-05-07', 'Médio espanhol.'],
            ['Frenkie de Jong', 'Médio', 21, '1997-05-12', 'Médio neerlandês.'],
            ['Jules Koundé', 'Defesa', 23, '1998-11-12', 'Defesa francês.'],
            ['Eric García', 'Defesa', 24, '2001-01-09', 'Defesa espanhol.'],
        ];

        $equipa = Equipa::where('nome', 'FC Barcelona')->firstOrFail();

        foreach ($plantel as [$nome, $posicao, $numero, $nascimento, $biografia]) {
            $equipa->jogadores()->create([
                'nome' => $nome,
                'posicao' => $posicao,
                'numero' => $numero,
                'data_nascimento' => $nascimento,
                'biografia' => $biografia,
            ]);
        }
    }
}