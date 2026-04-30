<?php

namespace Database\Seeders;

use App\Models\Aluno;
use App\Models\Atividade;
use App\Models\Questao;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Professor
        $professor = User::create([
            'name' => 'Professor Demo',
            'email' => 'professor@teste.com',
            'password' => Hash::make('password'),
            'role' => 'professor',
        ]);

        // Responsável
        User::create([
            'name' => 'Responsável Demo',
            'email' => 'responsavel@teste.com',
            'password' => Hash::make('password'),
            'role' => 'responsavel',
        ]);

        // Alunos
        $maria = Aluno::create(['nome' => 'Maria Silva', 'idade' => 6, 'professor_id' => $professor->id]);
        $joao = Aluno::create(['nome' => 'João Santos', 'idade' => 7, 'professor_id' => $professor->id]);
        $ana = Aluno::create(['nome' => 'Ana Oliveira', 'idade' => 6, 'professor_id' => $professor->id]);

        // ===== ATIVIDADE 1: Associação Imagem + Palavra =====
        $a1 = Atividade::create([
            'nome' => 'Animais e Palavras',
            'tipo' => 'associacao',
            'descricao' => 'Associe a imagem do animal à palavra correta',
            'nivel' => 1,
        ]);

        Questao::create([
            'atividade_id' => $a1->id,
            'pergunta' => 'Qual palavra representa essa imagem?',
            'imagem' => '🐶',
            'resposta_correta' => 'cachorro',
            'opcoes' => ['gato', 'cachorro', 'bola', 'casa'],
        ]);

        Questao::create([
            'atividade_id' => $a1->id,
            'pergunta' => 'Qual palavra representa essa imagem?',
            'imagem' => '🐱',
            'resposta_correta' => 'gato',
            'opcoes' => ['gato', 'rato', 'pato', 'sapo'],
        ]);

        Questao::create([
            'atividade_id' => $a1->id,
            'pergunta' => 'Qual palavra representa essa imagem?',
            'imagem' => '🐴',
            'resposta_correta' => 'cavalo',
            'opcoes' => ['cavalo', 'coelho', 'galinha', 'peixe'],
        ]);

        Questao::create([
            'atividade_id' => $a1->id,
            'pergunta' => 'Qual palavra representa essa imagem?',
            'imagem' => '🐟',
            'resposta_correta' => 'peixe',
            'opcoes' => ['pato', 'peixe', 'porco', 'pomba'],
        ]);

        Questao::create([
            'atividade_id' => $a1->id,
            'pergunta' => 'Qual palavra representa essa imagem?',
            'imagem' => '🐦',
            'resposta_correta' => 'pássaro',
            'opcoes' => ['pássaro', 'papagaio', 'pato', 'pomba'],
        ]);

        // ===== ATIVIDADE 2: Objetos e Palavras =====
        $a2 = Atividade::create([
            'nome' => 'Objetos do Dia a Dia',
            'tipo' => 'associacao',
            'descricao' => 'Associe a imagem do objeto à palavra correta',
            'nivel' => 1,
        ]);

        Questao::create([
            'atividade_id' => $a2->id,
            'pergunta' => 'Qual palavra representa essa imagem?',
            'imagem' => '⚽',
            'resposta_correta' => 'bola',
            'opcoes' => ['bola', 'bota', 'boca', 'bolo'],
        ]);

        Questao::create([
            'atividade_id' => $a2->id,
            'pergunta' => 'Qual palavra representa essa imagem?',
            'imagem' => '🏠',
            'resposta_correta' => 'casa',
            'opcoes' => ['cama', 'casa', 'caixa', 'carro'],
        ]);

        Questao::create([
            'atividade_id' => $a2->id,
            'pergunta' => 'Qual palavra representa essa imagem?',
            'imagem' => '📚',
            'resposta_correta' => 'livro',
            'opcoes' => ['lápis', 'livro', 'lousa', 'luva'],
        ]);

        Questao::create([
            'atividade_id' => $a2->id,
            'pergunta' => 'Qual palavra representa essa imagem?',
            'imagem' => '🚗',
            'resposta_correta' => 'carro',
            'opcoes' => ['carro', 'cavalo', 'caminhão', 'casa'],
        ]);

        // ===== ATIVIDADE 3: Sons Iniciais =====
        $a3 = Atividade::create([
            'nome' => 'Qual começa com...',
            'tipo' => 'sons_iniciais',
            'descricao' => 'Identifique a palavra que começa com o som indicado',
            'nivel' => 1,
        ]);

        Questao::create([
            'atividade_id' => $a3->id,
            'pergunta' => 'Qual palavra começa com a letra B?',
            'imagem' => '🔊',
            'resposta_correta' => 'bola',
            'opcoes' => ['bola', 'sapo', 'gato', 'lua'],
        ]);

        Questao::create([
            'atividade_id' => $a3->id,
            'pergunta' => 'Qual palavra começa com a letra M?',
            'imagem' => '🔊',
            'resposta_correta' => 'mapa',
            'opcoes' => ['pato', 'mapa', 'fada', 'rato'],
        ]);

        Questao::create([
            'atividade_id' => $a3->id,
            'pergunta' => 'Qual palavra começa com a letra C?',
            'imagem' => '🔊',
            'resposta_correta' => 'casa',
            'opcoes' => ['rato', 'bola', 'casa', 'dedo'],
        ]);

        Questao::create([
            'atividade_id' => $a3->id,
            'pergunta' => 'Qual palavra começa com a letra P?',
            'imagem' => '🔊',
            'resposta_correta' => 'pato',
            'opcoes' => ['gato', 'mala', 'pato', 'fogo'],
        ]);

        Questao::create([
            'atividade_id' => $a3->id,
            'pergunta' => 'Qual palavra começa com a letra F?',
            'imagem' => '🔊',
            'resposta_correta' => 'fada',
            'opcoes' => ['dado', 'fada', 'lua', 'rio'],
        ]);

        // ===== ATIVIDADE 4: Montar Palavras =====
        $a4 = Atividade::create([
            'nome' => 'Monte a Palavra',
            'tipo' => 'montar_palavras',
            'descricao' => 'Escolha a forma correta de escrever a palavra',
            'nivel' => 1,
        ]);

        Questao::create([
            'atividade_id' => $a4->id,
            'pergunta' => 'Como se escreve o nome deste animal? 🐶',
            'imagem' => '🐶',
            'resposta_correta' => 'CACHORRO',
            'opcoes' => ['CACHORRO', 'CAXORRO', 'CASHORO', 'CACHORO'],
        ]);

        Questao::create([
            'atividade_id' => $a4->id,
            'pergunta' => 'Como se escreve o nome desta fruta? 🍎',
            'imagem' => '🍎',
            'resposta_correta' => 'MAÇÃ',
            'opcoes' => ['MASA', 'MAÇÃ', 'MACA', 'MAÇA'],
        ]);

        Questao::create([
            'atividade_id' => $a4->id,
            'pergunta' => 'Como se escreve o nome deste objeto? 🪑',
            'imagem' => '🪑',
            'resposta_correta' => 'CADEIRA',
            'opcoes' => ['CADEIRA', 'CADEYRA', 'CADIERA', 'KADEIRA'],
        ]);

        Questao::create([
            'atividade_id' => $a4->id,
            'pergunta' => 'Como se escreve o nome deste animal? 🦋',
            'imagem' => '🦋',
            'resposta_correta' => 'BORBOLETA',
            'opcoes' => ['BORBOLETA', 'BOBOLETA', 'BORBORETA', 'BORBULETA'],
        ]);
    }
}
