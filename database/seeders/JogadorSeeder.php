<?php

namespace Database\Seeders;

use App\Models\Equipa;
use Illuminate\Database\Seeder;

class JogadorSeeder extends Seeder
{
    public function run(): void
    {
        // equipa, nome, posição, número, nascimento, altura, biografia
        $jogadores = [
            ['Seniores', 'Tiago Moreira', 'Guarda-redes', 1, '1998-03-12', 188, 'Capitão e seguro entre os postes.'],
            ['Seniores', 'André Pinto', 'Defesa', 4, '2000-07-25', 184, 'Forte no jogo aéreo.'],
            ['Seniores', 'Bruno Faria', 'Médio', 8, '1999-11-02', 176, 'Organiza o jogo da equipa.'],
            ['Seniores', 'Diogo Reis', 'Avançado', 9, '2001-01-18', 181, 'Melhor marcador da época passada.'],
            ['Juniores', 'Miguel Lopes', 'Guarda-redes', 1, '2008-05-09', 183, 'Bons reflexos.'],
            ['Juniores', 'João Neves', 'Defesa', 3, '2008-09-30', 178, 'Lateral rápido.'],
            ['Juniores', 'Rafael Cunha', 'Médio', 10, '2009-02-14', 172, 'Criativo e com boa visão.'],
            ['Juniores', 'Hugo Matos', 'Avançado', 11, '2008-12-05', null, 'Extremo veloz.'],
            ['Juvenis', 'Simão Rocha', 'Guarda-redes', 12, '2010-04-21', 175, 'Chegou ao clube este ano.'],
            ['Juvenis', 'Leonor Dias', 'Defesa', 5, '2010-08-17', 168, 'Concentrada e consistente.'],
            ['Juvenis', 'Mateus Gil', 'Médio', 6, '2011-03-03', null, 'Não se cansa de correr.'],
            ['Juvenis', 'Vasco Leal', 'Avançado', 7, '2010-10-28', 170, 'Remata bem com os dois pés.'],
        ];

        foreach ($jogadores as [$equipa, $nome, $posicao, $numero, $nascimento, $altura, $biografia]) {
            Equipa::where('nome', $equipa)->firstOrFail()->jogadores()->create([
                'nome' => $nome,
                'posicao' => $posicao,
                'numero' => $numero,
                'data_nascimento' => $nascimento,
                'altura_cm' => $altura,
                'biografia' => $biografia,
            ]);
        }
    }
}
