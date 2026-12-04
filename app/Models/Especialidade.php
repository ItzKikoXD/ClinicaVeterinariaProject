<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Especialidade extends Model
{
    protected $fillable = ['nome', 'descricao'];

    public function veterinarios(): HasMany
    {
        return $this->hasMany(Veterinario::class);
    }

    public function pedidosConsulta(): HasMany
    {
        return $this->hasMany(PedidoConsulta::class);
    }
}
