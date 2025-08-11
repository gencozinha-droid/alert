<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Migrar demandas existentes para tarefas
        $demandas = DB::table('demandas')->get();
        
        foreach ($demandas as $demanda) {
            // Mapear status das demandas para status do Kanban
            $status = match($demanda->status) {
                'Aberto' => 'a_fazer',
                'Em andamento' => 'em_andamento',
                'Concluído' => 'concluida',
                'Cancelado' => 'a_fazer', // Canceladas voltam para "a fazer"
                default => 'a_fazer'
            };
            
            // Mapear prioridades
            $prioridade = match($demanda->prioridade) {
                'Urgente' => 'urgente',
                'Alta' => 'alta',
                'Média' => 'media',
                'Baixa' => 'baixa',
                default => 'media'
            };
            
            // Determinar coluna baseada no status
            $colunaId = match($status) {
                'a_fazer' => 1, // A Fazer
                'em_andamento' => 2, // Em Andamento
                'revisao' => 3, // Em Revisão
                'concluida' => 4, // Concluída
                default => 1
            };
            
            // Criar tarefa no Kanban
            DB::table('tarefas')->insert([
                'titulo' => $demanda->titulo,
                'descricao' => $demanda->descricao,
                'status' => $status,
                'prioridade' => $prioridade,
                'coluna_id' => $colunaId,
                'responsavel_id' => $demanda->responsavel_id,
                'criado_por' => $demanda->apoiador_id ?? 1, // Usar apoiador como criador
                'data_limite' => $demanda->prazo,
                'ordem' => 0,
                'observacoes' => $demanda->observacoes,
                'tipo' => 'demanda_apoiador',
                'created_at' => $demanda->created_at ?? now(),
                'updated_at' => $demanda->updated_at ?? now(),
            ]);
        }
        
        // Remover tabela demandas após migração
        Schema::dropIfExists('demandas');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Recriar tabela demandas se necessário
        Schema::create('demandas', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->text('descricao');
            $table->enum('prioridade', ['Baixa', 'Média', 'Alta', 'Urgente']);
            $table->enum('status', ['Aberto', 'Em andamento', 'Concluído', 'Cancelado'])->default('Aberto');
            $table->foreignId('responsavel_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('apoiador_id')->nullable()->constrained('apoiadores')->onDelete('set null');
            $table->date('prazo')->nullable();
            $table->text('observacoes')->nullable();
            $table->timestamps();
        });
    }
};
