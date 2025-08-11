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
        Schema::create('tarefas', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->text('descricao')->nullable();
            $table->enum('status', ['a_fazer', 'em_andamento', 'revisao', 'concluida'])->default('a_fazer');
            $table->enum('prioridade', ['baixa', 'media', 'alta', 'urgente'])->default('media');
            $table->foreignId('coluna_id')->constrained('colunas')->onDelete('cascade');
            $table->foreignId('responsavel_id')->nullable()->constrained('apoiadores')->onDelete('set null');
            $table->foreignId('criado_por')->constrained('apoiadores')->onDelete('cascade');
            $table->date('data_limite')->nullable();
            $table->date('data_conclusao')->nullable();
            $table->integer('ordem')->default(0);
            $table->json('etiquetas')->nullable(); // Para cores e tags
            $table->json('anexos')->nullable(); // Para arquivos anexados
            $table->text('observacoes')->nullable();
            $table->enum('tipo', ['tarefa_interna', 'demanda_apoiador', 'obra', 'outro'])->default('tarefa_interna');
            $table->timestamps();
            
            $table->index(['coluna_id', 'ordem']);
            $table->index(['status', 'prioridade']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tarefas');
    }
};
