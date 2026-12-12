<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('jogadores')]
#[Fillable(['equipa_id', 'nome', 'nacionalidade', 'posicao', 'numero', 'data_nascimento', 'altura_cm', 'pe_preferido', 'jogos', 'golos', 'assistencias', 'golos_sofridos', 'biografia'])]
class Jogador extends Model
{
    protected function casts(): array
    {
        return ['data_nascimento' => 'date'];
    }

    public function equipa(): BelongsTo
    {
        return $this->belongsTo(Equipa::class);
    }
}
