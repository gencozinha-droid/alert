<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'funcao',
        'ativo',
        'last_login_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'ativo' => 'boolean',
        'last_login_at' => 'datetime',
    ];

    // Métodos de verificação de role
    public function isVereador(): bool
    {
        return $this->role === 'vereador';
    }

    public function isAssessor(): bool
    {
        return $this->role === 'assessor';
    }

    public function isCoordenador(): bool
    {
        return $this->role === 'coordenador';
    }

    public function getRoleLabel(): string
    {
        return match($this->role) {
            'vereador' => 'Vereador',
            'assessor' => 'Assessor',
            'coordenador' => 'Coordenador',
            default => 'Usuário'
        };
    }

    public function getRoleIcon(): string
    {
        return match($this->role) {
            'vereador' => 'fas fa-user-tie',
            'assessor' => 'fas fa-user-graduate',
            'coordenador' => 'fas fa-user-cog',
            default => 'fas fa-user'
        };
    }

    public function getRoleColor(): string
    {
        return match($this->role) {
            'vereador' => 'primary',
            'assessor' => 'success',
            'coordenador' => 'warning',
            default => 'secondary'
        };
    }
} 