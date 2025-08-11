<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projetos', function (Blueprint $table) {
            $table->id();
            $table->enum('tipo', ['obra', 'impedimento', 'reclamacao', 'solicitacao', 'entrega'])->index();
            $table->string('titulo');
            $table->text('descricao');
            $table->string('bairro')->nullable();
            $table->string('endereco')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->enum('status', ['pendente', 'em_analise', 'aprovado', 'recusado', 'em_andamento', 'resolvido', 'cancelado'])->default('pendente')->index();
            $table->string('responsavel')->nullable();
            $table->json('anexos')->nullable(); // Array de caminhos para arquivos
            $table->json('tags')->nullable(); // Array de tags
            $table->date('data_inicio')->nullable();
            $table->date('data_fim')->nullable();
            $table->date('data_agendamento')->nullable();
            $table->decimal('orcamento', 15, 2)->nullable();
            $table->integer('percentual_conclusao')->default(0);
            $table->integer('pontuacao')->nullable(); // Para avaliação de satisfação
            $table->foreignId('apoiador_id')->nullable()->constrained('apoiadores')->onDelete('set null');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Criador do projeto
            $table->timestamps();
            
            // Índices para performance
            $table->index(['tipo', 'status']);
            $table->index(['bairro', 'status']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projetos');
    }
}; 