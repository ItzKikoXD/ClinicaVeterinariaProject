<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pedidos_consulta', function (Blueprint $table) {
            $table->id();
            $table->string('nome_tutor', 100);
            $table->string('email', 190);
            $table->string('telefone', 30);
            $table->string('nome_animal', 100);
            $table->string('tipo_animal', 20);
            $table->foreignId('especialidade_id')->constrained()->restrictOnDelete();
            $table->foreignId('veterinario_id')->nullable()->constrained()->nullOnDelete();
            $table->date('data_preferida');
            $table->time('hora_preferida');
            $table->text('mensagem')->nullable();
            $table->string('estado', 20)->default('pendente')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedidos_consulta');
    }
};
