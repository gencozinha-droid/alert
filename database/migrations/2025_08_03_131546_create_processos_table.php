<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('processos', function (Blueprint $table) {
            $table->id();
            $table->enum('subtipo', ['obra', 'impedimento', 'reclamacao', 'solicitacao', 'entrega'])->index();
            $table->string('titulo');
            $table->text('descricao');
            $table->string('bairro')->nullable();
            $table->enum('status', ['pendente', 'em_andamento', 'concluido', 'recusado', 'cancelado'])->default('pendente')->index();
            $table->enum('fase', ['proposto', 'analisado', 'aprovado', 'em_execucao', 'finalizado'])->default('proposto')->index();
            $table->json('tags')->nullable(); // Array de tags
            $table->string('responsavel')->nullable();
            $table->json('anexos')->nullable(); // Array de caminhos para arquivos
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->json('comentarios')->nullable(); // Timeline de comentários
            $table->json('historico_fases')->nullable(); // Histórico de mudanças de fase
            $table->foreignId('apoiador_id')->nullable()->constrained('apoiadores')->onDelete('set null');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Criador do processo
            $table->timestamps();
            
            // Índices para performance
            $table->index(['subtipo', 'status']);
            $table->index(['subtipo', 'fase']);
            $table->index(['bairro', 'status']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('processos');
    }
};
