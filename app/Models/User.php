<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function isProfessor(): bool
    {
        return $this->role === 'professor';
    }

    public function isResponsavel(): bool
    {
        return $this->role === 'responsavel';
    }

    public function isAluno(): bool
    {
        return $this->role === 'aluno';
    }

    public function alunos(): HasMany
    {
        return $this->hasMany(Aluno::class, 'professor_id');
    }
}
