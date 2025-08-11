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
        Schema::create('colunas', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->text('descricao')->nullable();
            $table->string('cor')->default('#007bff');
            $table->string('icone')->default('fas fa-list');
            $table->integer('ordem')->default(0);
            $table->boolean('ativa')->default(true);
            $table->integer('limite_tarefas')->nullable(); // Limite opcional de tarefas por coluna
            $table->timestamps();
            
            $table->index('ordem');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('colunas');
    }
};
