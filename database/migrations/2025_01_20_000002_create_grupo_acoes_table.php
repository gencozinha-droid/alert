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
        Schema::create('grupo_acoes', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->enum('categoria', [
                'saude', 'educacao', 'somar', 'sanemar', 
                'bem_estar_animal', 'assistencia_social', 'emprego'
            ]);
            $table->string('subcategoria')->nullable();
            $table->text('descricao');
            $table->enum('status', ['pendente', 'em_andamento', 'concluido', 'cancelado'])->default('pendente');
            
            // Campos específicos para saúde
            $table->string('cartao_sus')->nullable();
            $table->string('telefone')->nullable();
            $table->date('data_solicitacao')->nullable();
            $table->enum('tipo_solicitacao', ['consulta', 'exame'])->nullable();
            $table->string('nome_exame')->nullable();
            $table->date('data_encaminhamento')->nullable();
            $table->date('data_finalizacao')->nullable();
            
            // Campos específicos para bem-estar animal
            $table->enum('tipo_bem_estar', ['racao', 'adocao', 'castracao', 'denuncia'])->nullable();
            
            // Campos específicos para assistência social
            $table->enum('tipo_assistencia', ['cesta_basica', 'aluguel_social', 'mumbuca', 'abrigo'])->nullable();
            $table->text('endereco')->nullable();
            $table->text('situacao_atual')->nullable();
            
            // Campos específicos para emprego
            $table->enum('tipo_emprego', ['pedido_emprego', 'ja_empregado'])->nullable();
            $table->string('funcao_desejada')->nullable();
            $table->string('empresa_contratante')->nullable();
            $table->string('local_trabalho')->nullable();
            $table->string('funcao')->nullable();
            $table->string('setor')->nullable();
            $table->date('data_admissao')->nullable();
            $table->decimal('salario', 10, 2)->nullable();
            $table->string('regime_contratacao')->nullable();
            $table->string('facebook')->nullable();
            $table->string('instagram')->nullable();
            $table->string('indicado_por')->nullable();
            
            // Campos gerais
            $table->json('arquivos')->nullable();
            $table->text('observacoes')->nullable();
            $table->timestamps();
            
            $table->index(['categoria', 'subcategoria']);
            $table->index('status');
            $table->index('data_solicitacao');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grupo_acoes');
    }
}; 