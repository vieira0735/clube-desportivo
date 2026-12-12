<?php

namespace Database\Seeders;

use App\Models\Equipa;
use Illuminate\Database\Seeder;

class EquipaSeeder extends Seeder
{
    public function run(): void
    {
        Equipa::create(['nome' => 'Seniores', 'escalao' => 'Sénior', 'treinador' => 'Rui Tavares']);
        Equipa::create(['nome' => 'Juniores', 'escalao' => 'Sub-19', 'treinador' => 'Carla Mendes']);
        Equipa::create(['nome' => 'Juvenis', 'escalao' => 'Sub-17', 'treinador' => 'Paulo Seixas']);
    }
}
