<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PedidoConsulta extends Model
{
    protected $table = 'pedidos_consulta';

    protected $fillable = [
        'user_id', 'nome_tutor', 'email', 'telefone', 'nome_animal', 'tipo_animal',
        'especialidade_id', 'veterinario_id', 'data_preferida', 'hora_preferida', 'mensagem', 'estado',
    ];

    protected function casts(): array
    {
        return ['data_preferida' => 'date'];
    }

    public function especialidade(): BelongsTo
    {
        return $this->belongsTo(Especialidade::class);
    }

    public function utilizador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function veterinario(): BelongsTo
    {
        return $this->belongsTo(Veterinario::class);
    }
}
