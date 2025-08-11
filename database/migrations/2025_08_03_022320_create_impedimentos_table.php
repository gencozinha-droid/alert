<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('impedimentos', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->foreignId('apoiador_id')->constrained('apoiadores')->onDelete('cascade');
            $table->enum('tipo', ['infraestrutura', 'licenciamento', 'recursos', 'outros']);
            $table->text('descricao');
            $table->enum('prioridade', ['baixa', 'media', 'alta', 'urgente']);
            $table->enum('status', ['ativo', 'pendente', 'resolvido']);
            $table->date('data_inicio');
            $table->date('data_prevista_resolucao')->nullable();
            $table->date('data_resolucao')->nullable();
            $table->enum('impacto', ['baixo', 'medio', 'alto', 'muito_alto']);
            $table->text('observacoes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('impedimentos');
    }
};
