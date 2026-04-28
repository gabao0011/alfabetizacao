<?php

use App\Http\Controllers\AlunoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JogoController;
use App\Http\Controllers\PainelProfessorController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // CRUD Alunos (professor only)
    Route::middleware('role:professor')->group(function () {
        Route::resource('alunos', AlunoController::class);
    });

    // Jogo
    Route::get('/jogo', [JogoController::class, 'escolherAtividade'])->name('jogo.escolher');
    Route::get('/jogo/{atividade}/aluno', [JogoController::class, 'escolherAluno'])->name('jogo.escolher-aluno');
    Route::get('/jogo/{atividade}/{aluno}', [JogoController::class, 'iniciar'])->name('jogo.iniciar');
    Route::post('/jogo/responder', [JogoController::class, 'responder'])->name('jogo.responder');
    Route::get('/jogo/proxima', [JogoController::class, 'proxima'])->name('jogo.proxima');
    Route::get('/jogo/resultado', [JogoController::class, 'resultado'])->name('jogo.resultado');

    // Painel do Professor
    Route::middleware('role:professor')->group(function () {
        Route::get('/professor/painel', [PainelProfessorController::class, 'index'])->name('professor.painel');
        Route::get('/professor/aluno/{aluno}', [PainelProfessorController::class, 'detalheAluno'])->name('professor.detalhe-aluno');
    });
});

require __DIR__.'/auth.php';
