<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class CheckUser extends Command
{
    protected $signature = 'check:user {email}';
    protected $description = 'Check if a user exists by email';

    public function handle()
    {
        $email = $this->argument('email');
        
        $this->info("Verificando usuário: {$email}");
        
        $user = User::where('email', $email)->first();
        
        if ($user) {
            $this->info('✅ Usuário encontrado!');
            $this->info("Nome: {$user->name}");
            $this->info("Email: {$user->email}");
            $this->info("Role: {$user->role}");
            $this->info("Criado em: {$user->created_at}");
            $this->info("Ativo: " . ($user->ativo ? 'Sim' : 'Não'));
        } else {
            $this->error('❌ Usuário não encontrado');
            
            // Listar todos os usuários
            $this->info('Usuários cadastrados no sistema:');
            $users = User::all(['name', 'email', 'role', 'created_at']);
            
            if ($users->count() > 0) {
                foreach ($users as $u) {
                    $this->line("- {$u->name} ({$u->email}) - {$u->role} - {$u->created_at}");
                }
            } else {
                $this->line('Nenhum usuário cadastrado');
            }
        }
    }
} 