<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CheckDatabaseStructure extends Command
{
    protected $signature = 'check:database-structure';
    protected $description = 'Check database structure and identify issues';

    public function handle()
    {
        $this->info('🔍 Verificando estrutura do banco de dados...');
        
        // Verificar se a tabela users existe
        if (!Schema::hasTable('users')) {
            $this->error('❌ Tabela users não existe!');
            return;
        }
        
        $this->info('✅ Tabela users existe');
        
        // Listar todas as colunas da tabela users
        $columns = DB::select("PRAGMA table_info(users)");
        $this->info('📋 Colunas da tabela users:');
        
        $hasRole = false;
        foreach ($columns as $col) {
            $this->info("- {$col->name} ({$col->type}) - Not Null: " . ($col->notnull ? 'Sim' : 'Não') . " - Default: {$col->dflt_value}");
            if ($col->name === 'role') {
                $hasRole = true;
            }
        }
        
        if (!$hasRole) {
            $this->error('❌ Coluna role não encontrada na tabela users!');
            $this->info('Tentando adicionar a coluna role...');
            
            try {
                DB::statement("ALTER TABLE users ADD COLUMN role VARCHAR(20) DEFAULT 'assessor'");
                $this->info('✅ Coluna role adicionada manualmente');
            } catch (\Exception $e) {
                $this->error('❌ Erro ao adicionar coluna role: ' . $e->getMessage());
            }
        } else {
            $this->info('✅ Coluna role encontrada');
        }
        
        // Verificar se conseguimos criar um usuário
        $this->info('🧪 Testando criação de usuário...');
        try {
            $user = \App\Models\User::create([
                'name' => 'Teste Estrutura',
                'email' => 'teste.estrutura@teste.com',
                'password' => bcrypt('password123'),
                'role' => 'assessor'
            ]);
            
            $this->info('✅ Usuário criado com sucesso!');
            $this->info("ID: {$user->id}");
            $this->info("Nome: {$user->name}");
            $this->info("Email: {$user->email}");
            $this->info("Role: {$user->role}");
            
            // Limpar
            $user->delete();
            $this->info('Usuário de teste removido');
            
        } catch (\Exception $e) {
            $this->error('❌ Erro ao criar usuário:');
            $this->error($e->getMessage());
            $this->error('Stack trace:');
            $this->error($e->getTraceAsString());
        }
    }
}
