<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Models\Atividade;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        if ($user->isProfessor()) {
            $alunos = $user->alunos()->withCount('respostas')->get();
            $atividades = Atividade::all();

            return view('dashboard', compact('alunos', 'atividades'));
        }

        $atividades = Atividade::all();

        return view('dashboard', compact('atividades'));
    }
}
