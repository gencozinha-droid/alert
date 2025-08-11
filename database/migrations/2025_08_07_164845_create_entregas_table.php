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
        Schema::create('entregas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('apoiador_id')->constrained('apoiadores')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('tipo', ['evento', 'obra', 'servico', 'documento', 'outro']);
            $table->string('titulo');
            $table->text('descricao');
            $table->date('data_entrega');
            $table->string('local');
            $table->enum('status', ['pendente', 'em_andamento', 'realizada', 'cancelada'])->default('pendente');
            $table->enum('impacto', ['baixo', 'medio', 'alto'])->nullable();
            $table->text('observacoes')->nullable();
            $table->timestamps();

            // Índices para performance
            $table->index(['status', 'data_entrega']);
            $table->index('tipo');
            $table->index('apoiador_id');
            $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('entregas');
    }
};
