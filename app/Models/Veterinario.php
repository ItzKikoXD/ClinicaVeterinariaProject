<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Veterinario extends Model
{
    protected $fillable = ['especialidade_id', 'nome', 'biografia', 'email', 'telefone', 'imagem_url'];

    public function especialidade(): BelongsTo
    {
        return $this->belongsTo(Especialidade::class);
    }
}
