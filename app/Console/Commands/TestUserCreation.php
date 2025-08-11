<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TestUserCreation extends Command
{
    protected $signature = 'test:user-creation';
    protected $description = 'Test user creation to identify issues';

    public function handle()
    {
        $this->info('Testando criação de usuário...');
        
        try {
            // Verificar se a tabela users existe
            $this->info('Verificando tabela users...');
            $columns = \DB::select("PRAGMA table_info(users)");
            $this->info('Colunas encontradas:');
            foreach ($columns as $col) {
                $this->info("- {$col->name} ({$col->type})");
            }
            
            // Tentar criar um usuário
            $this->info('Tentando criar usuário de teste...');
            $user = User::create([
                'name' => 'Teste User',
                'email' => 'teste@teste.com',
                'password' => Hash::make('password123'),
                'role' => 'assessor'
            ]);
            
            $this->info('✅ Usuário criado com sucesso!');
            $this->info("ID: {$user->id}");
            $this->info("Nome: {$user->name}");
            $this->info("Email: {$user->email}");
            $this->info("Role: {$user->role}");
            
            // Limpar o usuário de teste
            $user->delete();
            $this->info('Usuário de teste removido.');
            
        } catch (\Exception $e) {
            $this->error('❌ Erro ao criar usuário:');
            $this->error($e->getMessage());
            $this->error('Stack trace:');
            $this->error($e->getTraceAsString());
        }
    }
}
