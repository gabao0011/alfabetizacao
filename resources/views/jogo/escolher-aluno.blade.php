<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $atividade->nome }} - Escolher Aluno
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($alunos->isEmpty())
                        <div class="text-center py-8">
                            <p class="text-gray-500 text-lg mb-4">Nenhum aluno cadastrado.</p>
                            @if(Auth::user()->isProfessor())
                                <a href="{{ route('alunos.create') }}" class="bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700">
                                    Cadastrar Aluno
                                </a>
                            @endif
                        </div>
                    @else
                        <p class="text-gray-600 mb-6">Selecione o aluno que vai jogar:</p>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                            @foreach($alunos as $aluno)
                                <a href="{{ route('jogo.iniciar', [$atividade, $aluno]) }}"
                                   class="border-2 border-gray-200 hover:border-indigo-500 rounded-xl p-6 text-center transition hover:shadow-lg">
                                    <div class="text-4xl mb-2">👦</div>
                                    <p class="font-bold text-gray-800">{{ $aluno->nome }}</p>
                                    <p class="text-sm text-gray-500">{{ $aluno->nivelPsicogenese() }}</p>
                                    @if($aluno->idade)
                                        <p class="text-xs text-gray-400">{{ $aluno->idade }} anos</p>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    @endif

                    <div class="mt-6">
                        <a href="{{ route('jogo.escolher') }}" class="text-indigo-600 hover:text-indigo-900">&larr; Voltar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
