<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Resposta extends Model
{
    use HasFactory;

    protected $fillable = [
        'aluno_id',
        'atividade_id',
        'questao_id',
        'resposta',
        'acertou',
    ];

    protected $casts = [
        'acertou' => 'boolean',
    ];

    public function aluno(): BelongsTo
    {
        return $this->belongsTo(Aluno::class);
    }

    public function atividade(): BelongsTo
    {
        return $this->belongsTo(Atividade::class);
    }

    public function questao(): BelongsTo
    {
        return $this->belongsTo(Questao::class);
    }
}
