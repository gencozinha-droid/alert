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
        Schema::create('obras', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->foreignId('apoiador_id')->constrained('apoiadores')->onDelete('cascade');
            $table->enum('categoria', ['infraestrutura', 'saude', 'educacao', 'transporte', 'seguranca', 'outros']);
            $table->text('descricao');
            $table->enum('status', ['prevista', 'em_andamento', 'pausada', 'concluida']);
            $table->date('data_inicio');
            $table->date('data_prevista_conclusao')->nullable();
            $table->date('data_conclusao')->nullable();
            $table->decimal('orcamento', 15, 2)->nullable();
            $table->decimal('percentual_conclusao', 5, 2)->default(0);
            $table->string('local', 500)->nullable();
            $table->text('observacoes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('obras');
    }
};
