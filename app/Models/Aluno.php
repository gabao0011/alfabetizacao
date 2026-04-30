<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Aluno extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'idade',
        'nivel_atual',
        'professor_id',
    ];

    public function professor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'professor_id');
    }

    public function respostas(): HasMany
    {
        return $this->hasMany(Resposta::class);
    }

    public function totalAcertos(): int
    {
        return $this->respostas()->where('acertou', true)->count();
    }

    public function totalErros(): int
    {
        return $this->respostas()->where('acertou', false)->count();
    }

    public function percentualAcertos(): float
    {
        $total = $this->respostas()->count();
        if ($total === 0) {
            return 0;
        }
        return round(($this->totalAcertos() / $total) * 100, 1);
    }

    public static array $niveisPsicogenese = [
        1 => 'Garatuja',
        2 => 'Pré-silábico',
        3 => 'Silábico',
        4 => 'Silábico-alfabético',
        5 => 'Alfabético',
    ];

    public function nivelPsicogenese(): string
    {
        return self::$niveisPsicogenese[$this->nivel_atual] ?? 'Alfabético';
    }
}
