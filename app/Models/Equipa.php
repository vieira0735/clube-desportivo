<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nome', 'escalao', 'treinador'])]
class Equipa extends Model
{
    public function jogadores(): HasMany
    {
        return $this->hasMany(Jogador::class);
    }
}
