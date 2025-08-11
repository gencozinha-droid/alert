<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserRoleSeeder extends Seeder
{
    public function run(): void
    {
        // Atualizar usuários existentes com roles padrão
        User::whereNull('role')->update(['role' => 'assessor']);
        
        // Criar usuários de exemplo com diferentes roles
        User::updateOrCreate(
            ['email' => 'vereador@marica.rj.gov.br'],
            [
                'name' => 'Vereador Silva',
                'email' => 'vereador@marica.rj.gov.br',
                'password' => bcrypt('password'),
                'role' => 'vereador'
            ]
        );

        User::updateOrCreate(
            ['email' => 'assessor@marica.rj.gov.br'],
            [
                'name' => 'Assessor Costa',
                'email' => 'assessor@marica.rj.gov.br',
                'password' => bcrypt('password'),
                'role' => 'assessor'
            ]
        );

        User::updateOrCreate(
            ['email' => 'coordenador@marica.rj.gov.br'],
            [
                'name' => 'Coordenador Santos',
                'email' => 'coordenador@marica.rj.gov.br',
                'password' => bcrypt('password'),
                'role' => 'coordenador'
            ]
        );
    }
} 