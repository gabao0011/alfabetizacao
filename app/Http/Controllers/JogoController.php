<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Models\Atividade;
use App\Models\Questao;
use App\Models\Resposta;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class JogoController extends Controller
{
    public function escolherAtividade(): View
    {
        $atividades = Atividade::all()->groupBy('tipo');

        return view('jogo.escolher', compact('atividades'));
    }

    public function escolherAluno(Atividade $atividade): View
    {
        $user = Auth::user();

        if ($user->isProfessor()) {
            $alunos = $user->alunos()->orderBy('nome')->get();
        } else {
            $alunos = Aluno::where('professor_id', $user->id)->orderBy('nome')->get();
        }

        return view('jogo.escolher-aluno', compact('atividade', 'alunos'));
    }

    public function iniciar(Atividade $atividade, Aluno $aluno): View
    {
        $questoes = $atividade->questoes()->inRandomOrder()->get();

        if ($questoes->isEmpty()) {
            return view('jogo.sem-questoes', compact('atividade'));
        }

        session([
            'jogo_atividade_id' => $atividade->id,
            'jogo_aluno_id' => $aluno->id,
            'jogo_questoes' => $questoes->pluck('id')->toArray(),
            'jogo_atual' => 0,
            'jogo_acertos' => 0,
            'jogo_erros' => 0,
            'jogo_respostas' => [],
        ]);

        return view('jogo.jogar', [
            'atividade' => $atividade,
            'aluno' => $aluno,
            'questao' => $questoes->first(),
            'atual' => 1,
            'total' => $questoes->count(),
        ]);
    }

    public function responder(Request $request): RedirectResponse
    {
        $request->validate([
            'questao_id' => ['required', 'exists:questoes,id'],
            'resposta' => ['required', 'string'],
        ]);

        $questao = Questao::findOrFail($request->questao_id);
        $acertou = mb_strtolower(trim($request->resposta)) === mb_strtolower(trim($questao->resposta_correta));

        Resposta::create([
            'aluno_id' => session('jogo_aluno_id'),
            'atividade_id' => session('jogo_atividade_id'),
            'questao_id' => $questao->id,
            'resposta' => $request->resposta,
            'acertou' => $acertou,
        ]);

        $respostas = session('jogo_respostas', []);
        $respostas[] = [
            'questao_id' => $questao->id,
            'resposta' => $request->resposta,
            'acertou' => $acertou,
        ];

        $acertos = session('jogo_acertos', 0) + ($acertou ? 1 : 0);
        $erros = session('jogo_erros', 0) + ($acertou ? 0 : 1);
        $atual = session('jogo_atual', 0) + 1;
        $questoes = session('jogo_questoes', []);

        session([
            'jogo_atual' => $atual,
            'jogo_acertos' => $acertos,
            'jogo_erros' => $erros,
            'jogo_respostas' => $respostas,
        ]);

        if ($atual >= count($questoes)) {
            return redirect()->route('jogo.resultado');
        }

        return redirect()->route('jogo.proxima');
    }

    public function proxima(): View
    {
        $atual = session('jogo_atual', 0);
        $questoes = session('jogo_questoes', []);
        $atividade = Atividade::findOrFail(session('jogo_atividade_id'));
        $aluno = Aluno::findOrFail(session('jogo_aluno_id'));

        $questao = Questao::findOrFail($questoes[$atual]);

        return view('jogo.jogar', [
            'atividade' => $atividade,
            'aluno' => $aluno,
            'questao' => $questao,
            'atual' => $atual + 1,
            'total' => count($questoes),
        ]);
    }

    public function resultado(): View
    {
        $atividade = Atividade::findOrFail(session('jogo_atividade_id'));
        $aluno = Aluno::findOrFail(session('jogo_aluno_id'));
        $acertos = session('jogo_acertos', 0);
        $erros = session('jogo_erros', 0);
        $total = $acertos + $erros;
        $percentual = $total > 0 ? round(($acertos / $total) * 100) : 0;
        $respostas = session('jogo_respostas', []);

        $nivel = 'Iniciante';
        if ($percentual >= 80) {
            $nivel = 'Avançado';
            $aluno->increment('nivel_atual');
        } elseif ($percentual >= 50) {
            $nivel = 'Intermediário';
        }

        session()->forget([
            'jogo_atividade_id', 'jogo_aluno_id', 'jogo_questoes',
            'jogo_atual', 'jogo_acertos', 'jogo_erros', 'jogo_respostas',
        ]);

        return view('jogo.resultado', compact(
            'atividade', 'aluno', 'acertos', 'erros', 'total', 'percentual', 'nivel', 'respostas'
        ));
    }
}
