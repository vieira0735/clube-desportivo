<?php

namespace Database\Seeders;

use App\Models\Equipa;
use Illuminate\Database\Seeder;

class JogadorSeeder extends Seeder
{
    public function run(): void
    {
        // nome, nacionalidade, posição, número, nascimento, biografia, pé, jogos, golos, assistencias, golos sofridos
        $this->inserir('FC Barcelona', [
            ['Joan García', 'Espanhol', 'Guarda-redes', 1, '2001-05-04', 'Guarda-redes espanhol.', 'Direito', 15, null, null, 16],
            ['João Cancelo', 'Português', 'Defesa', 2, '1994-05-27', 'Defesa português.', 'Direito', 13, 1, 3, null],
            ['Alejandro Balde', 'Espanhol', 'Defesa', 3, '2003-10-18', 'Defesa espanhol.', 'Esquerdo', 3, 0, 0, null],
            ['Pau Cubarsí', 'Espanhol', 'Defesa', 5, '2007-01-22', 'Defesa espanhol.', 'Direito', 12, 0, 2, null],
            ['Gavi', 'Espanhol', 'Médio', 6, '2004-08-05', 'Médio espanhol.', 'Direito', 9, 1, 0, null],
            ['Fermín López', 'Espanhol', 'Médio', 7, '2003-05-11', 'Médio espanhol.', 'Direito', 13, 8, 6, null],
            ['Pedri', 'Espanhol', 'Médio', 8, '2002-11-25', 'Médio espanhol.', 'Direito', 16, 1, 4, null],
            ['Gabriel Jesus', 'Brasileiro', 'Avançado', 9, '1997-04-03', 'Avançado brasileiro.', 'Direito', 9, 3, 1, null],
            ['Lamine Yamal', 'Espanhol', 'Avançado', 10, '2007-07-13', 'Avançado espanhol.', 'Esquerdo', 15, 12, 12, null],
            ['Raphinha', 'Brasileiro', 'Avançado', 11, '1996-12-14', 'Avançado brasileiro.', 'Esquerdo', 15, 21, 3, null],
            ['Andreas Christensen', 'Dinamarquês', 'Defesa', 15, '1996-04-10', 'Defesa dinamarquês.', 'Direito', 9, 0, 1, null],
            ['Rodri', 'Espanhol', 'Médio', 16, '1996-06-22', 'Médio espanhol.', 'Direito', 13, 1, 1, null],
            ['Anthony Gordon', 'Inglês', 'Avançado', 17, '2001-02-24', 'Avançado inglês.', 'Direito', 15, 3, 6, null],
            ['Dani Olmo', 'Espanhol', 'Médio', 20, '1998-05-07', 'Médio espanhol.', 'Direito', 13, 2, 4, null],
            ['Frenkie de Jong', 'Holandês', 'Médio', 21, '1997-05-12', 'Médio holandês.', 'Direito', 5, 0, 0, null],
            ['Jules Koundé', 'Francês', 'Defesa', 23, '1998-11-12', 'Defesa francês.', 'Direito', 10, 1, 1, null],
            ['Eric García', 'Espanhol', 'Defesa', 24, '2001-01-09', 'Defesa espanhol.', 'Direito', 13, 1, 1, null],
        ]);

        // Troca cada 'AAAA-MM-DD' pela data de nascimento real e acrescenta mais 1 ou 2 jogadores.
        $this->inserir('Barça Atlètic', [
            ['Jesse Bisiwu', 'Belga', 'Avançado', 24, '2008-01-22', 'Avançado belga.', null, null, null, null, null],
            ['Hamza Abdelkarim', 'Egípcio', 'Avançado', 19, '2008-01-01', 'Avançado egípcio.', null, null, null, null, null],
            ['Josué Caicedo', 'Equatoriano', 'Defesa', 5, '2007-09-24', 'Defesa equatoriano.', null, null, null, null, null],
        ]);
    }

    private function inserir(string $nomeEquipa, array $plantel): void
    {
        $equipa = Equipa::where('nome', $nomeEquipa)->firstOrFail();

        foreach ($plantel as [$nome, $nacionalidade, $posicao, $numero, $nascimento, $biografia, $pe, $jogos, $golos, $assistencias, $sofridos]) {
            $equipa->jogadores()->create([
                'nome' => $nome,
                'nacionalidade' => $nacionalidade,
                'posicao' => $posicao,
                'numero' => $numero,
                'data_nascimento' => $nascimento,
                'biografia' => $biografia,
                'pe_preferido' => $pe,
                'jogos' => $jogos,
                'golos' => $golos,
                'assistencias' => $assistencias,
                'golos_sofridos' => $sofridos,
            ]);
        }
    }
}