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
        Schema::create('agendas', function (Blueprint $table) {
            $table->id();
            $table->time('horario');
            $table->string('nome');
            $table->string('telefone')->nullable();
            $table->text('descricao');
            $table->date('data');
            $table->enum('status', ['agendado', 'confirmado', 'cancelado', 'realizado'])->default('agendado');
            $table->text('observacoes')->nullable();
            $table->timestamps();
            
            $table->index(['data', 'horario']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agendas');
    }
}; 