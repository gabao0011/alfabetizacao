<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AlunoController extends Controller
{
    public function index(): View
    {
        $alunos = Auth::user()->alunos()->orderBy('nome')->get();

        return view('alunos.index', compact('alunos'));
    }

    public function create(): View
    {
        return view('alunos.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'idade' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        Auth::user()->alunos()->create($validated);

        return redirect()->route('alunos.index')
            ->with('success', 'Aluno cadastrado com sucesso!');
    }

    public function show(Aluno $aluno): View
    {
        $this->authorizeAluno($aluno);

        $respostas = $aluno->respostas()->with(['atividade', 'questao'])->latest()->get();

        return view('alunos.show', compact('aluno', 'respostas'));
    }

    public function edit(Aluno $aluno): View
    {
        $this->authorizeAluno($aluno);

        return view('alunos.edit', compact('aluno'));
    }

    public function update(Request $request, Aluno $aluno): RedirectResponse
    {
        $this->authorizeAluno($aluno);

        $validated = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'idade' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $aluno->update($validated);

        return redirect()->route('alunos.index')
            ->with('success', 'Aluno atualizado com sucesso!');
    }

    public function destroy(Aluno $aluno): RedirectResponse
    {
        $this->authorizeAluno($aluno);

        $aluno->delete();

        return redirect()->route('alunos.index')
            ->with('success', 'Aluno removido com sucesso!');
    }

    private function authorizeAluno(Aluno $aluno): void
    {
        if ($aluno->professor_id !== Auth::id()) {
            abort(403);
        }
    }
}
