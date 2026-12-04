<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void { Schema::create('veterinarios', function (Blueprint $table) { $table->id(); $table->foreignId('especialidade_id')->constrained()->restrictOnDelete(); $table->string('nome', 120); $table->text('biografia'); $table->string('email', 190); $table->string('telefone', 30)->nullable(); $table->string('imagem_url', 2048); $table->timestamps(); $table->index(['especialidade_id', 'nome']); }); }
    public function down(): void { Schema::dropIfExists('veterinarios'); }
};
