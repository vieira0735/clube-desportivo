<?php

namespace Database\Seeders;

use App\Models\Equipa;
use Illuminate\Database\Seeder;

class EquipaSeeder extends Seeder
{
    public function run(): void
    {
        Equipa::create(['nome' => 'FC Barcelona', 'escalao' => 'Equipa principal', 'treinador' => 'Hansi Flick']);
        Equipa::create(['nome' => 'Barça Atlètic', 'escalao' => 'Filial', 'treinador' => 'Juliano Belletti']);
        Equipa::create(['nome' => 'Juvenil A', 'escalao' => 'Sub-19', 'treinador' => 'Por indicar']);
    }
}