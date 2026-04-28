<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Models\Atividade;
use App\Models\Resposta;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PainelProfessorController extends Controller
{
    public function index(): View
    {
        $professor = Auth::user();
        $alunos = $professor->alunos()
            ->withCount([
                'respostas',
                'respostas as acertos_count' => function ($q) {
                    $q->where('acertou', true);
                },
                'respostas as erros_count' => function ($q) {
                    $q->where('acertou', false);
                },
            ])
            ->orderBy('nome')
            ->get();

        $atividades = Atividade::all();

        return view('professor.painel', compact('alunos', 'atividades'));
    }

    public function detalheAluno(Aluno $aluno): View
    {
        if ($aluno->professor_id !== Auth::id()) {
            abort(403);
        }

        $respostas = $aluno->respostas()
            ->with(['atividade', 'questao'])
            ->latest()
            ->get();

        $porAtividade = $respostas->groupBy('atividade_id')->map(function ($group) {
            return [
                'atividade' => $group->first()->atividade,
                'total' => $group->count(),
                'acertos' => $group->where('acertou', true)->count(),
                'erros' => $group->where('acertou', false)->count(),
            ];
        });

        return view('professor.detalhe-aluno', compact('aluno', 'respostas', 'porAtividade'));
    }
}
