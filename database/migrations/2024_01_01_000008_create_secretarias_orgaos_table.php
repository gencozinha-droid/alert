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
        Schema::create('secretarias_orgaos', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('categoria'); // Saúde, Educação, Obras, etc.
            $table->text('url')->nullable();
            $table->string('telefone')->nullable();
            $table->string('email')->nullable();
            $table->text('descricao')->nullable();
            $table->string('sub_orgao')->nullable(); // departamento ou setor
            $table->string('responsavel')->nullable();
            $table->text('endereco')->nullable();
            $table->boolean('ativo')->default(true);
            $table->integer('ordem')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('secretarias_orgaos');
    }
}; 