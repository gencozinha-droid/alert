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
        Schema::create('equipe_gabinete', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('telefone');
            $table->string('funcao');
            $table->date('data_admissao');
            $table->decimal('salario', 10, 2);
            $table->enum('status', ['ativo', 'inativo', 'demitido'])->default('ativo');
            $table->text('observacoes')->nullable();
            $table->timestamps();
            
            $table->index('status');
            $table->index('funcao');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipe_gabinete');
    }
}; 